<?php

namespace Webkul\PluginManager;

use Closure;

class FlushCallbacks
{
    protected array $callbacks = [];

    public function add(Closure $callback): void
    {
        $this->callbacks[] = $callback;
    }

    public function run(): void
    {
        foreach ($this->callbacks as $callback) {
            $callback();
        }
    }
}
