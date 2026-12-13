<?php

namespace Webkul\TableViews\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Webkul\Security\Models\Role;
use Webkul\Security\Models\User;

class TableView extends Model
{
    protected $fillable = [
        'name',
        'icon',
        'color',
        'shared_role_id',
        'filters',
        'filterable_type',
        'user_id',
    ];

    protected $casts = [
        'filters' => 'array',
    ];

    protected static function booted(): void
    {
        static::saving(function (self $view): void {
            $user = auth()->user();
            abort_unless($user instanceof User && (int) $view->user_id === (int) $user->id, 403);
            $view->company_id ??= current_company_id();
            abort_unless($view->company_id && (int) $view->company_id === current_company_id(), 403);
            if ($view->shared_role_id !== null) {
                abort_unless($user->roles()->whereKey($view->shared_role_id)->exists(), 403);
            }
            $view->is_public = false;
        });
    }

    public function scopeAccessibleOn(Builder $query, string $page, bool $ownerOnly = false): void
    {
        $user = auth()->user();
        abort_unless($user instanceof User, 403);
        $query->where('filterable_type', $page)
            ->where(function ($scope) use ($user, $ownerOnly): void {
                $scope->where(function ($own) use ($user): void {
                    $own->where('user_id', $user->id)
                        ->where(fn ($company) => $company->whereNull('company_id')->orWhere('company_id', current_company_id()));
                });
                if (! $ownerOnly && current_company_id()) {
                    $scope->orWhere(fn ($shared) => $shared->where('company_id', current_company_id())
                        ->whereIn('shared_role_id', $user->roles()->select('roles.id')->toBase()));
                }
            });
    }

    public function sharedRole(): BelongsTo
    {
        return $this->belongsTo(Role::class, 'shared_role_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
