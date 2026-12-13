<?php

namespace App\Console\Commands;

use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;

use App\Models\Tenant;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Query\Builder;

#[Signature('cashier:legacy {tenant} {company} {branch} {--stage} {--mapping=} {--report}')]
#[Description('Preview or stage read-only legacy data. No journal entries, orders or payments are posted.')]
class StageLegacyCashier extends Command
{
    private const SOURCES=[
        'Branches'=>['Branch_Name,Status','ID','companies'],
        'Unit_Code'=>['Code,Name_ar,Name_en',null,'unit_of_measures'],
        'Taxes'=>['Name,Value,IsActive',null,'accounts_taxes'],
        'Item_Group'=>['Group_Name_ar,Group_Name_en,Code,IsActive',null,'products_categories'],
        'Item_Master'=>['GroupID,TypeID,Barcode,ItemName_ar,ItemName_en,IsSale,IsActive',null,'products_products'],
        'Item_Sizes'=>['Item_ID,Size,Price,Cost,IsActive',null,'products_products'],
        'Payment_Methods'=>['Method_Name,IsActive',null,'accounts_payment_methods'],
        'Customers'=>['Name,Phone,Email,IsActive',null,'partners_partners'],
        'Suppliers'=>['Name,Phone,Email,IsActive','Branch_ID','partners_partners'],
        'Warehouses'=>['Warehouse_Name,IsActive','Branch_ID','inventories_warehouses'],
        'Accounts'=>['AccountID,AccountName_ar,AccountName_en,AccountNature,Balance,IsParent','BranchID','accounts_accounts'],
        'Stock'=>['Item_ID,Warehouse_ID,Location_ID,Unit_ID,Quantity,Price,Amount,Expire_Date',null,null],
        'Sales_Invoices'=>['Invoice_Number,Invoice_Date,Customer_ID,Total_Amount,Paid_Amount,Remaining_Amount','Branch_ID',null],
        'Sales_Payments'=>['Invoice_ID,Payment_Method_ID,Payment_Date,Amount',null,null],
    ];

    public function handle(): int
    {
        $tenant=Tenant::query()->findOrFail($this->argument('tenant'));
        $branch=filter_var($this->argument('branch'),FILTER_VALIDATE_INT);
        $company=filter_var($this->argument('company'),FILTER_VALIDATE_INT);
        if (! $tenant->isReadyForRequests() || $branch<1 || $company<1) {
            return self::FAILURE;
        }
        $source=hash('sha256',json_encode([config('database.connections.cashier_legacy.host'),config('database.connections.cashier_legacy.database'),$branch],JSON_THROW_ON_ERROR));
        $mapping=$this->option('mapping') ? json_decode(file_get_contents($this->option('mapping')),true,flags:JSON_THROW_ON_ERROR) : [];
        return $tenant->run(function () use ($company,$branch,$source,$mapping):int {
            if (! DB::table('companies')->where('id',$company)->exists()) {
                return self::FAILURE;
            }
            if ($this->option('report')) {
                $this->table(['entity','kind','status','reason','count'],DB::table('legacy_cashier_rows')
                    ->where(['company_id'=>$company,'source'=>$source])->selectRaw('entity,kind,status,reason,count(*) as total')
                    ->groupBy('entity','kind','status','reason')->get()->map(fn ($row)=>(array)$row)->all());
                return self::SUCCESS;
            }
            $legacy=DB::connection('cashier_legacy');
            if (! $legacy->table('dbo.Branches')->where('ID',$branch)->exists()) {
                $this->error('Unknown source branch.');
                return self::FAILURE;
            }
            $lock=Cache::lock('legacy:'.tenant('id').':'.$source,3600);
            if (! $lock->get()) {
                return self::FAILURE;
            }
            try {
                foreach (self::SOURCES as $name=>[$columns,$scope,$target]) {
                    $query=$legacy->table('dbo.'.$name)->select(['ID',...explode(',',$columns)]);
                    if ($scope) {
                        $query->where($scope,$branch);
                    }
                    if ($name==='Stock') {
                        $query->whereIn('Warehouse_ID',$legacy->table('dbo.Warehouses')->select('ID')->where('Branch_ID',$branch));
                    }
                    if ($name==='Sales_Payments') {
                        $query->whereIn('Invoice_ID',$legacy->table('dbo.Sales_Invoices')->select('ID')->where('Branch_ID',$branch));
                    }
                    if (! $this->option('stage')) {
                        $this->line($name.' '.$query->count());
                        continue;
                    }
                    $query->chunkById(250,function ($rows) use ($name,$company,$source,$mapping,$target):void {
                        DB::transaction(function ()use ($rows,$name,$company,$source,$mapping,$target):void {
                            foreach ($rows as $row) {
                                $data=(array)$row;
                                $id=(string)$data['ID'];
                                $identity=['source'=>$source,'company_id'=>$company,'entity'=>$name,'reference'=>$id];
                                $existing=DB::table('legacy_cashier_rows')->where($identity)->lockForUpdate()->first();
                                $payload=json_encode($data,JSON_THROW_ON_ERROR|JSON_UNESCAPED_UNICODE);
                                $digest=hash('sha256',$payload);
                                $kind=match($name){
                                    'Accounts'=> $data['IsParent'] ? 'reference' : 'opening',
                                    'Stock'=>'opening',
                                    'Sales_Invoices','Sales_Payments'=>'history',
                                    default=>'reference',
                                };
                                $targetId=$mapping[$name][$id] ?? $existing?->target_id;
                                $reason=null;
                                if ($target) {
                                    if (! $targetId) {
                                        $reason='mapping_required';
                                    } elseif (! $this->validTarget($target,$targetId,$company)) {
                                        $reason='invalid_mapping';
                                        $targetId=null;
                                    }
                                }
                                if ($name==='Stock') {
                                    foreach (['Item_ID'=>'Item_Master','Unit_ID'=>'Unit_Code','Warehouse_ID'=>'Warehouses'] as $key=>$related) {
                                        if (! DB::table('legacy_cashier_rows')->where(['company_id'=>$company,'source'=>$source,'entity'=>$related,'reference'=>(string)$data[$key],'status'=>'mapped'])->exists()) {
                                            $reason='unmapped_'.$key;
                                            break;
                                        }
                                    }
                                }
                                if ($existing && $existing->digest===$digest && $existing->target_id==$targetId && $existing->reason===$reason) {
                                    continue;
                                }
                                DB::table('legacy_cashier_rows')->updateOrInsert($identity,[
                                    'kind'=>$kind,'digest'=>$digest,'payload'=>Crypt::encryptString($payload),
                                    'target_id'=>$target ? $targetId : null,'reason'=>$reason,
                                    'status'=>$reason ? 'rejected' : ($kind==='reference' ? 'mapped' : 'staged'),
                                    'created_at'=>$existing?->created_at ?? now(),'updated_at'=>now(),
                                ]);
                            }
                        },3);
                    },'ID');
                }
            } finally {
                $lock->release();
            }
            return self::SUCCESS;
        });
    }

    private function validTarget(string $table,mixed $id,int $company):bool
    {
        if (! is_numeric($id) || (int)$id<1 || ! Schema::hasTable($table)) {
            return false;
        }
        if ($table==='companies') {
            return (int)$id===$company;
        }
        return DB::table($table)->where('id',$id)
            ->when(Schema::hasColumn($table,'company_id'),fn (Builder $q)=>$q->where(fn ($q)=>$q->where('company_id',$company)->orWhereNull('company_id')))
            ->when(Schema::hasColumn($table,'deleted_at'),fn (Builder $q)=>$q->whereNull('deleted_at'))->exists();
    }
}
