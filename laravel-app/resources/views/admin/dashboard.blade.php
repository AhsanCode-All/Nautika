@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')

@php
    // Angka bantu untuk tampilan (tidak mengubah data apa pun)
    $fcTotal       = (int) ($totalForecast ?? 0);
    $fcBanjir      = (int) ($totalForecastBanjir ?? 0);
    $fcAman        = (int) ($totalForecastTidakBanjir ?? 0);
    $persenBanjir  = $fcTotal > 0 ? round($fcBanjir / $fcTotal * 100, 1) : 0;
    $persenAman    = $fcTotal > 0 ? round($fcAman / $fcTotal * 100, 1) : 0;

    $imporTotal    = (int) ($imporTerakhir->total_data ?? 0);
    $imporBerhasil = (int) ($imporTerakhir->data_berhasil ?? 0);
    $persenImpor   = $imporTotal > 0 ? round($imporBerhasil / $imporTotal * 100) : 0;
@endphp

<style>
    @keyframes rob-dash { from { stroke-dasharray: 0 100; } }
    .rob-donut-arc { animation: rob-dash 1.6s cubic-bezier(.22, 1, .36, 1) both; }
    @keyframes rob-grow { from { width: 0; } }
    .rob-bar { animation: rob-grow 1.4s cubic-bezier(.22, 1, .36, 1) both; }
    @media (prefers-reduced-motion: reduce) {
        .rob-donut-arc, .rob-bar { animation: none; }
    }
</style>

