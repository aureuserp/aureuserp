<?php

namespace Webkul\Blog\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Spatie\Translatable\HasTranslations;
use Webkul\Blog\Database\Factories\PostFactory;
use Webkul\Field\Traits\HasCustomFields;
use Webkul\Security\Models\User;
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

    public function getImageUrlAttribute()
    {
        if (! $this->image) {
            return null;
        }

        return Storage::url($this->image);
    }

    public function getImageThumbUrlAttribute(): ?string
    {
        if (! $this->image) {
            return null;
        }

        return app(ImageService::class)->url($this->image, ['w' => 600, 'h' => 300, 'fit' => 'crop']);
    }

    public function getImageBannerUrlAttribute(): ?string
    {
        if (! $this->image) {
            return null;
        }

        return app(ImageService::class)->url($this->image, ['w' => 1200, 'h' => 400, 'fit' => 'crop']);
    }

    public function getReadingTimeAttribute()
    {
        $wordCount = str_word_count(strip_tags($this->content));

        $minutes = ceil($wordCount / 200);

        return $minutes.' min read';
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

        static::creating(function ($post): void {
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
