<?php

declare(strict_types=1);

namespace Webkul\Delivery\Filament\Resources;

use Filament\Actions\Action;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Webkul\Delivery\Filament\Resources\TaskProjectionResource\Pages\ManageTaskProjections;
use Webkul\Delivery\Models\TaskProjection;
use Webkul\Support\Enums\NavigationGroup;

class TaskProjectionResource extends Resource
{
    protected static ?string $model = TaskProjection::class;

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-truck';

    protected static ?int $navigationSort = 3;

    public static function getNavigationLabel(): string
    {
        return __('delivery::filament.tasks.navigation');
    }

    public static function getModelLabel(): string
    {
        return __('delivery::filament.tasks.singular');
    }

    public static function getNavigationGroup(): string|\UnitEnum
    {
        return NavigationGroup::Delivery;
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('order_number')->label(__('delivery::filament.tasks.order'))->placeholder('—')->searchable(),
                TextColumn::make('company.name')->label(__('delivery::filament.common.company'))->sortable(),
                TextColumn::make('driver.name')->label(__('delivery::filament.report.columns.driver'))->placeholder(__('delivery::filament.tasks.unassigned'))->searchable(),
                TextColumn::make('status')->label(__('delivery::filament.common.status'))->badge()->formatStateUsing(fn (string $state): string => __('delivery::filament.tasks.statuses.'.$state)),
                TextColumn::make('cod_amount')->label(__('delivery::filament.tasks.cod_amount'))->money(),
                TextColumn::make('cod_settled_at')->label(__('delivery::filament.tasks.settled_at'))->dateTime()->placeholder('—'),
                TextColumn::make('source_updated_at')->label(__('delivery::filament.tasks.updated_at'))->dateTime()->sortable(),
            ])
            ->filters([
                SelectFilter::make('status')->label(__('delivery::filament.common.status'))->options(__('delivery::filament.tasks.statuses')),
                SelectFilter::make('driver_id')->label(__('delivery::filament.report.columns.driver'))->relationship('driver', 'name')->searchable()->preload(),
            ])
            ->recordActions([
                Action::make('settle_cod')
                    ->label(__('delivery::filament.tasks.settle_cod'))
                    ->icon('heroicon-o-banknotes')
                    ->color('success')
                    ->requiresConfirmation()
                    ->visible(fn (TaskProjection $record): bool => (float) $record->cod_amount > 0 && $record->cod_settled_at === null && $record->status === 'delivered' && ! static::usesEdgeRemittances($record))
                    ->action(function (TaskProjection $record): void {
                        abort_if(static::usesEdgeRemittances($record), 409);
                        $record->update(['cod_settled_at' => now()]);
                        Notification::make()->title(__('delivery::filament.tasks.settled'))->success()->send();
                    }),
            ])
            ->defaultSort('source_updated_at', 'desc');
    }

    private static function usesEdgeRemittances(TaskProjection $record): bool
    {
        return $record->run?->edge_run_id !== null
            && str_starts_with((string) $record->driver?->external_reference, 'edge:');
    }

    public static function getPages(): array
    {
        return ['index' => ManageTaskProjections::route('/')];
    }
}
