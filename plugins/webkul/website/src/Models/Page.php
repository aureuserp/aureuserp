<?php

namespace Webkul\Website\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Auth;
use Spatie\Translatable\HasTranslations;
use Webkul\Field\Traits\HasCustomFields;
use Webkul\Security\Models\User;
use Webkul\Website\Database\Factories\PageFactory;

class Page extends Model
{
    use HasCustomFields, HasFactory, HasTranslations, SoftDeletes;

    protected $table = 'website_pages';

    public array $translatable = [
        'title',
        'content',
        'meta_title',
        'meta_keywords',
        'meta_description',
    ];

    protected $fillable = [
        'title',
        'content',
        'hero_image',
        'story_image',
        'settings',
        'slug',
        'is_published',
        'published_at',
        'is_header_visible',
        'is_footer_visible',
        'meta_title',
        'meta_keywords',
        'meta_description',
        'creator_id',
    ];

    protected $casts = [
        'is_published'      => 'boolean',
        'is_header_visible' => 'boolean',
        'is_footer_visible' => 'boolean',
        'published_at'      => 'datetime',
        'settings'          => 'array',
    ];

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($page) {
            $page->creator_id ??= Auth::id();
        });
    }

    protected static function newFactory(): PageFactory
    {
        return PageFactory::new();
    }
}
