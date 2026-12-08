@php
    $templates = [
        'light'   => __('support::filament/clusters/manage-document-layout.templates.light'),
        'boxed'   => __('support::filament/clusters/manage-document-layout.templates.boxed'),
        'bold'    => __('support::filament/clusters/manage-document-layout.templates.bold'),
        'striped' => __('support::filament/clusters/manage-document-layout.templates.striped'),
        'bubble'  => __('support::filament/clusters/manage-document-layout.templates.bubble'),
        'wave'    => __('support::filament/clusters/manage-document-layout.templates.wave'),
        'folder'  => __('support::filament/clusters/manage-document-layout.templates.folder'),
    ];
@endphp

<div class="grid grid-cols-3 gap-2.5 sm:grid-cols-4">
    @foreach ($templates as $key => $label)
        <button
            type="button"
            wire:click="selectTemplate('{{ $key }}')"
            @class([
                'group flex flex-col gap-2 rounded-xl border p-1.5 text-left transition',
                'border-primary-500 ring-2 ring-primary-500/40' => $selected === $key,
                'border-gray-200 hover:border-gray-300 dark:border-white/10 dark:hover:border-white/20' => $selected !== $key,
            ])
        >
            <span class="relative block h-[84px] w-full overflow-hidden rounded-lg border border-gray-100 bg-white dark:border-white/10">
                {{-- Header --}}
                @switch($key)
                    @case('wave')
                        <span class="absolute inset-x-0 top-0 h-9 bg-primary-100 dark:bg-primary-500/25" style="border-bottom-left-radius: 50% 10px; border-bottom-right-radius: 50% 10px;"></span>
                        <span class="relative flex items-start justify-between px-2.5 pt-2">
                            <span class="h-2.5 w-9 rounded bg-primary-500/70"></span>
                            <span class="flex flex-col items-end gap-0.5">
                                <span class="h-1 w-8 rounded-sm bg-gray-300"></span>
                                <span class="h-1 w-6 rounded-sm bg-gray-300"></span>
                            </span>
                        </span>
                    @break

                    @case('folder')
                        <span class="relative flex items-start justify-between bg-primary-100 px-2.5 pb-3 pt-2.5 dark:bg-primary-500/25" style="clip-path: polygon(0 0, 100% 0, 100% 58%, 70% 100%, 0 100%);">
                            <span class="h-2.5 w-9 rounded bg-primary-500/70"></span>
                            <span class="flex flex-col items-end gap-0.5">
                                <span class="h-1 w-8 rounded-sm bg-gray-400"></span>
                                <span class="h-1 w-6 rounded-sm bg-gray-400"></span>
                            </span>
                        </span>
                    @break

                    @case('bubble')
                        <span class="absolute -right-5 -top-5 h-16 w-16 rounded-full bg-primary-100 dark:bg-primary-500/25"></span>
                        <span class="absolute -bottom-6 -left-5 h-16 w-16 rounded-full bg-primary-100 dark:bg-primary-500/20"></span>
                        <span class="relative flex items-start justify-between px-2.5 pt-2.5">
                            <span class="h-2.5 w-9 rounded bg-primary-500/70"></span>
                            <span class="flex flex-col items-end gap-0.5">
                                <span class="h-1 w-8 rounded-sm bg-gray-300"></span>
                                <span class="h-1 w-6 rounded-sm bg-gray-300"></span>
                            </span>
                        </span>
                    @break

                    @case('bold')
                        <span class="flex items-end justify-between px-2.5 pt-2.5">
                            <span class="h-3 w-12 rounded-sm bg-gray-800 dark:bg-gray-200"></span>
                            <span class="flex flex-col items-end gap-0.5">
                                <span class="h-1 w-8 rounded-sm bg-gray-400"></span>
                                <span class="h-1 w-6 rounded-sm bg-gray-400"></span>
                            </span>
                        </span>
                    @break

                    @default
                        <span class="mx-2.5 mt-2.5 flex items-start justify-between border-b-2 border-primary-500 pb-1.5">
                            <span class="h-2.5 w-9 rounded bg-primary-500/70"></span>
                            <span class="flex flex-col items-end gap-0.5">
                                <span class="h-1 w-8 rounded-sm bg-gray-300"></span>
                                <span class="h-1 w-6 rounded-sm bg-gray-300"></span>
                            </span>
                        </span>
                @endswitch

                {{-- Body --}}
                <span class="relative block px-2.5 {{ $key === 'wave' || $key === 'bubble' || $key === 'folder' ? 'pt-2' : 'pt-2.5' }}">
                    @if ($key === 'folder')
                        <span class="mb-1.5 ml-auto block h-1.5 w-12 rounded-sm bg-primary-500/70"></span>
                    @else
                        <span class="mb-1.5 block h-1.5 w-10 rounded-sm bg-primary-500/60"></span>
                    @endif

                    <span class="block overflow-hidden rounded-sm {{ $key === 'boxed' ? 'border border-gray-300' : '' }}">
                        <span class="flex h-2.5 items-center {{ $key === 'striped' ? 'border-b border-gray-200' : 'bg-primary-600' }} {{ $key === 'boxed' ? 'border-b border-gray-300' : '' }}"></span>

                        @foreach ([0, 1] as $row)
                            <span @class([
                                'flex h-2 items-center',
                                'bg-gray-100 dark:bg-white/10' => $key === 'striped' && $row % 2 === 0,
                                'border-b border-gray-200 dark:border-white/10' => $key === 'boxed',
                            ])>
                                <span class="mx-1.5 h-0.5 w-full rounded-sm bg-gray-200 dark:bg-white/10"></span>
                            </span>
                        @endforeach
                    </span>
                </span>
            </span>

            <span @class([
                'px-1 text-xs font-medium',
                'text-primary-600 dark:text-primary-400' => $selected === $key,
                'text-gray-600 dark:text-gray-300' => $selected !== $key,
            ])>{{ $label }}</span>
        </button>
    @endforeach
</div>
