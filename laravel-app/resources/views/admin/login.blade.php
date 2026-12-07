<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Login Administrator | NAUTIKA</title>

    <link rel="icon" href="{{ asset('favicon.ico') }}" sizes="any">
    <link rel="icon" type="image/png" href="{{ asset('images/logo-rob.png') }}">
    <link rel="apple-touch-icon" href="{{ asset('apple-touch-icon.png') }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css'])

    <style>
        body {
            font-family: 'Inter', sans-serif;
        }

        @keyframes login-wave {
            from { transform: translateX(0); }
            to { transform: translateX(-50%); }
        }

        .login-wave {
            animation: login-wave 16s linear infinite;
        }

        .login-wave-slow {
            animation: login-wave 26s linear infinite reverse;
        }

        @keyframes login-bubble {
            0% {
                transform: translateY(0) scale(1);
                opacity: 0;
            }
            15% { opacity: .55; }
            100% {
                transform: translateY(-110vh) scale(1.25);
                opacity: 0;
            }
        }

        .login-bubble {
            animation: login-bubble linear infinite;
        }

        @keyframes login-in {
            from {
                opacity: 0;
                transform: translateY(14px);
            }
            to {
                opacity: 1;
                transform: none;
            }
        }

        .login-in {
            animation: login-in .8s cubic-bezier(.22, 1, .36, 1) both;
        }

        @media (prefers-reduced-motion: reduce) {
            .login-wave,
            .login-wave-slow,
            .login-bubble,
            .login-in {
                animation: none;
            }
        }
    </style>
</head>

