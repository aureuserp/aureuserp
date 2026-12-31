<?php

use Webkul\Product\Models\Packaging;
use Webkul\Product\Models\PriceRuleItem;
use Webkul\Product\Models\Product;

require_once __DIR__.'/../../../../support/tests/Helpers/CompanyScopeHelper.php';
require_once __DIR__.'/../../../../support/tests/Helpers/TestBootstrapHelper.php';

$plugin = 'products';

$shared = [
    Packaging::class,
    PriceRuleItem::class,
    Product::class,
];

beforeEach(function (): void {
    TestBootstrapHelper::ensurePluginInstalled('products');
});

it('finds the models of this plugin that opt into company scoping', function () use ($plugin): void {
    expect(CompanyScopeHelper::companyModels($plugin))->not->toBeEmpty();
});

it('stamps the active company on every model that is not declared shared', function () use ($plugin, $shared): void {
    expect(CompanyScopeHelper::unexpectedlyShared($plugin, $shared))->toBe([]);
});

it('keeps every model declared shared free of an automatic company', function () use ($shared): void {
    expect(CompanyScopeHelper::unexpectedlyScoped($shared))->toBe([]);
});

it('lets every model declared shared hold no company', function () use ($shared): void {
    expect(CompanyScopeHelper::withNonNullableCompanyColumn($shared))->toBe([]);
});
