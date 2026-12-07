<?php

namespace App\Jobs;

use App\Models\DataHarian;
use App\Models\Kelurahan;
use App\Models\Prediksi;
use App\Models\StatusPrediksi;
use App\Models\ProsesPrediksi;
use App\Models\ProsesPrediksiTanggal as DetailProses;
use Carbon\Carbon;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class ProsesPrediksiTanggal implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $timeout = 900;
    public int $tries = 3;

    protected int $prosesId;
    protected string $tanggal;

    public function backoff(): array
    {
        return [5, 15, 30];
    }

    public function __construct(int $prosesId, string $tanggal)
    {
        $this->prosesId = $prosesId;
        $this->tanggal = $tanggal;
    }

    public function handle(): void
    {
        $proses = ProsesPrediksi::find($this->prosesId);

        if (!$proses) {
            return;
        }

        $detail = null;
        $statusPrediksi = null;

        try {
            $tanggal = Carbon::parse($this->tanggal)->toDateString();

            // Buat catatan progres untuk tanggal ini.
            // Kombinasi proses_id dan tanggal dilindungi unique index.
            $detail = DetailProses::where(
                'proses_prediksi_id',
                $this->prosesId
            )
                ->whereDate('tanggal', $tanggal)
                ->first();

            if (!$detail) {
                $detail = DetailProses::create([
                    'proses_prediksi_id' => $this->prosesId,
                    'tanggal' => $tanggal,
                    'status' => 'diproses',
                ]);
            }

            // Jika tanggal sudah berhasil, jangan proses atau hitung ulang.
            if ($detail->status === 'berhasil') {
                $this->perbaruiStatusPeriode();
                return;
            }

            $detail->update([
                'status' => 'diproses',
                'pesan' => null,
            ]);

            // Siapkan status prediksi global untuk tanggal ini.
            $statusPrediksi = StatusPrediksi::whereDate(
                'tanggal',
                $tanggal
            )->first();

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
                $statusPrediksi->update($dataStatus);
            } else {
                $statusPrediksi = StatusPrediksi::create(
                    array_merge(
                        ['tanggal' => $tanggal],
                        $dataStatus
                    )
                );
            }

            // Ambil seluruh master kelurahan.
            $kelurahan = Kelurahan::orderBy('nama_kelurahan')->get();

            if ($kelurahan->count() !== 31) {
                throw new \RuntimeException(
                    'Jumlah master kelurahan harus tepat 31.'
                );
            }

            // Ambil data harian untuk tanggal yang diproses.
            $dataHarian = DataHarian::with('kelurahan')
                ->whereDate('tanggal', $tanggal)
                ->get()
                ->keyBy('kelurahan_id');

            if ($dataHarian->count() !== 31) {
                throw new \RuntimeException(
                    'Data tidak lengkap: ditemukan '
                    . $dataHarian->count()
                    . ' dari 31 kelurahan.'
                );
            }

            // Jalankan prediksi untuk seluruh kelurahan.
            $hasil = [];

            foreach ($kelurahan as $wilayah) {
                $data = $dataHarian->get($wilayah->id);

                if (!$data) {
                    throw new \RuntimeException(
                        "Data {$wilayah->nama_kelurahan} tidak ditemukan."
                    );
                }

                $response = Http::timeout(30)->post(
                    rtrim(config('services.fastapi.url'), '/') . '/predict',
                    [
                        'elevasi' => (float) $wilayah->elevasi,
                        'curah_hujan' => (float) $data->curah_hujan,
                        'pasang_tertinggi' => (float) $data->pasang_tertinggi,
                        'gelombang_tertinggi' => (float) $data->gelombang_tertinggi,
                        'jarak_pantai' => (float) $wilayah->jarak_pantai,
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
                    !isset($hasilApi['prediction']) ||
                    !isset($hasilApi['probability']) ||
                    !in_array($hasilApi['prediction'], [0, 1], true) ||
                    !is_numeric($hasilApi['probability']) ||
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
                    'probabilitas' => $hasilApi['probability'],
                    'tingkat' => 'rendah',
                    'is_banjir' => $hasilApi['prediction'],
                ];
            }

            // Simpan hasil dan tandai tanggal berhasil dalam satu transaksi.
            DB::transaction(function () use (
                $hasil,
                $statusPrediksi,
                $detail,
                $tanggal
            ) {
                foreach ($hasil as $item) {
                    $prediksi = Prediksi::where(
                        'kelurahan_id',
                        $item['kelurahan_id']
                    )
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
                    'model_versi' => 'SVM Calibrated (Linear, C=100)',
                    'total_data' => count($hasil),
                    'pesan' => 'Prediksi berhasil menggunakan SVM.',
                    'selesai_diproses' => now(),
                ]);

                $detail->update([
                    'status' => 'berhasil',
                    'pesan' => 'Prediksi berhasil.',
                ]);
            });

        } catch (\Throwable $error) {
            $pesanError = strtolower($error->getMessage());

            $errorSementara =
                str_contains($pesanError, 'database is locked') ||
                str_contains($pesanError, 'curl error 7') ||
                str_contains($pesanError, "couldn't connect") ||
                str_contains($pesanError, 'connection refused');

            // Gangguan sementara: biarkan Job melakukan retry.
            // Jangan tandai tanggal sebagai gagal dahulu.
            if ($errorSementara && $this->attempts() < $this->tries) {
                Log::warning('Prediksi akan dicoba ulang.', [
                    'proses_id' => $this->prosesId,
                    'tanggal' => $this->tanggal,
                    'percobaan' => $this->attempts(),
                    'error' => $error->getMessage(),
                ]);

                throw $error;
            }

            // Kegagalan final dicatat satu kali pada detail tanggal.
            Log::error('Prediksi periode gagal.', [
                'proses_id' => $this->prosesId,
                'tanggal' => $this->tanggal,
                'percobaan' => $this->attempts(),
                'error' => $error->getMessage(),
            ]);

            if ($detail) {
                $detail->update([
                    'status' => 'gagal',
                    'pesan' => $error->getMessage(),
                ]);
            }

            if ($statusPrediksi) {
                $statusPrediksi->update([
                    'status' => 'gagal',
                    'pesan' => $error->getMessage(),
                    'selesai_diproses' => now(),
                ]);
            }
        }

        // Dijalankan setelah penanganan berhasil/gagal.
        // Tidak lagi menggunakan increment().
        $this->perbaruiStatusPeriode();
    }

    private function perbaruiStatusPeriode(): void
    {
        $proses = ProsesPrediksi::find($this->prosesId);

        if (!$proses) {
            return;
        }

        $query = DetailProses::where(
            'proses_prediksi_id',
            $this->prosesId
        );

        $totalBerhasil = (clone $query)
            ->where('status', 'berhasil')
            ->count();

        $totalGagal = (clone $query)
            ->where('status', 'gagal')
            ->count();

        $totalSelesai = $totalBerhasil + $totalGagal;

        $dataUpdate = [
            'tanggal_selesai' => $totalSelesai,
            'total_berhasil' => $totalBerhasil,
            'total_gagal' => $totalGagal,
        ];

        if (
            $proses->total_tanggal > 0 &&
            $totalSelesai >= $proses->total_tanggal
        ) {
            $status = $totalGagal > 0 ? 'gagal' : 'berhasil';

            $dataUpdate['status'] = $status;
            $dataUpdate['pesan'] = $status === 'berhasil'
                ? 'Seluruh tanggal berhasil diproses.'
                : 'Proses selesai dengan beberapa tanggal gagal.';
        }

        $proses->update($dataUpdate);
    }
}