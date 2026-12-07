<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="NAUTIKA menyajikan informasi prediksi potensi banjir rob di 31 kelurahan Jakarta Utara berdasarkan data lingkungan dan machine learning.">

    <title>@yield('title', 'Beranda') | NAUTIKA</title>

    <link rel="icon" href="{{ asset('favicon.ico') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <script src="https://cdn.tailwindcss.com"></script>

    <style>
        body {
            font-family: 'Inter', sans-serif;
        }

        .page-bg {
            background:
                radial-gradient(ellipse at 10% 10%, rgba(45, 212, 191, .10), transparent 35%),
                radial-gradient(ellipse at 90% 80%, rgba(20, 184, 166, .08), transparent 35%),
                #DDF1EC;
        }
    </style>

    @stack('head')
</head>

<body class="min-h-screen bg-[#DDF1EC] text-slate-800">

    @php
        $menu = [
            [
                'label' => 'Beranda',
                'url' => url('/'),
                'active' => request()->is('/'),
            ],
            [
                'label' => 'Peta Prediksi',
                'url' => route('peta.index'),
                'active' => request()->routeIs('peta.index'),
            ],
            [
                'label' => 'Tentang',
                'url' => route('tentang'),
                'active' => request()->routeIs('tentang'),
            ],
        ];
    @endphp

    <!-- NAVBAR -->
    <header class="sticky top-0 z-50 border-b border-[#D8E9E5] bg-white/95 shadow-sm backdrop-blur">
        <nav class="mx-auto flex max-w-7xl items-center justify-between px-5 py-3.5 sm:px-6">

            <a href="{{ url('/') }}" class="flex items-center gap-3">
                <div class="flex h-12 w-12 items-center justify-center overflow-hidden rounded-xl bg-white">
                    <img src="{{ asset('images/logo-rob.png') }}"
                         alt="Logo NAUTIKA"
                         class="h-full w-full object-contain">
                </div>

                <div>
                    <h1 class="text-base font-extrabold tracking-wide text-[#0B3140] sm:text-lg">
                        NAUTIKA
                    </h1>
                </div>
            </a>

            <!-- MENU DESKTOP -->
            <div class="hidden items-center gap-8 md:flex">
                @foreach ($menu as $item)
                    <a href="{{ $item['url'] }}"
                       class="text-sm font-semibold transition
                       {{ $item['active'] ? 'text-teal-700' : 'text-slate-600 hover:text-teal-700' }}">
                        {{ $item['label'] }}
                    </a>
                @endforeach
            </div>

            <div class="hidden md:block">
                <a href="{{ route('admin.login') }}"
                   class="inline-flex items-center rounded-lg bg-[#0B3140] px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-teal-800">
                    Login Admin
                </a>
            </div>

            <!-- TOMBOL MOBILE -->
            <button id="menu-toggle"
                    type="button"
                    aria-label="Buka menu"
                    aria-expanded="false"
                    class="flex h-10 w-10 items-center justify-center rounded-lg border border-slate-200 text-[#0B3140] md:hidden">
                <svg id="menu-icon" class="h-6 w-6" fill="none" stroke="currentColor"
                     viewBox="0 0 24 24" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round"
                          d="M4 6h16M4 12h16M4 18h16"/>
                </svg>
            </button>
        </nav>

        <!-- MENU MOBILE -->
        <div id="mobile-menu" class="hidden border-t border-slate-100 bg-white px-5 py-4 md:hidden">
            <div class="flex flex-col gap-4">
                @foreach ($menu as $item)
                    <a href="{{ $item['url'] }}"
                       class="text-sm font-semibold
                       {{ $item['active'] ? 'text-teal-700' : 'text-slate-600' }}">
                        {{ $item['label'] }}
                    </a>
                @endforeach

                <a href="{{ route('admin.login') }}"
                   class="rounded-lg bg-[#0B3140] px-4 py-3 text-center text-sm font-semibold text-white">
                    Login Admin
                </a>
            </div>
        </div>
    </header>

    <!-- HERO -->
    @yield('hero')

    <!-- KONTEN HALAMAN -->
    <main class="page-bg">
        @yield('content')
    </main>

    <!-- FOOTER -->
    <footer class="bg-[#0B3140] text-slate-300">
        <div class="mx-auto max-w-7xl px-5 py-12 sm:px-6">

            <div class="grid grid-cols-1 gap-10 sm:grid-cols-2 md:grid-cols-[1.5fr_1fr] md:gap-20">

                <!-- IDENTITAS NAUTIKA -->
                <div>
                    <div class="mb-5 flex items-center gap-3">
                        <div class="flex h-12 w-12 shrink-0 items-center justify-center overflow-hidden rounded-xl bg-white p-1">
                            <img src="{{ asset('images/logo-rob.png') }}"
                                alt="Logo NAUTIKA"
                                class="h-full w-full object-contain">
                        </div>

                        <div>
                            <h3 class="text-lg font-extrabold tracking-wide text-white">
                                NAUTIKA
                            </h3>
                        </div>
                    </div>

                    <p class="max-w-md text-sm leading-relaxed text-slate-400">
                        Sistem informasi prediksi potensi banjir rob
                        untuk mendukung pemahaman risiko wilayah
                        pesisir Jakarta Utara.
                    </p>
                </div>

                <!-- NAVIGASI -->
                <div>
                    <h4 class="mb-5 text-sm font-bold text-white">
                        Jelajahi
                    </h4>

                    <ul class="space-y-3 text-sm">
                        <li>
                            <a href="{{ url('/') }}"
                            class="transition hover:text-teal-300">
                                Beranda
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('peta.index') }}"
                            class="transition hover:text-teal-300">
                                Peta Prediksi
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('tentang') }}"
                            class="transition hover:text-teal-300">
                                Tentang
                            </a>
                        </li>
                    </ul>
                </div>

            </div>

            <!-- COPYRIGHT -->
            <div class="mt-12 flex flex-col gap-3 border-t border-white/10 pt-6 sm:flex-row sm:items-center sm:justify-between">

                <p class="text-center text-xs text-slate-500 sm:text-left">
                    &copy; {{ date('Y') }} NAUTIKA
                </p>

                <p class="text-center text-xs font-medium text-teal-200/70 sm:text-right">
                    Informatika · Universitas Bengkulu
                </p>

            </div>

        </div>
    </footer>

    <script>
        const menuToggle = document.getElementById('menu-toggle');
        const mobileMenu = document.getElementById('mobile-menu');

        menuToggle?.addEventListener('click', function () {
            const isHidden = mobileMenu.classList.toggle('hidden');
            menuToggle.setAttribute('aria-expanded', String(!isHidden));
        });
    </script>

    @stack('scripts')
</body>
</html>