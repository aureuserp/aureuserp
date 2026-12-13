<?php

namespace App\Console\Commands;

use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;

use App\Models\Tenant;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Symfony\Component\Process\Process;
use RuntimeException;
use Throwable;

#[Signature('cashier:archive {--tenant=} {--central} {--extract=} {--into=}')]
#[Description('Create encrypted database and file archives or extract one to a new offline directory')]
class ArchiveCashier extends Command
{
    private const BLOCK=1048576;

    private string $key;

    public function handle(): int
    {
        $path=config('edge.archive_key_path');
        $dir=config('edge.archive_path');
        if (! $path || ! $dir || ! is_file($path) || ! function_exists('sodium_crypto_secretstream_xchacha20poly1305_init_push')) {
            $this->error('Set an external archive directory and a separate 32-byte hex key file. Sodium is required.');
            return self::FAILURE;
        }
        $this->key=sodium_hex2bin(trim(File::get($path)));
        if (strlen($this->key)!==32 || config('edge.archive_days')<1) {
            return self::FAILURE;
        }
        File::ensureDirectoryExists($dir,0700);
        $dir=realpath($dir);
        foreach ([$dir,realpath($path)] as $location) {
            if (str_starts_with(strtolower($location.DIRECTORY_SEPARATOR),strtolower(realpath(base_path()).DIRECTORY_SEPARATOR))) {
                throw new RuntimeException('Archives and keys must be outside the application.');
            }
        }
        if ($file=$this->option('extract')) {
            $target=$this->option('into');
            if (! $target || file_exists($target) || ! mkdir($target,0700)) {
                throw new RuntimeException('Select a new offline extraction directory.');
            }
            $this->extract($file,$target);
            return self::SUCCESS;
        }
        $filter=$this->option('tenant');
        if (! $filter) {
            $this->archive($dir,'central',config('tenancy.database.central_connection'));
        }
        if ($this->option('central')) {
            return self::SUCCESS;
        }
        $errors=0;
        $count=0;
        Tenant::query()->when($filter,fn ($q)=>$q->whereKey($filter))->eachById(function (Tenant $tenant)use ($dir,&$errors,&$count):void {
            if (! $tenant->isReadyForRequests()) {
                return;
            }
            $count++;
            try {
                $tenant->run(function () use ($dir,$tenant):void {
                    if (DB::connection('tenant')->getDatabaseName()!==$tenant->database()->getName()) {
                        throw new RuntimeException('Unexpected tenant database.');
                    }
                    $this->archive($dir,'tenant-'.hash('sha256',(string)$tenant->id),'tenant');
                });
            } catch (Throwable $e) {
                report($e);
                $errors++;
            }
        });
        return $errors || ($filter && ! $count) ? self::FAILURE : self::SUCCESS;
    }

