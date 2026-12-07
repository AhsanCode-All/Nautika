<?php

namespace App\Jobs;

use App\Models\DataHarian;
use App\Models\ProsesPrediksi;
use App\Models\ProsesPrediksiTanggal as DetailProses;
use Carbon\Carbon;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class ProsesPrediksiPeriode implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $timeout = 120;
    public int $tries = 1;

    protected int $prosesId;

    public function __construct(int $prosesId)
    {
        $this->prosesId = $prosesId;
    }

    public function handle(): void
    {
        $proses = ProsesPrediksi::find($this->prosesId);

        if (!$proses) {
            return;
        }

        try {
            // Ambil seluruh tanggal unik dari dataset.
            $tanggalList = DataHarian::query()
                ->whereDate('tanggal', '>=', $proses->tanggal_mulai)
                ->whereDate('tanggal', '<=', $proses->tanggal_akhir)
                ->select('tanggal')
                ->distinct()
                ->orderBy('tanggal')
                ->pluck('tanggal')
                ->map(function ($tanggal) {
                    return Carbon::parse($tanggal)->toDateString();
                });

            if ($tanggalList->isEmpty()) {
                throw new \RuntimeException(
                    'Tidak ditemukan data pada rentang tanggal yang dipilih.'
                );
            }

            // Buat catatan untuk setiap tanggal tanpa menghapus
            // atau mengatur ulang catatan yang sudah ada.
            foreach ($tanggalList as $tanggal) {
                $detailAda = DetailProses::where(
                    'proses_prediksi_id',
                    $this->prosesId
                )
                    ->whereDate('tanggal', $tanggal)
                    ->exists();

                if (!$detailAda) {
                    DetailProses::create([
                        'proses_prediksi_id' => $this->prosesId,
                        'tanggal' => $tanggal,
                        'status' => 'diproses',
                    ]);
                }
            }

            // Hitung ulang progres berdasarkan catatan detail.
            $detailQuery = DetailProses::where(
                'proses_prediksi_id',
                $this->prosesId
            );

            $totalBerhasil = (clone $detailQuery)
                ->where('status', 'berhasil')
                ->count();

            $totalGagal = (clone $detailQuery)
                ->where('status', 'gagal')
                ->count();

            $totalSelesai = $totalBerhasil + $totalGagal;

            $proses->update([
                'total_tanggal' => $tanggalList->count(),
                'tanggal_selesai' => $totalSelesai,
                'total_berhasil' => $totalBerhasil,
                'total_gagal' => $totalGagal,
                'status' => 'diproses',
                'pesan' => 'Pekerjaan prediksi sedang berlangsung.',
            ]);

            // Kirim satu Job untuk setiap tanggal.
            // Tanggal yang sudah berhasil akan dilewati oleh Job tanggal.
            foreach ($tanggalList as $tanggal) {
                ProsesPrediksiTanggal::dispatch(
                    $this->prosesId,
                    $tanggal
                );
            }

            Log::info('Job prediksi periode berhasil dikirim ke antrean.', [
                'proses_id' => $this->prosesId,
                'total_tanggal' => $tanggalList->count(),
            ]);

        } catch (\Throwable $error) {
            Log::error('Gagal menyiapkan prediksi periode.', [
                'proses_id' => $this->prosesId,
                'error' => $error->getMessage(),
            ]);

            $proses->update([
                'status' => 'gagal',
                'pesan' => $error->getMessage(),
            ]);

            throw $error;
        }
    }
}