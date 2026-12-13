<?php

declare(strict_types=1);

namespace Webkul\Delivery\Filament\Pages;

use Filament\Pages\Page;
use Webkul\Delivery\Services\DeliveryReport as DeliveryReportService;
use Webkul\Support\Enums\NavigationGroup;

class DeliveryReport extends Page
{
    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-chart-bar';

    protected static ?int $navigationSort = 10;

    protected string $view = 'delivery::filament.pages.delivery-report';

    public static function getNavigationLabel(): string
    {
        return __('delivery::filament.report.navigation');
    }

    public static function getNavigationGroup(): string|\UnitEnum
    {
        return NavigationGroup::Delivery;
    }

    public function getTitle(): string
    {
        return __('delivery::filament.report.title');
    }

    protected function getViewData(): array
    {
        $companyId = auth()->user()?->default_company_id;

        return [
            'report' => app(DeliveryReportService::class)->summarize(
                now()->startOfMonth(),
                now()->endOfDay(),
                $companyId === null ? null : (int) $companyId,
            ),
        ];
    }
}