<div class="space-y-8 text-slate-700">

    {{-- ================================================================
         HERO
         ================================================================ --}}
        <section class="nautika-hero-ornament relative isolate min-h-[400px] overflow-hidden rounded-[2rem] bg-[#0E3A44] shadow-xl">

        <img
            data-parallax
            src="{{ asset('images/ombak-dashboard.jpeg') }}"
            alt="Ilustrasi ombak laut"
            class="pointer-events-none absolute -left-4 -top-4 h-[calc(100%+2rem)] w-[calc(100%+2rem)] max-w-none scale-x-[-1] object-cover object-center transition-[translate] duration-500 ease-out"
        >

        <div
            class="pointer-events-none absolute inset-0"
            style="background: linear-gradient(90deg, #0E3A44 0%, rgba(14,58,68,.97) 30%, rgba(14,58,68,.84) 48%, rgba(14,58,68,.45) 72%, rgba(14,58,68,.15) 100%);"
        ></div>
        <div class="pointer-events-none absolute -left-24 -top-24 h-72 w-72 rounded-full bg-[#4FB3A9]/25 blur-3xl"></div>

        <div class="relative z-10 grid min-h-[400px] items-center gap-8 px-7 py-10 sm:px-10 lg:grid-cols-[minmax(0,1fr)_330px] lg:px-12 lg:py-12">

            {{-- Sapaan --}}
            <div class="max-w-[580px]">
                <span class="inline-flex items-center gap-2 rounded-full border border-white/20 bg-white/10 px-4 py-2 text-[11px] font-semibold tracking-[0.16em] text-[#CDEDE7] backdrop-blur">
                    <span class="relative flex h-2 w-2">
                        <span class="absolute inline-flex h-full w-full animate-ping rounded-full bg-emerald-300 opacity-75"></span>
                        <span class="relative inline-flex h-2 w-2 rounded-full bg-emerald-300"></span>
                    </span>
                    SISTEM INFORMASI PREDIKSI BANJIR ROB
                </span>

                <h2 class="mt-6 text-3xl font-bold leading-tight tracking-tight text-white sm:text-4xl lg:text-[44px]">
                    <span data-greeting>Selamat Datang</span>,<br>
                    <span class="bg-gradient-to-r from-[#A9E4DA] to-white bg-clip-text text-transparent">
                        {{ auth()->user()->name ?? 'Administrator' }}!
                    </span>
                </h2>

                <p class="mt-5 max-w-xl text-sm leading-7 text-[#CDE3E0]/90 sm:text-base">
                    Pantau dan kelola informasi prediksi banjir rob di wilayah Jakarta Utara melalui sistem yang terintegrasi dengan data lingkungan dan teknologi Machine Learning.
                </p>

                <div class="mt-6 flex flex-wrap gap-2.5">
                    <span class="rounded-lg border border-white/15 bg-white/10 px-3.5 py-2 text-xs font-semibold text-white backdrop-blur">◈ SVM</span>
                    <span class="rounded-lg border border-white/15 bg-white/10 px-3.5 py-2 text-xs font-semibold text-white backdrop-blur">◈ Geospatial Data</span>
                    <span class="rounded-lg border border-white/15 bg-white/10 px-3.5 py-2 text-xs font-semibold text-white backdrop-blur">◈ Jakarta Utara</span>
                </div>

                <div class="mt-8 flex flex-wrap gap-3">
                    <a href="{{ route('admin.impor.index') }}"
                       class="inline-flex items-center gap-2 rounded-xl bg-white px-5 py-3 text-sm font-semibold text-[#0E3A44] shadow-lg shadow-black/10 transition hover:bg-[#E6F4F1]">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 16V4m0 0L7 9m5-5 5 5M5 15v4h14v-4"/>
                        </svg>
                        Upload Dataset
                    </a>
                    <a href="{{ route('admin.data.index') }}"
                       class="inline-flex items-center gap-2 rounded-xl border border-white/25 bg-white/5 px-5 py-3 text-sm font-semibold text-white backdrop-blur transition hover:bg-white/15">
                        Lihat Data Harian
                        <span aria-hidden="true">→</span>
                    </a>
                </div>
            </div>

            {{-- Panel jam & ringkasan forecast --}}
            <div class="hidden rounded-3xl border border-white/15 bg-white/10 p-6 text-white shadow-2xl shadow-black/10 backdrop-blur-md lg:block">
                <p class="text-[11px] font-semibold uppercase tracking-[0.16em] text-[#A9E4DA]">Waktu Jakarta (WIB)</p>
                <p data-clock class="mt-2 text-4xl font-bold tabular-nums tracking-tight">--:--:--</p>
                <p data-date class="mt-1 text-sm text-[#CDE3E0]">&nbsp;</p>

                <div class="my-5 h-px bg-white/15"></div>

                @if ($forecastTerakhir)
                    <div class="flex items-center gap-5">
                        <div class="relative h-24 w-24 shrink-0">
                            <svg viewBox="0 0 36 36" class="h-24 w-24 -rotate-90">
                                <circle cx="18" cy="18" r="15.9" fill="none" stroke="rgba(110,231,183,.35)" stroke-width="3.2"/>
                                <circle cx="18" cy="18" r="15.9" fill="none" stroke="#FB7185" stroke-width="3.2"
                                        stroke-linecap="round" pathLength="100"
                                        stroke-dasharray="{{ $persenBanjir }} 100" class="rob-donut-arc"/>
                            </svg>
                            <div class="absolute inset-0 flex flex-col items-center justify-center">
                                <span class="text-lg font-bold leading-none">{{ number_format($persenBanjir, 1, ',', '.') }}%</span>
                                <span class="mt-1 text-[10px] text-[#CDE3E0]">indikasi</span>
                            </div>
                        </div>
                        <div class="min-w-0">
                            <p class="text-xs text-[#CDE3E0]">Forecast 8 hari</p>
                            <p class="mt-1 text-sm font-semibold leading-snug">
                                {{ $tanggalForecastAwal?->format('d M') ?? '-' }} – {{ $tanggalForecastAkhir?->format('d M Y') ?? '-' }}
                            </p>
                            <div class="mt-3 space-y-1.5 text-xs">
                                <p class="flex items-center gap-2"><span class="h-2 w-2 rounded-full bg-[#FB7185]"></span>{{ number_format($fcBanjir, 0, ',', '.') }} banjir</p>
                                <p class="flex items-center gap-2"><span class="h-2 w-2 rounded-full bg-emerald-300"></span>{{ number_format($fcAman, 0, ',', '.') }} tidak banjir</p>
                            </div>
                        </div>
                    </div>
                @else
                    <p class="text-sm text-[#CDE3E0]">Belum ada forecast. Ringkasan prediksi akan muncul di sini setelah proses forecast berhasil.</p>
                @endif
            </div>
        </div>
    </section>


    {{-- ================================================================
         RINGKASAN SISTEM
         ================================================================ --}}
    <section>
        <div class="mb-5 flex flex-wrap items-end justify-between gap-3">
            <div>
                <span class="text-xs font-bold uppercase tracking-[0.18em] text-[#287F83]">Overview</span>
                <h3 class="mt-1 text-xl font-bold text-[#0E3A44]">Ringkasan Sistem</h3>
                <p class="mt-1 text-sm text-slate-500">Gambaran umum data yang tersimpan dalam sistem.</p>
            </div>
            <span class="rounded-full border border-[#D7E7E3] bg-white px-4 py-2 text-xs font-medium text-[#287F83]">Data Sistem</span>
        </div>

        <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 xl:grid-cols-4">

            {{-- Total data harian (kartu utama) --}}
            <div class="group relative overflow-hidden rounded-2xl bg-gradient-to-br from-[#1E7377] to-[#0E3A44] p-6 text-white shadow-lg shadow-[#0E3A44]/20 transition duration-300 hover:-translate-y-1 hover:shadow-xl">
                <div class="absolute -right-8 -top-8 h-32 w-32 rounded-full border-[18px] border-white/10 transition duration-500 group-hover:scale-110"></div>
                <svg class="absolute inset-x-0 bottom-0 h-10 w-full text-white/10" viewBox="0 0 400 40" preserveAspectRatio="none" fill="currentColor">
                    <path d="M0 20 C60 5 120 35 200 20 S340 5 400 20 V40 H0Z"/>
                </svg>

                <div class="relative flex items-center justify-between">
                    <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-white/15">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.7">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 7h16M4 12h16M4 17h16M3 4h18v16H3z"/>
                        </svg>
                    </div>
                    <span class="text-[10px] font-bold tracking-[0.18em] text-[#A9E4DA]">DATA</span>
                </div>

                <p class="relative mt-7 text-sm font-medium text-[#CDE3E0]">Total Data Harian</p>
                <h3 class="relative mt-2 text-3xl font-bold tracking-tight text-white" data-count="{{ (int) $totalData }}">
                    {{ number_format($totalData, 0, ',', '.') }}
                </h3>
                <p class="relative mt-2 text-xs text-[#A9D5CB]/80">Data tersimpan dalam database</p>
            </div>

            {{-- Total kelurahan --}}
            <div class="group relative overflow-hidden rounded-2xl border border-[#D7E7E3] bg-white p-6">
                <div class="absolute -right-8 -top-8 h-32 w-32 rounded-full bg-[#E6F2EF] transition duration-500 group-hover:scale-110"></div>
                <div class="relative flex items-center justify-between">
                    <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-[#E6F2EF] text-[#287F83]">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.7">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 21s7-5.5 7-12a7 7 0 1 0-14 0c0 6.5 7 12 7 12z"/>
                            <circle cx="12" cy="9" r="2.5"/>
                        </svg>
                    </div>
                    <span class="text-[10px] font-bold tracking-[0.18em] text-[#4F9C97]">WILAYAH</span>
                </div>
                <p class="relative mt-7 text-sm font-medium text-slate-500">Total Kelurahan</p>
                <h3 class="relative mt-2 text-3xl font-bold tracking-tight text-[#0E3A44]" data-count="{{ (int) $totalKelurahan }}">
                    {{ number_format($totalKelurahan, 0, ',', '.') }}
                </h3>
                <p class="relative mt-2 text-xs text-slate-400">Wilayah terdaftar</p>
            </div>

            {{-- Total impor --}}
            <div class="group relative overflow-hidden rounded-2xl border border-[#D7E7E3] bg-white p-6">
                <div class="absolute -right-8 -top-8 h-32 w-32 rounded-full bg-[#E7F4EE] transition duration-500 group-hover:scale-110"></div>
                <div class="relative flex items-center justify-between">
                    <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-[#E7F4EE] text-[#2F8A6C]">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.7">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 16V4m0 0L7 9m5-5 5 5M5 15v4h14v-4"/>
                        </svg>
                    </div>
                    <span class="text-[10px] font-bold tracking-[0.18em] text-[#2F8A6C]">IMPORT</span>
                </div>
                <p class="relative mt-7 text-sm font-medium text-slate-500">Total Proses Impor</p>
                <h3 class="relative mt-2 text-3xl font-bold tracking-tight text-[#0E3A44]" data-count="{{ (int) $totalImpor }}">
                    {{ number_format($totalImpor, 0, ',', '.') }}
                </h3>
                <p class="relative mt-2 text-xs text-slate-400">Riwayat pengunggahan dataset</p>
            </div>

            {{-- Periode dataset --}}
            <div class="group relative overflow-hidden rounded-2xl border border-[#D7E7E3] bg-white p-6">
                <div class="absolute -right-8 -top-8 h-32 w-32 rounded-full bg-[#F4EFE2] transition duration-500 group-hover:scale-110"></div>
                <div class="relative flex items-center justify-between">
                    <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-[#F4EFE2] text-[#A68A46]">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.7">
                            <rect x="3" y="5" width="18" height="16" rx="2"/>
                            <path stroke-linecap="round" d="M7 3v4m10-4v4M3 10h18"/>
                        </svg>
                    </div>
                    <span class="text-[10px] font-bold tracking-[0.18em] text-[#A68A46]">PERIODE</span>
                </div>
                <p class="relative mt-7 text-sm font-medium text-slate-500">Periode Dataset</p>
                <h3 class="relative mt-2 text-lg font-bold leading-snug text-[#0E3A44]">
                    @if ($tanggalAwal && $tanggalAkhir)
                        {{ \Carbon\Carbon::parse($tanggalAwal)->format('d M Y') }}
                        <span class="text-slate-300">–</span>
                        {{ \Carbon\Carbon::parse($tanggalAkhir)->format('d M Y') }}
                    @else
                        Belum tersedia
                    @endif
                </h3>
                <p class="relative mt-2 text-xs text-slate-400">Rentang tanggal data harian</p>
            </div>

        </div>
    </section>


    {{-- ================================================================
         FORECAST PREDIKSI OPERASIONAL
         ================================================================ --}}
    <section class="rounded-[2rem] border border-[#D7E7E3] bg-gradient-to-br from-[#E4F1EE] via-[#F3F8F7] to-[#E2EEEB] p-4 shadow-sm sm:p-6">

        <div class="mb-5 flex flex-wrap items-end justify-between gap-3 px-1 sm:px-2">
            <div>
                <span class="text-xs font-bold uppercase tracking-[0.18em] text-[#287F83]">Operational Forecast</span>
                <h3 class="mt-1 text-xl font-bold text-[#0E3A44]">Prediksi Banjir Rob</h3>
                <p class="mt-1 text-sm text-slate-500">Hasil prediksi kondisi banjir rob untuk 8 hari ke depan.</p>
            </div>
            <div class="flex flex-wrap items-center gap-2">
                @if ($forecastTerakhir)
                    <span class="inline-flex items-center gap-2 rounded-full bg-emerald-50 px-3 py-2 text-xs font-semibold text-emerald-700 ring-1 ring-emerald-100">
                        <span class="h-2 w-2 rounded-full bg-emerald-500"></span>
                        Forecast Berhasil
                    </span>
                @endif
                <span class="rounded-full border border-[#D7E7E3] bg-white px-4 py-2 text-xs font-medium text-[#287F83]">SVM Calibrated</span>
            </div>
        </div>

        @if ($forecastTerakhir)

            <div class="grid grid-cols-1 gap-5 lg:grid-cols-[320px_minmax(0,1fr)]">

                {{-- Panel donut proporsi --}}
                <div class="relative overflow-hidden rounded-3xl bg-gradient-to-br from-[#17616A] to-[#0E3A44] p-6 text-white shadow-lg shadow-[#0E3A44]/15">
                    <div class="absolute -bottom-16 -right-16 h-48 w-48 rounded-full bg-[#4FB3A9]/20 blur-2xl"></div>

                    <p class="relative text-xs font-semibold uppercase tracking-[0.16em] text-[#A9E4DA]">Proporsi Hasil</p>

                    <div class="relative mx-auto mt-5 h-44 w-44">
                        <svg viewBox="0 0 36 36" class="h-44 w-44 -rotate-90">
                            <circle cx="18" cy="18" r="15.9" fill="none" stroke="rgba(110,231,183,.3)" stroke-width="3"/>
                            <circle cx="18" cy="18" r="15.9" fill="none" stroke="#FB7185" stroke-width="3"
                                    stroke-linecap="round" pathLength="100"
                                    stroke-dasharray="{{ $persenBanjir }} 100" class="rob-donut-arc"/>
                        </svg>
                        <div class="absolute inset-0 flex flex-col items-center justify-center text-center">
                            <span class="text-4xl font-bold tracking-tight">{{ number_format($persenBanjir, 1, ',', '.') }}<span class="text-xl">%</span></span>
                            <span class="mt-1 text-xs text-[#CDE3E0]">terindikasi banjir</span>
                        </div>
                    </div>

                    <div class="relative mt-6 grid grid-cols-2 gap-3 text-xs">
                        <div class="rounded-xl bg-white/10 p-3">
                            <p class="flex items-center gap-1.5 text-[#FECDD3]"><span class="h-2 w-2 rounded-full bg-[#FB7185]"></span>Banjir</p>
                            <p class="mt-1 text-base font-bold">{{ number_format($persenBanjir, 1, ',', '.') }}%</p>
                        </div>
                        <div class="rounded-xl bg-white/10 p-3">
                            <p class="flex items-center gap-1.5 text-emerald-200"><span class="h-2 w-2 rounded-full bg-emerald-300"></span>Tidak Banjir</p>
                            <p class="mt-1 text-base font-bold">{{ number_format($persenAman, 1, ',', '.') }}%</p>
                        </div>
                    </div>
                </div>

                {{-- Detail forecast --}}
                <div class="flex flex-col gap-5 rounded-3xl border border-[#D7E7E3] bg-white/90 p-5 shadow-sm sm:p-6">

                    <div class="flex flex-wrap items-start justify-between gap-4">
                        <div>
                            <p class="text-xs font-medium text-slate-400">Periode Prediksi</p>
                            <h4 class="mt-1 text-lg font-bold text-[#0E3A44]">
                                {{ $tanggalForecastAwal?->format('d M Y') ?? '-' }}
                                <span class="text-slate-300">–</span>
                                {{ $tanggalForecastAkhir?->format('d M Y') ?? '-' }}
                            </h4>
                        </div>
                        <p class="inline-flex items-center gap-2 rounded-full bg-[#F1F7F6] px-3 py-1.5 text-xs text-slate-500">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <circle cx="12" cy="12" r="9"/><path stroke-linecap="round" d="M12 7v5l3 2"/>
                            </svg>
                            Snapshot: {{ $forecastTerakhir->waktu_pengambilan?->format('d M Y, H:i') ?? '-' }}
                        </p>
                    </div>

                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
                        <div class="rounded-2xl border border-[#D7E7E3] bg-[#F4F9F8] p-5">
                            <p class="text-sm font-medium text-slate-500">Total Data Forecast</p>
                            <h4 class="mt-2 text-3xl font-bold text-[#0E3A44]" data-count="{{ $fcTotal }}">{{ number_format($fcTotal, 0, ',', '.') }}</h4>
                            <p class="mt-2 text-xs text-slate-400">Data seluruh kelurahan</p>
                        </div>
                        <div class="rounded-2xl border border-rose-100 bg-rose-50/70 p-5">
                            <p class="text-sm font-medium text-rose-600">Indikasi Banjir</p>
                            <h4 class="mt-2 text-3xl font-bold text-rose-700" data-count="{{ $fcBanjir }}">{{ number_format($fcBanjir, 0, ',', '.') }}</h4>
                            <p class="mt-2 text-xs text-rose-500">Kelurahan dan tanggal terindikasi banjir</p>
                        </div>
                        <div class="rounded-2xl border border-emerald-100 bg-emerald-50/70 p-5">
                            <p class="text-sm font-medium text-emerald-700">Tidak Banjir</p>
                            <h4 class="mt-2 text-3xl font-bold text-emerald-700" data-count="{{ $fcAman }}">{{ number_format($fcAman, 0, ',', '.') }}</h4>
                            <p class="mt-2 text-xs text-emerald-600">Kelurahan dan tanggal tidak terindikasi banjir</p>
                        </div>
                    </div>

                    {{-- Bar proporsi --}}
                    <div>
                        <div class="mb-2 flex items-center justify-between text-xs font-medium">
                            <span class="text-rose-600">Banjir {{ number_format($persenBanjir, 1, ',', '.') }}%</span>
                            <span class="text-emerald-700">Tidak banjir {{ number_format($persenAman, 1, ',', '.') }}%</span>
                        </div>
                        <div class="flex h-3 overflow-hidden rounded-full bg-emerald-100">
                            <div class="rob-bar h-full rounded-full bg-gradient-to-r from-rose-400 to-rose-500" style="width: {{ $persenBanjir }}%"></div>
                        </div>
                    </div>

                    <div class="mt-auto flex flex-wrap items-center justify-between gap-3 rounded-2xl bg-[#F4F9F8] p-4">
                        <div class="flex items-center gap-3">
                            <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-white text-[#287F83] shadow-sm">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.7">
                                    <rect x="6" y="6" width="12" height="12" rx="2"/>
                                    <path stroke-linecap="round" d="M9 2v4m6-4v4M9 18v4m6-4v4M2 9h4m-4 6h4m12-6h4m-4 6h4"/>
                                </svg>
                            </div>
                            <div>
                                <p class="text-xs font-medium text-slate-400">Model Machine Learning</p>
                                <p class="mt-0.5 text-sm font-semibold text-[#0E3A44]">{{ $forecastTerakhir->model_versi ?? 'Tidak diketahui' }}</p>
                            </div>
                        </div>
                        <div class="text-right">
                            <p class="text-xs font-medium text-slate-400">Total Kelurahan</p>
                            <p class="mt-0.5 text-sm font-semibold text-[#0E3A44]">31 Kelurahan</p>
                        </div>
                    </div>
                </div>
            </div>

        @else

            <div class="rounded-3xl border border-dashed border-[#BFDAD4] bg-white/80 px-6 py-14 text-center">
                <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-2xl bg-[#E6F2EF] text-2xl text-[#4F9C97]">◷</div>
                <p class="mt-4 font-semibold text-[#0E3A44]">Belum Ada Forecast</p>
                <p class="mt-1 text-sm text-slate-400">Informasi prediksi operasional akan muncul setelah proses forecast berhasil.</p>
            </div>

        @endif
    </section>


    {{-- ================================================================
         IMPOR TERAKHIR & AKSES CEPAT
         ================================================================ --}}
    <section class="grid grid-cols-1 gap-6 xl:grid-cols-[1.1fr_0.9fr]">

        {{-- Impor terakhir --}}
        <div class="overflow-hidden rounded-2xl border border-[#D7E7E3] bg-gradient-to-br from-[#E4F1EE] via-[#F3F8F7] to-[#E2EEEB]">
            <div class="flex items-center justify-between border-b border-[#EAF3F1] px-6 py-5">
                <div>
                    <span class="text-[10px] font-bold uppercase tracking-[0.18em] text-[#4F9C97]">Dataset Management</span>
                    <h3 class="mt-1 text-lg font-bold text-[#0E3A44]">Impor Terakhir</h3>
                    <p class="mt-1 text-xs text-slate-400">Informasi pengunggahan dataset terbaru.</p>
                </div>
                <a href="{{ route('admin.impor.riwayat') }}" class="text-xs font-semibold text-[#287F83] hover:underline">Lihat riwayat →</a>
            </div>

            <div class="p-6">
                @if ($imporTerakhir)
                    <div class="space-y-5">

                        <div class="flex items-center gap-4 rounded-2xl bg-[#F4F9F8] p-4">
                            <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-white text-[#2F8A6C] shadow-sm">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.7">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M14 3H6a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V9z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M14 3v6h6M8 13l3 4m0-4-3 4m6-4h2m-2 4h2"/>
                                </svg>
                            </div>
                            <div class="min-w-0 flex-1">
                                <p class="text-xs font-medium text-slate-400">Nama File</p>
                                <p class="mt-0.5 break-all text-sm font-semibold text-[#0E3A44]">{{ $imporTerakhir->nama_file }}</p>
                                <p class="mt-1 text-xs text-slate-400">{{ $imporTerakhir->created_at?->format('d M Y, H:i') ?? '-' }}</p>
                            </div>

                            @if ($imporTerakhir->status === 'berhasil')
                                <span class="inline-flex shrink-0 items-center gap-1.5 rounded-full bg-emerald-50 px-3 py-1.5 text-xs font-semibold text-emerald-700">
                                    <span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span>Berhasil
                                </span>
                            @elseif ($imporTerakhir->status === 'gagal')
                                <span class="inline-flex shrink-0 items-center gap-1.5 rounded-full bg-rose-50 px-3 py-1.5 text-xs font-semibold text-rose-700">
                                    <span class="h-1.5 w-1.5 rounded-full bg-rose-500"></span>Gagal
                                </span>
                            @else
                                <span class="inline-flex shrink-0 items-center gap-1.5 rounded-full bg-amber-50 px-3 py-1.5 text-xs font-semibold text-amber-700">
                                    <span class="h-1.5 w-1.5 animate-pulse rounded-full bg-amber-500"></span>Diproses
                                </span>
                            @endif
                        </div>

                        <div>
                            <div class="mb-2 flex items-center justify-between text-xs">
                                <span class="font-medium text-slate-500">Tingkat keberhasilan impor</span>
                                <span class="font-bold text-[#0E3A44]">{{ $persenImpor }}%</span>
                            </div>
                            <div class="h-2.5 overflow-hidden rounded-full bg-[#EAF3F1]">
                                <div class="rob-bar h-full rounded-full bg-gradient-to-r from-[#4FB3A9] to-[#17616A]" style="width: {{ $persenImpor }}%"></div>
                            </div>
                        </div>

                        <div class="grid grid-cols-3 gap-3">
                            <div class="rounded-xl border border-[#D7E7E3] bg-[#F4F9F8] p-4">
                                <p class="text-xs font-medium text-slate-500">Total</p>
                                <p class="mt-2 text-2xl font-bold text-[#0E3A44]" data-count="{{ $imporTotal }}">{{ number_format($imporTotal, 0, ',', '.') }}</p>
                            </div>
                            <div class="rounded-xl border border-emerald-100 bg-emerald-50/70 p-4">
                                <p class="text-xs font-medium text-emerald-700">Berhasil</p>
                                <p class="mt-2 text-2xl font-bold text-emerald-700" data-count="{{ $imporBerhasil }}">{{ number_format($imporBerhasil, 0, ',', '.') }}</p>
                            </div>
                            <div class="rounded-xl border border-rose-100 bg-rose-50/70 p-4">
                                <p class="text-xs font-medium text-rose-600">Gagal</p>
                                <p class="mt-2 text-2xl font-bold text-rose-600" data-count="{{ (int) $imporTerakhir->data_gagal }}">{{ number_format($imporTerakhir->data_gagal, 0, ',', '.') }}</p>
                            </div>
                        </div>
                    </div>
                @else
                    <div class="py-12 text-center">
                        <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-2xl bg-[#E6F2EF] text-2xl text-[#4F9C97]">↑</div>
                        <p class="mt-4 font-semibold text-[#0E3A44]">Belum Ada Proses Impor</p>
                        <p class="mt-1 text-sm text-slate-400">Informasi impor dataset akan muncul di sini.</p>
                    </div>
                @endif
            </div>
        </div>

        {{-- Akses cepat --}}
        <div class="overflow-hidden rounded-2xl border border-[#D7E7E3] bg-gradient-to-br from-[#E4F1EE] via-[#F3F8F7] to-[#E2EEEB]">
            <div class="border-b border-[#EAF3F1] px-6 py-5">
                <span class="text-[10px] font-bold uppercase tracking-[0.18em] text-[#4F9C97]">Quick Navigation</span>
                <h3 class="mt-1 text-lg font-bold text-[#0E3A44]">Akses Cepat</h3>
                <p class="mt-1 text-xs text-slate-400">Navigasi menuju pengelolaan sistem.</p>
            </div>

            <div class="grid grid-cols-1 gap-3 p-6 sm:grid-cols-2">

                <a href="{{ route('admin.data.index') }}"
                   class="group flex flex-col justify-between gap-6 rounded-2xl border border-[#D7E7E3] bg-[#F7FBFA] p-5 transition duration-200 hover:border-[#9FCFC6] hover:bg-[#E9F5F2]">
                    <div class="flex items-center justify-between">
                        <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-[#DDEFEB] text-[#287F83] transition group-hover:scale-110">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                <rect x="3" y="4" width="18" height="16" rx="2"/><path stroke-linecap="round" d="M3 10h18M9 10v10"/>
                            </svg>
                        </div>
                        <span class="text-lg text-[#7FB3AC] transition group-hover:translate-x-1 group-hover:text-[#287F83]">→</span>
                    </div>
                    <div>
                        <p class="font-semibold text-[#0E3A44]">Data Harian</p>
                        <p class="mt-1 text-xs text-slate-400">Lihat data lingkungan seluruh kelurahan.</p>
                    </div>
                </a>

                <a href="{{ route('admin.kelurahan.index') }}"
                   class="group flex flex-col justify-between gap-6 rounded-2xl border border-[#D7E7E3] bg-[#F7FBFA] p-5 transition duration-200 hover:border-[#9FCFC6] hover:bg-[#E9F5F2]">
                    <div class="flex items-center justify-between">
                        <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-[#DDEFEB] text-[#287F83] transition group-hover:scale-110">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 21s7-5.5 7-12a7 7 0 1 0-14 0c0 6.5 7 12 7 12z"/><circle cx="12" cy="9" r="2.5"/>
                            </svg>
                        </div>
                        <span class="text-lg text-[#7FB3AC] transition group-hover:translate-x-1 group-hover:text-[#287F83]">→</span>
                    </div>
                    <div>
                        <p class="font-semibold text-[#0E3A44]">Master Kelurahan</p>
                        <p class="mt-1 text-xs text-slate-400">Lihat daftar wilayah dan karakteristiknya.</p>
                    </div>
                </a>

                <a href="{{ route('admin.impor.index') }}"
                   class="group flex flex-col justify-between gap-6 rounded-2xl border border-[#D7E7E3] bg-[#F7FBFA] p-5 transition duration-200 hover:border-[#9FCFC6] hover:bg-[#E9F5F2]">
                    <div class="flex items-center justify-between">
                        <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-[#E1F2EA] text-[#2F8A6C] transition group-hover:scale-110">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 16V4m0 0L7 9m5-5 5 5M5 15v4h14v-4"/>
                            </svg>
                        </div>
                        <span class="text-lg text-[#7FB3AC] transition group-hover:translate-x-1 group-hover:text-[#287F83]">→</span>
                    </div>
                    <div>
                        <p class="font-semibold text-[#0E3A44]">Upload Dataset</p>
                        <p class="mt-1 text-xs text-slate-400">Tambahkan data implementasi melalui Excel.</p>
                    </div>
                </a>

                <a href="{{ route('admin.impor.riwayat') }}"
                   class="group flex flex-col justify-between gap-6 rounded-2xl border border-[#D7E7E3] bg-[#F7FBFA] p-5 transition duration-200 hover:border-[#9FCFC6] hover:bg-[#E9F5F2]">
                    <div class="flex items-center justify-between">
                        <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-[#F4EFE2] text-[#A68A46] transition group-hover:scale-110">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                <circle cx="12" cy="12" r="9"/><path stroke-linecap="round" d="M12 7v5l3 2"/>
                            </svg>
                        </div>
                        <span class="text-lg text-[#7FB3AC] transition group-hover:translate-x-1 group-hover:text-[#287F83]">→</span>
                    </div>
                    <div>
                        <p class="font-semibold text-[#0E3A44]">Riwayat Impor</p>
                        <p class="mt-1 text-xs text-slate-400">Periksa catatan proses impor sebelumnya.</p>
                    </div>
                </a>

            </div>
        </div>
    </section>


    {{-- ================================================================
         ANALISIS DATA LINGKUNGAN
         ================================================================ --}}
    <section class="rounded-[2rem] border border-[#D7E7E3] bg-gradient-to-br from-[#E4F1EE] via-[#F3F8F7] to-[#E2EEEB] p-4 shadow-sm sm:p-6">
        <div class="mb-5 flex flex-wrap items-end justify-between gap-4 px-1 sm:px-2">
            <div>
                <span class="text-xs font-bold uppercase tracking-[0.18em] text-[#4F9C97]">Environmental Analytics</span>
                <h3 class="mt-1 text-xl font-bold text-[#0E3A44]">Analisis Data Lingkungan</h3>
                <p class="mt-1 text-sm text-slate-500">
                    Visualisasi tren kondisi lingkungan berdasarkan data harian.
                    <span data-range-label class="font-medium text-[#287F83]"></span>
                </p>
            </div>

            <div class="inline-flex rounded-xl border border-[#D7E7E3] bg-white p-1 shadow-sm" role="group" aria-label="Rentang waktu grafik">
                <button type="button" data-range="7"   aria-pressed="false" class="rounded-lg px-3.5 py-1.5 text-xs font-semibold text-slate-500 transition hover:text-[#17616A] aria-pressed:bg-[#17616A] aria-pressed:text-white aria-pressed:shadow">7 Hari</button>
                <button type="button" data-range="14"  aria-pressed="false" class="rounded-lg px-3.5 py-1.5 text-xs font-semibold text-slate-500 transition hover:text-[#17616A] aria-pressed:bg-[#17616A] aria-pressed:text-white aria-pressed:shadow">14 Hari</button>
                <button type="button" data-range="30"  aria-pressed="false" class="rounded-lg px-3.5 py-1.5 text-xs font-semibold text-slate-500 transition hover:text-[#17616A] aria-pressed:bg-[#17616A] aria-pressed:text-white aria-pressed:shadow">30 Hari</button>
                <button type="button" data-range="all" aria-pressed="false" class="rounded-lg px-3.5 py-1.5 text-xs font-semibold text-slate-500 transition hover:text-[#17616A] aria-pressed:bg-[#17616A] aria-pressed:text-white aria-pressed:shadow">Semua</button>
            </div>
        </div>

        <div class="grid grid-cols-1 gap-6 xl:grid-cols-2">

            {{-- Curah hujan --}}
            <div class="rounded-2xl border border-[#D7E7E3] bg-white p-6 sm:p-7">
                <div class="mb-5 flex items-start justify-between gap-3">
                    <div>
                        <h3 class="font-bold text-[#0E3A44]">Tren Curah Hujan</h3>
                        <p class="mt-1 text-xs leading-relaxed text-slate-400">Rata-rata curah hujan harian dari seluruh kelurahan.</p>
                    </div>
                    <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-[#E6F2EF] text-[#287F83]">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.7">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M7 15a4 4 0 0 1-.6-7.96A5.5 5.5 0 0 1 17 8a3.5 3.5 0 0 1 .5 6.97M8 18l-1 2m5-2-1 2m5-2-1 2"/>
                        </svg>
                    </div>
                </div>

                <div class="mb-5 grid grid-cols-2 gap-3">
                    <div class="rounded-xl bg-[#F4F9F8] px-4 py-3">
                        <p class="text-[11px] font-medium text-slate-400">Rata-rata</p>
                        <p class="mt-0.5 text-lg font-bold text-[#0E3A44]" data-stat="hujan-avg">–</p>
                    </div>
                    <div class="rounded-xl bg-[#F4F9F8] px-4 py-3">
                        <p class="text-[11px] font-medium text-slate-400">Tertinggi</p>
                        <p class="mt-0.5 text-lg font-bold text-[#0E3A44]" data-stat="hujan-max">–</p>
                    </div>
                </div>

                <div class="relative h-72">
                    <div data-chart-status class="absolute inset-0 flex items-center justify-center rounded-xl bg-[#F4F9F8] text-sm text-slate-400">
                        <span class="animate-pulse">Memuat grafik…</span>
                    </div>
                    <canvas id="grafikCurahHujan"></canvas>
                </div>
            </div>

            {{-- Kondisi laut --}}
            <div class="rounded-2xl border border-[#D7E7E3] bg-white p-6 sm:p-7">
                <div class="mb-5 flex items-start justify-between gap-3">
                    <div>
                        <h3 class="font-bold text-[#0E3A44]">Tren Kondisi Laut</h3>
                        <p class="mt-1 text-xs leading-relaxed text-slate-400">Rata-rata pasang tertinggi dan gelombang tertinggi harian.</p>
                    </div>
                    <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-[#E6F2EF] text-[#287F83]">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.7">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 15c2 0 2-2 4-2s2 2 4 2 2-2 4-2 2 2 4 2 2-2 2-2M3 20c2 0 2-2 4-2s2 2 4 2 2-2 4-2 2 2 4 2 2-2 2-2"/>
                        </svg>
                    </div>
                </div>

                <div class="mb-5 grid grid-cols-2 gap-3">
                    <div class="rounded-xl bg-[#F4F9F8] px-4 py-3">
                        <p class="text-[11px] font-medium text-slate-400">Pasang tertinggi</p>
                        <p class="mt-0.5 text-lg font-bold text-[#0E3A44]" data-stat="pasang-max">–</p>
                    </div>
                    <div class="rounded-xl bg-[#F4F9F8] px-4 py-3">
                        <p class="text-[11px] font-medium text-slate-400">Gelombang tertinggi</p>
                        <p class="mt-0.5 text-lg font-bold text-[#0E3A44]" data-stat="gelombang-max">–</p>
                    </div>
                </div>

                <div class="relative h-72">
                    <div data-chart-status class="absolute inset-0 flex items-center justify-center rounded-xl bg-[#F4F9F8] text-sm text-slate-400">
                        <span class="animate-pulse">Memuat grafik…</span>
                    </div>
                    <canvas id="grafikKondisiLaut"></canvas>
                </div>
            </div>

        </div>
    </section>

</div>


<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>

<script>
document.addEventListener('DOMContentLoaded', async function () {

    /* ---------- Jam, tanggal, dan sapaan (WIB) ---------- */
    const TZ = 'Asia/Jakarta';
    const fmtJam = new Intl.DateTimeFormat('id-ID', { timeZone: TZ, hour: '2-digit', minute: '2-digit', second: '2-digit', hourCycle: 'h23' });
    const fmtTgl = new Intl.DateTimeFormat('id-ID', { timeZone: TZ, weekday: 'long', day: 'numeric', month: 'long', year: 'numeric' });

    const tick = () => {
        const now = new Date();
        document.querySelectorAll('[data-clock]').forEach(el => el.textContent = fmtJam.format(now).replace(/\./g, ':'));
        document.querySelectorAll('[data-date]').forEach(el => el.textContent = fmtTgl.format(now));
    };
    tick();
    setInterval(tick, 1000);

    const jam = Number(new Intl.DateTimeFormat('en-GB', { timeZone: TZ, hour: '2-digit', hourCycle: 'h23' }).format(new Date()));
    const sapaan = jam < 11 ? 'Selamat Pagi' : jam < 15 ? 'Selamat Siang' : jam < 18 ? 'Selamat Sore' : 'Selamat Malam';
    document.querySelectorAll('[data-greeting]').forEach(el => el.textContent = sapaan);


    /* ---------- Grafik ---------- */
    const kanvasHujan = document.getElementById('grafikCurahHujan');
    const kanvasLaut  = document.getElementById('grafikKondisiLaut');
    const statusEls   = document.querySelectorAll('[data-chart-status]');

    const tampilkanStatus = (pesan) => statusEls.forEach(el => {
        el.innerHTML = '';
        el.textContent = pesan;
        el.classList.remove('hidden');
    });

    if (!kanvasHujan || !kanvasLaut) return;
    if (typeof Chart === 'undefined') {
        tampilkanStatus('Library grafik gagal dimuat. Periksa koneksi internet.');
        return;
    }

    const angka = (n, d = 1) => Number.isFinite(n)
        ? n.toLocaleString('id-ID', { minimumFractionDigits: d, maximumFractionDigits: d })
        : '–';
    const rata = (arr) => {
        const v = arr.filter(Number.isFinite);
        return v.length ? v.reduce((a, b) => a + b, 0) / v.length : NaN;
    };
    const maks = (arr) => {
        const v = arr.filter(Number.isFinite);
        return v.length ? Math.max(...v) : NaN;
    };
    const isiStat = (key, teks) => {
        const el = document.querySelector(`[data-stat="${key}"]`);
        if (el) el.textContent = teks;
    };

    // Isian gradasi di bawah garis
    const gradasi = (hex) => (ctx) => {
        const { chart } = ctx;
        const area = chart.chartArea;
        if (!area) return 'transparent';
        const g = chart.ctx.createLinearGradient(0, area.top, 0, area.bottom);
        g.addColorStop(0, hex + '55');
        g.addColorStop(1, hex + '00');
        return g;
    };

    try {
        const response = await fetch(@json(route('admin.dashboard.grafik')), {
            headers: { 'Accept': 'application/json' }
        });

        if (!response.ok) {
            throw new Error('Gagal mengambil data grafik.');
        }

        const data = await response.json();

        if (!Array.isArray(data) || data.length === 0) {
            tampilkanStatus('Belum ada data harian untuk ditampilkan.');
            return;
        }

        const semua = data.map(item => ({
            label: new Date(item.tanggal + 'T00:00:00').toLocaleDateString('id-ID', { day: '2-digit', month: 'short' }),
            hujan: Number(item.rata_curah_hujan),
            pasang: Number(item.rata_pasang),
            gelombang: Number(item.rata_gelombang),
        }));

        statusEls.forEach(el => el.classList.add('hidden'));

        const opsiUmum = {
            responsive: true,
            maintainAspectRatio: false,
            animation: { duration: 700, easing: 'easeOutQuart' },
            interaction: { intersect: false, mode: 'index' },
            plugins: {
                legend: {
                    labels: {
                        color: '#5B7774',
                        usePointStyle: true,
                        pointStyle: 'circle',
                        padding: 18,
                        font: { family: 'inherit', size: 11 }
                    }
                },
                tooltip: {
                    backgroundColor: '#0E3A44',
                    titleColor: '#A9E4DA',
                    bodyColor: '#FFFFFF',
                    padding: 12,
                    cornerRadius: 10,
                    boxPadding: 4,
                    usePointStyle: true
                }
            },
            scales: {
                x: {
                    ticks: { color: '#8AA5A1', maxTicksLimit: 8, autoSkip: true, maxRotation: 0, minRotation: 0 },
                    grid: { display: false },
                    border: { color: '#D7E7E3' }
                },
                y: {
                    beginAtZero: true,
                    ticks: { color: '#8AA5A1' },
                    grid: { color: '#EDF5F3' },
                    border: { display: false }
                }
            }
        };

        const garis = (warna, titik) => ({
            borderColor: warna,
            pointBackgroundColor: titik,
            pointBorderColor: '#fff',
            pointBorderWidth: 1.5,
            pointRadius: 0,
            pointHoverRadius: 5,
            tension: 0.38,
            borderWidth: 2.5
        });

        const chartHujan = new Chart(kanvasHujan, {
            type: 'line',
            data: {
                labels: [],
                datasets: [{
                    label: 'Curah Hujan (mm)',
                    data: [],
                    fill: true,
                    backgroundColor: gradasi('#287F83'),
                    ...garis('#287F83', '#0E3A44')
                }]
            },
            options: opsiUmum
        });

        const chartLaut = new Chart(kanvasLaut, {
            type: 'line',
            data: {
                labels: [],
                datasets: [
                    {
                        label: 'Pasang Tertinggi (m)',
                        data: [],
                        fill: true,
                        backgroundColor: gradasi('#17616A'),
                        ...garis('#17616A', '#0E3A44')
                    },
                    {
                        label: 'Gelombang Tertinggi (m)',
                        data: [],
                        fill: false,
                        ...garis('#E0A33A', '#B7791F')
                    }
                ]
            },
            options: opsiUmum
        });

        const tombolRentang = document.querySelectorAll('[data-range]');
        const labelRentang  = document.querySelector('[data-range-label]');

        const render = (rentang) => {
            const baris = rentang === 'all' ? semua : semua.slice(-Number(rentang));
            const labels = baris.map(b => b.label);

            chartHujan.data.labels = labels;
            chartHujan.data.datasets[0].data = baris.map(b => b.hujan);
            chartHujan.update();

            chartLaut.data.labels = labels;
            chartLaut.data.datasets[0].data = baris.map(b => b.pasang);
            chartLaut.data.datasets[1].data = baris.map(b => b.gelombang);
            chartLaut.update();

            isiStat('hujan-avg', angka(rata(baris.map(b => b.hujan))) + ' mm');
            isiStat('hujan-max', angka(maks(baris.map(b => b.hujan))) + ' mm');
            isiStat('pasang-max', angka(maks(baris.map(b => b.pasang)), 2) + ' m');
            isiStat('gelombang-max', angka(maks(baris.map(b => b.gelombang)), 2) + ' m');

            tombolRentang.forEach(t => t.setAttribute('aria-pressed', String(t.dataset.range === String(rentang))));
            if (labelRentang) labelRentang.textContent = `(${baris.length} hari ditampilkan)`;
        };

        tombolRentang.forEach(t => t.addEventListener('click', () => render(t.dataset.range)));
        render(semua.length > 30 ? '30' : 'all');

    } catch (error) {
        console.error(error);
        tampilkanStatus('Grafik tidak dapat dimuat. Coba muat ulang halaman.');
    }
});
</script>

@endsection