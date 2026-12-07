@extends('layouts.admin')

@section('title', 'Detail Kelurahan')

@section('content')
<div class="space-y-7">

    {{-- Header --}}
    <div class="relative overflow-hidden rounded-2xl bg-gradient-to-r from-[#183B63] via-[#245B78] to-[#0F766E] px-6 py-6 shadow-sm sm:px-7">
        <div class="pointer-events-none absolute -right-10 -top-16 h-48 w-48 rounded-full border-[22px] border-white/5"></div>
        <div class="pointer-events-none absolute right-24 -bottom-20 h-40 w-40 rounded-full bg-white/5"></div>

        <div class="relative z-10">
            <a href="{{ route('admin.kelurahan.index') }}"
               class="inline-flex items-center gap-2 text-sm font-medium text-white/75 transition hover:text-white">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 18l-6-6 6-6"/>
                </svg>
                Kembali ke Data Kelurahan
            </a>

            <div class="mt-4 flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-[0.18em] text-white/70">
                        NAUTIKA · Data Wilayah
                    </p>
                    <h1 class="mt-2 text-2xl font-bold tracking-tight text-white sm:text-3xl">
                        {{ $kelurahan->nama_kelurahan }}
                    </h1>
                    <p class="mt-2 text-sm text-white/75">
                        Detail informasi wilayah dan riwayat data harian.
                    </p>
                </div>

                <span class="inline-flex w-fit items-center gap-2 rounded-xl border border-white/15 bg-white/10 px-4 py-2.5 text-sm font-semibold text-white backdrop-blur-sm">
                    <span class="h-2 w-2 rounded-full bg-[#A7E5D2]"></span>
                    Detail Wilayah
                </span>
            </div>
        </div>
    </div>


    {{-- Statistik Kelurahan --}}
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">

        <div class="relative overflow-hidden rounded-2xl border border-[#D8E8E3] bg-white p-5 shadow-sm">
            <div class="absolute right-0 top-0 h-20 w-20 rounded-bl-full bg-[#E4F1EE]/70"></div>
            <div class="relative flex items-center justify-between">
                <p class="text-sm font-medium text-slate-500">Kode Wilayah</p>
                <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-[#E4F1EE] text-[#0F766E]">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 21s7-5.5 7-12a7 7 0 1 0-14 0c0 6.5 7 12 7 12z"/>
                        <circle cx="12" cy="9" r="2.5"/>
                    </svg>
                </span>
            </div>
            <p class="relative mt-4 text-xl font-bold tracking-tight text-[#183B63]">
                {{ $kelurahan->kode_wilayah }}
            </p>
            <p class="relative mt-1 text-xs text-slate-400">Identitas wilayah</p>
        </div>

        <div class="relative overflow-hidden rounded-2xl border border-[#DCE7EE] bg-white p-5 shadow-sm">
            <div class="absolute right-0 top-0 h-20 w-20 rounded-bl-full bg-[#EAF2F7]/80"></div>
            <div class="relative flex items-center justify-between">
                <p class="text-sm font-medium text-slate-500">Elevasi</p>
                <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-[#EAF2F7] text-[#245B78]">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 17l6-6 4 4 8-9"/>
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 6h6v6"/>
                    </svg>
                </span>
            </div>
            <p class="relative mt-4 text-2xl font-bold tracking-tight text-[#183B63]">
                {{ number_format($kelurahan->elevasi, 2, ',', '.') }}
                <span class="text-sm font-semibold text-slate-400">m</span>
            </p>
            <p class="relative mt-1 text-xs text-slate-400">Ketinggian wilayah</p>
        </div>

        <div class="relative overflow-hidden rounded-2xl border border-[#D8E8E3] bg-white p-5 shadow-sm">
            <div class="absolute right-0 top-0 h-20 w-20 rounded-bl-full bg-[#E4F1EE]/70"></div>
            <div class="relative flex items-center justify-between">
                <p class="text-sm font-medium text-slate-500">Jarak Pantai</p>
                <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-[#DDF5EF] text-[#0F766E]">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 16c2.2 0 2.2-2 4.4-2s2.2 2 4.4 2 2.2-2 4.4-2 2.2 2 4.4 2"/>
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 20c2.2 0 2.2-2 4.4-2s2.2 2 4.4 2 2.2-2 4.4-2 2.2 2 4.4 2"/>
                    </svg>
                </span>
            </div>
            <p class="relative mt-4 text-2xl font-bold tracking-tight text-[#183B63]">
                {{ number_format($kelurahan->jarak_pantai, 2, ',', '.') }}
                <span class="text-sm font-semibold text-slate-400">km</span>
            </p>
            <p class="relative mt-1 text-xs text-slate-400">Jarak dari garis pantai</p>
        </div>

        <div class="relative overflow-hidden rounded-2xl border border-[#E9E3D5] bg-white p-5 shadow-sm">
            <div class="absolute right-0 top-0 h-20 w-20 rounded-bl-full bg-[#F7F2E8]/80"></div>
            <div class="relative flex items-center justify-between">
                <p class="text-sm font-medium text-slate-500">Total Data Harian</p>
                <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-[#F7F2E8] text-[#9A6B24]">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M7 3h7l5 5v13H7a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" d="M14 3v5h5M9 13h6M9 17h6"/>
                    </svg>
                </span>
            </div>
            <p class="relative mt-4 text-2xl font-bold tracking-tight text-[#183B63]">
                {{ number_format($totalData) }}
            </p>
            <p class="relative mt-1 text-xs text-slate-400">Data tercatat untuk wilayah ini</p>
        </div>

    </div>


    {{-- Periode Data --}}
    <div class="overflow-hidden rounded-2xl border border-slate-200/80 bg-white shadow-sm">
        <div class="flex items-center gap-3 border-b border-slate-100 px-5 py-5 sm:px-6">
            <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-[#E4F1EE] text-[#0F766E]">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                    <rect x="3" y="5" width="18" height="16" rx="2"/>
                    <path stroke-linecap="round" d="M16 3v4M8 3v4M3 10h18"/>
                </svg>
            </span>
            <div>
                <h2 class="font-bold text-[#183B63]">Periode Data</h2>
                <p class="mt-0.5 text-xs text-slate-500">Rentang waktu data harian yang tersedia</p>
            </div>
        </div>

        <div class="grid grid-cols-1 gap-4 p-5 sm:grid-cols-2 sm:p-6">
            <div class="rounded-xl border border-[#DCE8E3] bg-gradient-to-br from-[#F3F8F6] to-white p-4">
                <p class="text-xs font-semibold uppercase tracking-wider text-[#0F766E]">Tanggal Awal</p>
                <p class="mt-2 text-lg font-bold text-[#183B63]">
                    {{ $tanggalAwal ? \Carbon\Carbon::parse($tanggalAwal)->format('d M Y') : '-' }}
                </p>
            </div>

            <div class="rounded-xl border border-[#DCE8E3] bg-gradient-to-br from-[#F3F8F6] to-white p-4">
                <p class="text-xs font-semibold uppercase tracking-wider text-[#0F766E]">Tanggal Akhir</p>
                <p class="mt-2 text-lg font-bold text-[#183B63]">
                    {{ $tanggalAkhir ? \Carbon\Carbon::parse($tanggalAkhir)->format('d M Y') : '-' }}
                </p>
            </div>
        </div>
    </div>


    {{-- Riwayat Data Harian --}}
    <div class="overflow-hidden rounded-2xl border border-slate-200/80 bg-white shadow-sm">

        <div class="flex flex-col gap-2 border-b border-slate-100 px-5 py-5 sm:flex-row sm:items-center sm:justify-between sm:px-6">
            <div>
                <div class="flex items-center gap-2">
                    <span class="h-5 w-1 rounded-full bg-[#0F766E]"></span>
                    <h2 class="font-bold text-[#183B63]">Riwayat Data Harian</h2>
                </div>
                <p class="mt-1.5 pl-3 text-xs text-slate-500">
                    Informasi kondisi cuaca dan perairan pada wilayah ini.
                </p>
            </div>
            <span class="inline-flex w-fit items-center rounded-full border border-[#D8E8E3] bg-[#F3F8F6] px-3 py-1.5 text-xs font-semibold text-[#0F766E]">
                {{ $dataHarian->total() }} Data
            </span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full min-w-[760px] text-left text-sm">
                <thead class="bg-[#EDF4F2] text-[11px] uppercase tracking-wider text-[#245B78]">
                    <tr>
                        <th class="whitespace-nowrap px-5 py-4 font-bold">No.</th>
                        <th class="whitespace-nowrap px-5 py-4 font-bold">Tanggal</th>
                        <th class="whitespace-nowrap px-5 py-4 text-right font-bold">Curah Hujan</th>
                        <th class="whitespace-nowrap px-5 py-4 text-right font-bold">Pasang Tertinggi</th>
                        <th class="whitespace-nowrap px-5 py-4 text-right font-bold">Gelombang Tertinggi</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-slate-100 text-slate-600">
                    @forelse ($dataHarian as $data)
                        <tr class="transition-colors duration-150 hover:bg-[#F3F8F6]">
                            <td class="whitespace-nowrap px-5 py-4 text-slate-400">
                                {{ $dataHarian->firstItem() + $loop->index }}
                            </td>

                            <td class="whitespace-nowrap px-5 py-4 font-semibold text-slate-700">
                                {{ \Carbon\Carbon::parse($data->tanggal)->format('d-m-Y') }}
                            </td>

                            <td class="whitespace-nowrap px-5 py-4 text-right">
                                <span class="font-semibold tabular-nums text-slate-700">{{ number_format($data->curah_hujan, 2, ',', '.') }}</span>
                                <span class="ml-0.5 text-xs text-slate-400">mm</span>
                            </td>

                            <td class="whitespace-nowrap px-5 py-4 text-right">
                                <span class="font-semibold tabular-nums text-slate-700">{{ number_format($data->pasang_tertinggi, 2, ',', '.') }}</span>
                                <span class="ml-0.5 text-xs text-slate-400">m</span>
                            </td>

                            <td class="whitespace-nowrap px-5 py-4 text-right">
                                <span class="font-semibold tabular-nums text-slate-700">{{ number_format($data->gelombang_tertinggi, 2, ',', '.') }}</span>
                                <span class="ml-0.5 text-xs text-slate-400">m</span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-5 py-14 text-center">
                                <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-[#EDF6F3] text-[#0F766E]">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-7 w-7" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                        <rect x="3" y="5" width="18" height="16" rx="2"/>
                                        <path stroke-linecap="round" d="M16 3v4M8 3v4M3 10h18"/>
                                    </svg>
                                </div>
                                <p class="mt-3 font-semibold text-slate-700">Belum ada data harian</p>
                                <p class="mt-1 text-sm text-slate-400">Data harian untuk kelurahan ini belum tersedia.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="border-t border-slate-100 px-5 py-4 sm:px-6">
            {{ $dataHarian->links('vendor.pagination.pastel') }}
        </div>

    </div>

</div>
@endsection
