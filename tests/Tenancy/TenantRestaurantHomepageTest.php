<?php

declare(strict_types=1);

use Tests\TenancyTestCase;
use Webkul\Website\Models\Page;

uses(TenancyTestCase::class);

it('renders the restaurant tenant homepage with operational sections and published menu data', function () {
    $company = (object) [
        'name'     => 'قهوة الحارة', 'color' => '#b85f3b',
        'currency' => (object) ['symbol' => 'ج.م'],
        'phone'    => '01000000000', 'email' => 'hello@example.test',
    ];
    $products = collect(['القهوة' => collect([[
        'name' => 'لاتيه', 'description' => 'قهوة وحليب طازج', 'price' => 85,
    ]])]);

    $view = $this->view('tenant.home', [
        'company'         => $company, 'homepage' => null,
        'navigationPages' => collect(), 'branches' => collect(),
        'products'        => $products, 'menus' => collect(), 'businessType' => 'cafe',
    ]);

    $view->assertSee('قهوة الحارة');
    $view->assertSee('اختيارات معمولة لكل مزاج');
    $view->assertSee('لاتيه');
    $view->assertSee('85.00');
    $view->assertSee('حكايتنا');
    $view->assertSee('فروعنا ومواعيدنا');
    $view->assertSee('menu-toggle');
});

it('allows website homepage presentation fields to be mass assigned', function () {
    $page = new Page([
        'hero_image'  => 'website/homepage/hero.jpg',
        'story_image' => 'website/homepage/story.jpg',
        'settings'    => ['primary_cta_label' => 'اطلب الآن'],
    ]);

    expect($page->hero_image)->toBe('website/homepage/hero.jpg')
        ->and($page->story_image)->toBe('website/homepage/story.jpg')
        ->and($page->settings)->toBe(['primary_cta_label' => 'اطلب الآن']);
});
