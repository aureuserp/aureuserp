<?php

declare(strict_types=1);

use Tests\TenancyTestCase;
use Webkul\Delivery\Filament\Resources\DriverResource;
use Webkul\Delivery\Filament\Resources\ZoneResource;
use Webkul\QrOrdering\Filament\Resources\OrderIntentResource;
use Webkul\QrOrdering\Filament\Resources\QrChannelResource;
use Webkul\RestaurantKds\Filament\Resources\StationResource;
use Webkul\RestaurantPos\Filament\Resources\BranchSyncCenterResource;
use Webkul\RestaurantPos\Filament\Resources\EdgeDevices\EdgeDeviceResource;
use Webkul\RestaurantPos\Filament\Resources\InventoryWasteResource;
use Webkul\RestaurantPos\Filament\Resources\MenuResource;
use Webkul\RestaurantPos\Filament\Resources\ModifierGroupResource;
use Webkul\RestaurantPos\Filament\Resources\OrderTypeAssignmentResource;
use Webkul\RestaurantPos\Filament\Resources\OrderTypeResource;
use Webkul\RestaurantPos\Filament\Resources\Profiles\ProfileResource;
use Webkul\RestaurantPos\Filament\Resources\RecipeResource;
use Webkul\RestaurantPos\Filament\Resources\ScheduledOrderResource;
use Webkul\RestaurantPos\Filament\Resources\TerminalResource;
use Webkul\RestaurantPos\Filament\Widgets\EdgeConnectivityWidget;
use Webkul\RestaurantTables\Filament\Resources\FloorResource;
use Webkul\RestaurantTables\Filament\Resources\ReservationResource;
use Webkul\RestaurantTables\Filament\Resources\RestaurantTableResource;
use Webkul\RestaurantTables\Filament\Resources\TableSessionResource;
use Webkul\RestaurantTables\Filament\Resources\WaitlistEntryResource;
use Webkul\Shifts\Filament\Resources\ShiftResource;
use Webkul\Shifts\Filament\Resources\VaultResource;
use Webkul\Support\Enums\NavigationGroup;

uses(TenancyTestCase::class);

it('registers every installable plugin on the admin panel', function () {
    $pluginIds = array_keys(app('filament')->getPanel('admin')->getPlugins());

    expect($pluginIds)->toContain(
        'accounting',
        'accounts',
        'barcode',
        'blogs',
        'contacts',
        'delivery',
        'employees',
        'inventories',
        'invoices',
        'maintenance',
        'manufacturing',
        'payments',
        'products',
        'projects',
        'purchases',
        'qr-ordering',
        'recruitments',
        'restaurant-kds',
        'restaurant-pos',
        'restaurant-reports',
        'restaurant-tables',
        'sales',
        'shifts',
        'time-off',
        'timesheets',
        'website',
    );
});

it('registers restaurant and shift resources only on the admin panel', function () {
    $adminResources = app('filament')->getPanel('admin')->getResources();
    $customerResources = app('filament')->getPanel('customer')->getResources();
    $adminOnlyResources = [
        DriverResource::class,
        ZoneResource::class,
        OrderIntentResource::class,
        QrChannelResource::class,
        StationResource::class,
        BranchSyncCenterResource::class,
        EdgeDeviceResource::class,
        OrderTypeAssignmentResource::class,
        ScheduledOrderResource::class,
        OrderTypeResource::class,
        ProfileResource::class,
        MenuResource::class,
        ModifierGroupResource::class,
        RecipeResource::class,
        InventoryWasteResource::class,
        TerminalResource::class,
        FloorResource::class,
        ReservationResource::class,
        RestaurantTableResource::class,
        TableSessionResource::class,
        WaitlistEntryResource::class,
        ShiftResource::class,
        VaultResource::class,
    ];

    expect($adminResources)->toContain(...$adminOnlyResources);

    foreach ($adminOnlyResources as $resource) {
        expect($customerResources)->not->toContain($resource);
    }
});

it('localizes restaurant navigation and shift resource labels', function () {
    app()->setLocale('en');

    expect(NavigationGroup::RestaurantTables->getLabel())->toBe('Table Management')
        ->and(FloorResource::getNavigationLabel())->toBe('Floors')
        ->and(RestaurantTableResource::getNavigationLabel())->toBe('Tables')
        ->and(TableSessionResource::getNavigationLabel())->toBe('Table sessions')
        ->and(WaitlistEntryResource::getNavigationLabel())->toBe('Waitlist')
        ->and(MenuResource::getNavigationLabel())->toBe('Menus')
        ->and(ModifierGroupResource::getNavigationLabel())->toBe('Modifier groups')
        ->and(RecipeResource::getNavigationLabel())->toBe('Recipes')
        ->and(InventoryWasteResource::getNavigationLabel())->toBe('Inventory waste')
        ->and(EdgeDeviceResource::getNavigationLabel())->toBe('Edge Devices')
        ->and(ShiftResource::getNavigationLabel())->toBe('Shifts')
        ->and(VaultResource::getNavigationLabel())->toBe('Vaults');

    app()->setLocale('ar');

    expect(NavigationGroup::RestaurantTables->getLabel())->toBe('إدارة الطاولات')
        ->and(FloorResource::getNavigationLabel())->toBe('الصالات والأدوار')
        ->and(RestaurantTableResource::getNavigationLabel())->toBe('الطاولات')
        ->and(TableSessionResource::getNavigationLabel())->toBe('جلسات الطاولات')
        ->and(WaitlistEntryResource::getNavigationLabel())->toBe('قائمة الانتظار')
        ->and(MenuResource::getNavigationLabel())->toBe('قوائم الطعام')
        ->and(ModifierGroupResource::getNavigationLabel())->toBe('مجموعات الإضافات')
        ->and(RecipeResource::getNavigationLabel())->toBe('الوصفات')
        ->and(InventoryWasteResource::getNavigationLabel())->toBe('سجل هالك المخزون')
        ->and(ShiftResource::getNavigationLabel())->toBe('الورديات')
        ->and(VaultResource::getNavigationLabel())->toBe('الخزن');
});

it('registers the edge connectivity widget on the tenant admin dashboard', function () {
    expect(app('filament')->getPanel('admin')->getWidgets())
        ->toContain(EdgeConnectivityWidget::class);
});
