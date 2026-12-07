<?php

namespace App\Http\Controllers;

use App\Models\DataHarian;
use App\Models\Kelurahan;
use App\Models\Prediksi;
use App\Models\StatusPrediksi;
use App\Models\LogAktivitas;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class PrediksiController extends Controller
{
    public function index()
    {
        $riwayat = StatusPrediksi::withCount('prediksi')
            ->orderByDesc('tanggal')
            ->paginate(10);

        return view('admin.prediksi.index', compact('riwayat'));
    }

    public function proses(Request $request)
    {
        $request->validate([
            'tanggal' => ['required', 'date'],
        ]);

        $tanggal = Carbon::parse($request->tanggal)->toDateString();

        $kelurahan = Kelurahan::orderBy('nama_kelurahan')->get();

        if ($kelurahan->count() !== 31) {
            return back()->with(
                'error',
                'Jumlah kelurahan harus tepat 31.'
            );
        }

        $dataHarian = DataHarian::with('kelurahan')
            ->whereDate('tanggal', $tanggal)
            ->get()
            ->keyBy('kelurahan_id');

        if ($dataHarian->count() !== 31) {
            return back()->with(
                'error',
                'Data tanggal tersebut belum lengkap untuk seluruh kelurahan.'
            );
        }

        $statusPrediksi = null;

        try {

            $statusPrediksi = StatusPrediksi::whereDate('tanggal', $tanggal)
                ->first();

            $dataStatus = [
                'status' => 'diproses',
                'model_versi' => 'SVM Calibrated (Linear, C=100)',
                'is_simulasi' => false,
                'total_data' => 0,
                'pesan' => null,
                'mulai_diproses' => now(),
                'selesai_diproses' => null,
            ];

            if ($statusPrediksi) {
                // Jika tanggal sudah ada, perbarui record lama.
                $statusPrediksi->update($dataStatus);
            } else {
                // Jika belum ada, buat record baru.
                $statusPrediksi = StatusPrediksi::create(
                    array_merge(
                        ['tanggal' => $tanggal],
                        $dataStatus
                    )
                );
            }

            $hasil = [];

            foreach ($kelurahan as $wilayah) {
                $data = $dataHarian->get($wilayah->id);

                if (!$data) {
                    throw new \RuntimeException(
                        "Data {$wilayah->nama_kelurahan} tidak ditemukan."
                    );
                }

                // Memastikan seluruh fitur tersedia
                $fitur = [
                    'elevasi' => $wilayah->elevasi,
                    'curah_hujan' => $data->curah_hujan,
                    'pasang_tertinggi' => $data->pasang_tertinggi,
                    'gelombang_tertinggi' => $data->gelombang_tertinggi,
                    'jarak_pantai' => $wilayah->jarak_pantai,
                ];

                foreach ($fitur as $namaFitur => $nilai) {
                    if ($nilai === null || !is_numeric($nilai)) {
                        throw new \RuntimeException(
                            "Fitur {$namaFitur} untuk {$wilayah->nama_kelurahan} tidak valid atau kosong."
                        );
                    }

                    if (!is_finite((float) $nilai)) {
                        throw new \RuntimeException(
                            "Fitur {$namaFitur} untuk {$wilayah->nama_kelurahan} tidak memiliki nilai numerik yang valid."
                        );
                    }
                }

                // Mengirim data ke FastAPI
                $response = Http::timeout(30)
                    ->post(
                        rtrim(config('services.fastapi.url'), '/') . '/predict',
                        [
                            'elevasi' => (float) $fitur['elevasi'],
                            'curah_hujan' => (float) $fitur['curah_hujan'],
                            'pasang_tertinggi' => (float) $fitur['pasang_tertinggi'],
                            'gelombang_tertinggi' => (float) $fitur['gelombang_tertinggi'],
                            'jarak_pantai' => (float) $fitur['jarak_pantai'],
                        ]
                    );

                if (!$response->successful()) {
                    throw new \RuntimeException(
                        "API gagal untuk {$wilayah->nama_kelurahan}: "
                        . $response->body()
                    );
                }

                $hasilApi = $response->json();

                if (
                    !is_array($hasilApi) ||
                    !isset($hasilApi['prediction']) ||
                    !isset($hasilApi['probability']) ||
                    !in_array($hasilApi['prediction'], [0, 1], true) ||
                    !is_numeric($hasilApi['probability']) ||
                    !is_finite((float) $hasilApi['probability']) ||
                    $hasilApi['probability'] < 0 ||
                    $hasilApi['probability'] > 1
                ) {
                    throw new \RuntimeException(
                        "Format hasil API tidak valid untuk {$wilayah->nama_kelurahan}."
                    );
                }

                $hasil[] = [
                    'kelurahan_id' => $wilayah->id,
                    'status_prediksi_id' => $statusPrediksi->id,
                    'tanggal' => $tanggal,
                    'probabilitas' => (float) $hasilApi['probability'],

                    // Sementara menggunakan nilai lama.
                    // Kategori risiko perlu ditentukan berdasarkan
                    // ambang probabilitas yang disepakati.
                    'tingkat' => 'rendah',

                    'is_banjir' => (int) $hasilApi['prediction'],
                ];
            }

            DB::transaction(function () use (
                $hasil,
                $statusPrediksi,
                $request,
                $tanggal
            ) {

                foreach ($hasil as $item) {
                    $prediksi = Prediksi::where('kelurahan_id', $item['kelurahan_id'])
                        ->whereDate('tanggal', $tanggal)
                        ->first();

                    if ($prediksi) {
                        $prediksi->update($item);
                    } else {
                        Prediksi::create($item);
                    }
                }
                
                $statusPrediksi->update([
                    'status' => 'berhasil',
                    'total_data' => count($hasil),
                    'pesan' => 'Prediksi SVM Calibrated berhasil untuk seluruh kelurahan.',
                    'selesai_diproses' => now(),
                ]);

                LogAktivitas::create([
                    'user_id' => $request->user()?->id,
                    'aktivitas' => 'Prediksi Banjir Rob',
                    'deskripsi' => "Prediksi SVM tanggal {$tanggal} berhasil untuk "
                        . count($hasil) . ' kelurahan.',
                    'ip_address' => $request->ip(),
                    'user_agent' => $request->userAgent(),
                ]);
            });

            return redirect()->route('admin.peta.index')
                ->with('success', 'Prediksi SVM berhasil untuk 31 kelurahan.');
        
        } catch (\Throwable $error) {
            Log::error('Proses prediksi SVM gagal', [
                'tanggal' => $tanggal,
                'error' => $error->getMessage(),
            ]);

            if ($statusPrediksi) {
                $statusPrediksi->update([
                    'status' => 'gagal',
                    'pesan' => $error->getMessage(),
                    'selesai_diproses' => now(),
                ]);
            }

            return back()->with(
                'error',
                'Prediksi gagal: ' . $error->getMessage()
            );
        }
    }
}