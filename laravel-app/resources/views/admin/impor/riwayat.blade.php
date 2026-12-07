@extends('layouts.admin')

@section('title', 'Riwayat Impor')

@section('content')

{{-- Header Halaman --}}
<div class="mb-8">
    <div class="relative overflow-hidden rounded-2xl bg-gradient-to-r from-[#183B63] via-[#245B78] to-[#0F766E] px-6 py-6 shadow-sm sm:px-7">
        <div class="pointer-events-none absolute -right-10 -top-16 h-56 w-56 rounded-full border-[28px] border-white/5"></div>
        <div class="pointer-events-none absolute -bottom-24 right-36 h-44 w-44 rounded-full bg-white/5"></div>

        <div class="relative flex flex-col gap-5 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <div class="mb-2 inline-flex items-center gap-2 rounded-full border border-white/20 bg-white/10 px-3 py-1 text-[11px] font-semibold uppercase tracking-[0.16em] text-teal-50">
                    <span class="h-1.5 w-1.5 rounded-full bg-emerald-300"></span>
                    NAUTIKA · Riwayat Impor
                </div>
                <h2 class="text-2xl font-bold tracking-tight text-white sm:text-3xl">Riwayat Impor</h2>
                <p class="mt-2 max-w-2xl text-sm leading-relaxed text-blue-100">
                    Lihat catatan seluruh proses pengunggahan dan impor dataset.
                </p>
            </div>

            <div class="inline-flex w-fit shrink-0 items-center gap-2 rounded-xl border border-white/20 bg-white/10 px-4 py-3 text-sm font-semibold text-white shadow-sm backdrop-blur-sm">
                <svg class="h-5 w-5 text-teal-100" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 8v4l3 2m6-2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                Log Aktivitas Impor
            </div>
        </div>
    </div>
</div>

