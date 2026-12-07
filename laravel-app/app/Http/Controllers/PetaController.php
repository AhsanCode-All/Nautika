<?php

namespace App\Http\Controllers;

use App\Models\DataHarian;
use App\Models\Impor;
use App\Models\StatusPrediksi;
use App\Models\Prediksi;
use App\Models\ProsesPrediksi;
use App\Models\ForecastRun;
use App\Models\ForecastPrediksi;
use App\Models\ForecastProcess;
use Illuminate\Http\Request;
use Carbon\Carbon;

class PetaController extends Controller
{
    /**
     * Mengambil snapshot forecast terbaru yang berhasil.
     */
    private function forecastTerbaru()
    {
        return ForecastRun::where('status', 'berhasil')
            ->latest('waktu_pengambilan')
            ->first();
    }

    /**
     * Mengambil daftar tanggal forecast dari snapshot terbaru.
     */
    private function daftarTanggalForecast($forecast)
    {
        if (!$forecast) {
            return collect();
        }

        return ForecastPrediksi::where('forecast_run_id', $forecast->id)
            ->select('tanggal')
            ->distinct()
            ->orderBy('tanggal')
            ->pluck('tanggal')
            ->map(function ($tanggal) {
                return Carbon::parse($tanggal)->format('Y-m-d');
            });
    }

    private function daftarSemuaTanggalPrediksi()
    {
        $batasHistoris = config('nautika.batas_historis', '2026-11-30');

        // Tanggal prediksi historis sampai batas periode.
        $tanggalHistoris = StatusPrediksi::where('status', 'berhasil')
            ->whereDate('tanggal', '<=', $batasHistoris)
            ->pluck('tanggal');

        // Ambil seluruh snapshot forecast yang berhasil.
        $runIds = ForecastRun::where('status', 'berhasil')
            ->pluck('id');

        // Tanggal forecast hanya setelah batas periode historis.
        $tanggalForecast = ForecastPrediksi::whereIn('forecast_run_id', $runIds)
            ->whereDate('tanggal', '>', $batasHistoris)
            ->distinct()
            ->pluck('tanggal');

        return $tanggalHistoris
            ->merge($tanggalForecast)
            ->map(fn ($tanggal) => Carbon::parse($tanggal)->format('Y-m-d'))
            ->unique()
            ->sort()
            ->values();
    }

    /**
     * Halaman peta untuk User.
     */
    public function index()
    {
        $tanggalPrediksi = $this->daftarSemuaTanggalPrediksi();

        return view('peta.index', compact('tanggalPrediksi'));
    }

    /**
     * API data peta berdasarkan tanggal forecast.
     */


    public function data(Request $request)
    {
        $request->validate([
            'tanggal' => ['required', 'date'],
        ]);

        $tanggal = Carbon::parse($request->tanggal)->format('Y-m-d');
        $batasHistoris = config('nautika.batas_historis', '2026-11-30');

        // =====================================================
        // 1. PREDIKSI HISTORIS
        // =====================================================

        if ($tanggal <= $batasHistoris) {

            $statusPrediksi = StatusPrediksi::whereDate('tanggal', $tanggal)
                ->where('status', 'berhasil')
                ->first();

            if (!$statusPrediksi) {
                return response()->json([
                    'tersedia' => false,
                    'pesan' => 'Belum ada hasil prediksi historis untuk tanggal ini.',
                    'data' => [],
                ]);
            }

            $prediksi = Prediksi::with('kelurahan')
                ->where('status_prediksi_id', $statusPrediksi->id)
                ->get()
                ->map(function ($item) {
                    return [
                        'nama_kelurahan' => strtolower(trim($item->kelurahan->nama_kelurahan)),
                        'kelurahan' => $item->kelurahan->nama_kelurahan,
                        'kecamatan' => $item->kelurahan->kecamatan,
                        'is_banjir' => (int) $item->is_banjir,
                        'probabilitas' => (float) $item->probabilitas,
                    ];
                });

            $modelVersi = $statusPrediksi->model_versi;

        }

        // =====================================================
        // 2. FORECAST OPERASIONAL
        // =====================================================

        else {

            $forecast = ForecastRun::where('status', 'berhasil')
                ->whereHas('prediksi', function ($query) use ($tanggal) {
                    $query->whereDate('tanggal', $tanggal);
                })
                ->latest('waktu_pengambilan')
                ->first();

            if (!$forecast) {
                return response()->json([
                    'tersedia' => false,
                    'pesan' => 'Belum ada hasil forecast operasional untuk tanggal ini.',
                    'data' => [],
                ]);
            }

            $prediksi = ForecastPrediksi::with('kelurahan')
                ->where('forecast_run_id', $forecast->id)
                ->whereDate('tanggal', $tanggal)
                ->get()
                ->map(function ($item) {
                    return [
                        'nama_kelurahan' => strtolower(trim($item->kelurahan->nama_kelurahan)),
                        'kelurahan' => $item->kelurahan->nama_kelurahan,
                        'kecamatan' => $item->kelurahan->kecamatan,
                        'is_banjir' => (int) $item->is_banjir,
                        'probabilitas' => (float) $item->probabilitas_banjir,
                    ];
                });

            $modelVersi = $forecast->model_versi;
        }

        // =====================================================
        // 3. RINGKASAN HASIL PREDIKSI
        // =====================================================

        $totalBanjir = $prediksi->where('is_banjir', 1)->count();
        $totalTidakBanjir = $prediksi->where('is_banjir', 0)->count();

        return response()->json([
            'tersedia' => $prediksi->isNotEmpty(),
            'tanggal' => $tanggal,
            'model_versi' => $modelVersi,
            'total_data' => $prediksi->count(),
            'total_banjir' => $totalBanjir,
            'total_tidak_banjir' => $totalTidakBanjir,
            'data' => $prediksi,
        ]);
    }

