<?php

use App\Http\Middleware\ApplyBrandSettings;
use Livewire\Livewire;

require_once __DIR__.'/../../Helpers/TestBootstrapHelper.php';

beforeEach(function () {
    TestBootstrapHelper::ensureERPInstalled();
});

it('applies the brand colours on dashboard refresh requests too', function () {
    expect(Livewire::getPersistentMiddleware())->toContain(ApplyBrandSettings::class);
});