{{-- Ringkasan --}}
<div class="mb-6 grid grid-cols-1 gap-4 sm:grid-cols-3">

    {{-- Total Proses Impor --}}
    <div class="relative overflow-hidden rounded-2xl border border-slate-200 bg-white p-5 shadow-sm transition hover:-translate-y-0.5 hover:shadow-md">
        <div class="absolute inset-x-0 top-0 h-1 bg-[#183B63]"></div>
        <div class="flex items-center justify-between gap-3">
            <div>
                <p class="text-sm font-medium text-slate-500">Total Proses Impor</p>
                <h3 class="mt-2 text-3xl font-bold text-slate-800">
                    {{ number_format($riwayatImpor->total(), 0, ',', '.') }}
                </h3>
                <p class="mt-1 text-xs text-slate-400">Seluruh riwayat tersimpan</p>
            </div>
            <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-[#EAF1F8] text-[#183B63]">
                <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                        d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                </svg>
            </div>
        </div>
    </div>

    {{-- Data Berhasil --}}
    <div class="relative overflow-hidden rounded-2xl border border-slate-200 bg-white p-5 shadow-sm transition hover:-translate-y-0.5 hover:shadow-md">
        <div class="absolute inset-x-0 top-0 h-1 bg-emerald-500"></div>
        <div class="flex items-center justify-between gap-3">
            <div>
                <p class="text-sm font-medium text-slate-500">Data Berhasil</p>
                <h3 class="mt-2 text-3xl font-bold text-emerald-600">
                    {{ number_format($riwayatImpor->sum('data_berhasil'), 0, ',', '.') }}
                </h3>
                <p class="mt-1 text-xs text-slate-400">Pada halaman ini</p>
            </div>
            <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-emerald-50 text-emerald-600">
                <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                        d="M5 13l4 4L19 7"/>
                </svg>
            </div>
        </div>
    </div>

    {{-- Data Gagal --}}
    <div class="relative overflow-hidden rounded-2xl border border-slate-200 bg-white p-5 shadow-sm transition hover:-translate-y-0.5 hover:shadow-md">
        <div class="absolute inset-x-0 top-0 h-1 bg-rose-500"></div>
        <div class="flex items-center justify-between gap-3">
            <div>
                <p class="text-sm font-medium text-slate-500">Data Gagal</p>
                <h3 class="mt-2 text-3xl font-bold text-rose-600">
                    {{ number_format($riwayatImpor->sum('data_gagal'), 0, ',', '.') }}
                </h3>
                <p class="mt-1 text-xs text-slate-400">Pada halaman ini</p>
            </div>
            <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-rose-50 text-rose-600">
                <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                        d="M6 6l12 12M18 6L6 18"/>
                </svg>
            </div>
        </div>
    </div>

</div>


{{-- Tabel Riwayat --}}
<div class="overflow-hidden rounded-2xl border border-[#D9E8E5] bg-white shadow-sm">

    {{-- Header Tabel --}}
    <div class="flex flex-col justify-between gap-3 border-b border-white/10 bg-gradient-to-r from-[#183B63] to-[#245B78] px-5 py-5 sm:flex-row sm:items-center">
        <div>
            <h3 class="font-semibold text-white">Daftar Riwayat Impor</h3>
            <p class="mt-1 text-xs text-blue-100">
                Menampilkan
                <span class="font-semibold text-white">{{ $riwayatImpor->count() }}</span>
                dari
                <span class="font-semibold text-white">{{ $riwayatImpor->total() }}</span>
                proses impor.
            </p>
        </div>

        <a href="{{ route('admin.impor.index') }}"
           class="inline-flex items-center justify-center gap-2 rounded-xl bg-white px-4 py-2.5 text-sm font-semibold text-[#0F766E] shadow-sm transition duration-200 hover:bg-[#E1F4EF] hover:shadow-md focus:outline-none focus:ring-2 focus:ring-white/70 focus:ring-offset-2 focus:ring-offset-[#245B78]">
            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M12 5v14m-7-7h14"/>
            </svg>
            Upload Data Baru
        </a>
    </div>

    {{-- Isi Tabel --}}
    <div class="overflow-x-auto">
        <table class="w-full min-w-[950px] whitespace-nowrap text-left text-sm">

            {{-- Header Kolom --}}
            <thead class="bg-[#EDF4F2] text-xs uppercase tracking-wide text-[#426B70]">
                <tr>
                    <th class="px-5 py-4 font-bold">No.</th>
                    <th class="px-5 py-4 font-bold">Nama File</th>
                    <th class="px-5 py-4 font-bold">Waktu Impor</th>
                    <th class="px-5 py-4 font-bold">Admin</th>
                    <th class="px-5 py-4 text-center font-bold">Total Data</th>
                    <th class="px-5 py-4 text-center font-bold">Berhasil</th>
                    <th class="px-5 py-4 text-center font-bold">Gagal</th>
                    <th class="px-5 py-4 text-center font-bold">Status</th>
                </tr>
            </thead>

            <tbody class="divide-y divide-[#EDF2F0]">

                @forelse ($riwayatImpor as $index => $impor)
                    <tr class="group transition-colors duration-200 hover:bg-[#F0F8F5]">

                        {{-- Nomor --}}
                        <td class="px-5 py-5 text-slate-400 tabular-nums">
                            {{ $riwayatImpor->firstItem() + $index }}
                        </td>

                        {{-- Nama File --}}
                        <td class="px-5 py-5">
                            <div class="flex items-center gap-3">
                                <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-[#E1F4EF] text-[#0F766E] ring-1 ring-[#CDE5DF] transition-colors group-hover:bg-white">
                                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                            d="M14 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V8zM14 2v6h6M8 13h8m-8 4h8"/>
                                    </svg>
                                </div>

                                <span class="block max-w-[260px] truncate font-semibold text-slate-700"
                                      title="{{ $impor->nama_file }}">
                                    {{ $impor->nama_file }}
                                </span>
                            </div>
                        </td>

                        {{-- Waktu Impor --}}
                        <td class="px-5 py-5 text-slate-600">
                            {{ $impor->created_at?->format('d-m-Y H:i') ?? '-' }}
                        </td>

                        {{-- Admin --}}
                        <td class="px-5 py-5 text-slate-600">
                            {{ $impor->user->name ?? 'Tidak diketahui' }}
                        </td>

                        {{-- Total Data --}}
                        <td class="px-5 py-5 text-center font-semibold tabular-nums text-slate-700">
                            {{ number_format($impor->total_data) }}
                        </td>

                        {{-- Berhasil --}}
                        <td class="px-5 py-5 text-center font-semibold tabular-nums text-emerald-600">
                            {{ number_format($impor->data_berhasil) }}
                        </td>

                        {{-- Gagal --}}
                        <td class="px-5 py-5 text-center font-semibold tabular-nums text-rose-600">
                            {{ number_format($impor->data_gagal) }}
                        </td>

                        {{-- Status --}}
                        <td class="px-5 py-5 text-center">
                            @if ($impor->status === 'berhasil')
                                <span class="inline-flex items-center gap-1.5 rounded-full border border-emerald-200 bg-emerald-50 px-3 py-1.5 text-xs font-semibold text-emerald-700">
                                    <span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span>
                                    Berhasil
                                </span>
                            @elseif ($impor->status === 'gagal')
                                <span class="inline-flex items-center gap-1.5 rounded-full border border-rose-200 bg-rose-50 px-3 py-1.5 text-xs font-semibold text-rose-700">
                                    <span class="h-1.5 w-1.5 rounded-full bg-rose-500"></span>
                                    Gagal
                                </span>
                            @else
                                <span class="inline-flex items-center gap-1.5 rounded-full border border-amber-200 bg-amber-50 px-3 py-1.5 text-xs font-semibold text-amber-700">
                                    <span class="h-1.5 w-1.5 rounded-full bg-amber-500"></span>
                                    Diproses
                                </span>
                            @endif
                        </td>

                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="px-5 py-14 text-center">
                            <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-[#EDF4F2] text-[#0F766E]">
                                <svg class="h-7 w-7" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                        d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h6l5 5v11a2 2 0 01-2 2z"/>
                                </svg>
                            </div>

                            <p class="mt-3 font-semibold text-slate-700">
                                Belum ada riwayat impor.
                            </p>
                            <p class="mt-1 text-sm text-slate-400">
                                Riwayat akan muncul setelah proses impor dilakukan.
                            </p>
                        </td>
                    </tr>
                @endforelse

            </tbody>
        </table>
    </div>
</div>

    {{-- Pagination --}}
    <div class="border-t border-slate-100 px-5 py-4">
        {{ $riwayatImpor->links('vendor.pagination.pastel') }}
    </div>

</div>

@endsection
