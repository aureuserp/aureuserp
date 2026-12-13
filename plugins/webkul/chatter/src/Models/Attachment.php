<?php

namespace Webkul\Chatter\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Webkul\Security\Models\User;
use Webkul\Support\Models\Company;
use Webkul\Support\Traits\BelongsToCompany;

class Attachment extends Model
{
    use BelongsToCompany;

    protected $table = 'chatter_attachments';

    protected $fillable = [
        'company_id',
        'creator_id',
        'message_id',
        'file_size',
        'name',
        'messageable',
        'file_path',
        'original_file_name',
        'mime_type',
    ];

    protected $hidden = ['file_path'];

    protected $appends = ['url'];

    public function messageable()
    {
        return $this->morphTo();
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'creator_id');
    }

    public function company()
    {
        return $this->belongsTo(Company::class, 'company_id');
    }

    public function getUrlAttribute(): string
    {
        return route('chatter.attachments.download', ['attachment' => $this->getKey()], absolute: false);
    }

    public function storageDisk(): string
    {
        return str_starts_with((string) $this->file_path, 'chatter-private/') ? 'local' : 'public';
    }

    public function message()
    {
        return $this->belongsTo(Message::class, 'message_id');
    }

    public static function audit(Model $record, string $event, ?self $file = null, ?int $messageId = null): void
    {
        $record->getConnection()->table('chatter_access_events')->insert([
            'document_type' => $record->getChatterMorphClass(),
            'document_id'   => $record->getKey(),
            'company_id'    => $record->company_id ?? $file?->company_id ?? current_company()?->id,
            'actor_id'      => Auth::id(),
            'event'         => $event,
            'attachment_id' => $file?->getKey(),
            'message_id'    => $messageId ?? $file?->message_id,
            'occurred_at'   => now(),
        ]);
    }

    public static function boot()
    {
        parent::boot();

        static::creating(function ($attachment) {
            $attachment->creator_id ??= Auth::id();
        });

        static::created(function (self $attachment): void {
            if ($attachment->messageable) {
                self::audit($attachment->messageable, 'uploaded', $attachment);
            }
        });

        static::deleted(function (self $attachment): void {
            if ($attachment->messageable) {
                self::audit($attachment->messageable, 'removed', $attachment);
            }
            $path = $attachment->file_path;
            if ($attachment->storageDisk() !== 'local' || str_contains($path, '..') || str_contains($path, '\\')) {
                return;
            }

            $attachment->getConnection()->afterCommit(function () use ($path): void {
                if (! static::withoutGlobalScopes()->where('file_path', $path)->exists()) {
                    Storage::disk('local')->delete($path);
                }
            });
        });
    }
}
