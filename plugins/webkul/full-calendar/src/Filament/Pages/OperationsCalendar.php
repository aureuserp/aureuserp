<?php

declare(strict_types=1);

namespace Webkul\FullCalendar\Filament\Pages;

use Carbon\CarbonImmutable;
use Filament\Facades\Filament;
use Filament\Pages\Page;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Validator;
use Webkul\Maintenance\Filament\Clusters\Maintenance\Resources\MaintenanceRequestResource;
use Webkul\PluginManager\Models\Plugin;
use Webkul\RestaurantPos\Models\Profile;
use Webkul\RestaurantTables\Filament\Resources\ReservationResource;
use Webkul\Security\Models\User;
use Webkul\Support\Services\CompanyContext;
use Webkul\TimeOff\Enums\State;
use Webkul\TimeOff\Filament\Clusters\Management\Resources\TimeOffResource;
use Webkul\TimeOff\Services\LeaveSchedule;

class OperationsCalendar extends Page
{
    protected string $view = 'full-calendar::filament.pages.operations-calendar';

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-calendar-days';

    public string $date = '';

    public string $source = '';

    public bool $conflictsOnly = false;

    public static function getNavigationLabel(): string
    {
        return __('full-calendar::operations.title');
    }

    public function getTitle(): string
    {
        return static::getNavigationLabel();
    }

    private static function sources(): array
    {
        $user = auth()->user();
        if (Filament::getCurrentPanel()?->getId() !== 'admin' || ! tenant() || ! $user instanceof User
            || ! $user->is_active || ! in_array(current_company_id(), app(CompanyContext::class)->activeIds(), true)) {
            return [];
        }

        $enabled = Plugin::enabledNames();
        $sources = [];
        foreach ([
            'restaurant-tables' => ReservationResource::class,
            'maintenance'       => MaintenanceRequestResource::class,
            'time-off'          => TimeOffResource::class,
        ] as $plugin => $resource) {
            if (in_array($plugin, $enabled, true) && $resource::canViewAny()) {
                $sources[$plugin] = __('full-calendar::operations.'.$plugin);
            }
        }

        return $sources;
    }

    public static function canAccess(): bool
    {
        return static::sources() !== [];
    }

    private function timezone(array $sources): string
    {
        if (isset($sources['restaurant-tables'])) {
            $profile = Profile::query()->where('company_id', current_company_id())->where('is_active', true)
                ->orderByDesc('published_at')->orderBy('id')->first();
            $timezone = $profile?->settings['scheduling']['timezone'] ?? null;
            if (in_array($timezone, timezone_identifiers_list(), true)) {
                return $timezone;
            }
        }

        return config('app.timezone');
    }

    public function mount(): void
    {
        $this->shiftWeek(0);
    }

    public function shiftWeek(int $direction): void
    {
        abort_unless(in_array($direction, [-1, 0, 1], true), 422);
        $timezone = $this->timezone(static::sources());
        $this->date = $direction === 0
            ? CarbonImmutable::today($timezone)->toDateString()
            : $this->start($timezone)->addWeeks($direction)->toDateString();
    }

    private function start(string $timezone): CarbonImmutable
    {
        if ($this->date === '') {
            return CarbonImmutable::today($timezone);
        }

        Validator::make(['date' => $this->date], ['date' => ['date_format:Y-m-d', 'after:1900-01-01', 'before:9999-12-20']])->validate();

        return CarbonImmutable::parse($this->date, $timezone)->startOfDay();
    }

    protected function getViewData(): array
    {
        $sources = static::sources();
        abort_if($sources === [], 403);
        $timezone = $this->timezone($sources);
        $start = $this->start($timezone);
        $end = $start->addDays(7);
        $events = $this->events($sources, $start, $end)->sortBy('start')->values();
        $busy = [];
        $conflicts = [];
        foreach ($events as $index => $event) {
            foreach ($event['resources'] as $resource) {
                if (isset($busy[$resource]) && $busy[$resource]['end'] > $event['start'] && $event['end'] > $event['start']) {
                    $conflicts[$index] = $conflicts[$busy[$resource]['index']] = true;
                }
                if (! isset($busy[$resource]) || $busy[$resource]['end'] < $event['end']) {
                    $busy[$resource] = ['end' => $event['end'], 'index' => $index];
                }
            }
        }

        $days = [];
        $load = [];
        foreach ($events as $index => $event) {
            if (($this->source !== '' && $this->source !== $event['source']) || ($this->conflictsOnly && ! isset($conflicts[$index]))) {
                continue;
            }
            $event['conflict'] = isset($conflicts[$index]);
            $from = max($event['start'], $start);
            $until = min($event['end'], $end);
            foreach ($event['resources'] as $resource) {
                $load[$resource] ??= ['count' => 0, 'minutes' => 0, 'absence' => 0];
                $load[$resource]['count']++;
                if ($event['source'] === 'time-off') {
                    $load[$resource]['absence']++;
                } else {
                    $load[$resource]['minutes'] += (int) round($from->diffInMinutes($until));
                }
            }
            $days[$from->toDateString()][] = $event;
        }

        return compact('start', 'end', 'timezone', 'sources', 'days', 'load');
    }

