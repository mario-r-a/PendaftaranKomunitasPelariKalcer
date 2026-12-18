<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pendaftaran Berhasil — Komunitas Pelari Kalcer</title>
    <link rel="icon" href="/favicon.ico?v=2" sizes="any">
    <link rel="icon" href="/favicon.svg?v=2" type="image/svg+xml">
    <link rel="icon" href="/favicon-32.png?v=2" type="image/png" sizes="32x32">
    <link rel="icon" href="/favicon-192.png?v=2" type="image/png" sizes="192x192">
    <link rel="apple-touch-icon" href="/apple-touch-icon.png?v=2">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: { extend: {
                fontFamily: {
                    sans: ['Nunito', 'ui-sans-serif', 'system-ui', 'sans-serif'],
                    display: ['Nunito', 'ui-sans-serif', 'sans-serif'],
                },
                colors: { ink: '#34200F', snow: '#FFFCF2', sun: '#FFD93D', sunny: '#FFE680', butter: '#FFF4B8', signal: '#FF8A1F', ember: '#D94F00', leaf: '#3FA34D' },
            } },
        };
    </script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        ::selection { background: #FFD93D; color: #34200F; }
        @keyframes rise { from { opacity: 0; transform: translateY(14px); } to { opacity: 1; transform: none; } }
        .rise { animation: rise .7s cubic-bezier(.16,1,.3,1) both; }
        @media (prefers-reduced-motion: reduce) { .rise { animation: none; } }
    </style>
</head>
<body class="relative min-h-screen overflow-x-clip bg-snow font-sans text-ink antialiased">

    <header class="relative">
        <div class="mx-auto flex h-16 max-w-3xl items-center px-5 sm:px-8">
            <a href="{{ route('home') }}" class="flex items-center gap-2.5 font-display text-xl font-extrabold tracking-tight">
                <img src="{{ asset('logo.svg') }}" alt="" class="h-9 w-9">
                Pelari Kalcer
            </a>
        </div>
    </header>

    <main class="relative mx-auto max-w-3xl px-5 py-12 sm:px-8 sm:py-16">
        <div class="rise">
            @include('partials.mascot', ['say' => 'Mantap! Sampai ketemu di garis start.', 'class' => 'w-32 sm:w-40', 'wrap' => 'mb-6'])
            <h1 class="mt-6 font-display text-4xl font-extrabold leading-[1.08] tracking-tight sm:text-6xl">
                Selamat bergabung,<br><span class="text-ember">{{ $registration['name'] }}</span>
            </h1>

            @if ($emailSent)
                <p class="mt-4 text-lg text-ink/80">
                    Email konfirmasi sudah dikirim ke <strong class="font-bold text-ink">{{ $registration['email'] }}</strong>.
                </p>
            @else
                <p class="mt-4 rounded-lg bg-butter px-5 py-4 text-ink/90">
                    Pendaftaranmu sudah tercatat. Email konfirmasi belum bisa dikirim saat ini, tapi kamu tidak perlu mendaftar ulang.
                </p>
            @endif
        </div>

        <section class="rise mt-10 overflow-hidden rounded-xl bg-white shadow-xl shadow-ink/10 ring-1 ring-ink/5" style="animation-delay:.12s">
            <h2 class="bg-butter px-7 py-4 font-display text-lg font-extrabold">Ringkasan pendaftaran</h2>
            <dl class="divide-y divide-ink/10">
                @foreach ([
                    'Nama' => $registration['name'],
                    'Email' => $registration['email'],
                    'Telepon' => $registration['phone'],
                    'Kategori' => $registration['kategori_lari'],
                    'Level' => $registration['level_pengalaman'],
                ] as $label => $value)
                    <div class="flex items-baseline justify-between gap-6 px-7 py-3.5">
                        <dt class="text-sm text-ink/60">{{ $label }}</dt>
                        <dd class="break-all text-right">{{ $value }}</dd>
                    </div>
                @endforeach
            </dl>
        </section>

        <section class="rise mt-12" style="animation-delay:.24s">
            <h2 class="font-display text-2xl font-extrabold">Langkah berikutnya</h2>
            <ol class="mt-5 space-y-5">
                @foreach ([
                    ['Cek emailmu', 'Periksa kotak masuk, atau folder spam kalau belum terlihat.'],
                    ['Gabung grup WhatsApp', 'Tautan grup komunitas dibagikan lewat nomor yang kamu daftarkan.'],
                    ['Ikut lari pertamamu', 'Lihat jadwal terbaru di halaman utama dan datang bersama kami.'],
                ] as $i => [$title, $body])
                    <li class="flex gap-4">
                        <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-sun font-display font-extrabold">{{ $i + 1 }}</span>
                        <div>
                            <p class="font-bold">{{ $title }}</p>
                            <p class="text-ink/70">{{ $body }}</p>
                        </div>
                    </li>
                @endforeach
            </ol>
        </section>

        <a href="{{ route('home') }}" class="mt-12 inline-block rounded-lg bg-signal px-8 py-4 font-bold text-ink shadow-lg shadow-signal/30 transition hover:bg-sun">
            Kembali ke beranda
        </a>
    </main>

    <footer class="relative py-8 text-center text-sm text-ink/60">
        &copy; {{ date('Y') }} Komunitas Pelari Kalcer
    </footer>
</body>
</html>
