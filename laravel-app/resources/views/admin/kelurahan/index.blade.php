@extends('layouts.admin')

@section('title', 'Data Kelurahan')

@section('content')

<div class="space-y-7">

    <!-- Header -->
    <div class="relative overflow-hidden rounded-2xl bg-gradient-to-r from-[#183B63] via-[#245B78] to-[#0F766E] px-6 py-6 shadow-sm sm:px-7">
        <div class="pointer-events-none absolute -right-10 -top-16 h-48 w-48 rounded-full border-[22px] border-white/5"></div>
        <div class="pointer-events-none absolute right-24 -bottom-20 h-40 w-40 rounded-full bg-white/5"></div>

        <div class="relative z-10 flex flex-col gap-5 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <p class="text-xs font-semibold uppercase tracking-[0.18em] text-white/70">
                    NAUTIKA · Data Wilayah
                </p>

                <h1 class="mt-2 text-2xl font-bold tracking-tight text-white sm:text-3xl">
                    Data Kelurahan
                </h1>

                <p class="mt-2 max-w-2xl text-sm leading-relaxed text-white/75">
                    Kelola informasi wilayah administratif yang digunakan dalam sistem prediksi banjir rob.
                </p>
            </div>

            <div class="inline-flex w-fit items-center gap-2 rounded-xl border border-white/15 bg-white/10 px-4 py-3 text-sm font-medium text-white shadow-sm backdrop-blur-sm">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-[#BDE9DD]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 21s7-5.5 7-12a7 7 0 1 0-14 0c0 6.5 7 12 7 12z"/>
                    <circle cx="12" cy="9" r="2.5"/>
                </svg>
                <span>Wilayah Implementasi</span>
            </div>
        </div>
    </div>


    <!-- Statistik -->
    <div class="grid grid-cols-1 gap-5 sm:grid-cols-3">

        <div class="relative overflow-hidden rounded-2xl border border-[#D8E8E3] bg-white p-5 shadow-sm sm:p-6">
            <div class="absolute right-0 top-0 h-24 w-24 rounded-bl-full bg-[#E4F1EE]/70"></div>
            <div class="relative flex items-start justify-between">
                <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-[#E4F1EE] text-[#0F766E] ring-1 ring-[#D4E9E2]">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 21s7-5.5 7-12a7 7 0 1 0-14 0c0 6.5 7 12 7 12z"/>
                        <circle cx="12" cy="9" r="2.5"/>
                    </svg>
                </div>
                <span class="rounded-full bg-[#EDF6F3] px-3 py-1 text-[10px] font-bold tracking-wider text-[#0F766E]">
                    WILAYAH
                </span>
            </div>

            <p class="relative mt-5 text-sm font-medium text-slate-500">Total Kelurahan</p>
            <h2 class="relative mt-1 text-3xl font-bold tracking-tight text-[#183B63]">
                {{ number_format($totalKelurahan) }}
            </h2>
            <p class="relative mt-1 text-xs text-slate-400">Wilayah terdaftar dalam sistem</p>
        </div>

        <div class="relative overflow-hidden rounded-2xl border border-[#DCE7EE] bg-white p-5 shadow-sm sm:p-6">
            <div class="absolute right-0 top-0 h-24 w-24 rounded-bl-full bg-[#EAF2F7]/80"></div>
            <div class="relative flex h-11 w-11 items-center justify-center rounded-xl bg-[#EAF2F7] text-[#245B78] ring-1 ring-[#DCE8EF]">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 7h16M4 12h16M4 17h16"/>
                </svg>
            </div>

            <p class="relative mt-5 text-sm font-medium text-slate-500">Data Wilayah</p>
            <p class="relative mt-1 text-xl font-bold tracking-tight text-[#183B63]">Terintegrasi</p>
            <p class="relative mt-1 text-xs text-slate-400">Data administratif kelurahan</p>
        </div>

        <div class="relative overflow-hidden rounded-2xl border border-[#D8E8E3] bg-white p-5 shadow-sm sm:p-6">
            <div class="absolute right-0 top-0 h-24 w-24 rounded-bl-full bg-[#E4F1EE]/70"></div>
            <div class="relative flex h-11 w-11 items-center justify-center rounded-xl bg-[#DDF5EF] text-[#0F766E] ring-1 ring-[#CDEBE1]">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 12l4 4L19 6"/>
                </svg>
            </div>

            <p class="relative mt-5 text-sm font-medium text-slate-500">Status Data</p>
            <p class="relative mt-1 text-xl font-bold tracking-tight text-[#183B63]">Tersedia</p>
            <p class="relative mt-1 text-xs text-slate-400">Data wilayah dapat dikelola</p>
        </div>

    </div>


    <!-- Daftar Kelurahan -->
    <div class="overflow-hidden rounded-2xl border border-slate-200/80 bg-white shadow-sm">

        <!-- Judul Panel -->
        <div class="flex flex-col gap-3 border-b border-slate-100 px-5 py-5 sm:flex-row sm:items-center sm:justify-between sm:px-6">
            <div>
                <div class="flex items-center gap-2">
                    <span class="h-5 w-1 rounded-full bg-[#0F766E]"></span>
                    <h3 class="font-bold text-[#183B63]">Daftar Kelurahan</h3>
                </div>
                <p class="mt-1.5 pl-3 text-xs text-slate-500">
                    Informasi kode wilayah, nama kelurahan, elevasi, dan jarak pantai.
                </p>
            </div>

            <div class="inline-flex w-fit items-center gap-2 rounded-lg bg-[#EDF6F3] px-3 py-2 text-xs font-semibold text-[#0F766E]">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 7h16M4 12h16M4 17h16"/>
                </svg>
                Data Wilayah
            </div>
        </div>


        <div class="p-5 sm:p-6">

            <!-- Pencarian -->
            <form method="GET"
                  action="{{ route('admin.kelurahan.index') }}"
                  class="mb-6 flex flex-col gap-3 sm:flex-row">

                <div class="relative flex-1">
                    <svg xmlns="http://www.w3.org/2000/svg"
                         class="absolute left-4 top-1/2 h-5 w-5 -translate-y-1/2 text-slate-400"
                         fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                        <circle cx="11" cy="11" r="7"/>
                        <path stroke-linecap="round" d="m16 16 4 4"/>
                    </svg>

                    <input
                        type="text"
                        name="cari"
                        value="{{ request('cari') }}"
                        placeholder="Cari nama kelurahan..."
                        class="w-full rounded-xl border border-slate-200 bg-slate-50/80 py-3 pl-11 pr-4 text-sm text-slate-700 placeholder-slate-400 outline-none transition focus:border-[#5B9B91] focus:bg-white focus:ring-4 focus:ring-[#E4F1EE]"
                    >
                </div>

                <button
                    type="submit"
                    class="inline-flex items-center justify-center gap-2 rounded-xl bg-[#0F766E] px-6 py-3 text-sm font-semibold text-white shadow-sm shadow-[#0F766E]/15 transition hover:bg-[#0B625C] focus:outline-none focus:ring-4 focus:ring-[#DDF5EF]">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <circle cx="11" cy="11" r="7"/>
                        <path stroke-linecap="round" d="m16 16 4 4"/>
                    </svg>
                    Cari
                </button>

                <a href="{{ route('admin.kelurahan.index') }}"
                   class="rounded-xl border border-slate-200 bg-white px-6 py-3 text-center text-sm font-semibold text-slate-600 transition hover:border-[#BFDCD3] hover:bg-[#F3F8F6] hover:text-[#0F766E]">
                    Reset
                </a>

            </form>


            <!-- Informasi Jumlah Data -->
            <div class="mb-3 flex flex-wrap items-center justify-between gap-2">
                <p class="text-sm text-slate-500">
                    Menampilkan daftar wilayah
                </p>

                <span class="rounded-full border border-[#D8E8E3] bg-[#F3F8F6] px-3 py-1 text-xs font-semibold tabular-nums text-[#0F766E]">
                    {{ $kelurahan->total() }} Data
                </span>
            </div>


            <!-- Tabel -->
            <div class="overflow-x-auto rounded-xl border border-slate-200">
                <table class="w-full min-w-[780px] text-left text-sm">

                    <thead class="bg-[#EDF4F2] text-[11px] uppercase tracking-wider text-[#245B78]">
                        <tr>
                            <th class="whitespace-nowrap px-5 py-4 font-bold">No.</th>
                            <th class="whitespace-nowrap px-5 py-4 font-bold">Kode Kelurahan</th>
                            <th class="whitespace-nowrap px-5 py-4 font-bold">Nama Kelurahan</th>
                            <th class="whitespace-nowrap px-5 py-4 text-right font-bold">Elevasi</th>
                            <th class="whitespace-nowrap px-5 py-4 text-right font-bold">Jarak Pantai</th>
                            <th class="whitespace-nowrap px-5 py-4 text-center font-bold">Aksi</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-slate-100 text-slate-600">

                        @forelse ($kelurahan as $item)

                            <tr class="transition-colors duration-150 hover:bg-[#F3F8F6]">

                                <td class="whitespace-nowrap px-5 py-4 text-slate-400">
                                    {{ $kelurahan->firstItem() + $loop->index }}
                                </td>

                                <td class="whitespace-nowrap px-5 py-4">
                                    <span class="inline-flex rounded-md border border-[#DCE8EF] bg-[#F0F6FA] px-2.5 py-1.5 font-mono text-xs font-semibold text-[#245B78]">
                                        {{ $item->kode_wilayah }}
                                    </span>
                                </td>

                                <td class="whitespace-nowrap px-5 py-4 font-semibold text-slate-700">
                                    {{ $item->nama_kelurahan }}
                                </td>

                                <td class="whitespace-nowrap px-5 py-4 text-right">
                                    <span class="font-semibold tabular-nums text-slate-700">
                                        {{ number_format($item->elevasi, 2, ',', '.') }}
                                    </span>
                                    <span class="ml-0.5 text-xs text-slate-400">m</span>
                                </td>

                                <td class="whitespace-nowrap px-5 py-4 text-right">
                                    <span class="font-semibold tabular-nums text-slate-700">
                                        {{ number_format($item->jarak_pantai, 2, ',', '.') }}
                                    </span>
                                    <span class="ml-0.5 text-xs text-slate-400">km</span>
                                </td>

                                <td class="whitespace-nowrap px-5 py-4 text-center">
                                    <a href="{{ route('admin.kelurahan.show', $item->id) }}"
                                       class="inline-flex items-center gap-2 rounded-lg border border-[#D5E9E2] bg-[#EDF6F3] px-3.5 py-2 text-xs font-semibold text-[#0F766E] transition hover:border-[#A9D2C5] hover:bg-[#DDF5EF]">

                                        Detail

                                        <svg xmlns="http://www.w3.org/2000/svg"
                                             class="h-3.5 w-3.5"
                                             fill="none" viewBox="0 0 24 24"
                                             stroke="currentColor" stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="m9 18 6-6-6-6"/>
                                        </svg>

                                    </a>
                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="6" class="px-4 py-14 text-center">

                                    <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-[#EDF6F3] text-[#0F766E]">
                                        <svg xmlns="http://www.w3.org/2000/svg"
                                             class="h-7 w-7"
                                             fill="none" viewBox="0 0 24 24"
                                             stroke="currentColor" stroke-width="1.8">
                                            <circle cx="11" cy="11" r="7"/>
                                            <path stroke-linecap="round" d="m16 16 4 4"/>
                                        </svg>
                                    </div>

                                    <p class="mt-3 font-semibold text-slate-700">
                                        Data kelurahan tidak ditemukan
                                    </p>

                                    <p class="mt-1 text-xs text-slate-400">
                                        Coba gunakan kata kunci pencarian yang berbeda.
                                    </p>

                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>
            </div>


            <!-- Pagination -->
            <div class="mt-6">
                {{ $kelurahan->links('vendor.pagination.pastel') }}
            </div>

        </div>

    </div>

</div>

@endsection
