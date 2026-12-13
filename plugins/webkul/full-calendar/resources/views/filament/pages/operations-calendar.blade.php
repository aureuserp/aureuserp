<x-filament-panels::page>
    <div class="flex flex-wrap items-center gap-3">
        @foreach ([-1 => 'previous', 0 => 'today', 1 => 'next'] as $direction => $label)
            <x-filament::button :color="$direction ? 'gray' : 'primary'" wire:click="shiftWeek({{ $direction }})">{{ __('full-calendar::operations.'.$label) }}</x-filament::button>
        @endforeach
        <x-filament::input.wrapper>
            <x-filament::input type="date" wire:model.live="date" :aria-label="__('full-calendar::operations.start')" />
        </x-filament::input.wrapper>
        <x-filament::input.wrapper>
            <x-filament::input.select wire:model.live="source" :aria-label="__('full-calendar::operations.source')">
                <option value="">{{ __('full-calendar::operations.all') }}</option>
                @foreach ($sources as $key => $name)
                    <option value="{{ $key }}">{{ $name }}</option>
                @endforeach
            </x-filament::input.select>
        </x-filament::input.wrapper>
        <label class="flex items-center gap-2 text-sm">
            <x-filament::input.checkbox wire:model.live="conflictsOnly" />
            {{ __('full-calendar::operations.only') }}
        </label>
    </div>
    <div class="flex flex-wrap items-center justify-between gap-2 text-sm text-gray-500 dark:text-gray-400">
        <strong>{{ current_company()?->name }}</strong>
        <bdi>{{ $start->format('d/m/Y') }} – {{ $end->subDay()->format('d/m/Y') }} · {{ $timezone }}</bdi>
    </div>
    <div class="grid gap-6 xl:grid-cols-3" wire:poll.60s.visible>
        <div class="space-y-4 xl:col-span-2">
            @forelse ($days as $dateKey => $events)
                <x-filament::section :heading="\Carbon\CarbonImmutable::parse($dateKey)->translatedFormat('l j F')">
                    <div class="divide-y divide-gray-200 dark:divide-white/10">
                        @foreach ($events as $event)
                            <a href="{{ $event['url'] }}" class="flex flex-wrap items-center gap-3 py-3" wire:key="{{ $event['source'] }}-{{ $event['id'] }}">
                                <bdi class="text-sm font-medium tabular-nums">
                                    {{ $event['start']->format('d/m H:i') }}
                                    @if ($event['end'] > $event['start'])
                                        – {{ $event['end']->format($event['end']->isSameDay($event['start']) ? 'H:i' : 'd/m H:i') }}
                                    @endif
                                </bdi>
                                <x-filament::badge :color="match ($event['source']) { 'maintenance' => 'warning', 'time-off' => 'info', default => 'success' }">
                                    {{ $sources[$event['source']] }} #{{ $event['id'] }}
                                </x-filament::badge>
                                <span class="flex-1 text-sm">{{ $event['title'] }}</span>
                                @if ($event['conflict'])
                                    <x-filament::badge color="danger">{{ __('full-calendar::operations.conflict') }}</x-filament::badge>
                                @endif
                                <x-filament::icon icon="heroicon-o-arrow-top-right-on-square" class="size-4 text-gray-400" />
                            </a>
                        @endforeach
                    </div>
                </x-filament::section>
            @empty
                <x-filament::section>{{ __('full-calendar::operations.empty') }}</x-filament::section>
            @endforelse
        </div>
        <aside>
            <x-filament::section :heading="__('full-calendar::operations.load')">
                <div class="space-y-4">
                    @forelse ($load as $resource => $totals)
                        @php([$kind, $number] = explode(':', $resource))
                        <div class="space-y-1">
                            <strong class="text-sm">{{ __('full-calendar::operations.'.$kind) }} #{{ $number }}</strong>
                            <p class="text-sm text-gray-500 dark:text-gray-400">{{ __('full-calendar::operations.summary', $totals) }}</p>
                        </div>
                    @empty
                        {{ __('full-calendar::operations.empty') }}
                    @endforelse
                    <p class="text-xs text-gray-500 dark:text-gray-400">{{ __('full-calendar::operations.note') }}</p>
                </div>
            </x-filament::section>
        </aside>
    </div>
</x-filament-panels::page>