    /**
     * Halaman peta untuk Admin.
     */
    public function admin()
    {
        $forecastTerakhir = $this->forecastTerbaru();

        $tanggalPrediksi = $this->daftarSemuaTanggalPrediksi();

        // Informasi dataset implementasi aktif.
        $totalData = DataHarian::count();

        $rentangTanggal = DataHarian::query()
            ->selectRaw('MIN(tanggal) as tanggal_awal, MAX(tanggal) as tanggal_akhir')
            ->first();

        // Riwayat impor terakhir yang berhasil.
        $imporTerakhir = Impor::where('status', 'berhasil')
            ->latest()
            ->first();

        // Model dari prediksi lama terakhir yang berhasil.
        $prediksiTerakhir = StatusPrediksi::where('status', 'berhasil')
            ->orderByDesc('tanggal')
            ->first();

        // Riwayat 5 proses prediksi lama terakhir.
        $riwayatProses = ProsesPrediksi::with('user')
            ->orderByDesc('created_at')
            ->limit(5)
            ->get();

        // Proses forecast terbaru dan daftar riwayatnya.
        $daftarForecastProses = ForecastProcess::orderByDesc('created_at')
            ->limit(5)
            ->get();

        $prosesAktif = ForecastProcess::whereIn('status', [
            'menunggu',
            'berjalan'
        ])->exists();

        // Ambil proses gagal terbaru yang masih memiliki tanggal gagal.
        $prosesGagalTerakhir = null;
        $tanggalGagal = collect();

        $daftarProsesGagal = ProsesPrediksi::where('status', 'gagal')
            ->where('total_gagal', '>', 0)
            ->orderByDesc('created_at')
            ->get();

        foreach ($daftarProsesGagal as $proses) {
            $tanggal = StatusPrediksi::query()
                ->whereDate('tanggal', '>=', $proses->tanggal_mulai)
                ->whereDate('tanggal', '<=', $proses->tanggal_akhir)
                ->where('status', 'gagal')
                ->orderBy('tanggal')
                ->get();

            if ($tanggal->isNotEmpty()) {
                $prosesGagalTerakhir = $proses;
                $tanggalGagal = $tanggal;
                break;
            }
        }

        // Sembunyikan tombol retry jika ada proses aktif pada rentang yang sama.
        if ($prosesGagalTerakhir) {
            $adaProsesAktif = ProsesPrediksi::query()
                ->where('tanggal_mulai', $prosesGagalTerakhir->tanggal_mulai)
                ->where('tanggal_akhir', $prosesGagalTerakhir->tanggal_akhir)
                ->whereIn('status', ['menunggu', 'diproses'])
                ->exists();

            if ($adaProsesAktif) {
                $prosesGagalTerakhir = null;
                $tanggalGagal = collect();
            }
        }

        return view('peta.admin', compact(
            'tanggalPrediksi',
            'totalData',
            'rentangTanggal',
            'imporTerakhir',
            'prediksiTerakhir',
            'riwayatProses',
            'prosesGagalTerakhir',
            'tanggalGagal',
            'forecastTerakhir',
            'daftarForecastProses',
            'prosesAktif'
        ));
    }

    /**
     * Halaman riwayat proses prediksi lama.
     */
    public function riwayat()
    {
        $riwayatProses = ProsesPrediksi::with('user')
            ->orderByDesc('created_at')
            ->paginate(10);

        return view('peta.riwayat', compact('riwayatProses'));
    }
}