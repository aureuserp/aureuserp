<?php

namespace App\Providers;

use App\Actions\Edge\NotifyEdgeDevices;
use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\ServiceProvider;
use Livewire\Component;
use Livewire\Livewire;
use Spatie\Permission\Models\Role;
use Webkul\RestaurantKds\Models\RoutingRule;
use Webkul\RestaurantKds\Models\Station;
use Webkul\RestaurantPos\Models\OrderType;
use Webkul\RestaurantPos\Models\Terminal;
use Webkul\RestaurantTables\Models\Floor;
use Webkul\RestaurantTables\Models\RestaurantTable;
use Webkul\RestaurantTables\Models\WaitlistEntry;
use Webkul\Security\Models\User;

use function Livewire\on;
use function Livewire\store;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(Authenticatable::class, User::class);
    }

    public function boot(): void
    {
        if (app()->environment('production')) {
            URL::forceScheme('https');
        }

        on('dehydrate', function (Component $component): void {
            if (! Livewire::isLivewireRequest()) {
                return;
            }

            if (! store($component)->has('redirect')) {
                return;
            }

            $notifications = session()->pull('filament.notifications');

            if (empty($notifications)) {
                return;
            }

            session()->put('filament.claimed_notifications', $notifications);
        });

        $this->registerEdgeConfigurationListeners();
    }

    private function registerEdgeConfigurationListeners(): void
    {
        $notify = function (?int $companyId): void {
            app(NotifyEdgeDevices::class)->execute($companyId);
        };

        foreach (['saved', 'deleted'] as $event) {
            User::{$event}(function () use ($notify): void {
                $notify(null);
            });
            Role::{$event}(function () use ($notify): void {
                $notify(null);
            });
            OrderType::{$event}(function (OrderType $record) use ($notify): void {
                $notify($record->company_id === null ? null : (int) $record->company_id);
            });
            Terminal::{$event}(function (Terminal $record) use ($notify): void {
                $notify((int) $record->company_id);
            });
            Floor::{$event}(function (Floor $record) use ($notify): void {
                $notify((int) $record->company_id);
            });
            RestaurantTable::{$event}(function (RestaurantTable $record) use ($notify): void {
                $notify($record->floor?->company_id === null ? null : (int) $record->floor->company_id);
            });
            WaitlistEntry::{$event}(function (WaitlistEntry $record) use ($notify): void {
                $notify((int) $record->company_id);
            });
            Station::{$event}(function (Station $record) use ($notify): void {
                $notify($record->profile?->company_id === null ? null : (int) $record->profile->company_id);
            });
            RoutingRule::{$event}(function (RoutingRule $record) use ($notify): void {
                $notify($record->station?->profile?->company_id === null ? null : (int) $record->station->profile->company_id);
            });
        }
    }
}
