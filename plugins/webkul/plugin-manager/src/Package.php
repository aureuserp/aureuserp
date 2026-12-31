<?php

namespace Webkul\PluginManager;

use Closure;
use Exception;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Process;
use Illuminate\Support\Facades\Schema;
use Spatie\LaravelPackageTools\Package as BasePackage;
use Symfony\Component\Process\ExecutableFinder;
use Symfony\Component\Process\PhpExecutableFinder;
use Throwable;
use Webkul\PluginManager\Console\Commands\InstallCommand;
use Webkul\PluginManager\Console\Commands\UninstallCommand;
use Webkul\PluginManager\Models\Plugin;

class Package extends BasePackage
{
    public static $plugins = [];

    protected static bool $isLoaded = false;

    protected static ?Closure $installedResolver = null;

    public ?Plugin $plugin = null;

    public bool $isCore = false;

    public bool $runsSettings = false;

    public array $settingFileNames = [];

    public array $dependencies = [];

    public bool $runsSeeders = false;

    public array $seederClasses = [];

    public ?string $icon = null;

    public function hasInstallCommand($callable): static
    {
        $installCommand = new InstallCommand($this);

        $callable($installCommand);

        $this->consoleCommands[] = $installCommand;

        return $this;
    }

    public function hasUninstallCommand($callable): static
    {
        $uninstallCommand = new UninstallCommand($this);

        $callable($uninstallCommand);

        $this->consoleCommands[] = $uninstallCommand;

        return $this;
    }

    public function isCore(bool $isCore = true): static
    {
        $this->isCore = $isCore;

        return $this;
    }

    public function runsSettings(bool $runsSettings = true): static
    {
        $this->runsSettings = $runsSettings;

        return $this;
    }

    public function hasSetting(string $settingFileName): static
    {
        $this->settingFileNames[] = $settingFileName;

        return $this;
    }

    public function hasSettings(...$settingFileNames): static
    {
        $this->settingFileNames = array_merge(
            $this->settingFileNames,
            collect($settingFileNames)->flatten()->toArray()
        );

        return $this;
    }

    public function runsSeeders(bool $runsSeeders = true): static
    {
        $this->runsSeeders = $runsSeeders;

        return $this;
    }

    public function hasSeeder(string $seederClass): static
    {
        $this->seederClasses[] = $seederClass;

        return $this;
    }

    public function hasSeeders(...$seederClasses): static
    {
        $this->seederClasses = array_merge(
            $this->seederClasses,
            collect($seederClasses)->flatten()->toArray()
        );

        return $this;
    }

    public function hasDependency(string $dependency): static
    {
        $this->dependencies[] = $dependency;

        return $this;
    }

    public function hasDependencies(...$dependencies): static
    {
        $this->dependencies = array_merge(
            $this->dependencies,
            collect($dependencies)->flatten()->toArray()
        );

        return $this;
    }

    public function icon(string $icon): static
    {
        $this->icon = $icon;

        return $this;
    }

    public function delete(): void
    {
        Plugin::where('name', $this->name)->delete();

        unset(static::$plugins[$this->name]);

        $this->plugin = null;
    }

    public function updateOrCreate(): Plugin
    {
        $composerPath = $this->basePath('../composer.json');
        $composerData = json_decode(file_get_contents($composerPath), true);

        $this->plugin = Plugin::updateOrCreate([
            'name' => $this->name,
        ], [
            'author'         => $composerData['authors'][0]['name'] ?? null,
            'summary'        => $composerData['description'] ?? null,
            'description'    => $composerData['description'] ?? null,
            'latest_version' => $composerData['version'] ?? '1.0.0',
            'license'        => $composerData['license'] ?? null,
            'sort'           => $this->sort ?? null,
            'is_active'      => true,
            'is_installed'   => true,
        ]);

        static::$plugins[$this->name] = $this->plugin;

        return $this->plugin;
    }

    public function getPlugin(): ?Plugin
    {
        if ($this->plugin) {
            return $this->plugin;
        }

        return $this->plugin = static::getPackagePlugin($this->name);
    }

    public function isInstalled(): bool
    {
        return static::isPluginInstalled($this->name);
    }

    public static function getPackagePlugin(string $name): ?Plugin
    {
        if (count(static::$plugins) == 0) {
            if (Schema::hasTable('plugins') === false) {
                return null;
            }

            static::$plugins = Plugin::all()->keyBy('name');
        }

        if (isset(static::$plugins[$name])) {
            return static::$plugins[$name];
        }

        return static::$plugins[$name] ??= Plugin::where('name', $name)->first();
    }

    public static function refreshPluginCaches(): void
    {
        try {
            Artisan::call('optimize:clear');

            if (app()->isProduction()) {
                if (app()->runningInConsole()) {
                    static::optimizeInFreshProcess();

                    return;
                }

                app()->terminating(static function (): void {
                    try {
                        static::optimizeInFreshProcess();
                    } catch (Throwable $e) {
                        report($e);
                    }
                });
            }
        } catch (Throwable $e) {
            report($e);
        }
    }

    protected static function optimizeInFreshProcess(): void
    {
        Process::path(base_path())
            ->timeout(300)
            ->run([static::phpBinaryPath(), 'artisan', 'optimize'])
            ->throw();
    }

    public static function phpBinaryPath(): string
    {
        return (new PhpExecutableFinder)->find(false) ?: 'php';
    }

    public static function buildTimeoutCommand(int $seconds, string $command): string
    {
        if (PHP_OS_FAMILY === 'Windows') {
            return $command;
        }

        if (PHP_OS_FAMILY === 'Darwin') {
            return (new ExecutableFinder)->find('gtimeout')
                ? "gtimeout {$seconds} {$command}"
                : $command;
        }

        return "timeout {$seconds} {$command}";
    }

    public static function openInBrowser(string $url): void
    {
        $opener = match (PHP_OS_FAMILY) {
            'Darwin'  => 'open',
            'Windows' => 'start',
            'Linux'   => 'xdg-open',
            default   => null,
        };

        if ($opener === null) {
            return;
        }

        exec("{$opener} {$url}");
    }

    public static function syncPostgresSequences(): void
    {
        db_dialect()->syncSequences();
    }

    public static function resolveInstalledUsing(?Closure $resolver): void
    {
        static::$installedResolver = $resolver;
    }

    public static function onFlush(Closure $callback): void
    {
        static::flushCallbacks()->add($callback);
    }

    public static function flush(): void
    {
        static::$plugins = [];

        static::$isLoaded = false;

        static::flushCallbacks()->run();
    }

    protected static function flushCallbacks(): FlushCallbacks
    {
        app()->singletonIf(FlushCallbacks::class);

        return app(FlushCallbacks::class);
    }

    public static function isPluginInstalled(string $name): bool
    {
        if (static::$installedResolver) {
            return (bool) (static::$installedResolver)($name);
        }

        try {
            if (! static::$isLoaded) {
                DB::connection()->getPdo();

                if (Schema::hasTable('plugins') === false) {
                    static::$isLoaded = true;

                    return false;
                }

                static::$plugins = Plugin::all()->keyBy('name');
                static::$isLoaded = true;
            }

            if (isset(static::$plugins[$name]) && static::$plugins[$name]->is_installed) {
                return true;
            }

            return false;
        } catch (Exception) {
            return false;
        }
    }
}
