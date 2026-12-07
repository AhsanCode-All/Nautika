@extends('layouts.admin')

@section('title', 'Forecast Operasional')

@section('content')

<div class="flex flex-wrap items-center gap-3">
    <form
        action="{{ route('admin.forecast.jalankan') }}"
        method="POST"
        onsubmit="const btn = this.querySelector('button'); btn.disabled = true; btn.innerText = 'Memproses...';"
    >
        @csrf

        <button
            type="submit"
            @disabled($prosesAktif)
            class="rounded-xl px-5 py-3 text-sm font-semibold text-white
            {{ $prosesAktif
                ? 'bg-slate-400 cursor-not-allowed'
                : 'bg-violet-600 hover:bg-violet-700' }}"
        >
            {{ $prosesAktif ? 'Prediksi Sedang Berjalan...' : 'Jalankan Prediksi' }}
        </button>
    </form>
</div>

{{-- RIWAYAT PROSES PREDIKSI --}}
<div class="mt-6 rounded-2xl border border-slate-200 bg-white p-5">
    <h3 class="text-lg font-semibold text-slate-800">
        Riwayat Proses Prediksi
    </h3>

    <div class="mt-4 overflow-x-auto">
        <table class="w-full text-sm">
            <thead>
                <tr class="border-b text-left text-slate-500">
                    <th class="px-3 py-3">Waktu</th>
                    <th class="px-3 py-3">Status</th>
                    <th class="px-3 py-3">Pesan</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($daftarProses as $proses)
                    <tr class="border-b border-slate-100">
                        <td class="px-3 py-3">
                            {{ $proses->created_at->format('d/m/Y H:i') }}
                        </td>

                        <td class="px-3 py-3">
                            @php
                                $warna = match ($proses->status) {
                                    'berhasil' => 'bg-green-100 text-green-700',
                                    'gagal' => 'bg-red-100 text-red-700',
                                    'berjalan' => 'bg-blue-100 text-blue-700',
                                    default => 'bg-yellow-100 text-yellow-700',
                                };
                            @endphp

                            <span class="rounded-full px-3 py-1 text-xs font-semibold {{ $warna }}">
                                {{ ucfirst($proses->status) }}
                            </span>
                        </td>

                        <td class="px-3 py-3 text-slate-600">
                            {{ $proses->pesan }}
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="3" class="px-3 py-5 text-center text-slate-500">
                            Belum ada proses prediksi.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@if (session('success'))
    <div class="mt-4 rounded-xl bg-green-50 p-4 text-green-700">
        {{ session('success') }}
    </div>
@endif

@if (session('error'))
    <div class="mt-4 rounded-xl bg-red-50 p-4 text-red-700">
        {{ session('error') }}
    </div>
@endif

