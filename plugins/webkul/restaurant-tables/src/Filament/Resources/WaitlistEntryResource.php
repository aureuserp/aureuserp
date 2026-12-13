<?php

declare(strict_types=1);

namespace Webkul\RestaurantTables\Filament\Resources;

use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Webkul\RestaurantTables\Filament\Resources\WaitlistEntryResource\Pages\ManageWaitlistEntries;
use Webkul\RestaurantTables\Models\WaitlistEntry;
use Webkul\Support\Enums\NavigationGroup;

class WaitlistEntryResource extends Resource
{
    protected static ?string $model = WaitlistEntry::class;

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-clock';

    protected static ?int $navigationSort = 4;

    public static function getNavigationLabel(): string
    {
        return __('restaurant-tables::filament.resources.waitlist.navigation_label');
    }

    public static function getModelLabel(): string
    {
        return __('restaurant-tables::filament.resources.waitlist.model_label');
    }

    public static function getNavigationGroup(): string|\UnitEnum
    {
        return NavigationGroup::RestaurantTables;
    }

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Section::make(__('restaurant-tables::filament.resources.waitlist.form.section'))->columns(2)->schema([
                Select::make('company_id')->label(__('restaurant-tables::filament.resources.waitlist.fields.company'))->relationship('company', 'name')->searchable()->preload()->required(),
                Select::make('table_id')->label(__('restaurant-tables::filament.resources.waitlist.fields.table'))->relationship('table', 'name')->searchable()->preload(),
                TextInput::make('guest_name')->label(__('restaurant-tables::filament.resources.waitlist.fields.guest_name'))->required()->maxLength(255),
                TextInput::make('guest_phone')->label(__('restaurant-tables::filament.resources.waitlist.fields.guest_phone'))->tel()->maxLength(50),
                TextInput::make('party_size')->label(__('restaurant-tables::filament.resources.waitlist.fields.party_size'))->numeric()->minValue(1)->maxValue(1000)->required(),
                TextInput::make('estimated_wait_minutes')->label(__('restaurant-tables::filament.resources.waitlist.fields.estimated_wait'))->numeric()->minValue(0)->maxValue(1440),
                DateTimePicker::make('requested_at')->label(__('restaurant-tables::filament.resources.waitlist.fields.requested_at'))->default(now())->required(),
                Select::make('status')->label(__('restaurant-tables::filament.resources.waitlist.fields.status'))->options(self::statusOptions())->default('waiting')->required(),
                Textarea::make('notes')->label(__('restaurant-tables::filament.resources.waitlist.fields.notes'))->columnSpanFull(),
            ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table->columns([
            TextColumn::make('guest_name')->label(__('restaurant-tables::filament.resources.waitlist.fields.guest_name'))->searchable()->sortable(),
            TextColumn::make('guest_phone')->label(__('restaurant-tables::filament.resources.waitlist.fields.guest_phone'))->searchable()->placeholder('—'),
            TextColumn::make('party_size')->label(__('restaurant-tables::filament.resources.waitlist.fields.party_size'))->numeric()->sortable(),
            TextColumn::make('table.name')->label(__('restaurant-tables::filament.resources.waitlist.fields.table'))->placeholder(__('restaurant-tables::filament.common.not_assigned')),
            TextColumn::make('status')->label(__('restaurant-tables::filament.resources.waitlist.fields.status'))->formatStateUsing(fn (string $state): string => __('restaurant-tables::filament.resources.waitlist.status.'.$state))->badge(),
            TextColumn::make('estimated_wait_minutes')->label(__('restaurant-tables::filament.resources.waitlist.fields.estimated_wait'))->suffix(' '.__('restaurant-tables::filament.resources.waitlist.minutes'))->placeholder('—')->sortable(),
            TextColumn::make('requested_at')->label(__('restaurant-tables::filament.resources.waitlist.fields.requested_at'))->dateTime()->sortable(),
        ])->filters([
            SelectFilter::make('status')->label(__('restaurant-tables::filament.resources.waitlist.fields.status'))->options(self::statusOptions()),
        ])->recordActions([EditAction::make(), DeleteAction::make()])->defaultSort('requested_at');
    }

    public static function getPages(): array
    {
        return ['index' => ManageWaitlistEntries::route('/')];
    }

    /** @return array<string, string> */
    private static function statusOptions(): array
    {
        return [
            'waiting'   => __('restaurant-tables::filament.resources.waitlist.status.waiting'),
            'notified'  => __('restaurant-tables::filament.resources.waitlist.status.notified'),
            'seated'    => __('restaurant-tables::filament.resources.waitlist.status.seated'),
            'cancelled' => __('restaurant-tables::filament.resources.waitlist.status.cancelled'),
            'no_show'   => __('restaurant-tables::filament.resources.waitlist.status.no_show'),
        ];
    }
}
