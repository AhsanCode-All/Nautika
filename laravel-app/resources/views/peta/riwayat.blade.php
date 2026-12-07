@extends('layouts.admin')

@section('title', 'Riwayat Prediksi')

@section('content')

<style>
    .halaman-riwayat {
        color: #25324b;
        width: 100%;
    }

    /* Header halaman */
    .riwayat-page-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 20px;
        background: linear-gradient(120deg, #f3efff, #faf8ff);
        border: 1px solid #e9e2ff;
        border-radius: 16px;
        padding: 22px 25px;
        margin-bottom: 22px;
    }

    .riwayat-page-header h4 {
        color: #49258b;
        font-size: 21px;
        font-weight: 750;
        margin-bottom: 6px;
    }

    .riwayat-page-header p {
        color: #81739d;
        font-size: 13px;
        margin: 0;
    }

    .riwayat-back-btn {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        flex-shrink: 0;
        border: 1px solid #d8c9ff;
        color: #7044d5;
        background: #fff;
        border-radius: 9px;
        padding: 10px 15px;
        font-size: 12px;
        font-weight: 600;
        text-decoration: none;
    }

    .riwayat-back-btn:hover {
        background: #7044d5;
        color: #fff;
    }

    /* Ringkasan statistik */
    .riwayat-summary-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 18px;
        margin-bottom: 22px;
    }

    .riwayat-summary {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
        background: #fff;
        border: 1px solid #e9e2ff;
        border-radius: 14px;
        padding: 20px;
        min-height: 112px;
        box-shadow: 0 2px 8px rgba(30, 41, 59, .03);
    }

    .riwayat-summary .summary-label {
        color: #8490a5;
        font-size: 12px;
        margin-bottom: 8px;
    }

    .riwayat-summary .summary-value {
        color: #49258b;
        font-size: 27px;
        font-weight: 750;
        line-height: 1.2;
    }

    .riwayat-summary .summary-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 46px;
        height: 46px;
        flex-shrink: 0;
        border-radius: 12px;
        background: #f1ebff;
        color: #7044d5;
        font-size: 21px;
    }

    .riwayat-summary.berhasil .summary-icon {
        background: #dcfce9;
        color: #07875b;
    }

    .riwayat-summary.gagal .summary-icon {
        background: #fee2e2;
        color: #dc3545;
    }

    /* Card tabel */
    .riwayat-main-card {
        width: 100%;
        background: #fff;
        border: 1px solid #e5eaf2;
        border-radius: 16px;
        padding: 23px;
        box-shadow: 0 2px 8px rgba(30, 41, 59, .04);
    }

    .riwayat-main-card .table-responsive {
        width: 100%;
    }

    .riwayat-main-card table {
        width: 100% !important;
        min-width: 850px;
        margin-bottom: 0;
    }

    .riwayat-main-card .table thead th {
        background: #f3efff;
        color: #6240a8;
        font-size: 11px;
        font-weight: 700;
        padding: 15px 14px;
        border-bottom: 1px solid #e5dcff;
        white-space: nowrap;
    }

    .riwayat-main-card .table tbody td {
        color: #475569;
        font-size: 12px;
        padding: 16px 14px;
        border-color: #edf0f6;
        vertical-align: middle;
    }

    .riwayat-main-card .table tbody tr:hover {
        background: #faf8ff;
    }

    /* Header Daftar Riwayat */
    .riwayat-table-header {
        display: flex !important;
        flex-direction: row !important;
        justify-content: space-between !important;
        align-items: center !important;
        width: 100%;
        gap: 20px;
        margin-bottom: 22px;
    }

    .riwayat-table-heading {
        flex: 1;
        min-width: 0;
    }

    .riwayat-table-heading h5 {
        font-size: 17px;
        font-weight: 700;
        color: #25324b;
        margin: 0 0 6px;
    }

    .riwayat-table-heading p {
        color: #8490a5;
        font-size: 13px;
        margin: 0;
    }

    .riwayat-count-badge {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        background: #f1ebff;
        border: 1px solid #e3d8ff;
        color: #7044d5;
        border-radius: 20px;
        padding: 8px 15px;
        font-size: 12px;
        font-weight: 700;
        white-space: nowrap;
    }

    /* Status */
    .riwayat-status {
        display: inline-block;
        padding: 6px 11px;
        border-radius: 20px;
        font-size: 10px;
        font-weight: 700;
        white-space: nowrap;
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

    /* Pagination */
    .riwayat-pagination {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 12px;
        margin-top: 20px;
    }

    .riwayat-pagination .pagination {
        margin-bottom: 0;
    }

    /* Responsive */
    @media (max-width: 768px) {
        .riwayat-summary-grid {
            grid-template-columns: 1fr;
        }

        .riwayat-page-header {
            align-items: flex-start;
            flex-direction: column;
        }

        .riwayat-main-card {
            padding: 15px;
        }
    }

    @media (min-width: 769px) and (max-width: 1000px) {
        .riwayat-summary-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media (max-width: 576px) {
        .riwayat-table-header {
            align-items: flex-start !important;
        }
    }
</style>

<div class="container-fluid py-4 halaman-riwayat">

    {{-- Header Halaman --}}
    <div class="riwayat-page-header">
        <div>
            <h4>Riwayat Proses Prediksi</h4>
            <p>
                Seluruh catatan aktivitas pemrosesan prediksi banjir rob.
            </p>
        </div>

        <a href="{{ url('/admin/peta') }}" class="riwayat-back-btn">
            <i class="bi bi-arrow-left"></i>
            Kembali ke Dashboard
        </a>
    </div>

    {{-- Ringkasan --}}
    <div class="riwayat-summary-grid">

        <div class="riwayat-summary">
            <div>
                <div class="summary-label">Total Proses Prediksi</div>
                <div class="summary-value">
                    {{ $riwayatProses->total() }}
                </div>
            </div>

            <div class="summary-icon">
                <i class="bi bi-clock-history"></i>
            </div>
        </div>

        <div class="riwayat-summary berhasil">
            <div>
                <div class="summary-label">Proses Berhasil</div>
                <div class="summary-value" style="color:#07875b;">
                    {{ \App\Models\ProsesPrediksi::where('status', 'berhasil')->count() }}
                </div>
            </div>

            <div class="summary-icon">
                <i class="bi bi-check-circle"></i>
            </div>
        </div>

        <div class="riwayat-summary gagal">
            <div>
                <div class="summary-label">Proses Gagal</div>
                <div class="summary-value" style="color:#dc3545;">
                    {{ \App\Models\ProsesPrediksi::where('status', 'gagal')->count() }}
                </div>
            </div>

            <div class="summary-icon">
                <i class="bi bi-exclamation-circle"></i>
            </div>
        </div>

    </div>

    {{-- Tabel Riwayat --}}
    <div class="riwayat-main-card">

    <div class="riwayat-table-header">

        <div class="riwayat-table-heading">
            <h5>Daftar Riwayat</h5>
            <p>Riwayat proses prediksi berdasarkan waktu terbaru.</p>
        </div>

        <span class="riwayat-count-badge">
            {{ $riwayatProses->total() }} Proses
        </span>

    </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle">

                <thead>
                    <tr>
                        <th>No.</th>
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
                    @forelse ($riwayatProses as $index => $proses)
                        <tr>
                            <td>{{ $riwayatProses->firstItem() + $index }}</td>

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
                    @empty
                        <tr>
                            <td colspan="8" class="text-center text-muted py-5">
                                <i class="bi bi-inbox fs-3 d-block mb-2"></i>
                                Belum ada riwayat proses prediksi.
                            </td>
                        </tr>
                    @endforelse
                </tbody>

            </table>
        </div>

        {{-- Pagination --}}
        <div class="riwayat-pagination">

            <small class="text-muted">
                Menampilkan {{ $riwayatProses->firstItem() ?? 0 }}
                sampai {{ $riwayatProses->lastItem() ?? 0 }}
                dari {{ $riwayatProses->total() }} proses
            </small>

            {{ $riwayatProses->links('pagination::bootstrap-5') }}

        </div>

    </div>

</div>

@endsection