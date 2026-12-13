<?php

declare(strict_types=1);

namespace Webkul\RestaurantPos\Models;

use App\Models\User;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\Pivot;

class TerminalUserAssignment extends Pivot
{
    protected $table = 'restaurant_pos_terminal_user_assignments';

    public $incrementing = true;

    protected $fillable = [
        'terminal_id',
        'user_id',
        'order_type_codes',
        'source_channels',
        'can_view_all',
    ];

    protected function casts(): array
    {
        return [
            'order_type_codes' => 'array',
            'source_channels'  => 'array',
            'can_view_all'     => 'boolean',
        ];
    }

    public function terminal(): BelongsTo
    {
        return $this->belongsTo(Terminal::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
