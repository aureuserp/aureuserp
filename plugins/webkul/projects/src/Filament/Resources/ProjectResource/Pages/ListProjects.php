<?php

namespace Webkul\Project\Filament\Resources\ProjectResource\Pages;

use Filament\Actions\Action;
use Filament\Actions\CreateAction;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Pages\ListRecords;
use Filament\Schemas\Components\Utilities\Get;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;
use Webkul\Project\Actions\CreateBranchOpeningProject;
use Webkul\Project\Filament\Resources\ProjectResource;
use Webkul\Security\Models\User;
use Webkul\TableViews\Filament\Components\PresetView;
use Webkul\TableViews\Filament\Concerns\HasTableViews;

class ListProjects extends ListRecords
{
    use HasTableViews;

    protected static string $resource = ProjectResource::class;

    public function getPresetTableViews(): array
    {
        return [
            'my_projects' => PresetView::make(__('projects::filament/resources/project/pages/list-projects.tabs.my-projects'))
                ->icon('heroicon-s-user')
                ->favorite()
                ->modifyQueryUsing(fn (Builder $query) => $query->where('user_id', Auth::id())),

            'my_favorite_projects' => PresetView::make(__('projects::filament/resources/project/pages/list-projects.tabs.my-favorite-projects'))
                ->icon('heroicon-s-star')
                ->favorite()
                ->modifyQueryUsing(function (Builder $query) {
                    return $query
                        ->leftJoin('projects_user_project_favorites', 'projects_user_project_favorites.project_id', '=', 'projects_projects.id')
                        ->where('projects_user_project_favorites.user_id', Auth::id());
                }),

            'unassigned_projects' => PresetView::make(__('projects::filament/resources/project/pages/list-projects.tabs.unassigned-projects'))
                ->icon('heroicon-s-user-minus')
                ->favorite()
                ->modifyQueryUsing(fn (Builder $query) => $query->whereNull('user_id')),

            'archived_projects' => PresetView::make(__('projects::filament/resources/project/pages/list-projects.tabs.archived-projects'))
                ->icon('heroicon-s-archive-box')
                ->favorite()
                ->modifyQueryUsing(function ($query) {
                    return $query->onlyTrashed();
                }),
        ];
    }

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()
                ->label(__('projects::filament/resources/project/pages/list-projects.header-actions.create.label'))
                ->icon('heroicon-o-plus-circle'),
            Action::make('createBranchOpening')
                ->label(__('projects::branch-opening.action'))
                ->icon('heroicon-o-building-storefront')
                ->authorize(fn (): bool => ProjectResource::canCreate())
                ->visible(fn (): bool => Schema::hasColumn('projects_projects', 'template_key'))
                ->schema([
                    Select::make('company_id')->label(__('projects::branch-opening.branch'))->required()->live()->searchable()
                        ->options(fn (): array => Auth::user() instanceof User ? CreateBranchOpeningProject::availableBranches(Auth::user()) : []),
                    DatePicker::make('start_date')->label(__('projects::branch-opening.start-date'))->required()->default(fn () => now()),
                    DatePicker::make('opening_date')->label(__('projects::branch-opening.opening-date'))->required()->afterOrEqual('start_date'),
                    ...array_map(fn (string $role): Select => Select::make($role.'_owner')
                        ->label(__('projects::branch-opening.'.$role.'-owner'))->required()->searchable()
                        ->options(fn (Get $get): array => $get('company_id') ? CreateBranchOpeningProject::availableOwners((int) $get('company_id')) : []),
                        ['procurement', 'installation', 'acceptance']),
                    TextInput::make('cost_center_key')->label(__('projects::branch-opening.cost-center'))
                        ->maxLength(94)->rule('regex:/^[1-9][0-9]{0,17}(?:,[1-9][0-9]{0,17}){0,4}$/D'),
                ])
                ->action(function (array $data, CreateBranchOpeningProject $create): void {
                    $user = Auth::user();
                    abort_unless($user instanceof User, 403);
                    $project = $create->execute($user, $data);
                    $this->redirect(ProjectResource::getUrl('view', ['record' => $project]));
                }),
        ];
    }
}
