<?php

namespace Webkul\Barcode\Support;

use Filament\Facades\Filament;
use Filament\Models\Contracts\FilamentUser;
use Filament\Pages\Page;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Route;
use ReflectionMethod;
use Webkul\Barcode\Filament\Pages\LaunchBarcode;

class Navigation
{
    public static function backOfficeUrl(): ?string
    {
        $panel = Filament::getPanel('admin');
        $user = $panel->auth()->user();

        if (! ($user instanceof FilamentUser) || ! $user->canAccessPanel($panel)) {
            return null;
        }

        foreach ($panel->getPages() as $page) {
            if ($page === LaunchBarcode::class || (new ReflectionMethod($page, 'canAccess'))->getDeclaringClass()->getName() === Page::class) {
                continue;
            }

            $route = Route::getRoutes()->getByName($page::getRouteName($panel));

            if ($route?->parameterNames() === [] && $page::canAccess()) {
                return $page::getUrl(panel: $panel->getId());
            }
        }

        $gate = Gate::forUser($user);

        foreach ($panel->getResources() as $resource) {
            if (! $resource::hasPage('index') || $resource::getParentResourceRegistration()) {
                continue;
            }

            $hasOwnAuthorization = ! str_starts_with((new ReflectionMethod($resource, 'getAuthorizationResponse'))->getDeclaringClass()->getName(), 'Filament\\');

            if (($hasOwnAuthorization || $gate->allows('viewAny', $resource::getModel())) && $resource::canAccess()) {
                return $resource::getUrl('index', panel: $panel->getId());
            }
        }

        return null;
    }

    /**
     * @return array<int, array{
     *     id: string,
     *     label: string,
     *     icon: string,
     *     native_icon: string,
     *     href: string|null,
     *     active: bool,
     *     disabled: bool
     * }>
     */
    public static function items(): array
    {
        $currentRoute = (string) request()->route()?->getName();

        return [
            [
                'id'          => 'inventory-operations',
                'label'       => 'Inventory Operations',
                'icon'        => 'heroicon-m-arrows-right-left',
                'native_icon' => 'swap_horiz',
                'href'        => NativeApp::navigationUrl('barcode.dashboard'),
                'active'      => str_starts_with($currentRoute, 'barcode.dashboard')
                    || str_starts_with($currentRoute, 'barcode.transfers')
                    || str_starts_with($currentRoute, 'barcode.operation'),
                'disabled' => false,
            ],
            [
                'id'          => 'manufacturing-orders',
                'label'       => 'Manufacturing Orders',
                'icon'        => 'heroicon-m-wrench-screwdriver',
                'native_icon' => 'build',
                'href'        => Manufacturing::isAvailable() ? NativeApp::navigationUrl('barcode.manufacturing-orders') : null,
                'active'      => str_starts_with($currentRoute, 'barcode.manufacturing-order'),
                'disabled'    => ! Manufacturing::isAvailable(),
            ],
            [
                'id'          => 'inventory-adjustments',
                'label'       => 'Inventory Adjustments',
                'icon'        => 'heroicon-m-clipboard-document-list',
                'native_icon' => 'inventory_2',
                'href'        => NativeApp::navigationUrl('barcode.adjustments'),
                'active'      => str_starts_with($currentRoute, 'barcode.adjustments'),
                'disabled'    => false,
            ],
        ];
    }
}