    private function archive(string $dir,string $scope,string $connection):void
    {
        $db=DB::connection($connection);
        $database=$db->getDatabaseName();
        if ($db->getDriverName()!=='mysql' || ! preg_match('/^[a-zA-Z0-9_-]+$/D',$database) || str_starts_with($database,'-')) {
            throw new RuntimeException('Expected a MySQL database.');
        }
        $dir.='/'.$scope;
        File::ensureDirectoryExists($dir,0700);
        $id=now('UTC')->format('YmdHis').'-'.Str::uuid();
        $work=$dir.'/.'.$id;
        File::makeDirectory($work,0700);
        $index=['id'=>$id,'scope'=>$scope,'format'=>1,'created_at'=>now()->toIso8601String()];
        try {
            $process=new Process([config('edge.mysqldump'),'--no-defaults','--single-transaction','--quick','--no-tablespaces','--hex-blob',
                '--host='.$db->getConfig('host'),'--port='.$db->getConfig('port'),'--user='.$db->getConfig('username'),
                ...($db->getConfig('unix_socket') ? ['--socket='.$db->getConfig('unix_socket')] : []),
                '--result-file='.$work.'/database.sql',$database],null,['MYSQL_PWD'=>(string)$db->getConfig('password')]);
            $process->setTimeout(3600)->mustRun();
            File::put($work.'/index.json',json_encode([...$index,'database'=>$database,'tenant'=>tenant('id')],JSON_THROW_ON_ERROR));
            $args=['tar','-czf',$work.'/archive.tar.gz','-C',$work,'index.json','database.sql'];
            if (is_dir(storage_path('app'))) {
                array_push($args,'-C',storage_path(),'app');
            }
            (new Process($args))->setTimeout(3600)->mustRun();
            $this->encrypt($work.'/archive.tar.gz',$work.'/sealed');
            $index['sha256']=hash_file('sha256',$work.'/sealed');
            if (! rename($work.'/sealed',$dir.'/'.$id.'.enc')) {
                throw new RuntimeException('Could not publish archive.');
            }
            File::put($dir.'/'.$id.'.json',json_encode($index,JSON_THROW_ON_ERROR));
            foreach (File::files($dir) as $entry) {
                if (preg_match('/^[0-9]{14}-[a-f0-9-]{36}\.enc$/D',$entry->getFilename()) && $entry->getMTime()<now()->subDays(config('edge.archive_days'))->timestamp) {
                    File::delete($entry->getPathname(),substr($entry->getPathname(),0,-4).'.json');
                }
            }
            $this->line($scope.' '.$id);
        } finally {
            File::deleteDirectory($work);
        }
    }

    private function encrypt(string $file,string $dest):void
    {
        [$state,$header]=sodium_crypto_secretstream_xchacha20poly1305_init_push($this->key);
        $in=fopen($file,'rb');
        $out=fopen($dest,'xb');
        try {
            $this->write($out,$header);
            do {
                $data=fread($in,self::BLOCK);
                if ($data===false) {
                    throw new RuntimeException('Archive read failed.');
                }
                $final=feof($in);
                $cipher=sodium_crypto_secretstream_xchacha20poly1305_push($state,$data,'',$final ? SODIUM_CRYPTO_SECRETSTREAM_XCHACHA20POLY1305_TAG_FINAL : 0);
                $this->write($out,pack('N',strlen($cipher)).$cipher);
            } while (! $final);
            if (! fsync($out)) {
                throw new RuntimeException('Archive sync failed.');
            }
        } finally {
            fclose($in);
            fclose($out);
        }
    }

    private function write(mixed $stream,string $data):void
    {
        if (fwrite($stream,$data)!==strlen($data)) {
            throw new RuntimeException('Incomplete archive write.');
        }
    }

    private function extract(string $file,string $dir):void
    {
        $in=fopen($file,'rb');
        $out=fopen($dir.'/archive.tar.gz','xb');
        try {
            $state=sodium_crypto_secretstream_xchacha20poly1305_init_pull(fread($in,SODIUM_CRYPTO_SECRETSTREAM_XCHACHA20POLY1305_HEADERBYTES),$this->key);
            do {
                $size=fread($in,4);
                if (strlen($size)!==4 || ($length=unpack('N',$size)[1])>self::BLOCK+17 || $length<17) {
                    throw new RuntimeException('Invalid archive frame.');
                }
                $result=sodium_crypto_secretstream_xchacha20poly1305_pull($state,fread($in,$length));
                if (! $result) {
                    throw new RuntimeException('Archive authentication failed.');
                }
                $this->write($out,$result[0]);
            } while ($result[1]!==SODIUM_CRYPTO_SECRETSTREAM_XCHACHA20POLY1305_TAG_FINAL);
            if (fread($in,1)!=='') {
                throw new RuntimeException('Trailing archive data.');
            }
        } finally {
            fclose($in);
            fclose($out);
        }
        (new Process(['tar','-xzf',$dir.'/archive.tar.gz','-C',$dir]))->setTimeout(3600)->mustRun();
        File::delete($dir.'/archive.tar.gz');
    }
}
