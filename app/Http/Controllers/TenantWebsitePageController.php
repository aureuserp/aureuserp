<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\View\View;
use Webkul\Website\Models\Page;

class TenantWebsitePageController extends Controller
{
    public function __invoke(Page $page): View
    {
        abort_unless($page->is_published && ($page->published_at === null || $page->published_at->isPast()), 404);

        return view('tenant.page', ['page' => $page]);
    }
}
