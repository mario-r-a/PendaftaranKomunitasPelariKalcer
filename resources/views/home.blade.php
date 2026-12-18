<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Komunitas Pelari Kalcer — Daftar Sekarang</title>
    <link rel="icon" href="/favicon.ico?v=2" sizes="any">
    <link rel="icon" href="/favicon.svg?v=2" type="image/svg+xml">
    <link rel="icon" href="/favicon-32.png?v=2" type="image/png" sizes="32x32">
    <link rel="icon" href="/favicon-192.png?v=2" type="image/png" sizes="192x192">
    <link rel="apple-touch-icon" href="/apple-touch-icon.png?v=2">
    <meta name="theme-color" content="#FFFCF2">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Nunito', 'ui-sans-serif', 'system-ui', 'sans-serif'],
                        display: ['Nunito', 'ui-sans-serif', 'sans-serif'],
                    },
                    colors: {
                        ink: '#34200F',
                        snow: '#FFFCF2',
                        sun: '#FFD93D',
                        sunny: '#FFE680',
                        butter: '#FFF4B8',
                        signal: '#FF8A1F',
                        ember: '#D94F00',
                        leaf: '#3FA34D',
                    },
                },
            },
        };
    </script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        ::selection { background: #FFD93D; color: #34200F; }
        html { scrollbar-color: #FF8A1F #FFFCF2; }
        body { overflow-x: clip; }
        input, select, textarea { caret-color: #FF8A1F; }
        select {
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 20 20'%3E%3Cpath stroke='%2334200F' stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='M6 8l4 4 4-4'/%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 1rem center;
            background-size: 1.25em;
            -webkit-appearance: none;
            appearance: none;
        }
        /* Satu momen bergerak: foto "memantul" masuk, lalu diam */
        @keyframes pop { 0% { opacity: 0; transform: translateY(24px) rotate(-6deg) scale(.94); } 70% { transform: translateY(-4px) rotate(-1deg) scale(1.01); } 100% { opacity: 1; transform: rotate(-2deg); } }
        @keyframes rise { from { opacity: 0; transform: translateY(14px); } to { opacity: 1; transform: none; } }
        @keyframes marquee { from { transform: translateX(0); } to { transform: translateX(-50%); } }
        @keyframes kenburns { from { transform: scale(1.02); } to { transform: scale(1.14) translate(-1.5%, 1%); } }
        .kenburns { animation: kenburns 22s ease-in-out infinite alternate; }
        .hero-photo { clip-path: polygon(0 0, 100% 0, 100% 100%, 0 100%); }
        @media (min-width: 1024px) { .hero-photo { clip-path: polygon(16% 0, 100% 0, 100% 100%, 0 100%); } }
        .finish { background: repeating-conic-gradient(#34200F 0 25%, #fff 0 50%) 0 0 / 14px 14px; }
        #kalci-say { transition: opacity .35s ease, transform .35s ease; }
        #kalci-say.hide { opacity: 0; transform: translateX(8px); }
        .pop { animation: pop .9s cubic-bezier(.34,1.4,.64,1) .15s both; }
        .rise { animation: rise .7s cubic-bezier(.16,1,.3,1) both; }
        .rise-2 { animation-delay: .1s; }
        .rise-3 { animation-delay: .2s; }
        .marquee-track { display: flex; width: max-content; animation: marquee 28s linear infinite; }
        @media (prefers-reduced-motion: reduce) { .pop, .rise, .kenburns, .marquee-track { animation: none; } .pop { transform: rotate(-2deg); } html { scroll-behavior: auto; } }
    </style>
</head>
<body class="bg-snow font-sans text-ink antialiased">

    @php
        $input = 'w-full rounded-lg border-2 border-ink/15 bg-white px-4 py-3.5 text-base font-medium text-ink placeholder-ink/40 transition hover:border-signal/60 focus:border-signal focus:outline-none focus:ring-4 focus:ring-sun/60';
        $inputError = '!border-red-500 ring-4 ring-red-500/10';
    @endphp

    {{-- NAVBAR --}}
    <header class="fixed inset-x-0 top-0 z-40 bg-white/85 backdrop-blur">
        <div class="mx-auto flex h-16 max-w-6xl items-center justify-between px-5 sm:px-8">
            <a href="{{ route('home') }}" class="flex items-center gap-2.5 font-display text-2xl font-extrabold tracking-tight">
                <img src="{{ asset('logo.svg') }}" alt="" class="h-10 w-10">
                Pelari Kalcer
            </a>
            <nav class="flex items-center gap-1 text-sm font-bold text-ink/75">
                <a href="#event" class="hidden rounded-lg px-4 py-2 hover:bg-butter hover:text-ink sm:block">Jadwal</a>
                <a href="#tentang" class="hidden rounded-lg px-4 py-2 hover:bg-butter hover:text-ink sm:block">Tentang</a>
                <a href="#kategori" class="hidden rounded-lg px-4 py-2 hover:bg-butter hover:text-ink sm:block">Kategori</a>
                @auth
                    <a href="{{ route('akun') }}" data-test="nav-account" class="ml-1 rounded-lg px-4 py-2 hover:bg-butter hover:text-ink">Akunku</a>
                @else
                    <a href="{{ route('login') }}" data-test="nav-login" class="ml-1 rounded-lg px-4 py-2 hover:bg-butter hover:text-ink">Masuk</a>
                @endauth
                <a href="#daftar" class="ml-2 rounded-lg bg-signal px-5 py-2.5 font-extrabold text-ink shadow-md shadow-signal/30 transition hover:-translate-y-0.5 hover:bg-sun">Daftar</a>
            </nav>
        </div>
    </header>

    <main>
        {{-- HERO: satu pesan, satu tombol; foto hangat menempel di sisi kanan --}}
        <section data-kalci="Halo, aku Kalci! Selamat datang di Pelari Kalcer." class="relative overflow-hidden bg-gradient-to-br from-sun to-sun">
            <div class="relative z-10 mx-auto grid max-w-6xl items-center px-5 pb-12 pt-28 min-h-[100svh] sm:px-8 lg:pb-28">
                <div class="lg:max-w-[52%]">
                    <h1 class="rise font-display text-5xl font-extrabold leading-[1.05] tracking-tight sm:text-6xl lg:text-7xl">
                        Komunitas lari
                        <span class="mt-2 inline-block -rotate-1 rounded-xl bg-white px-4 py-1 text-ember shadow-lg shadow-ember/20">gratis</span>
                        untuk semua level.
                    </h1>

                    <p class="rise rise-2 mt-7 max-w-md text-xl leading-relaxed text-ink/85">
                        Dari 5K pertamamu sampai full marathon, lari bareng kami di empat kota.
                    </p>

                    <div class="rise rise-3 mt-9 flex flex-wrap items-center gap-x-6 gap-y-4">
                        <a href="#daftar" class="rounded-lg bg-ink px-9 py-4 text-lg font-extrabold text-white shadow-xl shadow-ink/30 transition hover:-translate-y-0.5 hover:bg-white hover:text-ink">Daftar gratis</a>

                        {{-- Counter live lewat Supabase Realtime --}}
                        <p class="flex items-center gap-2.5 text-base text-ink/85">
                            <span class="relative flex h-3 w-3">
                                <span class="absolute inline-flex h-full w-full animate-ping rounded-full bg-leaf opacity-70"></span>
                                <span class="relative inline-flex h-3 w-3 rounded-full bg-leaf ring-2 ring-white"></span>
                            </span>
                            <span><span id="member-count" class="font-display text-xl font-extrabold tabular-nums">{{ $memberCount }}</span> pelari sudah bergabung</span>
                        </p>
                    </div>
                </div>
            </div>

            {{-- Foto: ditinted hangat supaya senada dengan latar, dipotong diagonal --}}
            <div class="hero-photo relative -mt-6 h-72 overflow-hidden sm:h-96 lg:absolute lg:inset-y-0 lg:right-0 lg:mt-0 lg:h-auto lg:w-[50%]">
                <img src="{{ asset('images/hero.jpg') }}" alt="Kaki para pelari Kalcer berlari bersama di pagi hari"
                     class="kenburns h-full w-full object-cover">
                <div class="absolute inset-0 bg-signal/45 mix-blend-multiply" aria-hidden="true"></div>
                <div class="absolute inset-0 bg-gradient-to-r from-sun/60 via-transparent to-transparent" aria-hidden="true"></div>
            </div>

            <svg class="pointer-events-none absolute inset-x-0 bottom-0 z-10 block w-full text-butter" viewBox="0 0 1440 80" preserveAspectRatio="none" aria-hidden="true">
                <path fill="currentColor" d="M0 80V30L1440 72v8z"/>
            </svg>
            {{-- Pita teks berjalan di atas garis miring (kemiringan = 42/1440, sama dengan pembagi; sisi bawah pita menempel di garis, jadi tidak terpotong di kanan) --}}
            <div class="pointer-events-none absolute inset-x-0 bottom-0 z-10 w-full" style="aspect-ratio:1440/80" aria-hidden="true">
                <div class="absolute -left-[5%] w-[110%] overflow-hidden bg-ink py-1.5 text-sun shadow-lg sm:py-2" style="top:63.75%;transform:translateY(-100%) rotate(1.67deg)">
                    <div class="marquee-track text-xs font-extrabold uppercase tracking-[.2em] sm:text-sm">
                        @for ($i = 0; $i < 2; $i++)
                            <div class="flex shrink-0 items-center">
                                @for ($n = 0; $n < 6; $n++)
                                    <span class="px-5">Panggil kita Pelari Kalcer</span><span class="text-signal">&#9679;</span>
                                @endfor
                            </div>
                        @endfor
                    </div>
                </div>
            </div>
        </section>

        {{-- JADWAL (realtime) --}}
        <section id="event" data-km="5K" data-kalci="Jadwal baru muncul di sini otomatis, tanpa refresh lho!" class="bg-butter pt-6">
            <div class="mx-auto max-w-4xl px-5 sm:px-8">
                <div class="mb-10 flex flex-wrap items-end justify-between gap-4">
                    <div>
                        <h2 class="font-display text-4xl font-extrabold tracking-tight sm:text-5xl">Jadwal lari berikutnya</h2>
                        <p class="mt-2 text-lg text-ink/75">Ikut satu, atau ikut semuanya!</p>
                    </div>
                    <p class="flex items-center gap-2 rounded-lg bg-white px-4 py-2 text-sm font-bold shadow-sm">
                        <span class="h-2.5 w-2.5 rounded-full bg-leaf"></span> Diperbarui otomatis
                    </p>
                </div>

                <div id="upcoming-events">
                    @include('partials.upcoming-events')
                </div>
            </div>
            <svg class="mt-20 block w-full text-white sm:mt-28" viewBox="0 0 1440 80" preserveAspectRatio="none" aria-hidden="true" style="margin-bottom:-1px">
                <path fill="currentColor" d="M0 72L1440 30v50H0z"/>
            </svg>
        </section>

        {{-- TENTANG --}}
        <section id="tentang" data-km="10K" data-kalci="Semua level boleh ikut. Aku juga masih belajar lari kok!" class="bg-white">
            <div class="mx-auto max-w-6xl px-5 py-16 sm:px-8 sm:py-24">
                <div class="mx-auto max-w-2xl text-center">
                    <h2 class="font-display text-4xl font-extrabold leading-[1.1] tracking-tight sm:text-5xl">Lebih dari sekadar komunitas lari</h2>
                    <p class="mt-4 text-lg leading-relaxed text-ink/75">Pelari Kalcer lahir dari ide sederhana: berlari lebih seru kalau dilakukan bareng-bareng.</p>
                </div>

                <ul class="mt-14 grid gap-x-8 gap-y-12 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ([
                        ['Latihan rutin', 'Sesi lari bersama setiap akhir pekan. Dari pace santai sampai tempo cepat, semua disambut.', 'M12 3v2m0 14v2M3 12h2m14 0h2M5.6 5.6l1.4 1.4m10 10l1.4 1.4m0-12.8L17 7M7 17l-1.4 1.4M12 8a4 4 0 100 8 4 4 0 000-8z', 'bg-sun'],
                        ['Rute pilihan', 'Rute berganti tiap minggu: taman kota, tepi sungai, sampai jalur pegunungan.', 'M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0116 0zM12 7a3 3 0 100 6 3 3 0 000-6z', 'bg-signal'],
                        ['Event dan lomba', 'Fun run bulanan, race series, dan charity run yang bisa kamu ikuti.', 'M4 15s1-1 4-1 5 2 8 2 4-1 4-1V3s-1 1-4 1-5-2-8-2-4 1-4 1zM4 22v-7', 'bg-sun'],
                        ['Komunitas inklusif', 'Pemula sampai veteran punya tempat yang sama. Tidak ada yang tertinggal sendirian.', 'M20.8 4.6a5.5 5.5 0 00-7.8 0L12 5.7l-1-1.1a5.5 5.5 0 00-7.8 7.8l1 1.1L12 21.2l7.8-7.7 1-1.1a5.5 5.5 0 000-7.8z', 'bg-signal'],
                        ['Pantau progres', 'Grup WhatsApp, leaderboard, dan tips mingguan dari pelatih berpengalaman.', 'M23 6l-9.5 9.5-5-5L1 18M17 6h6v6', 'bg-sun'],
                        ['Empat kota', 'Jakarta, Bandung, Surabaya, dan Yogyakarta. Pindah kota? Komunitas tetap ada.', 'M12 2a10 10 0 100 20 10 10 0 000-20zM2 12h20M12 2a15.3 15.3 0 014 10 15.3 15.3 0 01-4 10 15.3 15.3 0 01-4-10 15.3 15.3 0 014-10z', 'bg-signal'],
                    ] as [$title, $desc, $icon, $bg])
                        <li class="text-center">
                            <span class="mx-auto flex h-16 w-16 items-center justify-center rounded-xl {{ $bg }} shadow-lg shadow-signal/25 -rotate-3">
                                <svg class="h-8 w-8 text-ink" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="{{ $icon }}"/></svg>
                            </span>
                            <h3 class="mt-5 font-display text-2xl font-extrabold">{{ $title }}</h3>
                            <p class="mx-auto mt-2 max-w-xs leading-relaxed text-ink/70">{{ $desc }}</p>
                        </li>
                    @endforeach
                </ul>
            </div>
        </section>

        {{-- KATEGORI: panjang jalur sebanding dengan jarak --}}
        <section id="kategori" data-km="21K" data-kalci="Mulai dari 5K dulu juga sudah keren!" class="bg-white px-3 pb-6 sm:px-6">
            <div class="mx-auto max-w-6xl rounded-xl bg-gradient-to-br from-signal to-sun px-5 py-16 sm:px-12 sm:py-20">
                <h2 class="font-display text-4xl font-extrabold tracking-tight sm:text-5xl">Pilih jarakmu</h2>
                <p class="mt-3 max-w-md text-lg text-ink/85">Empat kategori untuk semua level. Makin panjang jalurnya, makin jauh jaraknya.</p>

                <div class="mt-10 space-y-3">
                    @foreach ([
                        ['5K', 5, 'Pemula', 'Cocok untuk yang baru mulai. Temukan ritme larimu.'],
                        ['10K', 10, 'Menengah', 'Tingkatkan endurance dan kejar target waktumu.'],
                        ['21K', 21, 'Lanjutan', 'Half marathon: setengah perjalanan, dua kali kebanggaan.'],
                        ['42K', 42, 'Elite', 'Full marathon: puncak pencapaian seorang pelari.'],
                    ] as [$dist, $km, $level, $desc])
                        <div class="w-full rounded-lg bg-white px-6 py-4 shadow-lg shadow-ember/20 sm:w-[var(--w)] sm:px-8" style="--w: {{ round(42 + $km / 42 * 58) }}%;">
                            <div class="flex items-center gap-4 sm:gap-6">
                                <span style="min-width:2.1em" class="shrink-0 font-display text-4xl font-extrabold leading-none text-ember sm:text-5xl">{{ $dist }}</span>
                                <div class="min-w-0">
                                    <p class="font-display text-lg font-extrabold leading-tight">{{ $level }}</p>
                                    <p class="text-sm leading-snug text-ink/70">{{ $desc }}</p>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>

        {{-- DAFTAR --}}
        <section id="daftar" data-km="42K" data-kalci="Tinggal isi form ini, aku tunggu di garis start!" class="relative overflow-hidden bg-white px-5 py-20 sm:px-8 sm:py-28">

            <div class="relative mx-auto grid max-w-6xl gap-12 lg:grid-cols-[0.85fr_1fr] lg:gap-20">
                <div class="lg:sticky lg:top-28 lg:self-start">
                    <h2 class="font-display text-4xl font-extrabold leading-[1.1] tracking-tight sm:text-5xl">Siap berlari bareng kami?</h2>
                    <p class="mt-5 max-w-sm text-lg leading-relaxed text-ink/75">Isi formulir singkat ini. Konfirmasi dikirim ke emailmu.</p>

                    <ul class="mt-8 space-y-3 font-bold">
                        @foreach (['Pendaftaran gratis', 'Konfirmasi lewat email', 'Data tidak dijual atau dibagikan'] as $point)
                            <li class="flex items-center gap-3">
                                <span class="flex h-7 w-7 items-center justify-center rounded-lg bg-sun">
                                    <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="3.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                                </span>
                                {{ $point }}
                            </li>
                        @endforeach
                    </ul>

                </div>

                <div>
                    @if ($errors->any())
                        <div id="form-error-alert" role="alert" class="mb-6 rounded-xl border-2 border-red-300 bg-red-50 p-5 text-red-800">
                            <p class="font-display text-xl font-extrabold">Pendaftaran belum terkirim</p>
                            <ul class="mt-2 list-disc space-y-1 pl-5 text-sm font-medium">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('registration.store') }}" method="POST" class="space-y-5 rounded-lg border-4 border-sun bg-white p-6 shadow-2xl shadow-signal/20 sm:p-9">
                        @csrf

                        <div>
                            <label for="name" class="mb-2 block font-display text-lg font-extrabold">Nama lengkap <span class="text-ember" aria-hidden="true">*</span></label>
                            <input type="text" id="name" name="name" value="{{ old('name') }}" required placeholder="Contoh: Budi Santoso" autocomplete="name" maxlength="255"
                                   class="{{ $input }} @error('name') {{ $inputError }} @enderror">
                            @error('name')<p class="mt-1.5 text-sm font-bold text-red-600">{{ $message }}</p>@enderror
                        </div>

                        <div>
                            <label for="email" class="mb-2 block font-display text-lg font-extrabold">Email <span class="text-ember" aria-hidden="true">*</span></label>
                            <input type="email" id="email" name="email" value="{{ old('email') }}" required placeholder="Contoh: budi@email.com" autocomplete="email" maxlength="255"
                                   class="{{ $input }} @error('email') {{ $inputError }} @enderror">
                            @error('email')<p class="mt-1.5 text-sm font-bold text-red-600">{{ $message }}</p>@enderror
                        </div>

                        <div>
                            <label for="phone" class="mb-2 block font-display text-lg font-extrabold">Nomor WhatsApp / telepon <span class="text-ember" aria-hidden="true">*</span></label>
                            <input type="tel" id="phone" name="phone" value="{{ old('phone') }}" required placeholder="Contoh: 08123456789" autocomplete="tel" inputmode="numeric" pattern="\+?[0-9]{8,15}" minlength="8" maxlength="16" title="Hanya angka, 8–15 digit (boleh diawali +)" oninput="this.value=this.value.replace(/(?!^\+)[^0-9]/g,'')"
                                   class="{{ $input }} @error('phone') {{ $inputError }} @enderror">
                            @error('phone')<p class="mt-1.5 text-sm font-bold text-red-600">{{ $message }}</p>@enderror
                        </div>

                        <div>
                            <label for="kategori_lari" class="mb-2 block font-display text-lg font-extrabold">Kategori lari favorit <span class="text-ember" aria-hidden="true">*</span></label>
                            <select id="kategori_lari" name="kategori_lari" required class="{{ $input }} pr-11 @error('kategori_lari') {{ $inputError }} @enderror">
                                <option value="" disabled {{ old('kategori_lari') ? '' : 'selected' }}>Pilih kategori</option>
                                @foreach (\App\Models\Event::KATEGORI as $kategori)
                                    <option value="{{ $kategori }}" {{ old('kategori_lari') === $kategori ? 'selected' : '' }}>{{ $kategori }}</option>
                                @endforeach
                            </select>
                            @error('kategori_lari')<p class="mt-1.5 text-sm font-bold text-red-600">{{ $message }}</p>@enderror
                        </div>

                        <fieldset>
                            <legend class="mb-2 block font-display text-lg font-extrabold">Level pengalaman <span class="text-ember" aria-hidden="true">*</span></legend>
                            <div class="grid gap-2.5 sm:grid-cols-3">
                                @foreach ([['Pemula', '< 1 tahun'], ['Menengah', '1–3 tahun'], ['Berpengalaman', '> 3 tahun']] as [$value, $desc])
                                    <label class="cursor-pointer">
                                        <input type="radio" name="level_pengalaman" value="{{ $value }}" required class="peer sr-only"
                                               {{ old('level_pengalaman') === $value ? 'checked' : '' }}>
                                        <span class="flex items-center justify-between rounded-lg border-2 border-ink/15 bg-white px-4 py-3 transition hover:border-signal/60 peer-checked:border-signal peer-checked:bg-sunny peer-checked:ring-4 peer-checked:ring-sun/60 peer-focus-visible:ring-4 peer-focus-visible:ring-signal/40 sm:flex-col sm:justify-center sm:px-2 sm:text-center">
                                            <span class="text-sm font-extrabold">{{ $value }}</span>
                                            <span class="text-xs font-semibold text-ink/60">{{ $desc }}</span>
                                        </span>
                                    </label>
                                @endforeach
                            </div>
                            @error('level_pengalaman')<p class="mt-1.5 text-sm font-bold text-red-600">{{ $message }}</p>@enderror
                        </fieldset>

                        <button type="submit" class="w-full rounded-lg bg-signal py-4 font-display text-xl font-extrabold text-ink shadow-lg shadow-signal/40 transition hover:-translate-y-0.5 hover:bg-sun focus:outline-none focus:ring-4 focus:ring-sun/70">
                            Daftar sekarang
                        </button>
                    </form>
                </div>
            </div>
        </section>
    </main>

    <footer class="rounded-t-2xl bg-sun py-10">
        <div class="mx-auto flex max-w-6xl flex-col items-center justify-between gap-4 px-5 text-sm font-semibold text-ink/75 sm:flex-row sm:px-8">
            <a href="{{ route('home') }}" class="flex items-center gap-2 font-display text-xl font-extrabold text-ink">
                <img src="{{ asset('logo.svg') }}" alt="" class="h-9 w-9">
                Pelari Kalcer
            </a>
            <p>&copy; {{ date('Y') }} Komunitas Pelari Kalcer</p>
        </div>
    </footer>

    {{-- Toast pendaftar baru (diisi landing-realtime.ts) --}}
    <div id="join-toasts" aria-live="polite" class="pointer-events-none fixed bottom-5 left-5 z-50 flex flex-col gap-2"></div>

    @if ($supabaseUrl && $supabaseKey)
        <div id="realtime-config" hidden
             data-url="{{ $supabaseUrl }}" data-key="{{ $supabaseKey }}"
             data-events-url="{{ route('events.upcoming') }}"></div>
        @vite('resources/js/landing-realtime.ts')
    @endif

    @if ($errors->any())
        <script>
            window.addEventListener('DOMContentLoaded', () => document.getElementById('daftar')?.scrollIntoView({ behavior: 'smooth' }));
        </script>
    @endif
    {{-- Lintasan lari: digambar di dalam halaman, berkelok seperti trek stadion (kanan, turun, kiri, turun, ...).
         Kalci berlari di lintasan ini mengikuti scroll. Hanya tampil di layar lebar yang punya ruang di tepi. --}}
    <div id="track" class="pointer-events-none absolute left-0 top-0 z-20 hidden w-full" aria-hidden="true">
        <svg id="track-svg" class="absolute left-0 top-0" fill="none"></svg>
        <div id="track-marks"></div>
        <div id="kalci" class="absolute left-0 top-0 w-[56px] will-change-transform">
            <div id="kalci-say" class="hide absolute bottom-full left-1/2 mb-1 w-max max-w-[12rem] -translate-x-1/2 rounded-xl bg-white px-4 py-3 text-sm font-bold leading-snug text-ink shadow-lg shadow-ink/15 ring-1 ring-ink/5">
                <span class="kalci-text"></span>
                <span id="kalci-tail" class="absolute -bottom-1.5 left-1/2 h-3 w-3 -translate-x-1/2 rotate-45 bg-white" style="clip-path: polygon(100% 0, 100% 100%, 0 100%)"></span>
            </div>
            @include('partials.mascot', ['class' => 'w-full'])
        </div>
    </div>
    <script>
        (() => {
            const track = document.getElementById('track');
            const svg = document.getElementById('track-svg');
            const marks = document.getElementById('track-marks');
            const kalci = document.getElementById('kalci');
            const bubble = document.getElementById('kalci-say');
            const say = bubble.querySelector('.kalci-text');
            const reduce = matchMedia('(prefers-reduced-motion: reduce)').matches;
            const NS = 'http://www.w3.org/2000/svg';
            const R = 26;
            let path = null, total = 0, knots = [], enabled = false;
            let cur = 0, last = scrollY, walkTimer, bubbleTimer;

            const docY = (el, edge) => el.getBoundingClientRect()[edge] + scrollY;
            const mk = (cls, css, text) => { const d = document.createElement('span'); d.className = cls; Object.assign(d.style, css); if (text) d.textContent = text; marks.appendChild(d); return d; };

            function build() {
                const W = document.documentElement.clientWidth;
                const H = document.documentElement.scrollHeight;
                const margin = (W - 1152) / 2;
                enabled = margin >= 64;
                track.classList.toggle('hidden', !enabled);
                if (!enabled) return;

                const sec = (sel) => document.querySelector(sel);
                const hero = sec('main > section');
                const xL = margin / 2, xR = W - margin / 2;
                const x0 = document.querySelector('h1').getBoundingClientRect().left;
                const y = [
                    docY(hero, 'bottom') - 104,
                    docY(sec('#event'), 'bottom') - 112,
                    docY(sec('#tentang'), 'bottom') - 40,
                    docY(sec('#kategori'), 'bottom') - 24,
                ];
                const yEnd = docY(sec('#daftar'), 'bottom') - 90;

                // Tanpa garis: Kalci hanya berjalan turun di margin kanan, kecil dan tenang.
                const top = 140, bottom = H - 120;
                svg.setAttribute('width', W); svg.setAttribute('height', H);
                svg.innerHTML = '';
                path = document.createElementNS(NS, 'path');
                path.setAttribute('d', `M${xR} ${top} V${bottom}`);
                total = bottom - top;
                marks.innerHTML = '';
                knots = [[-1e9, 0], [innerHeight * 0.55, 0], [H - innerHeight * 0.45, total], [1e9, total]];
            }

            const lenAt = (ya) => {
                for (let i = 1; i < knots.length; i++) {
                    if (ya <= knots[i][0]) {
                        const [y0, l0] = knots[i - 1], [y1, l1] = knots[i];
                        return y1 === y0 ? l1 : l0 + (l1 - l0) * Math.max(0, Math.min(1, (ya - y0) / (y1 - y0)));
                    }
                }
                return total;
            };

            function tick() {
                if (enabled && path) {
                    const goal = lenAt(scrollY + innerHeight * 0.55);
                    cur = reduce ? goal : cur + (goal - cur) * 0.12;
                    const pt = path.getPointAtLength(Math.max(0, Math.min(total, cur)));
                    kalci.style.transform = `translate3d(${(pt.x - kalci.offsetWidth / 2).toFixed(1)}px, ${(pt.y - kalci.offsetHeight + 10).toFixed(1)}px, 0)`;
                    if (Math.abs(goal - cur) > 1.5) {
                        kalci.classList.add('walking');
                        clearTimeout(walkTimer);
                        walkTimer = setTimeout(() => kalci.classList.remove('walking'), 160);
                    }
                    // Dekat puncak halaman balon ditaruh di bawah Kalci supaya tidak tertutup navbar.
                    const vy = pt.y - kalci.offsetHeight + 10 - scrollY;
                    const below = vy < bubble.offsetHeight + 110;
                    bubble.style.bottom = below ? 'auto' : '100%';
                    bubble.style.top = below ? '100%' : 'auto';
                    bubble.style.marginTop = below ? '4px' : '0';
                    bubble.style.marginBottom = below ? '0' : '4px';
                    const tail = document.getElementById('kalci-tail');
                    tail.style.top = below ? '-6px' : 'auto';
                    tail.style.bottom = below ? 'auto' : '-6px';
                    tail.style.clipPath = below ? 'polygon(0 0, 100% 0, 0 100%)' : 'polygon(100% 0, 100% 100%, 0 100%)';
                    // Jaga balon kata tetap di dalam layar.
                    const W = document.documentElement.clientWidth;
                    const bw = bubble.offsetWidth, cx = pt.x;
                    bubble.style.marginLeft = (Math.max(0, 8 - (cx - bw / 2)) + Math.min(0, (W - 8) - (cx + bw / 2))) + 'px';
                }
                requestAnimationFrame(tick);
            }

            let t;
            const rebuild = () => { clearTimeout(t); t = setTimeout(build, 120); };
            addEventListener('load', build);
            addEventListener('resize', rebuild);
            new ResizeObserver(rebuild).observe(document.body);
            build();
            tick();

            const speak = (text) => {
                say.textContent = text;
                bubble.classList.remove('hide');
                clearTimeout(bubbleTimer);
                bubbleTimer = setTimeout(() => bubble.classList.add('hide'), 4500);
            };
            const io = new IntersectionObserver((entries) => {
                entries.forEach((e) => { if (e.isIntersecting) speak(e.target.dataset.kalci); });
            }, { rootMargin: '-40% 0px -40% 0px' });
            document.querySelectorAll('[data-kalci]').forEach((el) => io.observe(el));
        })();
    </script>
</body>
</html>
