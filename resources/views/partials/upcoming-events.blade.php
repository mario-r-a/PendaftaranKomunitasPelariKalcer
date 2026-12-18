{{-- Daftar event mendatang. Dirender di landing page dan dimuat ulang lewat /acara/mendatang saat Supabase Realtime memberi sinyal. --}}
@if ($events->isEmpty())
    <div class="rounded-xl border-4 border-dashed border-white bg-white/50 px-6 py-14 text-center">
        <p class="font-display text-2xl font-extrabold">Belum ada event terjadwal</p>
        <p class="mt-1 text-ink/70">Jadwal berikutnya muncul di sini begitu admin menambahkannya.</p>
    </div>
@else
    <ul class="space-y-4">
        @foreach ($events as $event)
            <li class="flex items-center gap-4 rounded-xl bg-white p-4 shadow-lg shadow-signal/15 sm:gap-6 sm:p-5">
                <div class="flex h-20 w-20 shrink-0 -rotate-3 flex-col items-center justify-center rounded-xl bg-signal text-ink shadow-md shadow-signal/30">
                    <span class="font-display text-3xl font-extrabold leading-none">{{ $event->event_date->format('j') }}</span>
                    <span class="mt-1 text-xs font-extrabold uppercase tracking-wider">{{ $event->event_date->copy()->settings(['locale' => 'id'])->translatedFormat('M') }}</span>
                </div>

                <div class="min-w-0 flex-1">
                    <h3 class="font-display text-xl font-extrabold leading-snug sm:text-2xl">{{ $event->title }}</h3>
                    <p class="mt-0.5 text-sm text-ink/70">
                        {{ $event->event_date->format('H.i') }} WIB &middot; {{ $event->location }}
                    </p>
                    @if ($event->description)
                        <p class="mt-1 hidden text-sm text-ink/60 sm:line-clamp-1 sm:block">{{ $event->description }}</p>
                    @endif
                </div>

                <div class="shrink-0 text-right">
                    <span class="inline-block rounded-lg bg-sun px-4 py-1.5 font-display text-base font-extrabold">{{ $event->kategori_lari }}</span>
                    <p class="mt-1.5 text-xs text-ink/65">Kuota <span class="font-extrabold tabular-nums">{{ $event->quota }}</span></p>
                </div>
            </li>
        @endforeach
    </ul>
@endif
