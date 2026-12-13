<?php

namespace Webkul\Chatter;

use Filament\Panel;
use Filament\Support\Assets\Css;
use Filament\Support\Facades\FilamentAsset;
use Livewire\Livewire;
use Webkul\Chatter\Livewire\ChatterPanel;
use Webkul\PluginManager\Package;
use Webkul\PluginManager\PackageServiceProvider;

class ChatterServiceProvider extends PackageServiceProvider
{
    public static string $name = 'chatter';

    public static string $viewNamespace = 'chatter';

    public function configureCustomPackage(Package $package): void
    {
        $package->name(static::$name)
            ->isCore()
            ->hasViews()
            ->hasTranslations()
            ->hasMigrations([
                '2024_12_11_101222_create_chatter_followers_table',
                '2024_12_23_062355_create_chatter_messages_table',
                '2024_12_23_080148_create_chatter_attachments_table',
                '2025_03_12_072356_add_column_is_read_to_chatter_messages_table',
                '2026_12_13_074115_create_chatter_access_events_table',
            ])
            ->runsMigrations();
    }

    public function packageBooted(): void
    {
        $this->registerCustomCss();

        Livewire::component('chatter-panel', ChatterPanel::class);
    }

    public function packageRegistered(): void
    {
        Panel::configureUsing(function (Panel $panel): void {
            $panel->plugin(ChatterPlugin::make());
        });
    }

    public function registerCustomCss()
    {
        FilamentAsset::register([
            Css::make('chatter', __DIR__.'/../resources/dist/chatter.css'),
        ], 'chatter');
    }
}
