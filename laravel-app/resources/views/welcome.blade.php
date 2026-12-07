@extends('layouts.publik')

@section('title', 'Beranda')

@push('head')
<style>
    .home-hero {
        background:
            linear-gradient(
                105deg,
                rgba(9, 38, 52, .97) 0%,
                rgba(15, 100, 100, .88) 55%,
                rgba(45, 212, 191, .52) 100%
            ),
            url('{{ asset('images/ombak-dashboard.jpeg') }}');

        background-size: cover;
        background-position: center;
    }

    .home-hero h1 {
        color: #fff !important;
    }

    .hero-lead {
        color: #D3F1EA !important;
    }

    .wave-track {
        width: 200%;
        animation: wave-slide 22s linear infinite;
    }

    @keyframes wave-slide {
        to {
            transform: translateX(-50%);
        }
    }

    .hero-in {
        animation: hero-in .7s ease-out both;
    }

    .hero-in.d2 {
        animation-delay: .12s;
    }

    @keyframes hero-in {
        from {
            opacity: 0;
            transform: translateY(14px);
        }
        to {
            opacity: 1;
            transform: none;
        }
    }

    .feature-card {
        transition: transform .25s ease, box-shadow .25s ease;
    }

    .feature-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 18px 35px rgba(15, 118, 110, .10);
    }

    @media (prefers-reduced-motion: reduce) {
        .wave-track,
        .hero-in {
            animation: none !important;
        }

        .feature-card {
            transition: none;
        }
    }
</style>
@endpush


@section('hero')

<!-- HERO SECTION -->
<section class="home-hero relative overflow-hidden text-white">

    <div class="relative z-10 mx-auto grid max-w-7xl items-center gap-12 px-5 pb-32 pt-16 sm:px-6 md:pb-40 md:pt-24 lg:grid-cols-[1.35fr_1fr]">

        <!-- KONTEN UTAMA -->
        <div>
            <h1 class="hero-in d2 max-w-3xl text-4xl font-extrabold leading-[1.12] tracking-tight sm:text-5xl lg:text-6xl">
                Kenali potensi banjir rob di Jakarta Utara
            </h1>

            <p class="hero-in d2 hero-lead mt-6 max-w-2xl text-base leading-relaxed sm:text-lg">
                Lihat hasil prediksi potensi banjir rob berdasarkan data lingkungan
                dan kondisi wilayah pesisir. NAUTIKA menyajikan informasi spasial
                untuk membantu masyarakat memahami potensi ancaman banjir rob.
            </p>

            <div class="hero-in d2 mt-9 flex flex-wrap gap-3">

                <a href="{{ route('peta.index') }}"
                   class="inline-flex items-center gap-2 rounded-lg bg-white px-6 py-3.5 font-bold text-[#0B3140] transition hover:bg-teal-50">
                    Lihat Peta Prediksi
                    <svg class="h-4 w-4" fill="none" stroke="currentColor"
                         viewBox="0 0 24 24" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round"
                              d="M5 12h14m-7-7 7 7-7 7"/>
                    </svg>
                </a>

                <a href="{{ route('tentang') }}"
                   class="inline-flex items-center rounded-lg border border-white/30 px-6 py-3.5 font-semibold text-white transition hover:bg-white/10">
                    Tentang Sistem
                </a>

            </div>
        </div>

        <!-- RINGKASAN CAKUPAN -->
        <div class="hero-in d2 grid grid-cols-3 gap-px overflow-hidden rounded-2xl border border-white/15 bg-white/15 text-center backdrop-blur lg:grid-cols-1 lg:text-left">

            <div class="bg-[#0B3140]/65 p-5 lg:flex lg:items-center lg:gap-5 lg:p-6">
                <p class="text-3xl font-extrabold text-white sm:text-4xl">31</p>
                <div>
                    <p class="mt-2 text-xs text-teal-100 sm:text-sm lg:mt-0">
                        Kelurahan
                    </p>
                    <p class="hidden text-xs text-teal-200/70 lg:block">
                        Cakupan wilayah Jakarta Utara
                    </p>
                </div>
            </div>

            <div class="bg-[#0B3140]/65 p-5 lg:flex lg:items-center lg:gap-5 lg:p-6">
                <p class="text-3xl font-extrabold text-white sm:text-4xl">5</p>
                <div>
                    <p class="mt-2 text-xs text-teal-100 sm:text-sm lg:mt-0">
                        Variabel
                    </p>
                    <p class="hidden text-xs text-teal-200/70 lg:block">
                        Data lingkungan untuk prediksi
                    </p>
                </div>
            </div>

            <div class="bg-[#0B3140]/65 p-5 lg:flex lg:items-center lg:gap-5 lg:p-6">
                <p class="text-3xl font-extrabold text-white sm:text-4xl">1</p>
                <div>
                    <p class="mt-2 text-xs text-teal-100 sm:text-sm lg:mt-0">
                        Peta Interaktif
                    </p>
                    <p class="hidden text-xs text-teal-200/70 lg:block">
                        Visualisasi prediksi per kelurahan
                    </p>
                </div>
            </div>

        </div>
    </div>

    <!-- GELOMBANG -->
    <div class="pointer-events-none absolute inset-x-0 bottom-0 h-20 overflow-hidden md:h-24"
         aria-hidden="true">

        <svg class="wave-track h-full" viewBox="0 0 2400 100"
             preserveAspectRatio="none">
            <path fill="#DDF1EC"
                  d="M0 55 C150 15 300 15 450 55 S750 95 900 55 S1050 15 1200 55 S1500 95 1650 55 S1950 15 2100 55 S2250 95 2400 55 V100 H0 Z"/>
        </svg>

    </div>