    private function events(array $sources, CarbonImmutable $start, CarbonImmutable $end): Collection
    {
        $events = collect();
        $company = current_company_id();
        $zone = $start->timezone;
        $from = $start->setTimezone(config('app.timezone'));
        $until = $end->setTimezone(config('app.timezone'));
        if (isset($sources['restaurant-tables'])) {
            $reservations = ReservationResource::getEloquentQuery()->where('company_id', $company)
                ->whereIn('status', ['pending', 'confirmed', 'seated'])
                ->where('starts_at', '<', $until)->where('ends_at', '>', $from)->with('table')->get();
            foreach ($reservations as $record) {
                if (! ReservationResource::canView($record)) {
                    continue;
                }
                $events->push([
                    'source'    => 'restaurant-tables', 'id' => $record->id,
                    'start'     => $record->starts_at->toImmutable()->setTimezone($zone),
                    'end'       => $record->ends_at->toImmutable()->setTimezone($zone),
                    'title'     => ($record->table?->name ?? __('full-calendar::operations.unassigned')).' · '.$record->party_size,
                    'resources' => $record->table_id ? ['table:'.$record->table_id] : [],
                    'url'       => ReservationResource::getUrl('index', ['search' => $record->uuid]),
                ]);
            }
        }

        if (isset($sources['maintenance'])) {
            $requests = MaintenanceRequestResource::getEloquentQuery()->where('company_id', $company)
                ->whereNull('closed_at')->whereDoesntHave('stage', fn ($query) => $query->where('done', true))
                ->where('scheduled_at', '<', $until)
                ->where(fn ($query) => $query->where('scheduled_at', '>=', $from)
                    ->orWhereRaw('TIMESTAMPADD(MINUTE, ROUND(duration * 60), scheduled_at) > ?', [$from]))
                ->get();
            foreach ($requests as $record) {
                if (! MaintenanceRequestResource::canView($record)) {
                    continue;
                }
                $time = $record->scheduled_at->toImmutable()->setTimezone($zone);
                $events->push([
                    'source'    => 'maintenance', 'id' => $record->id,
                    'start'     => $time, 'end' => $time->addRealMinutes(max(0, (int) round($record->duration * 60))),
                    'title'     => $record->name,
                    'resources' => array_filter([
                        $record->equipment_id ? 'equipment:'.$record->equipment_id : null,
                        $record->user_id ? 'user:'.$record->user_id : null,
                    ]),
                    'url' => MaintenanceRequestResource::getUrl('view', ['record' => $record]),
                ]);
            }
        }

        if (isset($sources['time-off'])) {
            $leaves = TimeOffResource::getEloquentQuery()->where('company_id', $company)
                ->where('state', State::VALIDATE_TWO->value)
                ->where('request_date_from', '<', $end->toDateString())
                ->whereRaw('COALESCE(request_date_to, request_date_from) >= ?', [$start->toDateString()])
                ->with(['employee', 'calendar'])->get();
            foreach ($leaves as $record) {
                if (! TimeOffResource::canView($record)) {
                    continue;
                }

                [$begin,$finish] = LeaveSchedule::interval($record, $record->calendar?->timezone ?: $zone);
                $begin = $begin->setTimezone($zone);
                $finish = $finish->setTimezone($zone);
                if ($finish <= $start || $begin >= $end || $finish <= $begin) {
                    continue;
                }

                $userId = $record->employee?->user_id;
                $events->push([
                    'source'    => 'time-off', 'id' => $record->id, 'start' => $begin, 'end' => $finish,
                    'title'     => $record->employee?->name ?? '#'.$record->employee_id,
                    'resources' => $userId ? ['user:'.$userId] : ['employee:'.$record->employee_id],
                    'url'       => TimeOffResource::getUrl('view', ['record' => $record]),
                ]);
            }
        }

        return $events;
    }
}
