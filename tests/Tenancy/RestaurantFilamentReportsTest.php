<?php

declare(strict_types=1);

use App\Models\Tenant;
use Stancl\Tenancy\Jobs\CreateDatabase;
use Tests\TenancyTestCase;
use Webkul\RestaurantReports\Filament\Pages\FoodCostWasteReport;
use Webkul\RestaurantReports\Filament\Pages\RestaurantDashboard;
use Webkul\RestaurantReports\Filament\Pages\ShiftAuditReport;
use Webkul\RestaurantReports\Filament\Widgets\DailyRevenueChartWidget;
use Webkul\RestaurantReports\Filament\Widgets\FoodCostWasteSummaryWidget;
use Webkul\RestaurantReports\Filament\Widgets\OrderTypesChartWidget;
use Webkul\RestaurantReports\Filament\Widgets\RestaurantStatsOverviewWidget;
use Webkul\RestaurantReports\Filament\Widgets\ShiftVariancesTableWidget;
use Webkul\RestaurantReports\Filament\Widgets\TopSellingDishesWidget;
use Webkul\Support\Enums\NavigationGroup;

uses(TenancyTestCase::class);

it('registers and resolves tenant restaurant dashboard pages and widgets cleanly', function () {
    $tenant = Tenant::query()->create(['id' => 'restaurant-filament-reports']);
    app()->call([new CreateDatabase($tenant), 'handle']);

    $tenant->run(function (): void {
        expect(RestaurantDashboard::getNavigationLabel())->toContain('Restaurant Dashboard')
            ->and(RestaurantDashboard::getNavigationGroup())->toBe(NavigationGroup::Dashboard)
            ->and(ShiftAuditReport::getNavigationLabel())->toContain('Shift Audit')
            ->and(ShiftAuditReport::getNavigationGroup())->toBe(NavigationGroup::Shifts)
            ->and(FoodCostWasteReport::getNavigationLabel())->toContain('Food Waste')
            ->and(FoodCostWasteReport::getNavigationGroup())->toBe(NavigationGroup::Inventory)
            ->and(TopSellingDishesWidget::canView())->toBeFalse()
            ->and(ShiftVariancesTableWidget::canView())->toBeFalse();

        // Test Dashboard Widgets instantiation & header widgets array
        $dashboard = new RestaurantDashboard;
        $reflection = new ReflectionClass($dashboard);
        $getHeaderWidgets = $reflection->getMethod('getHeaderWidgets');
        $widgets = $getHeaderWidgets->invoke($dashboard);

        expect($widgets)->toContain(
            RestaurantStatsOverviewWidget::class,
            OrderTypesChartWidget::class,
            DailyRevenueChartWidget::class
        );

        // Test Stats widget data calculation
        $statsWidget = new RestaurantStatsOverviewWidget;
        $statsReflection = new ReflectionClass($statsWidget);
        $getStatsMethod = $statsReflection->getMethod('getStats');
        $stats = $getStatsMethod->invoke($statsWidget);

        expect($stats)->toBeArray()
            ->and(count($stats))->toBeGreaterThanOrEqual(6);

        // Test OrderTypesChartWidget
        $orderTypesWidget = new OrderTypesChartWidget;
        $otReflection = new ReflectionClass($orderTypesWidget);
        $otGetData = $otReflection->getMethod('getData');
        $otData = $otGetData->invoke($orderTypesWidget);

        expect($otData)->toHaveKeys(['datasets', 'labels'])
            ->and($orderTypesWidget->getHeading())->toContain('Order Types');

        // Test DailyRevenueChartWidget
        $revenueWidget = new DailyRevenueChartWidget;
        $revReflection = new ReflectionClass($revenueWidget);
        $revGetData = $revReflection->getMethod('getData');
        $revData = $revGetData->invoke($revenueWidget);

        expect($revData)->toHaveKeys(['datasets', 'labels']);

        // Test FoodCostWasteSummaryWidget
        $wasteWidget = new FoodCostWasteSummaryWidget;
        $wasteReflection = new ReflectionClass($wasteWidget);
        $wasteGetData = $wasteReflection->getMethod('getData');
        $wasteData = $wasteGetData->invoke($wasteWidget);

        expect($wasteData)->toHaveKeys(['datasets', 'labels']);
    });
});