</section>

@endsection


@section('content')

<!-- INFORMASI SISTEM -->
<section class="mx-auto max-w-7xl px-5 py-16 sm:px-6 md:py-24">

    <div class="grid gap-12 lg:grid-cols-[1fr_1.4fr] lg:gap-16">

        <div>
            <p class="mb-3 text-sm font-bold uppercase tracking-widest text-teal-700">
                Mengenal NAUTIKA
            </p>

            <h2 class="text-3xl font-extrabold leading-tight text-[#0B3140] sm:text-4xl">
                Informasi prediksi banjir rob dalam satu sistem
            </h2>

            <p class="mt-5 max-w-md leading-relaxed text-slate-600">
                NAUTIKA dikembangkan untuk menyajikan hasil prediksi potensi
                banjir rob pada wilayah kelurahan di Jakarta Utara melalui
                pemanfaatan data lingkungan dan metode pembelajaran mesin.
            </p>

            <a href="{{ route('tentang') }}"
               class="mt-7 inline-flex items-center gap-2 font-bold text-teal-700 transition hover:text-teal-900">
                Pelajari tentang sistem
                <span aria-hidden="true">&rarr;</span>
            </a>
        </div>

        <!-- FITUR SISTEM -->
        <div class="divide-y divide-[#BFE0D8] rounded-3xl border border-[#BFE0D8] bg-white/80 px-6 shadow-sm shadow-teal-900/5 backdrop-blur sm:px-8">

            <!-- FITUR 1 -->
            <div class="feature-card flex gap-5 py-7">

                <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-teal-100 text-teal-700">
                    <svg class="h-6 w-6" fill="none" stroke="currentColor"
                         stroke-width="1.8" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                              d="M9 20 3 17V4l6 3m0 13 6-3m-6 3V7m6 10 6 3V7l-6-3m0 13V4M9 7l6-3"/>
                    </svg>
                </span>

                <div>
                    <h3 class="text-lg font-bold text-[#0B3140]">
                        Peta Wilayah
                    </h3>
                    <p class="mt-1.5 leading-relaxed text-slate-600">
                        Menampilkan hasil prediksi berdasarkan wilayah kelurahan
                        di Jakarta Utara melalui peta interaktif.
                    </p>
                </div>

            </div>

            <!-- FITUR 2 -->
            <div class="feature-card flex gap-5 py-7">

                <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-teal-100 text-teal-700">
                    <svg class="h-6 w-6" fill="none" stroke="currentColor"
                         stroke-width="1.8" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                              d="M3 17c2.5 0 2.5-2 5-2s2.5 2 5 2 2.5-2 5-2 1.5 1 3 2M3 12c2.5 0 2.5-2 5-2s2.5 2 5 2 2.5-2 5-2 1.5 1 3 2M3 7c2.5 0 2.5-2 5-2s2.5 2 5 2 2.5-2 5-2 1.5 1 3 2"/>
                    </svg>
                </span>

                <div>
                    <h3 class="text-lg font-bold text-[#0B3140]">
                        Data Lingkungan
                    </h3>
                    <p class="mt-1.5 leading-relaxed text-slate-600">
                        Menggunakan lima variabel, yaitu curah hujan, pasang
                        tertinggi, gelombang tertinggi, elevasi, dan jarak dari pantai.
                    </p>
                </div>

            </div>

            <!-- FITUR 3 -->
            <div class="feature-card flex gap-5 py-7">

                <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-teal-100 text-teal-700">
                    <svg class="h-6 w-6" fill="none" stroke="currentColor"
                         stroke-width="1.8" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                              d="M4 19V9m6 10V5m6 14v-7m4 7H2"/>
                    </svg>
                </span>

                <div>
                    <h3 class="text-lg font-bold text-[#0B3140]">
                        Machine Learning
                    </h3>
                    <p class="mt-1.5 leading-relaxed text-slate-600">
                        Menggunakan model Support Vector Machine (SVM) Calibrated
                        untuk mengolah data lingkungan menjadi prediksi potensi banjir rob.
                    </p>
                </div>

            </div>

        </div>
    </div>

