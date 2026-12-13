<?php

declare(strict_types=1);

use Tests\TenancyTestCase;

uses(TenancyTestCase::class);

it('renders the primary domain landing page with system features and screenshots', function () {
    $response = $this->get('/');

    $response->assertOk();
    $response->assertSee('eCashier');
    $response->assertSee('hero-dashboard.jpg');
    $response->assertSee('pos-terminal.jpg');
    $response->assertSee('kds-screen.jpg');
    $response->assertSee('delivery-dispatch.jpg');
    $response->assertSee('recipe-inventory.jpg');
    $response->assertSee('Offline-First');
    $response->assertSee('كل ما يحتاجه المطعم');
    $response->assertSee('تقارير شاملة');
});

it('shows a promotional availability page for an unregistered tenant subdomain', function () {
    config(['app.url' => 'http://cashier.test']);

    $response = $this->get('http://my-restaurant.cashier.test/');

    $response->assertOk();
    $response->assertSee('الاسم متاح الآن');
    $response->assertSee('my-restaurant.cashier.test');
    $response->assertSee('ممكن يبقى موقعك');
    $response->assertSee('http://cashier.test', false);
});
