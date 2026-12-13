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

class CreateViewAction extends Action
{
    use CanCustomizeProcess;

    public static function getDefaultName(): ?string
    {
        return 'table_views.save.action';
    }

    protected function setUp(): void
    {
        parent::setUp();

        $this
            ->model(TableView::class)
            ->databaseTransaction()
            ->schema([
                TextInput::make('name')
                    ->label(__('table-views::filament/actions/create-view.form.name'))
                    ->maxLength(255)
                    ->autofocus()
                    ->required(),
                IconPicker::make('icon')
                    ->label(__('table-views::filament/actions/create-view.form.icon'))
                    ->sets(['heroicons'])
                    ->gridSearchResults()
                    ->iconsSearchResults(),
                Toggle::make('is_favorite')
                    ->label(__('table-views::filament/actions/create-view.form.add-to-favorites'))
                    ->helperText(__('table-views::filament/actions/create-view.form.add-to-favorites-help')),
                Select::make('shared_role_id')
                    ->label(__('table-views::filament/concerns/has-table-views.share-role'))
                    ->placeholder(__('table-views::filament/concerns/has-table-views.private'))
                    ->helperText(__('table-views::filament/concerns/has-table-views.scope'))
                    ->options(fn (): array => Auth::user()->roles()->pluck('roles.name', 'roles.id')->all())
                    ->searchable(),
            ])->action(function (): void {
                $model = $this->getModel();

                $record = $this->process(function (array $data) use ($model): TableView {
                    $record = new $model;
                    $record->fill($data);

                    $record->save();

                    TableViewFavorite::create([
                        'view_type'       => 'saved',
                        'view_key'        => $record->id,
                        'filterable_type' => $record->filterable_type,
                        'user_id'         => Auth::id(),
                        'is_favorite'     => $data['is_favorite'],
                    ]);

                    return $record;
                });

                $this->record($record);

                $this->success();
            })
            ->label(__('table-views::filament/actions/create-view.label'))
            ->link()
            ->successNotificationTitle(__('table-views::filament/actions/create-view.form.notification.created'))
            ->modalHeading(__('table-views::filament/actions/create-view.form.modal.title'))
            ->modalWidth(Width::Medium);
    }
}
