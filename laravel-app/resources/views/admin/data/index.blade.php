@extends('layouts.admin')

@section('title', 'Data Harian')

@section('content')

{{-- Header Halaman --}}
<div class="mb-8">
    <div class="relative overflow-hidden rounded-2xl bg-gradient-to-r from-[#183B63] via-[#245B78] to-[#0F766E] px-6 py-6 shadow-sm sm:px-7">
        <div class="pointer-events-none absolute -right-10 -top-16 h-56 w-56 rounded-full border-[28px] border-white/5"></div>
        <div class="pointer-events-none absolute -bottom-24 right-36 h-44 w-44 rounded-full bg-white/5"></div>

        <div class="relative flex flex-col gap-5 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <div class="mb-2 inline-flex items-center gap-2 rounded-full border border-white/20 bg-white/10 px-3 py-1 text-[11px] font-semibold uppercase tracking-[0.16em] text-teal-50">
                    <span class="h-1.5 w-1.5 rounded-full bg-teal-200"></span>
                    NAUTIKA · Data Lingkungan
                </div>
                <h2 class="text-2xl font-bold tracking-tight text-white sm:text-3xl">Data Harian</h2>
                <p class="mt-2 max-w-2xl text-sm leading-relaxed text-blue-100">
                    Kelola dan pantau catatan parameter lingkungan harian pada setiap kelurahan.
                </p>
            </div>

            <div class="inline-flex w-fit shrink-0 items-center gap-2 rounded-xl border border-white/20 bg-white/10 px-4 py-3 text-sm font-semibold text-white shadow-sm backdrop-blur-sm">
                <svg class="h-5 w-5 text-teal-100" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M8 7V3m8 4V3M4 11h16M5 5h14a1 1 0 011 1v14a1 1 0 01-1 1H5a1 1 0 01-1-1V6a1 1 0 011-1z"/>
                </svg>
                Periode Implementasi 2026
            </div>
        </div>
    </div>
</div>

