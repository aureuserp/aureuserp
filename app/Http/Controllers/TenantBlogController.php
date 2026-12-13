<?php

namespace App\Http\Controllers;

use Illuminate\Http\Response;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Webkul\Blog\Models\Post;
use Webkul\Support\Services\ImageService;

class TenantBlogController extends Controller
{
    public function cover(string $locale, string $slug, string $size, ImageService $images): StreamedResponse
    {
        $post = Post::query()->publishedFor($locale)->where('slug', $slug)->firstOrFail();
        abort_unless($post->image && Storage::disk('public')->exists($post->image), 404);

        $response = $images->response($post->image, [
            'w'   => $size === 'thumb' ? 600 : 1200,
            'h'   => $size === 'thumb' ? 300 : 400,
            'fit' => 'crop',
        ]);
        $response->headers->set('Cache-Control', 'private, no-store');

        return $response;
    }

    public function __invoke(string $locale, string $slug): Response
    {
        app()->setLocale($locale);
        $post = Post::query()->publishedFor($locale)->where('slug', $slug)->firstOrFail();

        return response()->view('tenant.blog', compact('post', 'locale'))
            ->header('Cache-Control', 'private, no-store');
    }
}
