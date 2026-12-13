<?php

namespace Webkul\Support;

use Spatie\LaravelSettings\Exceptions\MissingSettings;
use Spatie\LaravelSettings\Settings;
use Throwable;

class SettingsRegistry
{
    protected array $resolved = [];

    public function get(string $settings): object
    {
        $settings = ltrim($settings, '\\');

        if (isset($this->resolved[$settings])) {
            return $this->resolved[$settings];
        }

        if (function_exists('tenancy') && ! tenancy()->initialized) {
            return $this->createFallbackSettingsObject($settings);
        }

        try {
            $instance = app($settings);

            if (method_exists($instance, 'toCollection')) {
                $instance->toCollection();
            }

            return $this->resolved[$settings] = $instance;
        } catch (MissingSettings|Throwable) {
            return $this->createFallbackSettingsObject($settings);
        }
    }

    public function reset(): void
    {
        $this->resolved = [];
    }

    protected function createFallbackSettingsObject(string $settingsClass): object
    {
        try {
            if (class_exists($settingsClass)) {
                $ref = new \ReflectionClass($settingsClass);
                $instance = $ref->newInstanceWithoutConstructor();

                $baseRef = new \ReflectionClass(Settings::class);
                if ($baseRef->hasProperty('loaded')) {
                    $loadedProp = $baseRef->getProperty('loaded');
                    $loadedProp->setValue($instance, true);
                }

                foreach ($ref->getProperties(\ReflectionProperty::IS_PUBLIC) as $property) {
                    $name = $property->getName();
                    $type = $property->getType();

                    if (str_starts_with($name, 'enable_') || str_starts_with($name, 'group_')) {
                        $property->setValue($instance, true);
                    } elseif ($type && $type->allowsNull()) {
                        $property->setValue($instance, null);
                    } elseif ($type && $type instanceof \ReflectionNamedType) {
                        $typeName = $type->getName();
                        $val = match ($typeName) {
                            'bool'    => false,
                            'int'     => 0,
                            'float'   => 0.0,
                            'string'  => '',
                            'array'   => [],
                            default   => null,
                        };
                        $property->setValue($instance, $val);
                    } else {
                        $property->setValue($instance, null);
                    }
                }

                return $instance;
            }
        } catch (Throwable) {
            // fallback to anonymous object below
        }

        return new class($settingsClass)
        {
            public function __construct(protected string $settingsClass) {}

            public function __get(string $name): mixed
            {
                if (str_starts_with($name, 'enable_') || str_starts_with($name, 'group_')) {
                    return true;
                }

                return null;
            }

            public function __isset(string $name): bool
            {
                return true;
            }
        };
    }
}