</section>


<!-- TENTANG DAN CAKUPAN WILAYAH -->
<section class="border-y border-[#BFE0D8] bg-white/55 backdrop-blur">

    <div class="mx-auto grid max-w-7xl items-center gap-12 px-5 py-16 sm:px-6 md:grid-cols-2 md:py-24">

        <div>
            <p class="mb-3 text-sm font-bold uppercase tracking-widest text-teal-700">
                Teknologi dan Wilayah Pesisir
            </p>

            <h2 class="text-3xl font-extrabold leading-tight text-[#0B3140] sm:text-4xl">
                Teknologi untuk memahami risiko wilayah pesisir
            </h2>

            <p class="mt-5 leading-relaxed text-slate-600">
                Banjir rob merupakan salah satu permasalahan yang dihadapi
                wilayah pesisir akibat naiknya permukaan air laut. Kondisi ini
                dapat memengaruhi aktivitas dan kehidupan masyarakat.
            </p>

            <p class="mt-4 leading-relaxed text-slate-600">
                Melalui NAUTIKA, hasil pemodelan disajikan dalam bentuk
                informasi spasial agar lebih mudah dipahami dan diakses.
            </p>
        </div>

        <!-- KARTU CAKUPAN -->
        <div class="relative overflow-hidden rounded-3xl bg-gradient-to-br from-[#0B3140] via-teal-700 to-teal-500 p-8 text-white shadow-xl shadow-teal-900/15 md:p-10">

            <img src="{{ asset('images/logo-rob.png') }}"
                 alt=""
                 aria-hidden="true"
                 class="pointer-events-none absolute -bottom-8 -right-8 h-52 w-52 object-contain opacity-[.12]">

            <div class="relative">

                <p class="text-sm font-semibold text-teal-100">
                    Cakupan Wilayah
                </p>

                <p class="mt-3 text-7xl font-extrabold leading-none">
                    31
                </p>

                <p class="mt-3 text-xl font-bold">
                    Kelurahan di Jakarta Utara
                </p>

                <p class="mt-4 max-w-sm text-sm leading-relaxed text-teal-50">
                    Seluruh kelurahan dalam wilayah administrasi Jakarta Utara
                    termasuk dalam cakupan sistem prediksi NAUTIKA.
                </p>

                <a href="{{ route('peta.index') }}"
                   class="mt-8 inline-flex items-center gap-2 rounded-lg bg-white px-6 py-3 text-sm font-bold text-[#0B3140] transition hover:bg-teal-50">
                    Jelajahi Peta
                    <span aria-hidden="true">&rarr;</span>
                </a>

            </div>
        </div>

    </div>
</section>

@endsection