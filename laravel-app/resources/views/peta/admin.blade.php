@extends('layouts.admin')

@section('title', 'Peta Prediksi')

@section('content')

<div class="space-y-6">


{{-- Menjalankan Pipeline Forecast --}}
<div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">

    <div class="border-b border-[#D9E8E5] bg-gradient-to-r from-[#183B63] via-[#245B78] to-[#0F766E] px-6 py-5">

        <div class="flex flex-wrap items-center justify-between gap-3">
            <div>
                <h2 class="text-xl font-bold text-white">
                    Prediksi Forecast
                </h2>

                <p class="mt-1 text-sm text-[#D7E9F0]">
                    Prediksi banjir rob 8 hari ke depan pada 31 kelurahan Jakarta Utara.
                </p>
            </div>

            <span class="rounded-full border border-white/25 bg-white/15 px-3 py-1 text-xs font-semibold text-white">
                Forecast Prediction
            </span>
        </div>
    </div>

    <div class="space-y-5 p-6">

        @if (session('success'))
            <div class="rounded-xl border border-emerald-200 bg-emerald-50 p-4 text-sm text-emerald-700">
                {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div class="rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-700">
                {{ session('error') }}
            </div>
        @endif

        {{-- Tombol Jalankan --}}
        <form
            action="{{ route('admin.forecast.jalankan') }}"
            method="POST"
            onsubmit="return confirm('Apakah kamu yakin ingin menjalankan pipeline prediksi banjir rob?')"
        >
            @csrf

            <button
                type="submit"
                @disabled($prosesAktif)
                class="inline-flex items-center rounded-xl px-6 py-3 text-sm font-semibold text-white shadow-sm transition
                    {{ $prosesAktif
                        ? 'cursor-not-allowed bg-slate-400'
                        : 'bg-[#0F766E] hover:bg-[#115E59]' }}"
            >
                {{ $prosesAktif
                    ? 'Prediksi Sedang Berjalan...'
                    : 'Jalankan Prediksi' }}
            </button>
        </form>

        {{-- Status Proses Terakhir --}}
        @if ($daftarForecastProses->isNotEmpty())
            @php
                $prosesTerakhir = $daftarForecastProses->first();
            @endphp

            <div class="rounded-xl border border-[#E2EBEF] bg-[#F7FAFC] p-4">

                <div class="flex flex-wrap items-center justify-between gap-3">
                    <p class="text-sm font-semibold text-slate-800">
                        Status Proses Terakhir
                    </p>

                    @if ($prosesTerakhir->status === 'berhasil')
                        <span class="rounded-full bg-emerald-100 px-3 py-1 text-xs font-semibold text-emerald-700">
                            Berhasil
                        </span>
                    @elseif ($prosesTerakhir->status === 'gagal')
                        <span class="rounded-full bg-red-100 px-3 py-1 text-xs font-semibold text-red-700">
                            Gagal
                        </span>
                    @elseif ($prosesTerakhir->status === 'berjalan')
                        <span class="rounded-full border border-white/25 bg-white/15 px-3 py-1 text-xs font-semibold text-white">
                            Sedang Berjalan
                        </span>
                    @else
                        <span class="rounded-full bg-amber-100 px-3 py-1 text-xs font-semibold text-amber-700">
                            Menunggu
                        </span>
                    @endif
                </div>

                <p class="mt-3 text-sm text-slate-600">
                    {{ $prosesTerakhir->pesan ?? 'Belum ada keterangan proses.' }}
                </p>

                <div class="mt-3 grid grid-cols-1 gap-3 sm:grid-cols-2">
                    <div>
                        <p class="text-xs text-slate-500">Waktu Mulai</p>
                        <p class="mt-1 text-sm font-medium text-slate-800">
                            {{ $prosesTerakhir->waktu_mulai
                                ? \Carbon\Carbon::parse($prosesTerakhir->waktu_mulai)->format('d M Y, H:i:s')
                                : '-' }}
                        </p>
                    </div>

                    <div>
                        <p class="text-xs text-slate-500">Waktu Selesai</p>
                        <p class="mt-1 text-sm font-medium text-slate-800">
                            {{ $prosesTerakhir->waktu_selesai
                                ? \Carbon\Carbon::parse($prosesTerakhir->waktu_selesai)->format('d M Y, H:i:s')
                                : '-' }}
                        </p>
                    </div>
                </div>

            </div>
        @else
            <div class="rounded-xl border border-[#E2EBEF] bg-[#F7FAFC] p-4 text-sm text-slate-500">
                Belum ada riwayat pipeline forecast yang dijalankan.
            </div>
        @endif

    </div>
</div>

<div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">

    <div class="border-b border-[#D9E8E5] bg-gradient-to-r from-[#183B63] via-[#245B78] to-[#0F766E] px-6 py-5">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div>
                <h2 class="text-xl font-bold text-white">
                    Prediksi Historis
                </h2>

                <p class="mt-1 text-sm text-[#D7E9F0]">
                    Hitung ulang prediksi berdasarkan data historis
                    yang tersimpan di database.
                </p>
            </div>

            <span class="rounded-full border border-white/25 bg-white/15 px-3 py-1 text-xs font-semibold text-white">
                Historical Prediction
            </span>
        </div>
    </div>

    <div class="space-y-5 p-6">

        {{-- Notifikasi --}}
        @if ($errors->any())
            <div class="rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-700">
                <ul class="list-inside list-disc">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- Informasi Dataset --}}
        <div class="rounded-xl border border-[#E2EBEF] bg-[#F7FAFC] p-4">
            <p class="text-sm font-semibold text-slate-800">
                Periode Dataset Tersedia
            </p>

            <p class="mt-1 text-sm text-slate-600">
                @if ($rentangTanggal?->tanggal_awal && $rentangTanggal?->tanggal_akhir)
                    {{ \Carbon\Carbon::parse($rentangTanggal->tanggal_awal)->format('d M Y') }}
                    –
                    {{ \Carbon\Carbon::parse($rentangTanggal->tanggal_akhir)->format('d M Y') }}
                @else
                    Belum tersedia
                @endif
            </p>
        </div>

        {{-- Form Prediksi Periode --}}
        <form
            action="{{ route('admin.prediksi.periode.store') }}"
            method="POST"
            class="space-y-5"
            onsubmit="return confirm('Apakah kamu yakin ingin menjalankan prediksi historis untuk rentang tanggal yang dipilih?')"
        >
            @csrf

            <div class="grid grid-cols-1 gap-5 md:grid-cols-2">

                <div>
                    <label for="tanggalMulai"
                        class="mb-2 block text-sm font-semibold text-slate-700">
                        Tanggal Mulai
                    </label>

                    <input
                        type="date"
                        name="tanggal_mulai"
                        id="tanggalMulai"
                        value="{{ old('tanggal_mulai') }}"
                        min="{{ $rentangTanggal->tanggal_awal ?? '' }}"
                        max="{{ $rentangTanggal->tanggal_akhir ?? '' }}"
                        required
                        class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm text-slate-700 outline-none transition focus:border-[#0F766E] focus:ring-2 focus:ring-[#DDF1EC]"
                    >
                </div>

                <div>
                    <label for="tanggalAkhir"
                        class="mb-2 block text-sm font-semibold text-slate-700">
                        Tanggal Akhir
                    </label>

                    <input
                        type="date"
                        name="tanggal_akhir"
                        id="tanggalAkhir"
                        value="{{ old('tanggal_akhir') }}"
                        min="{{ $rentangTanggal->tanggal_awal ?? '' }}"
                        max="{{ $rentangTanggal->tanggal_akhir ?? '' }}"
                        required
                        class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm text-slate-700 outline-none transition focus:border-[#0F766E] focus:ring-2 focus:ring-[#DDF1EC]"
                    >
                </div>

            </div>

            <div class="rounded-xl border border-[#D9E8E5] bg-[#EDF7F5] p-4">
                <p class="text-sm font-semibold text-[#183B63]">
                    Informasi Proses
                </p>

                <p class="mt-1 text-xs leading-5 text-[#426B70]">
                    Sistem akan memproses setiap tanggal dalam rentang
                    yang dipilih. Setiap tanggal mencakup 31 kelurahan
                    dengan lima fitur input yang dikirim ke FastAPI
                    menggunakan model SVM Calibrated.
                    Hasil prediksi akan disimpan ke database.
                </p>
            </div>

            <button
                type="submit"
                class="inline-flex items-center gap-2 rounded-xl bg-[#0F766E] px-6 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-[#115E59]"
            >
                <i class="bi bi-arrow-repeat"></i>
                Jalankan Prediksi
            </button>

        </form>
    </div>
</div>

    {{-- Progress Prediksi --}}
    <div
        id="progressPrediksi"
        class="hidden overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm"
    >
        <div class="border-b border-[#D9E8E5] bg-[#F3F8F7] px-6 py-5">
            <h2 class="text-lg font-bold text-[#183B63]">
                Progres Prediksi
            </h2>

            <p id="pesanProgress" class="mt-1 text-sm text-slate-500">
                Menunggu proses prediksi...
            </p>
        </div>

        <div class="space-y-5 p-6">

            <div class="flex items-center justify-between">
                <span class="text-sm font-medium text-slate-600">
                    Persentase Penyelesaian
                </span>

                <span id="persentaseProgress"
                    class="text-lg font-bold text-[#0F766E]">
                    0%
                </span>
            </div>

            <div class="h-3 w-full overflow-hidden rounded-full bg-slate-100">
                <div
                    id="barProgress"
                    class="h-full rounded-full bg-gradient-to-r from-[#315F8C] to-[#0F766E] transition-all duration-500"
                    style="width: 0%"
                ></div>
            </div>

            <div class="grid grid-cols-2 gap-4 md:grid-cols-4">

                <div class="rounded-xl border border-[#E2EBEF] bg-[#F7FAFC] p-4">
                    <p class="text-xs text-slate-500">Total Tanggal</p>
                    <p id="totalTanggal" class="mt-2 text-xl font-bold text-slate-800">0</p>
                </div>

                <div class="rounded-xl border border-[#E2EBEF] bg-[#F7FAFC] p-4">
                    <p class="text-xs text-slate-500">Selesai Diproses</p>
                    <p id="tanggalSelesai" class="mt-2 text-xl font-bold text-slate-800">0</p>
                </div>

                <div class="rounded-xl border border-emerald-200 bg-emerald-50 p-4">
                    <p class="text-xs text-emerald-600">Berhasil</p>
                    <p id="totalBerhasil" class="mt-2 text-xl font-bold text-emerald-700">0</p>
                </div>

                <div class="rounded-xl border border-red-200 bg-red-50 p-4">
                    <p class="text-xs text-red-600">Gagal</p>
                    <p id="totalGagal" class="mt-2 text-xl font-bold text-red-700">0</p>
                </div>

            </div>

            <div id="statusAkhir"
                class="hidden rounded-xl p-4 text-sm font-medium">
            </div>

        </div>
    </div>

    {{-- Daftar Tanggal Prediksi yang Gagal --}}
    @if (isset($tanggalGagal) && $tanggalGagal->isNotEmpty())
        <div class="overflow-hidden rounded-2xl border border-red-200 bg-white shadow-sm">

            <div class="border-b border-red-100 bg-red-50 px-6 py-5">
                <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">

                    <div>
                        <h2 class="text-lg font-bold text-red-800">
                            Tanggal Prediksi Gagal
                        </h2>

                        <p class="mt-1 text-sm text-red-600">
                            Ditemukan {{ $tanggalGagal->count() }} tanggal yang belum berhasil diprediksi.
                        </p>
                    </div>

                    <span class="inline-flex w-fit items-center rounded-full bg-red-100 px-3 py-1 text-xs font-bold text-red-700">
                        {{ $tanggalGagal->count() }} Tanggal Gagal
                    </span>

                </div>
            </div>

            <div class="space-y-4 p-6">

                <div class="overflow-hidden rounded-xl border border-slate-200">
                    <div class="max-h-64 overflow-y-auto">

                        <table class="w-full text-sm">
                            <thead class="sticky top-0 bg-slate-50 text-left text-xs font-semibold text-slate-600">
                                <tr>
                                    <th class="px-4 py-3">No.</th>
                                    <th class="px-4 py-3">Tanggal</th>
                                    <th class="px-4 py-3">Pesan Kegagalan</th>
                                    <th class="px-4 py-3 text-center">Status</th>
                                </tr>
                            </thead>

                            <tbody class="divide-y divide-slate-100">

                                @foreach ($tanggalGagal as $index => $tanggal)
                                    <tr>
                                        <td class="px-4 py-3 text-slate-500">
                                            {{ $index + 1 }}
                                        </td>

                                        <td class="px-4 py-3 font-medium text-slate-700">
                                            {{ \Carbon\Carbon::parse($tanggal->tanggal)->format('d M Y') }}
                                        </td>

                                        <td class="max-w-md whitespace-normal px-4 py-3 text-xs text-slate-600">
                                            {{ $tanggal->pesan ?? 'Tidak ada keterangan.' }}
                                        </td>

                                        <td class="px-4 py-3 text-center">
                                            <span class="rounded-full bg-red-100 px-3 py-1 text-xs font-semibold text-red-700">
                                                Gagal
                                            </span>
                                        </td>
                                    </tr>
                                @endforeach

                            </tbody>
                        </table>

                    </div>
                </div>

                <div class="rounded-xl border border-amber-200 bg-amber-50 p-4">
                    <p class="text-sm leading-6 text-amber-800">
                        Sistem hanya akan mengulang tanggal yang berstatus gagal.
                        Tanggal yang sebelumnya berhasil tidak akan diproses ulang.
                    </p>
                </div>

                <form
                    action="{{ route('admin.prediksi.retry', $prosesGagalTerakhir->id) }}"
                    method="POST"
                    onsubmit="return confirm('Yakin ingin mengulang seluruh {{ $tanggalGagal->count() }} tanggal yang gagal?')"
                >
                    @csrf

                    <button
                        type="submit"
                        class="inline-flex items-center gap-2 rounded-xl bg-red-600 px-6 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-red-700"
                    >
                        <i class="bi bi-arrow-clockwise"></i>
                        Coba Ulang Semua Tanggal Gagal
                    </button>
                </form>

            </div>
        </div>
    @endif

    {{-- Informasi Dataset dan Model --}}
    <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">

        <div class="border-b border-[#D9E8E5] bg-[#F3F8F7] px-6 py-5">
            <h2 class="text-lg font-bold text-[#183B63]">
                Informasi Dataset dan Model
            </h2>
            <p class="mt-1 text-sm text-slate-500">
                Informasi sumber data implementasi dan model machine learning yang digunakan.
            </p>
        </div>

        <div class="p-6 space-y-6">

            {{-- Informasi Dataset --}}
            <div>
                <h3 class="mb-4 text-sm font-semibold text-slate-700">
                    Dataset Implementasi
                </h3>

                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">

                    <div class="rounded-xl border border-[#E2EBEF] bg-[#F7FAFC] p-4">
                        <p class="text-xs text-slate-500">File Dataset Terakhir</p>
                        <p class="mt-2 break-all text-sm font-semibold text-slate-800">
                            {{ $imporTerakhir->nama_file ?? 'Belum tersedia' }}
                        </p>
                    </div>

                    <div class="rounded-xl border border-[#E2EBEF] bg-[#F7FAFC] p-4">
                        <p class="text-xs text-slate-500">Total Data Aktif</p>
                        <p class="mt-2 text-xl font-bold text-slate-800">
                            {{ number_format($totalData ?? 0, 0, ',', '.') }}
                            <span class="text-xs font-normal text-slate-500">baris</span>
                        </p>
                    </div>

                    <div class="rounded-xl border border-[#E2EBEF] bg-[#F7FAFC] p-4">
                        <p class="text-xs text-slate-500">Periode Dataset</p>
                        <p class="mt-2 text-sm font-semibold text-slate-800">
                            @if (!empty($rentangTanggal?->tanggal_awal) && !empty($rentangTanggal?->tanggal_akhir))
                                {{ \Carbon\Carbon::parse($rentangTanggal->tanggal_awal)->format('d M Y') }}
                                -
                                {{ \Carbon\Carbon::parse($rentangTanggal->tanggal_akhir)->format('d M Y') }}
                            @else
                                Belum tersedia
                            @endif
                        </p>
                    </div>

                    <div class="rounded-xl border border-[#E2EBEF] bg-[#F7FAFC] p-4">
                        <p class="text-xs text-slate-500">Terakhir Diimpor</p>
                        <p class="mt-2 text-sm font-semibold text-slate-800">
                            @if ($imporTerakhir && $imporTerakhir->created_at)
                                {{ $imporTerakhir->created_at->format('d M Y, H:i') }}
                            @else
                                Belum tersedia
                            @endif
                        </p>
                    </div>

                </div>
            </div>

            {{-- Informasi Model --}}
            <div class="rounded-xl border border-[#D9E8E5] bg-[#EDF7F5] p-5">
                <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">

                    <div>
                        <p class="text-xs font-medium text-[#0F766E]">
                            Model Machine Learning
                        </p>

                        <h3 class="mt-1 text-base font-bold text-[#183B63]">
                            {{ $prediksiTerakhir->model_versi ?? 'Belum tersedia' }}
                        </h3>

                        <p class="mt-1 text-xs text-[#426B70]">
                            Model yang tercatat pada prediksi terakhir yang berhasil.
                        </p>
                    </div>

                    <span class="inline-flex w-fit items-center rounded-full bg-emerald-100 px-3 py-1 text-xs font-semibold text-emerald-700">
                        Model Aktif
                    </span>

                </div>
            </div>

        </div>
    </div>

    {{-- Riwayat Proses Prediksi --}}
    <div class="riwayat-proses-section">
        <div class="riwayat-header">
            <div>
                <h5>Riwayat Proses Prediksi</h5>
                <p>Lima aktivitas pemrosesan prediksi terbaru.</p>
            </div>

            <div class="d-flex align-items-center gap-3">
                <span class="riwayat-count">
                    {{ $riwayatProses->count() }} Proses
                </span>

                <a href="{{ route('admin.prediksi.riwayat') }}"
                class="btn btn-outline-primary btn-sm">
                    Lihat Semua Riwayat
                    <i class="bi bi-arrow-right ms-1"></i>
                </a>
            </div>
        </div>

        @if ($riwayatProses->isEmpty())
            <div class="riwayat-kosong">
                Belum ada riwayat proses prediksi.
            </div>
        @else
            <div class="table-responsive">
                <table class="table table-hover align-middle riwayat-table">
                    <thead>
                        <tr>
                            <th>Waktu Proses</th>
                            <th>Periode Prediksi</th>
                            <th class="text-center">Total</th>
                            <th class="text-center">Berhasil</th>
                            <th class="text-center">Gagal</th>
                            <th>Status</th>
                            <th>Pengguna</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach ($riwayatProses as $proses)
                            <tr>
                                <td class="text-nowrap">
                                    {{ $proses->created_at->format('d M Y, H:i') }}
                                </td>

                                <td class="text-nowrap">
                                    {{ \Carbon\Carbon::parse($proses->tanggal_mulai)->format('d M Y') }}
                                    –
                                    {{ \Carbon\Carbon::parse($proses->tanggal_akhir)->format('d M Y') }}
                                </td>

                                <td class="text-center">
                                    {{ $proses->total_tanggal }}
                                </td>

                                <td class="text-center text-success fw-semibold">
                                    {{ $proses->total_berhasil }}
                                </td>

                                <td class="text-center text-danger fw-semibold">
                                    {{ $proses->total_gagal }}
                                </td>

                                <td>
                                    @if ($proses->status === 'berhasil')
                                        <span class="riwayat-status status-berhasil">
                                            Berhasil
                                        </span>
                                    @elseif ($proses->status === 'gagal')
                                        <span class="riwayat-status status-gagal">
                                            Gagal
                                        </span>
                                    @elseif ($proses->status === 'diproses')
                                        <span class="riwayat-status status-diproses">
                                            Diproses
                                        </span>
                                    @else
                                        <span class="riwayat-status status-menunggu">
                                            {{ ucfirst($proses->status) }}
                                        </span>
                                    @endif
                                </td>

                                <td>
                                    {{ $proses->user?->name ?? 'Sistem' }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif

    </div>


    {{-- Peta dan Hasil Prediksi --}}
    @include('components.peta-rob')

</div>


<script>
    document.addEventListener('DOMContentLoaded', function () {

        const prosesId = @json(session('proses_prediksi_id'));

        if (!prosesId) {
            return;
        }

        const progressContainer = document.getElementById('progressPrediksi');
        const pesanProgress = document.getElementById('pesanProgress');
        const persentaseProgress = document.getElementById('persentaseProgress');
        const barProgress = document.getElementById('barProgress');
        const statusAkhir = document.getElementById('statusAkhir');

        progressContainer.classList.remove('hidden');

        const statusUrl = @json(route('admin.prediksi.periode.status', ['id' => '__ID__']))
            .replace('__ID__', prosesId);

        async function perbaruiProgress() {

            try {
                const response = await fetch(statusUrl, {
                    headers: {
                        'Accept': 'application/json'
                    }
                });

                if (!response.ok) {
                    throw new Error('Gagal mengambil status prediksi.');
                }

                const data = await response.json();

                const persentase = Number(data.persentase) || 0;

                pesanProgress.textContent =
                    data.pesan || 'Prediksi sedang berlangsung...';

                persentaseProgress.textContent = persentase + '%';
                barProgress.style.width = persentase + '%';

                document.getElementById('totalTanggal').textContent =
                    data.total_tanggal;

                document.getElementById('tanggalSelesai').textContent =
                    data.tanggal_selesai;

                document.getElementById('totalBerhasil').textContent =
                    data.total_berhasil;

                document.getElementById('totalGagal').textContent =
                    data.total_gagal;

                if (['berhasil', 'gagal'].includes(data.status)) {

                    statusAkhir.classList.remove('hidden');

                    if (data.status === 'berhasil') {
                        statusAkhir.className =
                            'rounded-xl bg-emerald-50 p-4 text-sm font-medium text-emerald-700';

                        statusAkhir.textContent =
                            'Seluruh proses prediksi berhasil diselesaikan.';
                    } else {
                        statusAkhir.className =
                            'rounded-xl bg-red-50 p-4 text-sm font-medium text-red-700';

                        statusAkhir.textContent =
                            'Proses prediksi selesai, tetapi terdapat tanggal yang gagal.';
                    }

                    clearInterval(intervalProgress);
                }

            } catch (error) {
                pesanProgress.textContent = error.message;
                clearInterval(intervalProgress);
            }
        }

        perbaruiProgress();

        const intervalProgress = setInterval(perbaruiProgress, 2000);

    });
</script>

<style>
    .riwayat-proses-section {
        background: #fff;
        border: 1px solid #e5eaf2;
        border-radius: 16px;
        padding: 22px;
        margin-bottom: 24px;
        box-shadow: 0 2px 8px rgba(30, 41, 59, 0.04);
    }

    .riwayat-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 20px;
        margin-bottom: 20px;
    }

    .riwayat-header > div:first-child {
        flex: 1;
    }

    .riwayat-header .btn {
        flex-shrink: 0;
        border-radius: 8px;
        padding: 9px 15px;
        font-size: 12px;
        font-weight: 600;
    }

    .riwayat-header h5 {
        font-size: 17px;
        font-weight: 700;
        color: #25324b;
        margin: 0 0 5px;
    }

    .riwayat-header p {
        font-size: 13px;
        color: #8490a5;
        margin: 0;
    }

    .riwayat-table {
        font-size: 12px;
        margin-bottom: 0;
        white-space: nowrap;
    }

    .riwayat-proses-section .table-responsive {
    width: 100%;
    }

    .riwayat-table {
        width: 100% !important;
        min-width: 850px;
        table-layout: auto;
        border-collapse: separate;
        border-spacing: 0;
    }

    .riwayat-table thead th {
        padding: 14px 16px;
        white-space: nowrap;
    }

    .riwayat-table tbody td {
        padding: 15px 16px;
        vertical-align: middle;
    }

    .riwayat-table thead th {
        background: #f8faff;
        color: #64748b;
        font-size: 11px;
        font-weight: 700;
        padding: 13px 12px;
        border-bottom: 1px solid #e5eaf2;
    }

    .riwayat-table tbody td {
        color: #475569;
        padding: 13px 12px;
        border-color: #edf0f6;
    }

    .riwayat-status {
        display: inline-block;
        padding: 5px 10px;
        border-radius: 20px;
        font-size: 10px;
        font-weight: 700;
    }

    .status-berhasil {
        color: #07875b;
        background: #dcfce9;
    }

    .status-gagal {
        color: #dc3545;
        background: #fee2e2;
    }

    .status-diproses {
        color: #2563eb;
        background: #dbeafe;
    }

    .status-menunggu {
        color: #64748b;
        background: #f1f5f9;
    }

    .riwayat-kosong {
        text-align: center;
        color: #8490a5;
        background: #f8faff;
        border-radius: 10px;
        padding: 25px;
        font-size: 13px;
    }

    @media (max-width: 768px) {
        .riwayat-header {
            align-items: flex-start;
            flex-direction: column;
        }
    }

    /* Aksen warna pada header riwayat */
    .riwayat-proses-section {
        background: #ffffff;
        border: 1px solid #D9E8E5;
    }

    /* Badge jumlah proses */
    .riwayat-count {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        background: #E8F5F1;
        color: #0F766E;
        border: 1px solid #CDE5DF;
        border-radius: 20px;
        padding: 8px 14px;
        font-size: 12px;
        font-weight: 700;
        white-space: nowrap;
    }

    /* Header tabel */
    .riwayat-table thead th {
        background: #EDF4F6;
        color: #183B63;
        border-bottom: 1px solid #D9E8E5;
        font-weight: 700;
    }

    /* Garis pemisah tabel */
    .riwayat-table tbody td {
        border-bottom: 1px solid #EDF2F4;
    }

    /* Efek hover */
    .riwayat-table tbody tr:hover {
        background: #F5FAF8;
    }

    /* Tombol lihat semua */
    .riwayat-header .btn-outline-primary {
        color: #0F766E;
        border-color: #BFDAD5;
        background: #ffffff;
    }

    .riwayat-header .btn-outline-primary:hover {
        color: #ffffff;
        background: #0F766E;
        border-color: #0F766E;
    }
</style>

@if ($prosesAktif)
    <script>
        setTimeout(() => {
            window.location.reload();
        }, 5000);
    </script>
@endif
@endsection