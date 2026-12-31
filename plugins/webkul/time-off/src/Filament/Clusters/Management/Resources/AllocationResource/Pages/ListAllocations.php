<?php

namespace Webkul\TimeOff\Filament\Clusters\Management\Resources\AllocationResource\Pages;

use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;
use Webkul\TableViews\Filament\Components\PresetView;
use Webkul\TableViews\Filament\Concerns\HasTableViews;
use Webkul\TimeOff\Enums\State;
use Webkul\TimeOff\Filament\Clusters\Management\Resources\AllocationResource;

class ListAllocations extends ListRecords
{
    use HasTableViews;

    protected static string $resource = AllocationResource::class;

    public function getPresetTableViews(): array
    {
        return [
            'waiting_for_me' => PresetView::make(__('time-off::filament/clusters/management/resources/allocation/pages/list-allocations.preset-views.waiting-for-me'))
                ->icon('heroicon-o-user-circle')
                ->favorite()
                ->setAsDefault()
                ->modifyQueryUsing(fn (Builder $query) => $query->whereIn('state', [
                    State::CONFIRM->value,
                    State::VALIDATE_ONE->value,
                ])),
            'second_approval' => PresetView::make(__('time-off::filament/clusters/management/resources/allocation/pages/list-allocations.preset-views.second-approval'))
                ->icon('heroicon-o-shield-check')
                ->favorite()
                ->setAsDefault()
                ->modifyQueryUsing(fn (Builder $query) => $query->whereIn('state', [
                    State::CONFIRM->value,
                    State::VALIDATE_TWO->value,
                ])),
            'approved' => PresetView::make(__('time-off::filament/clusters/management/resources/allocation/pages/list-allocations.preset-views.approved'))
                ->icon('heroicon-o-check-badge')
                ->favorite()
                ->setAsDefault()
                ->modifyQueryUsing(fn (Builder $query) => $query->where('state', State::VALIDATE_TWO->value)),
            'valid' => PresetView::make(__('time-off::filament/clusters/management/resources/allocation/pages/list-allocations.preset-views.currently-valid'))
                ->icon('heroicon-o-check')
                ->modifyQueryUsing(function (Builder $query) {
                    $today = now()->format('Y-m-d');

                    return $query
                        ->where(function ($query) use ($today): void {
                            $query
                                ->whereDate('date_from', '<=', $today)
                                ->whereDate('date_to', '>=', $today);
                        });
                }),
            'my_team' => PresetView::make(__('time-off::filament/clusters/management/resources/allocation/pages/list-allocations.preset-views.my-team'))
                ->icon('heroicon-o-users')
                ->modifyQueryUsing(function (Builder $query) {
                    $currentUserId = Auth::user()->id;

                    return $query->whereHas('employee', function ($query) use ($currentUserId): void {
                        $query->where('leave_manager_id', '=', $currentUserId)
                            ->orWhere('user_id', '=', $currentUserId);
                    });
                }),
            'my_department' => PresetView::make(__('time-off::filament/clusters/management/resources/allocation/pages/list-allocations.preset-views.my-department'))
                ->icon('heroicon-o-building-office')
                ->modifyQueryUsing(function (Builder $query) {
                    $currentUserId = Auth::user()->id;

                    return $query->whereHas('employee', function ($query) use ($currentUserId): void {
                        $query->whereHas('parent', function ($query) use ($currentUserId): void {
                            $query->where('user_id', '=', $currentUserId);
                        });
                    });
                }),
            'refused' => PresetView::make(__('time-off::filament/clusters/management/resources/allocation/pages/list-allocations.preset-views.refused'))
                ->icon('heroicon-o-x-circle')
                ->modifyQueryUsing(fn (Builder $query) => $query->where('state', State::REFUSE->value)),
        ];
    }

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()
                ->icon('heroicon-o-plus-circle'),
        ];
    }
}
