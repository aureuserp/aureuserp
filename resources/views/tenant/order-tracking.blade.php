<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" dir="{{ app()->isLocale('ar') ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex,nofollow">
    <title>{{ __('tenant-site.tracking.title', ['order' => $tracking->order_number]) }}</title>
    @vite(['resources/css/app.css'])
</head>
<body class="min-h-screen bg-slate-950 text-slate-100">
<main class="mx-auto flex min-h-screen max-w-3xl items-center px-4 py-10">
    <section class="w-full overflow-hidden rounded-3xl border border-white/10 bg-slate-900 shadow-2xl">
        <header class="bg-gradient-to-l from-emerald-500 to-teal-600 p-7 text-white">
            <p class="text-sm font-medium opacity-80">{{ __('tenant-site.tracking.order_number') }}</p>
            <h1 class="mt-1 text-3xl font-black">{{ $tracking->order_number }}</h1>
            <p id="updated-at" class="mt-3 text-sm opacity-80">{{ __('tenant-site.tracking.last_update') }} {{ $tracking->source_updated_at?->diffForHumans() }}</p>
        </header>
        <div class="p-6 sm:p-8">
            <div id="status-card" role="status" aria-live="polite" class="rounded-2xl border border-emerald-400/20 bg-emerald-400/10 p-5">
                <p class="text-sm text-emerald-300">{{ __('tenant-site.tracking.current_status') }}</p>
                <p id="current-status" class="mt-2 text-2xl font-bold">{{ __('tenant-site.tracking.statuses.'.$tracking->status) }}</p>
            </div>
            <ol id="timeline" class="mt-8 space-y-4">
                @foreach($tracking->events as $event)
                    <li class="flex gap-4">
                        <span class="mt-1 h-3 w-3 shrink-0 rounded-full bg-emerald-400 ring-4 ring-emerald-400/15"></span>
                        <div><p class="font-semibold">{{ __('tenant-site.tracking.statuses.'.$event->status) }}</p><time class="text-sm text-slate-400">{{ $event->occurred_at?->translatedFormat('d M Y, h:i A') }}</time></div>
                    </li>
                @endforeach
            </ol>
            <button id="sound-permission" type="button" class="mt-8 w-full rounded-xl bg-white px-4 py-3 font-bold text-slate-950 transition hover:bg-emerald-100">
                {{ __('tenant-site.tracking.enable_sound') }}
            </button>
            <p class="mt-3 text-center text-xs text-slate-500">{{ __('tenant-site.tracking.keep_open') }}</p>
            <p id="tracking-connection" role="status" aria-live="polite"></p>
        </div>
    </section>
</main>
<script>
    (() => {
        const labels = @json(__('tenant-site.tracking.statuses'));
        const statusUrl = @json(route('tenant.orders.track.status', ['token' => $token], false));
        const terminal = new Set(['delivered', 'cancelled']);
        const soundButton = document.getElementById('sound-permission');
        const connection = document.getElementById('tracking-connection');
        const timeline = document.getElementById('timeline');
        let version = @json((int) $tracking->version);
        let lastAlert = version;
        let current = @json($tracking->status);
        let refreshing = false;
        let stopped = terminal.has(current);
        let soundEnabled = false;
        let audioContext;

        soundButton.hidden = stopped;
        soundButton.addEventListener('click', async () => {
            try {
                const Audio = window.AudioContext || window.webkitAudioContext;
                if (!Audio) throw new Error();
                audioContext ??= new Audio();
                await audioContext.resume();
                soundEnabled = audioContext.state === 'running';
                if (!soundEnabled) throw new Error();
                soundButton.textContent = @json(__('tenant-site.tracking.sound_enabled'));
                if (current === 'ready_for_pickup') chime();
            } catch {
                soundButton.textContent = @json(__('tenant-site.tracking.sound_unavailable'));
            }
        });

        const chime = () => {
            if (!soundEnabled || !audioContext) return;
            [659, 784, 988].forEach((frequency, index) => {
                const oscillator = audioContext.createOscillator();
                const gain = audioContext.createGain();
                oscillator.frequency.value = frequency;
                gain.gain.setValueAtTime(0.16, audioContext.currentTime + index * 0.16);
                gain.gain.exponentialRampToValueAtTime(0.001, audioContext.currentTime + index * 0.16 + 0.35);
                oscillator.connect(gain).connect(audioContext.destination);
                oscillator.start(audioContext.currentTime + index * 0.16);
                oscillator.stop(audioContext.currentTime + index * 0.16 + 0.36);
            });
        };

        const refresh = async () => {
            if (document.hidden || refreshing || stopped) return;
            refreshing = true;
            try {
                const response = await fetch(statusUrl, { headers: { Accept: 'application/json' }, cache: 'no-store' });
                if (response.status === 404) {
                    stopped = true;
                    soundButton.hidden = true;
                    connection.textContent = @json(__('tenant-site.tracking.link_unavailable'));
                    return;
                }
                if (!response.ok) throw new Error();
                const data = await response.json();
                connection.textContent = '';
                if (data.version > version) {
                    version = data.version;
                    current = data.status;
                    document.getElementById('current-status').textContent = labels[data.status] ?? data.status;
                    if (data.updated_at) {
                        document.getElementById('updated-at').textContent = @json(__('tenant-site.tracking.last_update'))
                            + ' ' + new Date(data.updated_at).toLocaleString(document.documentElement.lang);
                    }
                    timeline.replaceChildren(...data.history.map(item => {
                        const row = document.createElement('li');
                        const title = document.createElement('p');
                        const time = document.createElement('time');
                        title.className = 'font-semibold';
                        time.className = 'text-sm text-slate-400';
                        title.textContent = labels[item.status] ?? item.status;
                        time.textContent = item.occurred_at ? new Date(item.occurred_at).toLocaleString(document.documentElement.lang) : '';
                        row.append(title, time);
                        return row;
                    }));
                    stopped = terminal.has(current);
                    soundButton.hidden = stopped;
                    if (!stopped && soundEnabled && data.alert_version > lastAlert) {
                        lastAlert = data.alert_version;
                        chime();
                    }
                }
            } catch {
                connection.textContent = @json(__('tenant-site.tracking.connection_lost'));
            } finally {
                refreshing = false;
            }
        };
        window.setInterval(refresh, 5000);
        window.addEventListener('online', refresh);
        document.addEventListener('visibilitychange', refresh);
    })();
</script>
</body>
</html>
