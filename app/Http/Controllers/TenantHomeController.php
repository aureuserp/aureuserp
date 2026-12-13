<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Schema;
use Webkul\Blog\Models\Post;
use Webkul\PluginManager\Models\Plugin;
use Webkul\QrOrdering\Models\Channel;
use Webkul\RestaurantTables\Models\RestaurantTable;
use Webkul\Support\Models\Company;
use Webkul\Website\Models\Page;

class TenantHomeController extends Controller
{
    public function __invoke(): View
    {
        $company = Schema::hasTable('companies')
            ? Company::query()
                ->withoutGlobalScopes()
                ->with(['country', 'currency', 'partner', 'state'])
                ->whereNull('parent_id')
                ->whereNull('deleted_at')
                ->where('is_active', true)
                ->orderBy('sort')
                ->orderBy('id')
                ->first()
            : null;

        $payload = null;

        if (
            $company
            && Schema::hasTable('restaurant_pos_profiles')
            && Schema::hasTable('restaurant_pos_catalog_publications')
        ) {
            $publication = DB::table('restaurant_pos_catalog_publications')
                ->join('restaurant_pos_profiles', 'restaurant_pos_profiles.id', '=', 'restaurant_pos_catalog_publications.profile_id')
                ->where('restaurant_pos_profiles.company_id', $company->getKey())
                ->where('restaurant_pos_profiles.is_active', true)
                ->where('restaurant_pos_catalog_publications.published_at', '<=', now())
                ->orderByDesc('restaurant_pos_catalog_publications.published_at')
                ->orderByDesc('restaurant_pos_catalog_publications.version')
                ->orderByDesc('restaurant_pos_catalog_publications.id')
                ->value('restaurant_pos_catalog_publications.payload');

            if ($publication !== null) {
                $payload = is_array($publication)
                    ? $publication
                    : json_decode((string) $publication, true, 512, JSON_THROW_ON_ERROR);
            }
        }

        $businessType = $company
            && Schema::hasColumn('companies', 'business_type')
            && in_array($company->business_type, ['restaurant', 'cafe', 'retail'], true)
            ? $company->business_type
            : null;

        $menus = collect(data_get($payload, 'menus', []))
            ->filter(fn (mixed $menu): bool => is_array($menu) && filled($menu['name'] ?? null))
            ->values();

        $products = collect(data_get($payload, 'products', []))
            ->filter(fn (mixed $product): bool => is_array($product) && filled($product['name'] ?? null))
            ->groupBy(fn (array $product): string => filled($product['category'] ?? null)
                ? (string) $product['category']
                : __('tenant-site.uncategorized'));

        $homepage = Schema::hasTable('website_pages')
            ? Page::query()
                ->where('slug', 'home')
                ->where('is_published', true)
                ->where(fn ($query) => $query->whereNull('published_at')->orWhere('published_at', '<=', now()))
                ->first()
            : null;

        $navigationPages = Schema::hasTable('website_pages')
            ? Page::query()
                ->where('is_published', true)
                ->where('is_header_visible', true)
                ->where(fn ($query) => $query->whereNull('published_at')->orWhere('published_at', '<=', now()))
                ->where('slug', '!=', 'home')
                ->orderBy('id')
                ->get(['title', 'slug'])
            : collect();

        $branches = Schema::hasTable('companies')
            ? Company::query()->withoutGlobalScopes()->with(['country', 'state'])->where('is_active', true)->orderBy('sort')->orderBy('id')->get()
            : collect();
        $plugins = Schema::hasTable('plugins') && Schema::hasTable('plugin_dependencies') ? Plugin::enabledNames() : [];
        $campaignMenu = null;
        if (request()->has('menu')) {
            abort_unless(in_array('restaurant-pos', $plugins, true) && is_string(request()->query('menu')) && ctype_digit(request()->query('menu')), 404);
            $campaignMenu = $menus->firstWhere('id', request()->integer('menu'));
            abort_unless($campaignMenu, 404);
            $products = collect($campaignMenu['categories'] ?? [])->flatMap(fn (array $category) => collect($category['items'] ?? [])->map(fn (array $item): array => [
                ...$item, 'category' => $category['name'] ?? __('tenant-site.uncategorized'),
            ]))->groupBy('category');
        }
        $articles = in_array('blogs', $plugins, true) && Schema::hasTable('blogs_posts')
            ? Post::query()->publishedFor(app()->getLocale())
                ->latest('published_at')->limit(3)->get(['slug', 'title'])
            : collect();

        $pickupChannels = Schema::hasTable('qr_ordering_channels') && in_array('qr-ordering', $plugins, true)
            ? Channel::query()->with('profile.company')->where('is_active', true)->where('mode', 'browse_and_order')
                ->where('requires_table_token', false)
                ->whereHas('profile', fn ($query) => $query->where('is_active', true)
                    ->where(fn ($types) => $types->whereJsonContains('enabled_order_types', 'takeaway')->orWhereJsonContains('enabled_order_types', 'delivery'))
                    ->whereHas('company', fn ($branch) => $branch->where('is_active', true))->whereHas('publications'))
                ->orderBy('id')->get()
            : collect();
        $reservationBranches = Route::has('tenant.reservations.store') && in_array('restaurant-tables', $plugins, true)
            && Schema::hasTable('restaurant_tables') && Schema::hasTable('restaurant_floors') && Schema::hasTable('restaurant_reservations')
            ? $branches->whereIn('id', RestaurantTable::query()->where('restaurant_tables.is_active', true)
                ->join('restaurant_floors', 'restaurant_floors.id', '=', 'restaurant_tables.floor_id')
                ->where('restaurant_floors.is_active', true)->distinct()->pluck('restaurant_floors.company_id'))
            : collect();

        return view('tenant.home', [
            'businessType'        => $businessType,
            'campaignMenu'        => $campaignMenu,
            'articles'            => $articles,
            'company'             => $company,
            'menus'               => $menus,
            'products'            => $products,
            'homepage'            => $homepage,
            'navigationPages'     => $navigationPages,
            'branches'            => $branches,
            'pickupChannels'      => $pickupChannels,
            'reservationBranches' => $reservationBranches,
        ]);
    }
}
