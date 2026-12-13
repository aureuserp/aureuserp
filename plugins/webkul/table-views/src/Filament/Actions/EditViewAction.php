<?php

namespace Webkul\TableViews\Filament\Actions;

use Filament\Actions\Action;
use Filament\Actions\Concerns\CanCustomizeProcess;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Support\Enums\Width;
use Guava\IconPicker\Forms\Components\IconPicker;
use Illuminate\Support\Facades\Auth;
use Webkul\TableViews\Models\TableView;
use Webkul\TableViews\Models\TableViewFavorite;

class EditViewAction extends Action
{
    use CanCustomizeProcess;

    public static function getDefaultName(): ?string
    {
        return 'table_views.update.action';
    }

    protected function setUp(): void
    {
        parent::setUp();

        $this
            ->model(TableView::class)
            ->databaseTransaction()
            ->fillForm(function (array $arguments): array {
                $tableView = TableView::query()->accessibleOn($this->getLivewire()::class, true)->findOrFail($arguments['view_key']);

                $tableViewFavorite = TableViewFavorite::query()
                    ->where('user_id', Auth::id())
                    ->where('view_type', 'saved')
                    ->where('view_key', $tableView->id)
                    ->where('filterable_type', $tableView->filterable_type)
                    ->first();

                return [
                    'name'           => $tableView->name,
                    'color'          => $tableView->color,
                    'icon'           => $tableView->icon,
                    'is_favorite'    => $tableViewFavorite?->is_favorite ?? false,
                    'shared_role_id' => $tableView->shared_role_id,
                ];
            })
            ->schema([
                TextInput::make('name')
                    ->label(__('table-views::filament/actions/edit-view.form.name'))
                    ->maxLength(255)
                    ->autofocus()
                    ->required(),
                IconPicker::make('icon')
                    ->label(__('table-views::filament/actions/edit-view.form.icon'))
                    ->sets(['heroicons'])
                    ->columns(4)
                    ->gridSearchResults()
                    ->iconsSearchResults(),
                Toggle::make('is_favorite')
                    ->label(__('table-views::filament/actions/edit-view.form.add-to-favorites'))
                    ->helperText(__('table-views::filament/actions/edit-view.form.add-to-favorites-help')),
                Select::make('shared_role_id')
                    ->label(__('table-views::filament/concerns/has-table-views.share-role'))
                    ->placeholder(__('table-views::filament/concerns/has-table-views.private'))
                    ->helperText(__('table-views::filament/concerns/has-table-views.scope'))
                    ->options(fn (): array => Auth::user()->roles()->pluck('roles.name', 'roles.id')->all())
                    ->searchable(),
            ])->action(function (array $arguments): void {
                $tableView = TableView::query()->accessibleOn($this->getLivewire()::class, true)->findOrFail($arguments['view_key']);

                $this->process(function (array $data) use ($tableView): TableView {
                    $tableView->fill($data);
                    $tableView->save();

                    TableViewFavorite::updateOrCreate(
                        [
                            'view_type'       => 'saved',
                            'view_key'        => $tableView->id,
                            'filterable_type' => $tableView->filterable_type,
                            'user_id'         => Auth::id(),
                        ],
                        [
                            'is_favorite' => $data['is_favorite'],
                        ]
                    );

                    return $tableView;
                });

                $this->record($tableView);

                $this->success();
            })
            ->label(__('table-views::filament/actions/edit-view.form.modal.title'))
            ->successNotificationTitle(__('table-views::filament/actions/edit-view.form.notification.created'))
            ->icon('heroicon-s-pencil-square')
            ->modalHeading(__('table-views::filament/actions/edit-view.form.modal.title'))
            ->modalWidth(Width::Medium);
    }
}
