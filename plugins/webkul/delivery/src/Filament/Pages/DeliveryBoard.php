<?php

declare(strict_types=1);

namespace Webkul\Delivery\Filament\Pages;

use Filament\Pages\Page;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Webkul\Delivery\Models\DeliveryRun;
use Webkul\Support\Enums\NavigationGroup;

class DeliveryBoard extends Page
{
    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-map';

    protected static ?int $navigationSort = 1;

    protected string $view = 'delivery::filament.pages.delivery-board';

    public static function getNavigationLabel(): string
    {
        return __('delivery::filament.board.navigation');
    }

    public static function getNavigationGroup(): string|\UnitEnum
    {
        return NavigationGroup::Delivery;
    }

    public function getTitle(): string
    {
        return __('delivery::filament.board.title');
    }

    protected function getViewData(): array
    {
        $companyId = auth()->user()?->default_company_id;

        $hasRemittances = Schema::hasTable('delivery_run_remittances');

        return [
            'runs' => DeliveryRun::query()
                ->when($hasRemittances, fn ($query) => $query->addSelect([
                    'cash_remitted' => DB::table('delivery_run_remittances')
                        ->whereColumn('run_id', 'delivery_runs.id')->selectRaw('COALESCE(SUM(amount), 0)'),
                ]))
                ->with([
                    'driver:id,name,phone,status',
                    'company:id,name',
                    'tasks' => fn ($query) => $query
                        ->select(['id', 'run_id', 'order_number', 'status', 'cod_amount', 'source_updated_at'])
                        ->orderBy('id'),
                ])
                ->where(function ($query): void {
                    $query->whereIn('status', ['preparing', 'dispatched'])
                        ->orWhere(fn ($completed) => $completed->where('status', 'completed')->whereDate('completed_at', today()));
                })
                ->when($companyId !== null, fn ($query) => $query->where('company_id', $companyId))
                ->latest('id')
                ->get(),
        ];
    }
}
