<?php

require_once __DIR__.'/../../../../support/tests/Helpers/CompanyScopeHelper.php';
require_once __DIR__.'/../../../../support/tests/Helpers/TestBootstrapHelper.php';

$plugin = 'manufacturing';

$shared = [];

beforeEach(function (): void {
    TestBootstrapHelper::ensurePluginInstalled('manufacturing');
});

it('finds the models of this plugin that opt into company scoping', function () use ($plugin): void {
    expect(CompanyScopeHelper::companyModels($plugin))->not->toBeEmpty();
});

it('stamps the active company on every model that is not declared shared', function () use ($plugin, $shared): void {
    expect(CompanyScopeHelper::unexpectedlyShared($plugin, $shared))->toBe([]);
});