<body class="min-h-screen bg-[#F6FAF9]">

    <main class="grid min-h-screen lg:grid-cols-[1.05fr_1fr]">

        <!-- PANEL KIRI -->
        <section class="relative isolate hidden flex-col justify-between overflow-hidden bg-[#0E3A44] p-12 text-white lg:flex xl:p-14">

            <!-- Background -->
            <img
                src="{{ asset('images/ombak-dashboard.jpeg') }}"
                alt=""
                class="pointer-events-none absolute inset-0 -z-20 h-full w-full scale-x-[-1] object-cover opacity-60"
            >

            <div
                class="pointer-events-none absolute inset-0 -z-10"
                style="background: linear-gradient(150deg, rgba(14,58,68,.97) 0%, rgba(14,58,68,.9) 45%, rgba(23,97,106,.72) 100%);"
            ></div>

            <div class="pointer-events-none absolute -left-24 -top-24 -z-10 h-80 w-80 rounded-full bg-[#4FB3A9]/25 blur-3xl"></div>

            <!-- Gelembung -->
            <div class="pointer-events-none absolute inset-0 -z-10 overflow-hidden" aria-hidden="true">
                <span class="login-bubble absolute bottom-[-40px] left-[12%] h-3 w-3 rounded-full border border-white/40" style="animation-duration:14s;"></span>
                <span class="login-bubble absolute bottom-[-40px] left-[34%] h-2 w-2 rounded-full bg-white/30" style="animation-duration:18s; animation-delay:3s;"></span>
                <span class="login-bubble absolute bottom-[-40px] left-[58%] h-4 w-4 rounded-full border border-white/30" style="animation-duration:22s; animation-delay:6s;"></span>
                <span class="login-bubble absolute bottom-[-40px] left-[76%] h-2.5 w-2.5 rounded-full bg-white/25" style="animation-duration:16s; animation-delay:9s;"></span>
                <span class="login-bubble absolute bottom-[-40px] left-[90%] h-3 w-3 rounded-full border border-white/35" style="animation-duration:20s; animation-delay:1s;"></span>
            </div>

            <!-- Logo -->
            <div class="login-in flex items-center gap-3">
                <div class="flex h-20 w-20 shrink-0 items-center justify-center rounded-2xl bg-white p-1.5 shadow-lg shadow-black/20">
                    <img
                        src="{{ asset('images/logo-rob.png') }}"
                        alt="Logo NAUTIKA"
                        class="h-full w-full object-contain"
                    >
                </div>

                <div>
                    <p class="text-xl font-extrabold tracking-[0.08em]">NAUTIKA</p>
                </div>
            </div>

            <!-- Konten utama -->
            <div class="login-in max-w-lg" style="animation-delay:.1s;">

                <span class="inline-flex items-center gap-2 rounded-full border border-white/20 bg-white/10 px-4 py-2 text-[11px] font-semibold uppercase tracking-[0.16em] text-[#CDEDE7] backdrop-blur">
                    <span class="relative flex h-2 w-2">
                        <span class="absolute inline-flex h-full w-full animate-ping rounded-full bg-emerald-300 opacity-75"></span>
                        <span class="relative inline-flex h-2 w-2 rounded-full bg-emerald-300"></span>
                    </span>
                    Administrator Panel
                </span>

                <h2 class="mt-7 text-4xl font-extrabold leading-tight text-white xl:text-[44px]">
                    Pengelolaan Data dan
                    <span class="bg-gradient-to-r from-[#A9E4DA] to-white bg-clip-text text-transparent">
                        Prediksi Banjir Rob
                    </span>
                </h2>

                <p class="mt-6 max-w-md text-sm leading-7 text-[#CDE3E0]">
                    Platform untuk mengelola data lingkungan, memproses hasil prediksi,
                    serta memantau indikasi banjir rob pada wilayah kelurahan di Jakarta Utara.
                </p>

                <!-- Statistik -->
                <div class="mt-9 grid grid-cols-3 gap-3">

                    <div class="rounded-2xl border border-white/15 bg-white/10 p-4 backdrop-blur">
                        <p class="text-2xl font-bold">31</p>
                        <p class="mt-1 text-xs text-[#CDE3E0]">Kelurahan dipantau</p>
                    </div>

                    <div class="rounded-2xl border border-white/15 bg-white/10 p-4 backdrop-blur">
                        <p class="text-2xl font-bold">SVM</p>
                        <p class="mt-1 text-xs text-[#CDE3E0]">Model prediksi</p>
                    </div>

                    <div class="rounded-2xl border border-white/15 bg-white/10 p-4 backdrop-blur">
                        <p class="text-2xl font-bold">334</p>
                        <p class="mt-1 text-xs text-[#CDE3E0]">Tanggal historis</p>
                    </div>

                </div>
            </div>

            <!-- Footer -->
            <div class="login-in flex items-end justify-between gap-4 text-xs text-[#A9D5CB]" style="animation-delay:.2s;">
                <span>Informatika · Universitas Bengkulu</span>

                <span class="text-right">
                    <span data-clock class="block text-base font-semibold tabular-nums text-white">--:--</span>
                    <span data-date>&nbsp;</span>
                </span>
            </div>

            <!-- Gelombang -->
            <div class="pointer-events-none absolute inset-x-0 bottom-0 -z-10 h-28 overflow-hidden" aria-hidden="true">

                <svg class="login-wave-slow absolute bottom-0 h-28 w-[200%] text-white/[0.06]"
                     viewBox="0 0 2400 112"
                     preserveAspectRatio="none"
                     fill="currentColor">
                    <path d="M0 60 C200 20 400 100 600 60 S1000 20 1200 60 1600 100 1800 60 2200 20 2400 60 V112 H0Z"/>
                </svg>

                <svg class="login-wave absolute bottom-0 h-20 w-[200%] text-white/[0.08]"
                     viewBox="0 0 2400 80"
                     preserveAspectRatio="none"
                     fill="currentColor">
                    <path d="M0 40 C150 10 300 70 450 40 S750 10 900 40 1200 70 1350 40 1650 10 1800 40 2100 70 2250 40 2400 40 V80 H0Z"/>
                </svg>

            </div>
        </section>


        <!-- PANEL KANAN -->
        <section class="relative flex items-center justify-center overflow-hidden px-6 py-12">

            <!-- Dekorasi background -->
            <div class="pointer-events-none absolute -right-32 -top-32 h-96 w-96 rounded-full bg-[#A9D5CB]/30 blur-3xl"></div>
            <div class="pointer-events-none absolute -bottom-40 -left-20 h-96 w-96 rounded-full bg-[#287F83]/10 blur-3xl"></div>

            <div class="login-in relative w-full max-w-md" style="animation-delay:.15s;">

                <!-- Logo mobile -->
                <div class="mb-10 flex items-center gap-3 lg:hidden">
                    <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-xl border border-[#D7E7E3] bg-white p-1.5 shadow-sm">
                        <img
                            src="{{ asset('images/logo-rob.png') }}"
                            alt="Logo NAUTIKA"
                            class="h-full w-full object-contain"
                        >
                    </div>

                    <div>
                        <p class="font-bold text-[#0E3A44]">NAUTIKA</p>
                        <p class="text-xs text-slate-500">Jakarta Utara</p>
                    </div>
                </div>

                <!-- Card Login -->
                <div class="rounded-3xl border border-[#D7E7E3] bg-white/85 p-7 shadow-xl shadow-[#0E3A44]/[0.06] backdrop-blur sm:p-9">

                    <div class="mb-8">
                        <p class="text-xs font-bold uppercase tracking-[0.18em] text-[#287F83]">
                            NAUTIKA
                        </p>

                        <h1 class="mt-2 text-3xl font-extrabold tracking-tight text-[#0E3A44]">
                            Selamat Datang
                        </h1>

                        <p class="mt-2 text-sm leading-6 text-slate-500">
                            Silakan masuk menggunakan akun administrator untuk mengakses dashboard sistem.
                        </p>
                    </div>

                    <!-- Pesan Error -->
                    @if ($errors->any())
                        <div class="mb-6 rounded-2xl border border-rose-200 bg-rose-50 p-4" role="alert">
                            <div class="flex items-start gap-3">

                                <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-rose-100 text-sm font-bold text-rose-600">
                                    !
                                </span>

                                <div>
                                    <p class="text-sm font-semibold text-rose-700">
                                        Login gagal
                                    </p>

                                    @foreach ($errors->all() as $error)
                                        <p class="mt-1 text-sm text-rose-600">
                                            {{ $error }}
                                        </p>
                                    @endforeach
                                </div>

                            </div>
                        </div>
                    @endif

                    <!-- Form Login -->
                    <form
                        id="loginForm"
                        action="{{ route('admin.login.process') }}"
                        method="POST"
                        class="space-y-5"
                    >
                        @csrf

                        <!-- Email -->
                        <div>
                            <label for="email" class="mb-2 block text-sm font-semibold text-slate-700">
                                Email Administrator
                            </label>

                            <div class="group relative">

                                <span class="pointer-events-none absolute inset-y-0 left-4 flex items-center text-slate-400 transition group-focus-within:text-[#287F83]">
                                    <svg xmlns="http://www.w3.org/2000/svg"
                                         class="h-5 w-5"
                                         fill="none"
                                         viewBox="0 0 24 24"
                                         stroke="currentColor"
                                         stroke-width="1.7">
                                        <rect x="3" y="5" width="18" height="14" rx="2"/>
                                        <path stroke-linecap="round" stroke-linejoin="round" d="m4 7 8 6 8-6"/>
                                    </svg>
                                </span>

                                <input
                                    type="email"
                                    name="email"
                                    id="email"
                                    value="{{ old('email') }}"
                                    placeholder="nama@email.com"
                                    autocomplete="username"
                                    required
                                    autofocus
                                    class="w-full rounded-xl border border-slate-300 bg-white py-3.5 pl-12 pr-4 text-sm text-slate-800 outline-none transition placeholder:text-slate-400 focus:border-[#287F83] focus:ring-4 focus:ring-[#4FB3A9]/20 @error('email') border-rose-300 @enderror"
                                >

                            </div>
                        </div>

                        <!-- Password -->
                        <div>
                            <label for="password" class="mb-2 block text-sm font-semibold text-slate-700">
                                Password
                            </label>

                            <div class="group relative">

                                <span class="pointer-events-none absolute inset-y-0 left-4 flex items-center text-slate-400 transition group-focus-within:text-[#287F83]">
                                    <svg xmlns="http://www.w3.org/2000/svg"
                                         class="h-5 w-5"
                                         fill="none"
                                         viewBox="0 0 24 24"
                                         stroke="currentColor"
                                         stroke-width="1.7">
                                        <rect x="4" y="10" width="16" height="11" rx="2"/>
                                        <path stroke-linecap="round" d="M8 10V7a4 4 0 0 1 8 0v3"/>
                                    </svg>
                                </span>

                                <input
                                    type="password"
                                    name="password"
                                    id="password"
                                    placeholder="Masukkan password"
                                    autocomplete="current-password"
                                    required
                                    class="w-full rounded-xl border border-slate-300 bg-white py-3.5 pl-12 pr-12 text-sm text-slate-800 outline-none transition placeholder:text-slate-400 focus:border-[#287F83] focus:ring-4 focus:ring-[#4FB3A9]/20"
                                >

                                <button
                                    type="button"
                                    id="togglePassword"
                                    aria-label="Lihat password"
                                    aria-pressed="false"
                                    class="absolute inset-y-0 right-2 my-auto flex h-9 w-9 items-center justify-center rounded-lg text-slate-400 transition hover:bg-[#EAF3F1] hover:text-[#17616A]"
                                >

                                    <svg data-eye="open"
                                         xmlns="http://www.w3.org/2000/svg"
                                         class="h-5 w-5"
                                         fill="none"
                                         viewBox="0 0 24 24"
                                         stroke="currentColor"
                                         stroke-width="1.7">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12z"/>
                                        <circle cx="12" cy="12" r="3"/>
                                    </svg>

                                    <svg data-eye="closed"
                                         xmlns="http://www.w3.org/2000/svg"
                                         class="hidden h-5 w-5"
                                         fill="none"
                                         viewBox="0 0 24 24"
                                         stroke="currentColor"
                                         stroke-width="1.7">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 3l18 18M10.6 10.6a2 2 0 0 0 2.8 2.8M9.9 5.1A10.4 10.4 0 0 1 12 5c6.5 0 10 7 10 7a17 17 0 0 1-3.2 4.1M6.6 6.6A16.6 16.6 0 0 0 2 12s3.5 7 10 7a9.7 9.7 0 0 0 5.4-1.6"/>
                                    </svg>

                                </button>
                            </div>

                            <!-- Caps Lock -->
                            <p
                                id="capsWarning"
                                class="mt-2 hidden items-center gap-1.5 text-xs font-medium text-amber-600"
                                role="status"
                            >
                                <svg xmlns="http://www.w3.org/2000/svg"
                                     class="h-3.5 w-3.5"
                                     fill="none"
                                     viewBox="0 0 24 24"
                                     stroke="currentColor"
                                     stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v4m0 4h.01M10.3 3.9 1.8 18a2 2 0 0 0 1.7 3h17a2 2 0 0 0 1.7-3L13.7 3.9a2 2 0 0 0-3.4 0z"/>
                                </svg>
                                Caps Lock sedang aktif
                            </p>
                        </div>

                        <!-- Tombol Login -->
                        <button
                            type="submit"
                            id="submitButton"
                            class="group relative flex w-full items-center justify-center gap-2 overflow-hidden rounded-xl bg-gradient-to-r from-[#287F83] to-[#0E3A44] px-5 py-3.5 text-sm font-bold text-white shadow-lg shadow-[#0E3A44]/20 transition hover:brightness-110 focus:outline-none focus:ring-4 focus:ring-[#4FB3A9]/30 disabled:cursor-wait disabled:opacity-80"
                        >

                            <svg data-spinner
                                 class="hidden h-4 w-4 animate-spin"
                                 viewBox="0 0 24 24"
                                 fill="none">
                                <circle cx="12" cy="12" r="9" stroke="currentColor" stroke-opacity=".3" stroke-width="3"/>
                                <path d="M21 12a9 9 0 0 0-9-9" stroke="currentColor" stroke-width="3" stroke-linecap="round"/>
                            </svg>

                            <span data-label>Masuk ke Dashboard</span>

                            <span data-arrow class="transition group-hover:translate-x-1" aria-hidden="true">
                                →
                            </span>

                        </button>
                    </form>

                </div>

                <!-- Footer -->
                <div class="mt-8 text-center">

                    <a
                        href="{{ url('/') }}"
                        class="text-sm font-semibold text-slate-500 transition hover:text-[#17616A]"
                    >
                        ← Kembali ke halaman utama
                    </a>

                    <p class="mt-5 text-xs text-slate-400">
                        © {{ date('Y') }} Sistem Prediksi Banjir Rob Jakarta Utara
                    </p>

                </div>

            </div>
        </section>

    </main>


    <script>
        // Toggle password
        const togglePassword = document.getElementById('togglePassword');
        const passwordInput = document.getElementById('password');

        togglePassword.addEventListener('click', function () {
            const sedangTersembunyi = passwordInput.type === 'password';

            passwordInput.type = sedangTersembunyi ? 'text' : 'password';

            togglePassword.setAttribute(
                'aria-pressed',
                String(sedangTersembunyi)
            );

            togglePassword.setAttribute(
                'aria-label',
                sedangTersembunyi ? 'Sembunyikan password' : 'Lihat password'
            );

            togglePassword.querySelector('[data-eye="open"]')
                .classList.toggle('hidden', sedangTersembunyi);

            togglePassword.querySelector('[data-eye="closed"]')
                .classList.toggle('hidden', !sedangTersembunyi);

            passwordInput.focus();
        });


        // Peringatan Caps Lock
        const capsWarning = document.getElementById('capsWarning');

        const cekCaps = (e) => {
            if (typeof e.getModifierState !== 'function') return;

            const aktif = e.getModifierState('CapsLock');

            capsWarning.classList.toggle('hidden', !aktif);
            capsWarning.classList.toggle('flex', aktif);
        };

        passwordInput.addEventListener('keydown', cekCaps);
        passwordInput.addEventListener('keyup', cekCaps);

        passwordInput.addEventListener('blur', () => {
            capsWarning.classList.add('hidden');
            capsWarning.classList.remove('flex');
        });


        // Loading ketika form dikirim
        const form = document.getElementById('loginForm');
        const submitButton = document.getElementById('submitButton');

        form.addEventListener('submit', function () {
            submitButton.disabled = true;

            submitButton.querySelector('[data-spinner]')
                .classList.remove('hidden');

            submitButton.querySelector('[data-arrow]')
                .classList.add('hidden');

            submitButton.querySelector('[data-label]')
                .textContent = 'Memproses…';
        });


        // Jam dan tanggal WIB
        const fmtJam = new Intl.DateTimeFormat('id-ID', {
            timeZone: 'Asia/Jakarta',
            hour: '2-digit',
            minute: '2-digit',
            hourCycle: 'h23'
        });

        const fmtTgl = new Intl.DateTimeFormat('id-ID', {
            timeZone: 'Asia/Jakarta',
            weekday: 'long',
            day: 'numeric',
            month: 'long',
            year: 'numeric'
        });

        const tick = () => {
            const now = new Date();

            document.querySelectorAll('[data-clock]').forEach(el => {
                el.textContent =
                    fmtJam.format(now).replace(/\./g, ':') + ' WIB';
            });

            document.querySelectorAll('[data-date]').forEach(el => {
                el.textContent = fmtTgl.format(now);
            });
        };

        tick();
        setInterval(tick, 15000);


        // Reset tombol ketika halaman dibuka kembali
        window.addEventListener('pageshow', () => {
            submitButton.disabled = false;

            submitButton.querySelector('[data-spinner]')
                .classList.add('hidden');

            submitButton.querySelector('[data-arrow]')
                .classList.remove('hidden');

            submitButton.querySelector('[data-label]')
                .textContent = 'Masuk ke Dashboard';
        });
    </script>

</body>
</html>