@extends('layouts.admin')

@section('title', 'Kualitas Data')

@section('content')

<div class="space-y-6">

    {{-- Header Halaman --}}
    <div class="relative overflow-hidden rounded-2xl bg-gradient-to-r from-[#183B63] via-[#245B78] to-[#0F766E] px-6 py-6 shadow-sm sm:px-7">
        <div class="pointer-events-none absolute -right-10 -top-16 h-56 w-56 rounded-full border-[28px] border-white/5"></div>
        <div class="pointer-events-none absolute -bottom-24 right-36 h-44 w-44 rounded-full bg-white/5"></div>
        <div class="relative flex flex-col gap-5 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <div class="mb-2 inline-flex items-center gap-2 rounded-full border border-white/20 bg-white/10 px-3 py-1 text-[11px] font-semibold uppercase tracking-[0.16em] text-teal-50">
                    <span class="h-1.5 w-1.5 rounded-full bg-emerald-300"></span>
                    NAUTIKA · Kualitas Data
                </div>
                <h2 class="text-2xl font-bold tracking-tight text-white sm:text-3xl">Pemeriksaan Kualitas Data</h2>
                <p class="mt-2 max-w-2xl text-sm leading-relaxed text-blue-100">
                    Evaluasi kelengkapan dan konsistensi dataset lingkungan NAUTIKA.
                </p>
            </div>
            <div class="inline-flex w-fit shrink-0 items-center gap-2 rounded-xl border border-white/20 bg-white/10 px-4 py-3 text-sm font-semibold text-white shadow-sm backdrop-blur-sm">
                <span class="h-2 w-2 rounded-full bg-emerald-300"></span>
                Monitoring Dataset
            </div>
        </div>
    </div>

    {{-- Ringkasan --}}
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">

        {{-- Total Data --}}
        <div class="group relative overflow-hidden rounded-2xl border border-slate-200/80 bg-white p-5 shadow-sm transition duration-200 hover:-translate-y-0.5 hover:shadow-md">
            <div class="absolute inset-x-0 top-0 h-1 bg-gradient-to-r from-[#183B63] to-[#397BA0]"></div>
            <div class="flex items-start justify-between gap-3">
                <div>
                    <p class="text-sm font-medium text-slate-500">Total Data</p>
                    <h3 class="mt-3 text-3xl font-bold tracking-tight text-slate-800">
                        {{ number_format($totalData, 0, ',', '.') }}
                    </h3>
                    <p class="mt-2 text-xs text-slate-400">Data harian tersimpan</p>
                </div>
                <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-blue-50 text-blue-700">
                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                            d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                    </svg>
                </div>
            </div>
            <div class="mt-4 h-1.5 overflow-hidden rounded-full bg-slate-100">
                <div class="h-full w-full rounded-full bg-gradient-to-r from-blue-700 to-slate-500"></div>
            </div>
        </div>

        {{-- Total Kelurahan --}}
        <div class="group relative overflow-hidden rounded-2xl border border-teal-100 bg-white p-5 shadow-sm transition duration-200 hover:-translate-y-0.5 hover:shadow-md">
            <div class="absolute inset-x-0 top-0 h-1 bg-gradient-to-r from-teal-700 to-teal-400"></div>
            <div class="flex items-start justify-between gap-3">
                <div>
                    <p class="text-sm font-medium text-slate-500">Total Kelurahan</p>
                    <h3 class="mt-3 text-3xl font-bold tracking-tight text-slate-800">
                        {{ number_format($totalKelurahan, 0, ',', '.') }}
                    </h3>
                    <p class="mt-2 text-xs text-slate-400">Wilayah terdaftar</p>
                </div>
                <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-teal-50 text-teal-700">
                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                            d="M17 20h5v-2a3 3 0 00-5.2-2M17 20H7m10 0v-2c0-.7-.15-1.37-.42-1.96M7 20H2v-2a3 3 0 015.2-2M7 20v-2c0-.7.15-1.37.42-1.96m0 0a5 5 0 019.16 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                    </svg>
                </div>
            </div>
            <div class="mt-4 h-1.5 overflow-hidden rounded-full bg-slate-100">
                <div class="h-full w-full rounded-full bg-gradient-to-r from-teal-700 to-teal-400"></div>
            </div>
        </div>

        {{-- Total Tanggal --}}
        <div class="group relative overflow-hidden rounded-2xl border border-emerald-100 bg-white p-5 shadow-sm transition duration-200 hover:-translate-y-0.5 hover:shadow-md">
            <div class="absolute inset-x-0 top-0 h-1 bg-gradient-to-r from-emerald-600 to-teal-300"></div>
            <div class="flex items-start justify-between gap-3">
                <div>
                    <p class="text-sm font-medium text-slate-500">Total Tanggal</p>
                    <h3 class="mt-3 text-3xl font-bold tracking-tight text-slate-800">
                        {{ number_format($totalTanggal, 0, ',', '.') }}
                    </h3>
                    <p class="mt-2 text-xs text-slate-400">Hari dalam dataset</p>
                </div>
                <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-sky-50 text-sky-700">
                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                            d="M8 7V3m8 4V3M4 11h16M5 5h14a1 1 0 011 1v14a1 1 0 01-1 1H5a1 1 0 01-1-1V6a1 1 0 011-1z"/>
                    </svg>
                </div>
            </div>
            <div class="mt-4 h-1.5 overflow-hidden rounded-full bg-slate-100">
                <div class="h-full w-full rounded-full bg-gradient-to-r from-sky-700 to-sky-400"></div>
            </div>
        </div>

        {{-- Kelengkapan Data --}}
        <div class="group relative overflow-hidden rounded-2xl border {{ $persentaseKelengkapan == 100 ? 'border-emerald-200' : 'border-amber-200' }} bg-white p-5 shadow-sm transition duration-200 hover:-translate-y-0.5 hover:shadow-md">
            <div class="absolute inset-x-0 top-0 h-1 bg-gradient-to-r {{ $persentaseKelengkapan == 100 ? 'from-emerald-600 to-teal-300' : 'from-amber-500 to-yellow-300' }}"></div>
            <div class="flex items-start justify-between gap-3">
                <div>
                    <p class="text-sm font-medium text-slate-500">Kelengkapan Data</p>
                    <h3 class="mt-3 text-3xl font-bold tracking-tight {{ $persentaseKelengkapan == 100 ? 'text-emerald-700' : 'text-amber-600' }}">
                        {{ number_format($persentaseKelengkapan, 2, ',', '.') }}%
                    </h3>
                    <p class="mt-2 text-xs text-slate-400">Kombinasi kelurahan dan tanggal</p>
                </div>
                <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl {{ $persentaseKelengkapan == 100 ? 'bg-emerald-50 text-emerald-700' : 'bg-amber-50 text-amber-700' }}">
                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                            d="M5 13l4 4L19 7"/>
                    </svg>
                </div>
            </div>
            <div class="mt-4 h-1.5 overflow-hidden rounded-full bg-slate-100">
                <div class="h-full rounded-full {{ $persentaseKelengkapan == 100 ? 'bg-emerald-500' : 'bg-amber-500' }}"
                     style="width: {{ max(0, min(100, $persentaseKelengkapan)) }}%"></div>
            </div>
        </div>

    </div>

    {{-- Hasil Pemeriksaan --}}
    <div class="overflow-hidden rounded-2xl border border-slate-200/80 bg-white shadow-sm">
        <div class="relative overflow-hidden border-b border-teal-800 bg-gradient-to-r from-[#183B63] via-[#245B78] to-[#0F766E] px-6 py-5">
            <div class="pointer-events-none absolute -right-8 -top-12 h-36 w-36 rounded-full border-[18px] border-white/5"></div>
            <div class="relative flex items-center gap-3">
                <div class="flex h-10 w-10 items-center justify-center rounded-xl border border-white/20 bg-white/10 text-emerald-100">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                            d="M9 12l2 2 4-4m5-2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
                <div>
                    <h3 class="text-lg font-semibold text-white">Hasil Pemeriksaan</h3>
                    <p class="mt-1 text-sm text-teal-50">Status validasi dasar dataset.</p>
                </div>
            </div>
        </div>

        <div class="space-y-3 bg-gradient-to-b from-emerald-50/50 to-white p-5 sm:p-6">
            {{-- Nilai Kosong Data Harian --}}
            <div class="flex flex-col justify-between gap-3 rounded-xl border border-slate-100 bg-slate-50/80 p-4 sm:flex-row sm:items-center">
                <div>
                    <p class="font-semibold text-slate-700">Nilai kosong data harian</p>
                    <p class="mt-1 text-xs text-slate-500">Curah hujan, pasang, dan gelombang.</p>
                </div>
                <span class="inline-flex w-fit items-center gap-2 rounded-full border px-3 py-1.5 text-sm font-semibold {{ $dataKosong == 0 ? 'border-emerald-200 bg-emerald-50 text-emerald-700' : 'border-rose-200 bg-rose-50 text-rose-700' }}">
                    <span class="h-2 w-2 rounded-full {{ $dataKosong == 0 ? 'bg-emerald-500' : 'bg-rose-500' }}"></span>
                    {{ number_format($dataKosong, 0, ',', '.') }} baris
                </span>
            </div>

            {{-- Nilai Kosong Data Master --}}
            <div class="flex flex-col justify-between gap-3 rounded-xl border border-slate-100 bg-slate-50/80 p-4 sm:flex-row sm:items-center">
                <div>
                    <p class="font-semibold text-slate-700">Nilai kosong data master</p>
                    <p class="mt-1 text-xs text-slate-500">Elevasi dan jarak pantai.</p>
                </div>
                <span class="inline-flex w-fit items-center gap-2 rounded-full border px-3 py-1.5 text-sm font-semibold {{ $masterKosong == 0 ? 'border-emerald-200 bg-emerald-50 text-emerald-700' : 'border-rose-200 bg-rose-50 text-rose-700' }}">
                    <span class="h-2 w-2 rounded-full {{ $masterKosong == 0 ? 'bg-emerald-500' : 'bg-rose-500' }}"></span>
                    {{ number_format($masterKosong, 0, ',', '.') }} kelurahan
                </span>
            </div>

            {{-- Kombinasi Duplikat --}}
            <div class="flex flex-col justify-between gap-3 rounded-xl border border-slate-100 bg-slate-50/80 p-4 sm:flex-row sm:items-center">
                <div>
                    <p class="font-semibold text-slate-700">Kombinasi duplikat</p>
                    <p class="mt-1 text-xs text-slate-500">Kelurahan dan tanggal yang tercatat lebih dari sekali.</p>
                </div>
                <span class="inline-flex w-fit items-center gap-2 rounded-full border px-3 py-1.5 text-sm font-semibold {{ $totalDuplikat == 0 ? 'border-emerald-200 bg-emerald-50 text-emerald-700' : 'border-rose-200 bg-rose-50 text-rose-700' }}">
                    <span class="h-2 w-2 rounded-full {{ $totalDuplikat == 0 ? 'bg-emerald-500' : 'bg-rose-500' }}"></span>
                    {{ number_format($totalDuplikat, 0, ',', '.') }} kombinasi
                </span>
            </div>
        </div>
    </div>

    {{-- Tanggal Tidak Lengkap --}}
    @if ($tanggalTidakLengkap->isNotEmpty())
        <div class="overflow-hidden rounded-2xl border border-amber-200 bg-white shadow-sm">
            <div class="border-b border-amber-100 bg-amber-50/60 px-6 py-5">
                <div class="flex items-center gap-3">
                    <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-amber-100 text-amber-700">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                d="M12 9v4m0 4h.01M10.3 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.7 3.86a2 2 0 00-3.4 0z"/>
                        </svg>
                    </div>
                    <div>
                        <h3 class="text-lg font-semibold text-slate-800">Detail Tanggal Tidak Lengkap</h3>
                        <p class="mt-1 text-sm text-slate-500">Tanggal yang belum memiliki data untuk seluruh kelurahan.</p>
                    </div>
                    <span class="ml-auto hidden rounded-full border border-amber-200 bg-white px-3 py-1 text-xs font-semibold text-amber-700 sm:inline-flex">
                        {{ $tanggalTidakLengkap->count() }} tanggal
                    </span>
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full whitespace-nowrap text-left text-sm">
                    <thead class="bg-slate-50 text-xs uppercase tracking-wide text-slate-500">
                        <tr>
                            <th class="px-5 py-4 font-semibold">No.</th>
                            <th class="px-5 py-4 font-semibold">Tanggal</th>
                            <th class="px-5 py-4 font-semibold">Data Tersedia</th>
                            <th class="px-5 py-4 font-semibold">Data Kurang</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-slate-600">
                        @foreach ($tanggalTidakLengkap as $index => $item)
                            <tr class="transition hover:bg-emerald-50/40">
                                <td class="px-5 py-4 text-slate-400">{{ $index + 1 }}</td>
                                <td class="px-5 py-4 font-semibold text-slate-800">
                                    {{ \Carbon\Carbon::parse($item['tanggal'])->format('d M Y') }}
                                </td>
                                <td class="px-5 py-4 tabular-nums">
                                    {{ $item['total_kelurahan_terisi'] }} / {{ $totalKelurahan }}
                                </td>
                                <td class="px-5 py-4">
                                    <span class="inline-flex rounded-full bg-rose-50 px-2.5 py-1 text-xs font-semibold text-rose-700">
                                        {{ $item['kekurangan'] }} kelurahan
                                    </span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @endif

    {{-- Statistik Variabel --}}
    <div class="overflow-hidden rounded-2xl border border-slate-200/80 bg-white shadow-sm">
        <div class="border-b border-emerald-100 bg-gradient-to-r from-emerald-50 via-teal-50/70 to-white px-6 py-5">
            <div class="flex items-center gap-3">
                <div class="flex h-10 w-10 items-center justify-center rounded-xl border border-emerald-100 bg-white text-teal-700 shadow-sm">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                            d="M4 19V5m0 14h16M8 16v-5m4 5V7m4 9v-8m4 8v-4"/>
                    </svg>
                </div>
                <div>
                    <h3 class="text-lg font-semibold text-slate-800">Statistik Variabel Lingkungan</h3>
                    <p class="mt-1 text-sm text-slate-500">Ringkasan nilai minimum, maksimum, dan rata-rata.</p>
                </div>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full whitespace-nowrap text-left text-sm">
                <thead class="bg-[#EAF6F2] text-xs uppercase tracking-wide text-[#315F63]">
                    <tr>
                        <th class="px-5 py-4 font-semibold">Variabel</th>
                        <th class="px-5 py-4 font-semibold">Minimum</th>
                        <th class="px-5 py-4 font-semibold">Maksimum</th>
                        <th class="px-5 py-4 font-semibold">Rata-rata</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-slate-600">
                    <tr class="transition hover:bg-teal-50/40">
                        <td class="px-5 py-4 font-semibold text-slate-800">Curah Hujan (mm)</td>
                        <td class="px-5 py-4 tabular-nums">{{ number_format($statistik->min_hujan ?? 0, 2, ',', '.') }}</td>
                        <td class="px-5 py-4 tabular-nums">{{ number_format($statistik->max_hujan ?? 0, 2, ',', '.') }}</td>
                        <td class="px-5 py-4"><span class="inline-flex rounded-lg bg-emerald-50 px-3 py-1.5 font-semibold tabular-nums text-emerald-800">{{ number_format($statistik->avg_hujan ?? 0, 2, ',', '.') }}</span></td>
                    </tr>
                    <tr class="transition hover:bg-teal-50/40">
                        <td class="px-5 py-4 font-semibold text-slate-800">Pasang Tertinggi (m)</td>
                        <td class="px-5 py-4 tabular-nums">{{ number_format($statistik->min_pasang ?? 0, 2, ',', '.') }}</td>
                        <td class="px-5 py-4 tabular-nums">{{ number_format($statistik->max_pasang ?? 0, 2, ',', '.') }}</td>
                        <td class="px-5 py-4"><span class="inline-flex rounded-lg bg-emerald-50 px-3 py-1.5 font-semibold tabular-nums text-emerald-800">{{ number_format($statistik->avg_pasang ?? 0, 2, ',', '.') }}</span></td>
                    </tr>
                    <tr class="transition hover:bg-teal-50/40">
                        <td class="px-5 py-4 font-semibold text-slate-800">Gelombang Tertinggi (m)</td>
                        <td class="px-5 py-4 tabular-nums">{{ number_format($statistik->min_gelombang ?? 0, 2, ',', '.') }}</td>
                        <td class="px-5 py-4 tabular-nums">{{ number_format($statistik->max_gelombang ?? 0, 2, ',', '.') }}</td>
                        <td class="px-5 py-4"><span class="inline-flex rounded-lg bg-emerald-50 px-3 py-1.5 font-semibold tabular-nums text-emerald-800">{{ number_format($statistik->avg_gelombang ?? 0, 2, ',', '.') }}</span></td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

    {{-- Distribusi Kelurahan --}}
    <div class="overflow-hidden rounded-2xl border border-slate-200/80 bg-white shadow-sm">
        <div class="border-b border-emerald-100 bg-gradient-to-r from-emerald-50 via-teal-50/70 to-white px-6 py-5">
            <div class="flex items-center gap-3">
                <div class="flex h-10 w-10 items-center justify-center rounded-xl border border-emerald-100 bg-white text-teal-700 shadow-sm">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                            d="M3 21h18M5 21V7l8-4v18m6 0V11l-6-4M9 9v.01M9 12v.01M9 15v.01M9 18v.01m8-5v.01m0 3v.01"/>
                    </svg>
                </div>
                <div>
                    <h3 class="text-lg font-semibold text-slate-800">Distribusi Data per Kelurahan</h3>
                    <p class="mt-1 text-sm text-slate-500">Perbandingan jumlah data yang tersimpan pada setiap wilayah.</p>
                </div>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full whitespace-nowrap text-left text-sm">
                <thead class="bg-[#EAF6F2] text-xs uppercase tracking-wide text-[#315F63]">
                    <tr>
                        <th class="px-5 py-4 font-semibold">No.</th>
                        <th class="px-5 py-4 font-semibold">Kelurahan</th>
                        <th class="px-5 py-4 font-semibold">Jumlah Data</th>
                        <th class="px-5 py-4 font-semibold">Target</th>
                        <th class="px-5 py-4 font-semibold">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-slate-600">
                    @foreach ($distribusiKelurahan as $index => $item)
                        <tr class="transition hover:bg-teal-50/40">
                            <td class="px-5 py-4 text-slate-400">{{ $index + 1 }}</td>
                            <td class="px-5 py-4 font-semibold text-slate-800">{{ $item->nama_kelurahan }}</td>
                            <td class="min-w-[190px] px-5 py-4">
                                <div class="flex items-center justify-between gap-3">
                                    <span class="font-semibold tabular-nums text-slate-700">{{ number_format($item->data_harian_count) }}</span>
                                    <span class="text-xs tabular-nums text-slate-400">
                                        {{ $jumlahHariPeriode > 0 ? number_format(min(100, ($item->tanggal_terisi_count / $jumlahHariPeriode) * 100), 0) : 0 }}%
                                    </span>
                                </div>
                                <div class="mt-2 h-1.5 overflow-hidden rounded-full bg-slate-100">
                                    <div class="h-full rounded-full bg-gradient-to-r from-teal-700 to-emerald-400"
                                         style="width: {{ $jumlahHariPeriode > 0 ? max(0, min(100, ($item->tanggal_terisi_count / $jumlahHariPeriode) * 100)) : 0 }}%"></div>
                                </div>
                            </td>
                            <td class="px-5 py-4 tabular-nums text-slate-500">
                                {{ number_format($jumlahHariPeriode) }}
                            </td>
                            <td class="px-5 py-4">
                                @if ($item->tanggal_terisi_count == $jumlahHariPeriode)
                                    <span class="inline-flex items-center gap-1.5 rounded-full border border-emerald-200 bg-emerald-50 px-3 py-1 text-xs font-semibold text-emerald-700">
                                        <span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span>
                                        Lengkap
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1.5 rounded-full border border-amber-200 bg-amber-50 px-3 py-1 text-xs font-semibold text-amber-700">
                                        <span class="h-1.5 w-1.5 rounded-full bg-amber-500"></span>
                                        Perlu diperiksa
                                    </span>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    {{-- Periode Dataset --}}
    <div class="overflow-hidden rounded-2xl border border-slate-200/80 bg-white shadow-sm">
        <div class="relative overflow-hidden border-b border-teal-800 bg-gradient-to-r from-[#183B63] via-[#245B78] to-[#0F766E] px-6 py-5">
            <div class="pointer-events-none absolute -right-8 -top-12 h-36 w-36 rounded-full border-[18px] border-white/5"></div>
            <div class="relative flex items-center gap-3">
                <div class="flex h-10 w-10 items-center justify-center rounded-xl border border-white/20 bg-white/10 text-emerald-100">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                            d="M8 7V3m8 4V3M4 11h16M5 5h14a1 1 0 011 1v14a1 1 0 01-1 1H5a1 1 0 01-1-1V6a1 1 0 011-1z"/>
                    </svg>
                </div>
                <div>
                    <h3 class="text-lg font-semibold text-white">Periode Dataset</h3>
                    <p class="mt-1 text-sm text-teal-50">Rentang waktu data lingkungan yang tersimpan.</p>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 gap-4 p-5 sm:grid-cols-2 sm:p-6">
            <div class="relative overflow-hidden rounded-xl border border-blue-100 bg-gradient-to-br from-blue-50 to-white p-5">
                <div class="absolute right-4 top-4 rounded-lg bg-white p-2 text-blue-700 shadow-sm">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M8 7V3m8 4V3M4 11h16M5 5h14a1 1 0 011 1v14a1 1 0 01-1 1H5a1 1 0 01-1-1V6a1 1 0 011-1z"/></svg>
                </div>
                <p class="text-sm font-semibold text-blue-800">Tanggal Awal</p>
                <p class="mt-3 text-2xl font-bold tracking-tight text-slate-800">
                    {{ $tanggalAwal ? \Carbon\Carbon::parse($tanggalAwal)->format('d M Y') : '-' }}
                </p>
            </div>
            <div class="relative overflow-hidden rounded-xl border border-emerald-200 bg-gradient-to-br from-emerald-50 to-white p-5">
                <div class="absolute right-4 top-4 rounded-lg bg-white p-2 text-emerald-700 shadow-sm">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M8 7V3m8 4V3M4 11h16M5 5h14a1 1 0 011 1v14a1 1 0 01-1 1H5a1 1 0 01-1-1V6a1 1 0 011-1z"/></svg>
                </div>
                <p class="text-sm font-semibold text-emerald-800">Tanggal Akhir</p>
                <p class="mt-3 text-2xl font-bold tracking-tight text-slate-800">
                    {{ $tanggalAkhir ? \Carbon\Carbon::parse($tanggalAkhir)->format('d M Y') : '-' }}
                </p>
            </div>
        </div>
    </div>

</div>

@endsection
