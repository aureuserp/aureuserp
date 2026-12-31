<?php

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;
use Webkul\Crm\Filament\Clusters\Leads\Resources\LeadResource;
use Webkul\Inventory\Filament\Pages\Overview;
use Webkul\PluginManager\Models\Plugin;
use Webkul\PluginManager\Package;
use Webkul\Security\Filament\Resources\UserResource;
use Webkul\Security\Models\User;

require_once __DIR__.'/../../../support/tests/Helpers/TestBootstrapHelper.php';
require_once __DIR__.'/../../../support/tests/Helpers/FilamentHelper.php';

beforeEach(function (): void {
    foreach (['products', 'inventories', 'barcode', 'crm'] as $plugin) {
        TestBootstrapHelper::ensurePluginInstalled($plugin);
    }

    foreach (['products', 'inventories', 'barcode', 'crm'] as $plugin) {
        DB::table('plugins')->updateOrInsert(
            ['name' => $plugin],
            ['is_installed' => true, 'is_active' => true, 'updated_at' => now()],
        );
    }

    Package::$plugins = Plugin::all()->keyBy('name');

    if (! Route::has('barcode.dashboard')) {
        require base_path('plugins/webkul/barcode/routes/web.php');

        Route::getRoutes()->refreshNameLookups();
        Route::getRoutes()->refreshActionLookups();
    }

});

it('redirects guests to the barcode login', function (): void {
    $this->get(route('barcode.dashboard'))->assertRedirect(route('barcode.login'));
    $this->get(route('barcode.adjustments'))->assertRedirect(route('barcode.login'));
});

it('forbids the barcode app without the page permission', function (): void {
    FilamentHelper::actingAs([])->forceFill(['is_active' => true])->saveQuietly();

    $this->get(route('barcode.dashboard'))->assertForbidden();
    $this->get(route('barcode.adjustments'))->assertForbidden();
});

it('allows the barcode app with the page permission', function (): void {
    FilamentHelper::actingAs(['page_barcode_launch_barcode', 'view_any_inventory_quantity'])->forceFill(['is_active' => true])->saveQuietly();

    $this->get(route('barcode.dashboard'))
        ->assertOk()
        ->assertDontSeeText(__('barcode::app.navigation.back-office'))
        ->assertSeeText(__('barcode::app.navigation.logout'));
    $this->get(route('barcode.adjustments'))->assertOk();
});

it('shows back office and log out to an administrator', function (): void {
    $this->actingAs(User::query()->where('email', 'admin@example.com')->firstOrFail(), 'web');

    $this->get(route('barcode.dashboard'))
        ->assertOk()
        ->assertSeeText(__('barcode::app.navigation.back-office'))
        ->assertSeeText(__('barcode::app.navigation.logout'));
});

it('links to an authorized admin resource or page', function (string $permission, string $destination): void {
    FilamentHelper::actingAs(['page_barcode_launch_barcode', $permission])
        ->forceFill(['is_active' => true])->saveQuietly();

    $url = $destination::getUrl(panel: 'admin');

    $this->get(route('barcode.dashboard'))
        ->assertOk()
        ->assertSeeText(__('barcode::app.navigation.back-office'))
        ->assertSee('href="'.$url.'"', false);

    $this->get($url)->assertOk();
})->with([
    'resource policy'   => ['view_any_security_user', UserResource::class],
    'custom page'       => ['page_inventory_overview', Overview::class],
    'own authorization' => ['view_any_crm_lead', LeadResource::class],
]);

it('logs out after the barcode permission is revoked', function (): void {
    $user = FilamentHelper::actingAs(['page_barcode_launch_barcode']);
    $user->forceFill(['is_active' => true])->saveQuietly();

    $this->get(route('barcode.dashboard'))->assertOk();

    $user->syncPermissions([]);

    $this->get(route('barcode.dashboard'))->assertForbidden();
    $this->post(route('barcode.logout'))->assertRedirect(route('barcode.login'));
    $this->assertGuest('web');
    $this->get(route('barcode.dashboard'))->assertRedirect(route('barcode.login'));
});

it('keeps the barcode sidebar scrollable', function (): void {
    $this->actingAs(User::query()->where('email', 'admin@example.com')->firstOrFail(), 'web');

    $this->get(route('barcode.dashboard'))->assertOk()->assertSee('overflow-y-auto', false);
});
