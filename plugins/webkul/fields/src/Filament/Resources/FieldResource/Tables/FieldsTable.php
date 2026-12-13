<?php

namespace Webkul\Field\Filament\Resources\FieldResource\Tables;

use Filament\Actions\Action;
use Filament\Actions\ActionGroup;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\RestoreAction;
use Filament\Actions\RestoreBulkAction;
use Filament\Notifications\Notification;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;
use Illuminate\Support\HtmlString;
use Webkul\Field\Filament\Resources\FieldResource;
use Webkul\Field\Models\Field;

class FieldsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('code')
                    ->label(__('fields::filament/resources/field.table.columns.code'))
                    ->searchable()
                    ->sortable(),
                TextColumn::make('name')
                    ->label(__('fields::filament/resources/field.table.columns.name'))
                    ->searchable()
                    ->sortable(),
                TextColumn::make('type')
                    ->label(__('fields::filament/resources/field.table.columns.type'))
                    ->sortable(),
                TextColumn::make('customizable_type')
                    ->label(__('fields::filament/resources/field.table.columns.resource'))
                    ->description(fn (Field $record): string => str($record->customizable_type)->afterLast('\\')->toString().'Resource')
                    ->sortable(),
                TextColumn::make('definition_version')
                    ->label(__('fields::filament/resources/field.version'))
                    ->badge()->sortable(),
                IconColumn::make('is_visible')
                    ->label(__('fields::filament/resources/field.visible'))->boolean(),
                IconColumn::make('use_in_table')
                    ->label(__('fields::filament/resources/field.form.sections.table-settings.fields.use-in-table'))->boolean(),
                IconColumn::make('allow_export')
                    ->state(fn (Field $record): bool => $record->canExportValue())
                    ->label(__('fields::filament/resources/field.export'))->boolean(),
                TextColumn::make('created_at')
                    ->label(__('fields::filament/resources/field.table.columns.created-at'))
                    ->sortable(),
            ])
            ->filters([
                TernaryFilter::make('is_visible')->label(__('fields::filament/resources/field.visible')),
                TernaryFilter::make('allow_export')->label(__('fields::filament/resources/field.export')),
                SelectFilter::make('type')
                    ->label(__('fields::filament/resources/field.table.filters.type'))
                    ->options([
                        'text'          => __('fields::filament/resources/field.table.filters.type-options.text'),
                        'textarea'      => __('fields::filament/resources/field.table.filters.type-options.textarea'),
                        'select'        => __('fields::filament/resources/field.table.filters.type-options.select'),
                        'checkbox'      => __('fields::filament/resources/field.table.filters.type-options.checkbox'),
                        'radio'         => __('fields::filament/resources/field.table.filters.type-options.radio'),
                        'toggle'        => __('fields::filament/resources/field.table.filters.type-options.toggle'),
                        'checkbox_list' => __('fields::filament/resources/field.table.filters.type-options.checkbox-list'),
                        'datetime'      => __('fields::filament/resources/field.table.filters.type-options.datetime'),
                        'editor'        => __('fields::filament/resources/field.table.filters.type-options.editor'),
                        'markdown'      => __('fields::filament/resources/field.table.filters.type-options.markdown'),
                        'color'         => __('fields::filament/resources/field.table.filters.type-options.color'),
                    ]),
                SelectFilter::make('customizable_type')
                    ->label(__('fields::filament/resources/field.table.filters.resource'))
                    ->options(fn () => FieldResource::getCustomizableResourceOptions()),
            ])
            ->recordActions([
                ActionGroup::make([
                    Action::make('usage')
                        ->label(__('fields::filament/resources/field.usage'))
                        ->icon('heroicon-o-chart-bar')
                        ->authorize(fn (Field $record): bool => auth()->user()->can('view', $record)
                            && auth()->user()->can('viewAny', $record->customizable_type))
                        ->modalContent(function (Field $record): HtmlString {
                            $model = $record->targetModel();
                            $count = $model->newQuery()->whereNotNull($record->code)->count();

                            return new HtmlString(e(__('fields::filament/resources/field.usage-count', ['count' => $count])));
                        })
                        ->modalSubmitAction(false),
                    EditAction::make()
                        ->hidden(fn ($record) => $record->trashed()),
                    RestoreAction::make()
                        ->successNotification(
                            Notification::make()
                                ->success()
                                ->title(__('fields::filament/resources/field.table.actions.restore.notification.title'))
                                ->body(__('fields::filament/resources/field.table.actions.restore.notification.body')),
                        ),
                    DeleteAction::make()
                        ->successNotification(
                            Notification::make()
                                ->success()
                                ->title(__('fields::filament/resources/field.table.actions.delete.notification.title'))
                                ->body(__('fields::filament/resources/field.table.actions.delete.notification.body')),
                        ),
                ]),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    RestoreBulkAction::make()
                        ->successNotification(
                            Notification::make()
                                ->success()
                                ->title(__('fields::filament/resources/field.table.bulk-actions.restore.notification.title'))
                                ->body(__('fields::filament/resources/field.table.bulk-actions.restore.notification.body')),
                        ),
                    DeleteBulkAction::make()
                        ->successNotification(
                            Notification::make()
                                ->success()
                                ->title(__('fields::filament/resources/field.table.bulk-actions.delete.notification.title'))
                                ->body(__('fields::filament/resources/field.table.bulk-actions.delete.notification.body')),
                        ),
                ]),
            ])
            ->defaultSort('created_at', 'desc');
    }
}