<div class="space-y-8 text-slate-700">

    {{-- HEADER --}}
    <section class="relative overflow-hidden rounded-[2rem] bg-[#183B63] px-7 py-10 text-white shadow-xl sm:px-10">
        <div class="absolute -right-12 -top-16 h-64 w-64 rounded-full border-[30px] border-white/5"></div>
        <div class="relative z-10 max-w-2xl">
            <span class="inline-flex rounded-full border border-white/20 bg-white/10 px-4 py-2 text-[11px] font-semibold tracking-[0.16em] text-blue-100">
                OPERATIONAL FORECAST
            </span>

            <h2 class="mt-5 text-3xl font-bold tracking-tight sm:text-4xl">
                Forecast Banjir Rob
            </h2>

            <p class="mt-4 text-sm leading-7 text-blue-100/90 sm:text-base">
                Informasi prediksi banjir rob untuk 31 kelurahan di Jakarta Utara berdasarkan data lingkungan dan model Machine Learning.
            </p>

            <div class="mt-6 flex flex-wrap gap-3">
                <span class="rounded-lg border border-white/20 bg-white/10 px-4 py-2 text-xs font-semibold">
                    SVM Calibrated
                </span>
                <span class="rounded-lg border border-white/20 bg-white/10 px-4 py-2 text-xs font-semibold">
                    31 Kelurahan
                </span>
                <span class="rounded-lg border border-white/20 bg-white/10 px-4 py-2 text-xs font-semibold">
                    Forecast 8 Hari
                </span>
            </div>
        </div>
    </section>

    {{-- FILTER SNAPSHOT DAN TANGGAL --}}
    <section class="rounded-2xl border border-[#DCE6F0] bg-white p-5 shadow-sm sm:p-6">

        <div class="mb-5">
            <span class="text-xs font-bold uppercase tracking-[0.18em] text-[#315F8C]">
                Filter Data
            </span>
            <h3 class="mt-1 text-lg font-bold text-[#183B63]">
                Pilih Snapshot dan Tanggal
            </h3>
            <p class="mt-1 text-sm text-slate-400">
                Tentukan snapshot dan tanggal yang ingin ditampilkan.
            </p>
        </div>

        @if ($forecastTerpilih)

            <form action="{{ route('admin.forecast.index') }}" method="GET"
                  class="grid grid-cols-1 gap-4 sm:grid-cols-2">

                <div>
                    <label for="snapshot" class="mb-2 block text-sm font-semibold text-slate-600">
                        Snapshot Forecast
                    </label>

                    <select name="snapshot" id="snapshot"
                        class="w-full rounded-xl border border-[#DCE6F0] bg-[#F8FAFC] px-4 py-3 text-sm text-slate-700 outline-none transition focus:border-[#6F94B8] focus:ring-2 focus:ring-blue-100"
                        onchange="this.form.submit()">

                        @foreach ($daftarSnapshot as $snapshot)
                            <option value="{{ $snapshot->id }}"
                                {{ $forecastTerpilih->id == $snapshot->id ? 'selected' : '' }}>
                                {{ $snapshot->waktu_pengambilan?->format('d M Y, H:i') ?? 'Waktu tidak tersedia' }}
                                — {{ $snapshot->tanggal_mulai?->format('d M') }}
                                sampai {{ $snapshot->tanggal_akhir?->format('d M Y') }}
                            </option>
                        @endforeach

                    </select>
                </div>

                <div>
                    <label for="tanggal" class="mb-2 block text-sm font-semibold text-slate-600">
                        Tanggal Prediksi
                    </label>

                    <select name="tanggal" id="tanggal"
                        class="w-full rounded-xl border border-[#DCE6F0] bg-[#F8FAFC] px-4 py-3 text-sm text-slate-700 outline-none transition focus:border-[#6F94B8] focus:ring-2 focus:ring-blue-100"
                        onchange="this.form.submit()">

                        @php
                            $periode = \Carbon\CarbonPeriod::create(
                                $forecastTerpilih->tanggal_mulai,
                                $forecastTerpilih->tanggal_akhir
                            );
                        @endphp

                        @foreach ($periode as $tanggal)
                            <option value="{{ $tanggal->format('Y-m-d') }}"
                                {{ $tanggalDipilih === $tanggal->format('Y-m-d') ? 'selected' : '' }}>
                                {{ $tanggal->translatedFormat('l, d F Y') }}
                            </option>
                        @endforeach

                    </select>
                </div>

            </form>

        @endif

    </section>

    @if ($forecastTerpilih)

        {{-- INFORMASI SNAPSHOT --}}
        <section class="rounded-2xl border border-[#DCE6F0] bg-gradient-to-br from-[#EAF0F6] to-[#F5F8FB] p-5 sm:p-6">

            <div class="flex flex-wrap items-center justify-between gap-4">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-[0.15em] text-[#6F94B8]">
                        Snapshot Terpilih
                    </p>

                    <h3 class="mt-2 text-lg font-bold text-[#183B63]">
                        {{ $forecastTerpilih->tanggal_mulai?->format('d M Y') }}
                        -
                        {{ $forecastTerpilih->tanggal_akhir?->format('d M Y') }}
                    </h3>

                    <p class="mt-2 text-xs text-slate-500">
                        Waktu pengambilan:
                        {{ $forecastTerpilih->waktu_pengambilan?->format('d M Y, H:i') ?? '-' }}
                    </p>
                </div>

                <span class="inline-flex items-center gap-2 rounded-full bg-emerald-50 px-4 py-2 text-xs font-semibold text-emerald-700">
                    <span class="h-2 w-2 rounded-full bg-emerald-500"></span>
                    Berhasil
                </span>
            </div>

            <div class="mt-4 border-t border-[#DCE6F0] pt-4">
                <p class="text-xs text-slate-400">Model Machine Learning</p>
                <p class="mt-1 text-sm font-semibold text-[#183B63]">
                    {{ $forecastTerpilih->model_versi ?? '-' }}
                </p>
            </div>

        </section>

        {{-- STATISTIK --}}
        <section>
            <div class="mb-5">
                <span class="text-xs font-bold uppercase tracking-[0.18em] text-[#315F8C]">
                    Prediction Summary
                </span>
                <h3 class="mt-1 text-xl font-bold text-[#183B63]">
                    Ringkasan Prediksi
                </h3>
                <p class="mt-1 text-sm text-slate-500">
                    Hasil prediksi pada tanggal
                    {{ \Carbon\Carbon::parse($tanggalDipilih)->translatedFormat('d F Y') }}.
                </p>
            </div>

            <div class="grid grid-cols-1 gap-5 sm:grid-cols-3">

                <div class="rounded-2xl border border-[#DCE6F0] bg-white p-6 shadow-sm">
                    <p class="text-sm font-medium text-slate-500">Total Kelurahan</p>
                    <h3 class="mt-3 text-3xl font-bold text-[#183B63]">
                        {{ number_format($dataPrediksi->count(), 0, ',', '.') }}
                    </h3>
                    <p class="mt-2 text-xs text-slate-400">Data pada tanggal terpilih</p>
                </div>

                <div class="rounded-2xl border border-rose-100 bg-white p-6 shadow-sm">
                    <p class="text-sm font-medium text-rose-600">Indikasi Banjir</p>
                    <h3 class="mt-3 text-3xl font-bold text-rose-600">
                        {{ number_format($totalBanjir, 0, ',', '.') }}
                    </h3>
                    <p class="mt-2 text-xs text-slate-400">Kelurahan terindikasi banjir</p>
                </div>

                <div class="rounded-2xl border border-emerald-100 bg-white p-6 shadow-sm">
                    <p class="text-sm font-medium text-emerald-700">Tidak Banjir</p>
                    <h3 class="mt-3 text-3xl font-bold text-emerald-700">
                        {{ number_format($totalTidakBanjir, 0, ',', '.') }}
                    </h3>
                    <p class="mt-2 text-xs text-slate-400">Kelurahan tidak terindikasi banjir</p>
                </div>

            </div>
        </section>

        {{-- TABEL DETAIL --}}
        <section class="overflow-hidden rounded-2xl border border-[#DCE6F0] bg-white shadow-sm">

            <div class="border-b border-[#EAF0F6] px-5 py-5 sm:px-6">
                <span class="text-xs font-bold uppercase tracking-[0.18em] text-[#6F94B8]">
                    Forecast Details
                </span>

                <h3 class="mt-1 text-lg font-bold text-[#183B63]">
                    Detail Prediksi Kelurahan
                </h3>

                <p class="mt-1 text-sm text-slate-400">
                    Data lingkungan dan probabilitas prediksi untuk setiap kelurahan.
                </p>
            </div>

            @if ($dataPrediksi->isNotEmpty())

                <div class="overflow-x-auto">
                    <table class="w-full min-w-[1050px] text-left text-sm">

                        <thead class="bg-[#F5F8FB] text-xs uppercase tracking-wide text-slate-500">
                            <tr>
                                <th class="px-5 py-4">No.</th>
                                <th class="px-5 py-4">Kelurahan</th>
                                <th class="px-5 py-4 text-right">Elevasi (m)</th>
                                <th class="px-5 py-4 text-right">Curah Hujan (mm)</th>
                                <th class="px-5 py-4 text-right">Pasang (m)</th>
                                <th class="px-5 py-4 text-right">Gelombang (m)</th>
                                <th class="px-5 py-4 text-center">Status</th>
                                <th class="px-5 py-4 text-right">Probabilitas</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-[#EAF0F6]">

                            @foreach ($dataPrediksi as $index => $prediksi)
                                <tr class="transition hover:bg-[#F8FAFC]">

                                    <td class="px-5 py-4 text-slate-400">
                                        {{ $index + 1 }}
                                    </td>

                                    <td class="px-5 py-4 font-semibold text-[#183B63]">
                                        {{ $prediksi->kelurahan?->nama_kelurahan ?? '-' }}
                                    </td>

                                    <td class="px-5 py-4 text-right tabular-nums">
                                        {{ number_format((float) $prediksi->elevasi, 2, ',', '.') }}
                                    </td>

                                    <td class="px-5 py-4 text-right tabular-nums">
                                        {{ number_format((float) $prediksi->curah_hujan, 2, ',', '.') }}
                                    </td>

                                    <td class="px-5 py-4 text-right tabular-nums">
                                        {{ number_format((float) $prediksi->pasang_tertinggi, 2, ',', '.') }}
                                    </td>

                                    <td class="px-5 py-4 text-right tabular-nums">
                                        {{ number_format((float) $prediksi->gelombang_tertinggi, 2, ',', '.') }}
                                    </td>

                                    <td class="px-5 py-4 text-center">
                                        @if ($prediksi->is_banjir)
                                            <span class="inline-flex rounded-full bg-rose-50 px-3 py-1.5 text-xs font-semibold text-rose-700">
                                                Banjir
                                            </span>
                                        @else
                                            <span class="inline-flex rounded-full bg-emerald-50 px-3 py-1.5 text-xs font-semibold text-emerald-700">
                                                Tidak Banjir
                                            </span>
                                        @endif
                                    </td>

                                    <td class="px-5 py-4 text-right font-bold tabular-nums text-[#183B63]">
                                        {{ number_format((float) $prediksi->probabilitas_banjir * 100, 2, ',', '.') }}%
                                    </td>

                                </tr>
                            @endforeach

                        </tbody>
                    </table>
                </div>

                <div class="border-t border-[#EAF0F6] px-5 py-4 text-xs text-slate-400 sm:px-6">
                    Menampilkan {{ $dataPrediksi->count() }} data kelurahan.
                </div>

            @else

                <div class="px-6 py-14 text-center">
                    <p class="font-semibold text-[#183B63]">
                        Data Prediksi Tidak Ditemukan
                    </p>
                    <p class="mt-2 text-sm text-slate-400">
                        Tidak ada data forecast untuk tanggal yang dipilih.
                    </p>
                </div>

            @endif

        </section>

    @else

        {{-- BELUM ADA SNAPSHOT --}}
        <section class="rounded-2xl border border-[#DCE6F0] bg-white px-6 py-16 text-center shadow-sm">
            <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-2xl bg-[#EAF0F6] text-2xl text-[#6F94B8]">
                ◷
            </div>

            <h3 class="mt-5 text-lg font-bold text-[#183B63]">
                Belum Ada Data Forecast
            </h3>

            <p class="mx-auto mt-2 max-w-md text-sm leading-6 text-slate-400">
                Belum terdapat snapshot prediksi operasional yang berhasil. Data akan ditampilkan setelah proses forecast berhasil dijalankan.
            </p>
        </section>

    @endif

</div>

@if ($prosesAktif)
    <script>
        setTimeout(function () {
            window.location.reload();
        }, 5000);
    </script>
@endif

@endsection