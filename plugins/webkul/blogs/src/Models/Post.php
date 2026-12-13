<?php

namespace Webkul\Blog\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use Spatie\Translatable\HasTranslations;
use Webkul\Blog\Database\Factories\PostFactory;
use Webkul\Field\Traits\HasCustomFields;
use Webkul\PluginManager\Models\Plugin;
use Webkul\RestaurantPos\Models\CatalogPublication;
use Webkul\Security\Models\User;
use Webkul\Support\Models\Company;
use Webkul\Support\Services\ImageService;

class Post extends Model
{
    use HasCustomFields, HasFactory, HasTranslations, SoftDeletes;

    protected $table = 'blogs_posts';

    public array $translatable = [
        'title',
        'sub_title',
        'content',
        'meta_title',
        'meta_keywords',
        'meta_description',
    ];

    protected $fillable = [
        'title',
        'sub_title',
        'content',
        'slug',
        'image',
        'author_name',
        'campaign_menu_id',
        'is_published',
        'published_at',
        'visits',
        'meta_title',
        'meta_keywords',
        'meta_description',
        'category_id',
        'author_id',
        'creator_id',
        'last_editor_id',
    ];

    protected $casts = [
        'is_published' => 'boolean',
        'published_at' => 'datetime',
    ];

    public function scopePublishedFor(Builder $query, string $locale): Builder
    {
        if (! tenant() || ! preg_match('/^[a-zA-Z_-]+$/D', $locale) || ! in_array('blogs', Plugin::enabledNames(), true)) {
            return $query->whereRaw('1 = 0');
        }

        return $query->where('is_published', true)
            ->where(fn ($query) => $query->whereNull('published_at')->orWhere('published_at', '<=', now()))
            ->whereHas('category')
            ->where("title->{$locale}", '!=', '')
            ->where("content->{$locale}", '!=', '');
    }

    public static function campaignMenus(): array
    {
        $key = 'blog-menus:'.tenant('id');
        if (request()->attributes->has($key)) {
            return request()->attributes->get($key);
        }

        $options = [];
        if (in_array('restaurant-pos', Plugin::enabledNames(), true)) {
            $companyId = Company::withoutGlobalScopes()->whereNull('parent_id')->whereNull('deleted_at')
                ->where('is_active', true)->orderBy('sort')->orderBy('id')->value('id');
            if ($companyId) {
                $publication = CatalogPublication::query()->whereHas('profile', fn ($query) => $query
                    ->where('company_id', $companyId)->where('is_active', true))
                    ->where('published_at', '<=', now())->latest('published_at')->orderByDesc('version')->latest('id')->first();
                foreach ($publication?->payload['menus'] ?? [] as $menu) {
                    if (isset($menu['id'], $menu['name']) && collect($menu['categories'] ?? [])->contains(fn ($category) => filled($category['items'] ?? []))) {
                        $options[$menu['id']] = $menu['name'];
                    }
                }
            }
        }
        request()->attributes->set($key, $options);

        return $options;
    }

    public function campaignUrl(): ?string
    {
        if (! $this->campaign_menu_id || ! isset(static::campaignMenus()[$this->campaign_menu_id])) {
            return null;
        }

        return route('tenant.home', ['menu' => $this->campaign_menu_id, 'utm_source' => 'blog', 'utm_campaign' => $this->slug], false).'#menu';
    }

    public function publicationStatus(): string
    {
        if (! $this->is_published) {
            return 'draft';
        }
        if (! $this->category || ! $this->getTranslation('title', app()->getLocale(), false)
            || ! $this->getTranslation('content', app()->getLocale(), false)) {
            return 'missing';
        }
        if ($this->campaign_menu_id && ! $this->campaignUrl()) {
            return 'broken';
        }
        if ($this->image && ! Storage::disk('public')->exists($this->image)) {
            return 'image';
        }

        return $this->published_at?->isFuture() ? 'scheduled' : 'live';
    }

    public function renderedContent(string $locale): string
    {
        $body = $this->getTranslation('content', $locale, false);
        $key = implode(':', ['blog-html', tenant('id'), request()->getHost(), $locale, $this->id, hash('sha256', $body)]);

        return Cache::remember($key, now()->addHour(), fn (): string => (string) str($body)->sanitizeHtml());
    }

    public function getImageUrlAttribute()
    {
        if (! $this->image) {
            return null;
        }

        if (tenant() && $this->is_published && ! $this->published_at?->isFuture() && in_array(app()->getLocale(), ['ar', 'en'], true)) {
            return route('tenant.blog.cover', [app()->getLocale(), $this->slug, 'banner']);
        }

        return app(ImageService::class)->url($this->image, ['w' => 1200]);
    }

    public function getImageThumbUrlAttribute(): ?string
    {
        if (! $this->image) {
            return null;
        }

        if (tenant() && $this->is_published && ! $this->published_at?->isFuture() && in_array(app()->getLocale(), ['ar', 'en'], true)) {
            return route('tenant.blog.cover', [app()->getLocale(), $this->slug, 'thumb']);
        }

        return app(ImageService::class)->url($this->image, ['w' => 600, 'h' => 300, 'fit' => 'crop']);
    }

    public function getImageBannerUrlAttribute(): ?string
    {
        if (! $this->image) {
            return null;
        }

        if (tenant() && $this->is_published && ! $this->published_at?->isFuture() && in_array(app()->getLocale(), ['ar', 'en'], true)) {
            return route('tenant.blog.cover', [app()->getLocale(), $this->slug, 'banner']);
        }

        return app(ImageService::class)->url($this->image, ['w' => 1200, 'h' => 400, 'fit' => 'crop']);
    }

    public function getReadingTimeAttribute()
    {
        $wordCount = count(preg_split('/\s+/u', trim(strip_tags($this->content)), flags: PREG_SPLIT_NO_EMPTY));

        $minutes = ceil($wordCount / 200);

        return __('blogs::publication.read', ['minutes' => $minutes]);
    }

    public function tags(): BelongsToMany
    {
        return $this->belongsToMany(Tag::class, 'blogs_post_tags', 'post_id', 'tag_id');
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function lastEditor(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    protected static function boot()
    {
        parent::boot();

        static::saving(function (self $post): void {
            if ($post->is_published && ! $post->published_at) {
                $post->published_at = now();
            }
            if ($post->campaign_menu_id && ($post->isDirty('campaign_menu_id') || ($post->is_published && $post->isDirty('is_published')))
                && ! isset(static::campaignMenus()[$post->campaign_menu_id])) {
                throw ValidationException::withMessages(['campaign_menu_id' => __('blogs::publication.broken')]);
            }
        });

        static::creating(function ($post) {
            $authId = Auth::id();

            $post->author_id ??= $authId;

            $post->creator_id ??= $authId;
        });
    }

    protected static function newFactory(): PostFactory
    {
        return PostFactory::new();
    }
}
