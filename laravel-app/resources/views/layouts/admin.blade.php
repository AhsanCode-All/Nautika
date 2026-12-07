<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Panel') | NAUTIKA</title>

    <link rel="icon" href="{{ asset('favicon.ico') }}" sizes="any">
    <link rel="apple-touch-icon" href="{{ asset('apple-touch-icon.png') }}">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-[#F6F9F8] text-slate-700 antialiased">

    <!-- Header -->
    <header class="sticky top-0 z-50 border-b border-[#DCE8E4] bg-white/95 shadow-[0_2px_12px_rgba(24,59,99,0.04)] backdrop-blur-md">
        <div class="mx-auto flex min-h-[88px] max-w-screen-2xl flex-wrap items-center justify-between gap-x-5 gap-y-3 px-5 py-3 sm:px-6 lg:px-8">

            <!-- Logo -->
            <a href="{{ route('admin.dashboard') }}"
               class="flex shrink-0 items-center gap-2.5 rounded-xl transition-opacity hover:opacity-85">

                <img
                    src="{{ asset('images/logo-rob.png') }}"
                    alt="Logo NAUTIKA"
                    class="h-16 w-16 scale-125 object-contain"
                >

                <div>
                    <h1 class="text-base font-extrabold tracking-[0.08em] text-[#183B63]">
                        NAUTIKA
                    </h1>
                    <p class="mt-0.5 text-[11px] font-medium tracking-wide text-slate-400">
                        Admin Portal
                    </p>
                </div>
            </a>

            <!-- Navigation -->
            <nav aria-label="Navigasi utama"
                 class="order-3 flex w-full min-w-0 flex-wrap items-center justify-center gap-1 border-t border-slate-100 pt-3 md:order-none md:w-auto md:flex-1 md:border-0 md:pt-0">

                <a href="{{ route('admin.dashboard') }}"
                   class="rounded-xl px-3 py-2 text-xs font-semibold transition-all duration-200
                   {{ request()->routeIs('admin.dashboard') ? 'bg-[#E4F1EE] text-[#0F766E] shadow-sm ring-1 ring-inset ring-[#D3E8E1]' : 'text-slate-500 hover:bg-[#F1F7F5] hover:text-[#0F766E]' }}">
                    Dashboard
                </a>

                <a href="{{ route('admin.peta.index') }}"
                   class="rounded-xl px-3 py-2 text-xs font-semibold transition-all duration-200
                   {{ request()->routeIs('admin.peta.*') ? 'bg-[#E4F1EE] text-[#0F766E] shadow-sm ring-1 ring-inset ring-[#D3E8E1]' : 'text-slate-500 hover:bg-[#F1F7F5] hover:text-[#0F766E]' }}">
                    Peta Prediksi
                </a>

                <a href="{{ route('admin.kelurahan.index') }}"
                   class="rounded-xl px-3 py-2 text-xs font-semibold transition-all duration-200
                   {{ request()->routeIs('admin.kelurahan.*') ? 'bg-[#E4F1EE] text-[#0F766E] shadow-sm ring-1 ring-inset ring-[#D3E8E1]' : 'text-slate-500 hover:bg-[#F1F7F5] hover:text-[#0F766E]' }}">
                    Data Kelurahan
                </a>

                <a href="{{ route('admin.impor.index') }}"
                   class="rounded-xl px-3 py-2 text-xs font-semibold transition-all duration-200
                   {{ request()->routeIs('admin.impor.index') ? 'bg-[#E4F1EE] text-[#0F766E] shadow-sm ring-1 ring-inset ring-[#D3E8E1]' : 'text-slate-500 hover:bg-[#F1F7F5] hover:text-[#0F766E]' }}">
                    Impor Data
                </a>

                <a href="{{ route('admin.data.index') }}"
                   class="rounded-xl px-3 py-2 text-xs font-semibold transition-all duration-200
                   {{ request()->routeIs('admin.data.*') ? 'bg-[#E4F1EE] text-[#0F766E] shadow-sm ring-1 ring-inset ring-[#D3E8E1]' : 'text-slate-500 hover:bg-[#F1F7F5] hover:text-[#0F766E]' }}">
                    Data Harian
                </a>

                <a href="{{ route('admin.impor.riwayat') }}"
                   class="rounded-xl px-3 py-2 text-xs font-semibold transition-all duration-200
                   {{ request()->routeIs('admin.impor.riwayat') ? 'bg-[#E4F1EE] text-[#0F766E] shadow-sm ring-1 ring-inset ring-[#D3E8E1]' : 'text-slate-500 hover:bg-[#F1F7F5] hover:text-[#0F766E]' }}">
                    Riwayat Impor
                </a>

                <a href="{{ route('admin.kualitas-data.index') }}"
                   class="rounded-xl px-3 py-2 text-xs font-semibold transition-all duration-200
                   {{ request()->routeIs('admin.kualitas-data.*') ? 'bg-[#E4F1EE] text-[#0F766E] shadow-sm ring-1 ring-inset ring-[#D3E8E1]' : 'text-slate-500 hover:bg-[#F1F7F5] hover:text-[#0F766E]' }}">
                    Kualitas Data
                </a>

            </nav>

            <!-- Admin Info & Logout -->
            <div class="ml-auto flex shrink-0 items-center gap-2.5 sm:gap-3">

                <div class="hidden text-right sm:block">
                    <p class="max-w-[150px] truncate text-sm font-semibold text-[#183B63]">
                        {{ auth()->user()->name ?? 'Administrator' }}
                    </p>
                    <p class="mt-0.5 inline-flex items-center justify-end gap-1.5 text-[11px] font-medium text-[#0F766E]">
                        <span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span>
                        Online
                    </p>
                </div>

                @php
                    $admin = auth()->user();

                    $adminPhotos = [
                        'Depok' => 'images/Hafiz.png',
                        'Acan' => 'images/Ahsan.png',
                        'Naninyoi' => 'images/Nania.png',
                    ];

                    $adminPhoto = $adminPhotos[$admin->name ?? ''] ?? null;
                @endphp

                <div class="h-10 w-10 shrink-0 overflow-hidden rounded-full border border-[#D6E9E2] bg-[#E4F1EE]">

                    @if ($adminPhoto && file_exists(public_path($adminPhoto)))
                        <img
                            src="{{ asset($adminPhoto) }}"
                            alt="Foto {{ $admin->name }}"
                            class="h-full w-full object-contain p-1"
                        >
                    @else
                        <div class="flex h-full w-full items-center justify-center text-[#0F766E]">
                            <i class="fas fa-user"></i>
                        </div>
                    @endif

                </div>

                <form action="{{ route('admin.logout') }}" method="POST">
                    @csrf
                    <button type="submit"
                        class="rounded-xl border border-rose-200 bg-white px-3.5 py-2 text-xs font-semibold text-rose-600 transition-all duration-200 hover:border-rose-300 hover:bg-rose-50 focus:outline-none focus:ring-4 focus:ring-rose-100">
                        Logout
                    </button>
                </form>

            </div>

        </div>
    </header>

    <!-- Main Content -->
    <main class="mx-auto min-h-[calc(100vh-190px)] w-full max-w-screen-2xl px-5 py-7 sm:px-6 sm:py-8 lg:px-10">

        <!-- Flash Messages -->
        @if (session('success'))
            <div class="mb-6 flex items-start gap-3 rounded-xl border border-emerald-200 bg-emerald-50 px-5 py-4 text-sm text-emerald-700 shadow-sm">
                <span class="mt-0.5 font-bold">✓</span>
                <div>{{ session('success') }}</div>
            </div>
        @endif

        @if (session('warning'))
            <div class="mb-6 flex items-start gap-3 rounded-xl border border-amber-200 bg-amber-50 px-5 py-4 text-sm text-amber-700 shadow-sm">
                <span class="mt-0.5 font-bold">!</span>
                <div>{{ session('warning') }}</div>
            </div>
        @endif

        @if (session('error'))
            <div class="mb-6 flex items-start gap-3 rounded-xl border border-rose-200 bg-rose-50 px-5 py-4 text-sm text-rose-700 shadow-sm">
                <span class="mt-0.5 font-bold">×</span>
                <div>{{ session('error') }}</div>
            </div>
        @endif

        @yield('content')

    </main>

    <!-- Footer -->
    <footer class="mt-10 border-t border-[#DCE8E4] bg-white px-5 py-6 text-center text-xs text-slate-400">
        <span class="font-semibold tracking-wide text-[#245B78]">NAUTIKA</span>
        <span class="mx-1.5 text-slate-300">·</span>
        &copy; {{ date('Y') }} Admin Portal
    </footer>

</body>
</html>