{{-- Ringkasan --}}
<div class="mb-6 grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-3">

    {{-- Total Data --}}
    <div class="group relative overflow-hidden rounded-2xl border border-blue-100 bg-white p-5 shadow-sm transition duration-200 hover:-translate-y-0.5 hover:shadow-md">
        <div class="absolute inset-x-0 top-0 h-1 bg-gradient-to-r from-[#183B63] to-[#397BA0]"></div>
        <div class="flex items-center justify-between gap-4">
            <div>
                <p class="text-sm font-medium text-slate-500">Total Data</p>
                <h3 class="mt-2 text-3xl font-bold tracking-tight text-slate-800">{{ number_format($dataHarian->total(), 0, ',', '.') }}</h3>
                <p class="mt-1 text-xs text-slate-400">Jumlah data sesuai filter</p>
            </div>
            <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-blue-50 text-[#245B78] ring-1 ring-blue-100 transition group-hover:bg-blue-100">
                <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                </svg>
            </div>
        </div>
    </div>

    {{-- Jumlah Kelurahan --}}
    <div class="group relative overflow-hidden rounded-2xl border border-teal-100 bg-white p-5 shadow-sm transition duration-200 hover:-translate-y-0.5 hover:shadow-md">
        <div class="absolute inset-x-0 top-0 h-1 bg-gradient-to-r from-teal-700 to-teal-400"></div>
        <div class="flex items-center justify-between gap-4">
            <div>
                <p class="text-sm font-medium text-slate-500">Jumlah Kelurahan</p>
                <h3 class="mt-2 text-3xl font-bold tracking-tight text-slate-800">{{ $daftarKelurahan->count() }}</h3>
                <p class="mt-1 text-xs text-slate-400">Kelurahan terdaftar</p>
            </div>
            <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-teal-50 text-teal-700 ring-1 ring-teal-100 transition group-hover:bg-teal-100">
                <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M17 20h5v-2a3 3 0 00-5.2-2M17 20H7m10 0v-2c0-.7-.15-1.37-.42-1.96M7 20H2v-2a3 3 0 015.2-2M7 20v-2c0-.7.15-1.37.42-1.96m0 0a5 5 0 019.16 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                </svg>
            </div>
        </div>
    </div>

    {{-- Periode Data --}}
    <div class="group relative overflow-hidden rounded-2xl border border-emerald-100 bg-white p-5 shadow-sm transition duration-200 hover:-translate-y-0.5 hover:shadow-md sm:col-span-2 xl:col-span-1">
        <div class="absolute inset-x-0 top-0 h-1 bg-gradient-to-r from-emerald-600 to-teal-300"></div>
        <div class="flex items-center justify-between gap-4">
            <div>
                <p class="text-sm font-medium text-slate-500">Periode Data</p>
                <h3 class="mt-2 text-3xl font-bold tracking-tight text-slate-800">2026</h3>
                <p class="mt-1 text-xs text-slate-400">Periode implementasi</p>
            </div>
            <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-emerald-50 text-emerald-700 ring-1 ring-emerald-100 transition group-hover:bg-emerald-100">
                <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M8 7V3m8 4V3M4 11h16M5 5h14a1 1 0 011 1v14a1 1 0 01-1 1H5a1 1 0 01-1-1V6a1 1 0 011-1z"/>
                </svg>
            </div>
        </div>
    </div>

</div>

{{-- Filter Data --}}
<div class="mb-6 overflow-hidden rounded-2xl border border-slate-200/80 bg-white shadow-sm">
    <div class="flex items-center gap-3 border-b border-teal-100 bg-[#E1F4EF] px-5 py-4 sm:px-6">
        <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-teal-50 text-teal-700 ring-1 ring-teal-100">
            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M3 4h18M6 8h12m-9 4h6m-4 4h2"/>
            </svg>
        </div>
        <div>
            <h3 class="font-semibold text-slate-800">Filter Data</h3>
            <p class="mt-0.5 text-xs text-slate-500">Persempit data berdasarkan tanggal dan wilayah kelurahan.</p>
        </div>
    </div>

    <form action="{{ route('admin.data.index') }}" method="GET" class="grid grid-cols-1 items-end gap-4 p-5 sm:p-6 md:grid-cols-3">
        <div>
            <label for="filter-tanggal" class="mb-2 block text-sm font-semibold text-slate-600">Tanggal</label>
            <input id="filter-tanggal" type="date" name="tanggal" value="{{ request('tanggal') }}"
                   class="w-full rounded-xl border border-slate-200 bg-slate-50 px-3.5 py-2.5 text-sm text-slate-700 outline-none transition placeholder:text-slate-400 hover:border-slate-300 focus:border-teal-600 focus:bg-white focus:ring-4 focus:ring-teal-600/10">
        </div>

        <div>
            <label for="filter-kelurahan" class="mb-2 block text-sm font-semibold text-slate-600">Kelurahan</label>
            <select id="filter-kelurahan" name="kelurahan_id"
                    class="w-full rounded-xl border border-slate-200 bg-slate-50 px-3.5 py-2.5 text-sm text-slate-700 outline-none transition hover:border-slate-300 focus:border-teal-600 focus:bg-white focus:ring-4 focus:ring-teal-600/10">
                <option value="">Semua Kelurahan</option>
                @foreach ($daftarKelurahan as $kelurahan)
                    <option value="{{ $kelurahan->id }}" {{ request('kelurahan_id') == $kelurahan->id ? 'selected' : '' }}>
                        {{ $kelurahan->nama_kelurahan }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="flex flex-wrap gap-2">
            <button type="submit" class="inline-flex items-center justify-center gap-2 rounded-xl bg-teal-700 px-4 py-2.5 text-sm font-semibold text-white shadow-sm shadow-teal-900/10 transition hover:bg-teal-800 focus:outline-none focus:ring-4 focus:ring-teal-600/20">
                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-5-5m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                </svg>
                Terapkan Filter
            </button>
            <a href="{{ route('admin.data.index') }}" class="inline-flex items-center justify-center gap-2 rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm font-semibold text-slate-600 transition hover:border-slate-300 hover:bg-slate-50 focus:outline-none focus:ring-4 focus:ring-slate-200">
                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M4 4v6h6M5.6 15a7 7 0 101.1-7.4L4 10"/>
                </svg>
                Reset
            </a>
        </div>
    </form>
</div>

{{-- Tabel Data --}}
<div class="overflow-hidden rounded-2xl border border-slate-200/80 bg-white shadow-sm">
    <div class="flex flex-col justify-between gap-3 border-b border-[#245B78] bg-[#183B63] px-5 py-5 sm:flex-row sm:items-center sm:px-6">
        <div>
            <div class="flex flex-wrap items-center gap-2">
                <h3 class="font-semibold text-white">Daftar Data Lingkungan</h3>
                <span class="inline-flex items-center rounded-full border border-white/20 bg-white/10 px-2.5 py-1 text-[10px] font-bold uppercase tracking-wider text-teal-100">Data Historis</span>
            </div>
            <p class="mt-1.5 text-xs text-slate-500">
                <span class="text-blue-100">Menampilkan</span> <span class="font-bold text-teal-200">{{ $dataHarian->count() }}</span>
                <span class="text-blue-100">dari</span> <span class="font-bold text-white">{{ number_format($dataHarian->total(), 0, ',', '.') }}</span> <span class="text-blue-100">data.</span>
            </p>
        </div>

        <div class="inline-flex w-fit items-center gap-2 rounded-xl border border-teal-200/30 bg-white/10 px-3 py-2 text-xs font-semibold text-teal-50">
            <span class="relative flex h-2 w-2">
                <span class="absolute inline-flex h-full w-full animate-ping rounded-full bg-teal-200 opacity-40"></span>
                <span class="relative inline-flex h-2 w-2 rounded-full bg-teal-200"></span>
            </span>
            Parameter Lingkungan
        </div>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full min-w-[900px] whitespace-nowrap text-left text-sm">
            <thead class="bg-[#F0FAF7] text-[11px] uppercase tracking-wider text-[#28766F]">
                <tr class="border-y border-teal-100">
                    <th scope="col" class="px-5 py-4 font-bold">Tanggal</th>
                    <th scope="col" class="px-5 py-4 font-bold">Kelurahan</th>
                    <th scope="col" class="px-5 py-4 text-center font-bold">Elevasi <span class="font-medium normal-case text-slate-400">(m)</span></th>
                    <th scope="col" class="px-5 py-4 text-center font-bold">Curah Hujan <span class="font-medium normal-case text-slate-400">(mm)</span></th>
                    <th scope="col" class="px-5 py-4 text-center font-bold">Pasang <span class="font-medium normal-case text-slate-400">(m)</span></th>
                    <th scope="col" class="px-5 py-4 text-center font-bold">Gelombang <span class="font-medium normal-case text-slate-400">(m)</span></th>
                    <th scope="col" class="px-5 py-4 text-center font-bold">Jarak Pantai <span class="font-medium normal-case text-slate-400">(km)</span></th>
                </tr>
            </thead>

            <tbody class="divide-y divide-slate-100">
                @forelse ($dataHarian as $data)
                    <tr class="transition-colors duration-150 odd:bg-white even:bg-slate-50/40 hover:bg-teal-50/70">
                        <td class="px-5 py-4 font-semibold tabular-nums text-slate-700">
                            {{ \Carbon\Carbon::parse($data->tanggal)->format('d-m-Y') }}
                        </td>
                        <td class="px-5 py-4 font-semibold text-slate-800">
                            <div class="flex items-center gap-2.5">
                                <span class="h-2 w-2 shrink-0 rounded-full bg-teal-500"></span>
                                {{ $data->kelurahan->nama_kelurahan ?? '-' }}
                            </div>
                        </td>
                        <td class="px-5 py-4 text-center tabular-nums text-slate-600">{{ number_format($data->kelurahan->elevasi ?? 0, 2, ',', '.') }}</td>
                        <td class="px-5 py-4 text-center tabular-nums font-medium text-slate-700">{{ number_format($data->curah_hujan, 2, ',', '.') }}</td>
                        <td class="px-5 py-4 text-center tabular-nums text-slate-600">{{ number_format($data->pasang_tertinggi, 2, ',', '.') }}</td>
                        <td class="px-5 py-4 text-center tabular-nums text-slate-600">{{ number_format($data->gelombang_tertinggi, 2, ',', '.') }}</td>
                        <td class="px-5 py-4 text-center tabular-nums text-slate-600">{{ number_format($data->kelurahan->jarak_pantai ?? 0, 2, ',', '.') }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="px-5 py-14 text-center">
                            <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-slate-100 text-slate-400">
                                <svg class="h-7 w-7" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h6l5 5v11a2 2 0 01-2 2z"/>
                                </svg>
                            </div>
                            <p class="mt-3 font-semibold text-slate-700">Tidak ada data yang ditemukan</p>
                            <p class="mt-1 text-xs text-slate-500">Coba ubah tanggal atau pilihan kelurahan, kemudian terapkan filter kembali.</p>
                            <a href="{{ route('admin.data.index') }}" class="mt-4 inline-flex items-center gap-1.5 text-xs font-semibold text-teal-700 transition hover:text-teal-800">
                                Reset seluruh filter
                                <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 12h14m-6-6 6 6-6 6"/></svg>
                            </a>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Pagination --}}
    <div class="flex flex-col gap-3 border-t border-slate-100 bg-white px-5 py-4 sm:flex-row sm:items-center sm:justify-between sm:px-6">
        <p class="text-xs text-slate-500">Gunakan navigasi halaman untuk melihat data lainnya.</p>
        <div class="sm:ml-auto">
            {{ $dataHarian->links('vendor.pagination.pastel') }}
        </div>
    </div>
</div>

@endsection
