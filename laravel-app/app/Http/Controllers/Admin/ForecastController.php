<?php

namespace App\Http\Controllers\Admin;

use App\Models\ForecastProcess;
use App\Jobs\JalankanPipelinePrediksi;
use App\Http\Controllers\Controller;
use App\Models\ForecastRun;
use App\Models\ForecastPrediksi;
use Illuminate\Http\Request;

class ForecastController extends Controller
{
    public function index(Request $request)
    {
        // Mengambil seluruh snapshot forecast terbaru
        $daftarSnapshot = ForecastRun::where('status', 'berhasil')
            ->latest('waktu_pengambilan')
            ->get();

        // Mengambil snapshot yang dipilih atau snapshot terbaru
        $snapshotId = $request->query(
            'snapshot',
            $daftarSnapshot->first()?->id
        );

        $forecastTerpilih = $daftarSnapshot->firstWhere(
            'id',
            (int) $snapshotId
        );

        // Filter tanggal berdasarkan periode snapshot
        $tanggalDipilih = $request->query(
            'tanggal',
            $forecastTerpilih?->tanggal_mulai?->format('Y-m-d')
        );

        $dataPrediksi = collect();
        $totalBanjir = 0;
        $totalTidakBanjir = 0;

        if ($forecastTerpilih) {
            $query = ForecastPrediksi::with('kelurahan')
                ->where('forecast_run_id', $forecastTerpilih->id);

            if ($tanggalDipilih) {
                $query->whereDate('tanggal', $tanggalDipilih);
            }

            $dataPrediksi = $query
                ->orderBy('kelurahan_id')
                ->get();

            $totalBanjir = $dataPrediksi
                ->where('is_banjir', true)
                ->count();

            $totalTidakBanjir = $dataPrediksi
                ->where('is_banjir', false)
                ->count();
        }

        $daftarProses = ForecastProcess::latest()->take(10)->get();
        
        $prosesAktif = ForecastProcess::whereIn('status', [
            'menunggu',
            'berjalan'
        ])->exists();

        return view('admin.forecast.index', compact(
            'daftarSnapshot',
            'forecastTerpilih',
            'tanggalDipilih',
            'dataPrediksi',
            'totalBanjir',
            'totalTidakBanjir',
            'daftarProses',
            'prosesAktif'
        ));
    }

    public function jalankanPrediksi()
    {
        // Cegah proses berjalan bersamaan
        $prosesAktif = ForecastProcess::whereIn('status', [
            'menunggu',
            'berjalan'
        ])->exists();

        if ($prosesAktif) {
            return back()->with(
                'error',
                'Proses prediksi sedang berjalan atau menunggu.'
            );
        }

        // Buat catatan proses
        $proses = ForecastProcess::create([
            'status' => 'menunggu',
            'pesan' => 'Menunggu antrean pipeline.',
        ]);

        // Masukkan Job ke antrean
        JalankanPipelinePrediksi::dispatch($proses->id);

        return back()->with(
            'success',
            'Pipeline prediksi berhasil dimasukkan ke antrean.'
        );
    }
}