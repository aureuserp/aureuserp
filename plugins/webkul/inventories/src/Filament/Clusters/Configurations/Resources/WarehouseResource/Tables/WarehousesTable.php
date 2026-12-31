<?php

namespace Webkul\Inventory\Filament\Clusters\Configurations\Resources\WarehouseResource\Tables;

use Exception;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ForceDeleteAction;
use Filament\Actions\ForceDeleteBulkAction;
use Filament\Actions\RestoreAction;
use Filament\Actions\RestoreBulkAction;
use Filament\Actions\ViewAction;
use Filament\Notifications\Notification;
use Filament\Tables;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\QueryException;
use Webkul\Inventory\Models\Warehouse;

class WarehousesTable
{
    public static function configure(Table $table, array $customColumns = [], array $customFilters = []): Table
    {
        return $table
            ->reorderableColumns()
            ->columns(array_merge([
                TextColumn::make('name')
                    ->label(__('inventories::filament/clusters/configurations/resources/warehouse.table.columns.name'))
                    ->searchable(),
                TextColumn::make('code')
                    ->label(__('inventories::filament/clusters/configurations/resources/warehouse.table.columns.code'))
                    ->searchable(),
                TextColumn::make('company.name')
                    ->label(__('inventories::filament/clusters/configurations/resources/warehouse.table.columns.company'))
                    ->numeric()
                    ->sortable(),
                TextColumn::make('partnerAddress.name')
                    ->label(__('inventories::filament/clusters/configurations/resources/warehouse.table.columns.address'))
                    ->numeric()
                    ->sortable(),
                TextColumn::make('deleted_at')
                    ->label(__('inventories::filament/clusters/configurations/resources/warehouse.table.columns.deleted-at'))
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('created_at')
                    ->label(__('inventories::filament/clusters/configurations/resources/warehouse.table.columns.created-at'))
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('updated_at')
                    ->label(__('inventories::filament/clusters/configurations/resources/warehouse.table.columns.updated-at'))
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ], $customColumns))
            ->filters(array_merge([
                SelectFilter::make('company_id')
                    ->label(__('inventories::filament/clusters/configurations/resources/warehouse.table.filters.company'))
                    ->relationship('company', 'name')
                    ->searchable()
                    ->preload(),
            ], $customFilters))
            ->groups([
                Tables\Grouping\Group::make('company.name')
                    ->label(__('inventories::filament/clusters/configurations/resources/warehouse.table.groups.company'))
                    ->collapsible(),
                Tables\Grouping\Group::make('created_at')
                    ->label(__('inventories::filament/clusters/configurations/resources/warehouse.table.groups.created-at'))
                    ->collapsible(),
                Tables\Grouping\Group::make('updated_at')
                    ->label(__('inventories::filament/clusters/configurations/resources/warehouse.table.groups.updated-at'))
                    ->date()
                    ->collapsible(),
            ])
            ->recordActions([
                ViewAction::make()
                    ->hidden(fn ($record) => $record->trashed()),
                EditAction::make()
                    ->hidden(fn ($record) => $record->trashed()),
                RestoreAction::make()
                    ->databaseTransaction(true)
                    ->successNotification(
                        Notification::make()
                            ->success()
                            ->title(__('inventories::filament/clusters/configurations/resources/warehouse.table.actions.restore.notification.title'))
                            ->body(__('inventories::filament/clusters/configurations/resources/warehouse.table.actions.restore.notification.body')),
                    ),
                DeleteAction::make()
                    ->databaseTransaction(true)
                    ->action(function (Warehouse $record, DeleteAction $action): void {
                        try {
                            $record->delete();

                            $action->success();
                        } catch (QueryException|Exception $e) {
                            if ($e instanceof QueryException) {
                                Notification::make()
                                    ->danger()
                                    ->title(__('inventories::filament/clusters/configurations/resources/warehouse.table.actions.force-delete.notification.error.title'))
                                    ->body(__('inventories::filament/clusters/configurations/resources/warehouse.table.actions.force-delete.notification.error.body'))
                                    ->send();
                            } else {
                                Notification::make()
                                    ->danger()
                                    ->body($e->getMessage())
                                    ->send();
                            }

                            $action->cancel(shouldRollBackDatabaseTransaction: true);
                        }
                    })
                    ->successNotification(
                        Notification::make()
                            ->success()
                            ->title(__('inventories::filament/clusters/configurations/resources/warehouse.table.actions.delete.notification.title'))
                            ->body(__('inventories::filament/clusters/configurations/resources/warehouse.table.actions.delete.notification.body')),
                    ),
                ForceDeleteAction::make()
                    ->databaseTransaction(true)
                    ->action(function (Warehouse $record, ForceDeleteAction $action): void {
                        try {
                            $record->forceDelete();

                            $action->success();
                        } catch (QueryException|Exception $e) {
                            if ($e instanceof QueryException) {
                                Notification::make()
                                    ->danger()
                                    ->title(__('inventories::filament/clusters/configurations/resources/warehouse.table.actions.force-delete.notification.error.title'))
                                    ->body(__('inventories::filament/clusters/configurations/resources/warehouse.table.actions.force-delete.notification.error.body'))
                                    ->send();
                            } else {
                                Notification::make()
                                    ->danger()
                                    ->body($e->getMessage())
                                    ->send();
                            }

                            $action->cancel(shouldRollBackDatabaseTransaction: true);
                        }
                    })
                    ->successNotification(
                        Notification::make()
                            ->success()
                            ->title(__('inventories::filament/clusters/configurations/resources/warehouse.table.actions.force-delete.notification.success.title'))
                            ->body(__('inventories::filament/clusters/configurations/resources/warehouse.table.actions.force-delete.notification.success.body')),
                    ),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    RestoreBulkAction::make()
                        ->databaseTransaction(true)
                        ->successNotification(
                            Notification::make()
                                ->success()
                                ->title(__('inventories::filament/clusters/configurations/resources/warehouse.table.bulk-actions.restore.notification.title'))
                                ->body(__('inventories::filament/clusters/configurations/resources/warehouse.table.bulk-actions.restore.notification.body')),
                        ),
                    DeleteBulkAction::make()
                        ->databaseTransaction(true)
                        ->action(function (Collection $records, DeleteBulkAction $action): void {
                            try {
                                $records->each(fn (Model $record) => $record->delete());

                                $action->success();
                            } catch (QueryException|Exception $e) {
                                if ($e instanceof QueryException) {
                                    Notification::make()
                                        ->danger()
                                        ->title(__('inventories::filament/clusters/configurations/resources/warehouse.table.bulk-actions.force-delete.notification.error.title'))
                                        ->body(__('inventories::filament/clusters/configurations/resources/warehouse.table.bulk-actions.force-delete.notification.error.body'))
                                        ->send();
                                } else {
                                    Notification::make()
                                        ->danger()
                                        ->body($e->getMessage())
                                        ->send();
                                }

                                $action->cancel(shouldRollBackDatabaseTransaction: true);
                            }
                        })
                        ->successNotification(
                            Notification::make()
                                ->success()
                                ->title(__('inventories::filament/clusters/configurations/resources/warehouse.table.bulk-actions.delete.notification.title'))
                                ->body(__('inventories::filament/clusters/configurations/resources/warehouse.table.bulk-actions.delete.notification.body')),
                        ),
                    ForceDeleteBulkAction::make()
                        ->databaseTransaction(true)
                        ->action(function (Collection $records, ForceDeleteBulkAction $action): void {
                            try {
                                $records->each(fn (Model $record) => $record->forceDelete());

                                $action->success();
                            } catch (QueryException|Exception $e) {
                                if ($e instanceof QueryException) {
                                    Notification::make()
                                        ->danger()
                                        ->title(__('inventories::filament/clusters/configurations/resources/warehouse.table.bulk-actions.force-delete.notification.error.title'))
                                        ->body(__('inventories::filament/clusters/configurations/resources/warehouse.table.bulk-actions.force-delete.notification.error.body'))
                                        ->send();
                                } else {
                                    Notification::make()
                                        ->danger()
                                        ->body($e->getMessage())
                                        ->send();
                                }

                                $action->cancel(shouldRollBackDatabaseTransaction: true);
                            }
                        })
                        ->successNotification(
                            Notification::make()
                                ->success()
                                ->title(__('inventories::filament/clusters/configurations/resources/warehouse.table.bulk-actions.force-delete.notification.success.title'))
                                ->body(__('inventories::filament/clusters/configurations/resources/warehouse.table.bulk-actions.force-delete.notification.success.body')),
                        ),
                ]),
            ])
            ->emptyStateActions([
                CreateAction::make()
                    ->icon('heroicon-o-plus-circle'),
            ]);
    }
}
