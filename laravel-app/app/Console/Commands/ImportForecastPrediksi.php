<?php

namespace App\Console\Commands;

use App\Models\ForecastRun;
use App\Models\ForecastPrediksi;
use App\Models\Kelurahan;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Carbon\Carbon;
use Throwable;

#[Signature('app:import-forecast-prediksi {file : Path CSV hasil prediksi}')]
#[Description('Mengimpor hasil prediksi operasional ke database')]
class ImportForecastPrediksi extends Command
{
    public function handle(): int
    {
        $path = $this->argument('file');

        if (!is_file($path)) {
            $this->error("File tidak ditemukan: {$path}");
            return self::FAILURE;
        }

        $handle = fopen($path, 'r');

        if ($handle === false) {
            $this->error('File CSV tidak dapat dibuka.');
            return self::FAILURE;
        }

        try {
            $header = fgetcsv($handle);

            if ($header === false) {
                throw new \RuntimeException('File CSV kosong.');
            }

            $header = array_map(
                fn ($value) => trim((string) $value),
                $header
            );

            $required = [
                'tanggal',
                'kelurahan',
                'elevasi',
                'curah_hujan',
                'pasang_tertinggi',
                'gelombang_tertinggi',
                'jarak_pantai',
                'prediction',
                'probabilitas_banjir',
            ];

            $missing = array_diff($required, $header);

            if (!empty($missing)) {
                throw new \RuntimeException(
                    'Kolom CSV tidak lengkap: ' .
                    implode(', ', $missing)
                );
            }

            $rows = [];

            while (($values = fgetcsv($handle)) !== false) {
                if (count($values) !== count($header)) {
                    throw new \RuntimeException(
                        'Jumlah kolom pada salah satu baris CSV tidak sesuai.'
                    );
                }

                $rows[] = array_combine($header, $values);
            }

            fclose($handle);
            $handle = null;

            if (count($rows) !== 248) {
                throw new \RuntimeException(
                    'Jumlah data harus 248, ditemukan ' . count($rows)
                );
            }

            $tanggal = collect($rows)
                ->pluck('tanggal')
                ->unique()
                ->values();

            if ($tanggal->count() !== 8) {
                throw new \RuntimeException(
                    'Dataset harus memiliki 8 tanggal.'
                );
            }

            $kelurahanNama = collect($rows)
                ->pluck('kelurahan')
                ->unique()
                ->values();

            if ($kelurahanNama->count() !== 31) {
                throw new \RuntimeException(
                    'Dataset harus memiliki 31 kelurahan.'
                );
            }

            $masterKelurahan = Kelurahan::all()
                ->keyBy('nama_kelurahan');

            foreach ($kelurahanNama as $nama) {
                if (!$masterKelurahan->has($nama)) {
                    throw new \RuntimeException(
                        "Kelurahan tidak ditemukan di master: {$nama}"
                    );
                }
            }

            foreach ($rows as $index => $row) {
                $validator = Validator::make($row, [
                    'tanggal' => ['required', 'date'],
                    'elevasi' => ['required', 'numeric'],
                    'curah_hujan' => ['required', 'numeric'],
                    'pasang_tertinggi' => ['required', 'numeric'],
                    'gelombang_tertinggi' => ['required', 'numeric'],
                    'jarak_pantai' => ['required', 'numeric'],
                    'prediction' => ['required', 'in:0,1'],
                    'probabilitas_banjir' => [
                        'required',
                        'numeric',
                        'between:0,1'
                    ],
                ]);

                if ($validator->fails()) {
                    throw new \RuntimeException(
                        'Validasi baris ' . ($index + 2) . ' gagal: ' .
                        $validator->errors()->first()
                    );
                }
            }

            $kombinasi = collect($rows)->map(
                fn ($row) => $row['tanggal'] . '|' . $row['kelurahan']
            );

            if ($kombinasi->unique()->count() !== 248) {
                throw new \RuntimeException(
                    'Ditemukan kombinasi tanggal dan kelurahan yang duplikat.'
                );
            }

            $tanggalMulai = $tanggal->min();
            $tanggalAkhir = $tanggal->max();

            $this->info('Validasi CSV berhasil.');
            $this->info('Total data: 248');
            $this->info("Periode: {$tanggalMulai} sampai {$tanggalAkhir}");

            DB::transaction(function () use (
                $rows,
                $masterKelurahan,
                $tanggalMulai,
                $tanggalAkhir
            ) {
                $run = ForecastRun::create([
                    'waktu_pengambilan' => now('Asia/Jakarta'),
                    'tanggal_mulai' => $tanggalMulai,
                    'tanggal_akhir' => $tanggalAkhir,
                    'model_versi' => 'SVM Calibrated (Linear, C=100)',
                    'status' => 'berhasil',
                    'total_data' => count($rows),
                    'pesan' => 'Prediksi operasional berhasil diimpor.',
                ]);

                $dataInsert = [];

                foreach ($rows as $row) {
                    $kelurahan = $masterKelurahan->get(
                        $row['kelurahan']
                    );

                    $dataInsert[] = [
                        'forecast_run_id' => $run->id,
                        'kelurahan_id' => $kelurahan->id,
                        'tanggal' => $row['tanggal'],
                        'elevasi' => $row['elevasi'],
                        'curah_hujan' => $row['curah_hujan'],
                        'pasang_tertinggi' => $row['pasang_tertinggi'],
                        'gelombang_tertinggi' => $row['gelombang_tertinggi'],
                        'jarak_pantai' => $row['jarak_pantai'],
                        'is_banjir' => (bool) $row['prediction'],
                        'probabilitas_banjir' => $row['probabilitas_banjir'],
                        'created_at' => now(),
                        'updated_at' => now(),
                    ];
                }

                foreach (array_chunk($dataInsert, 100) as $chunk) {
                    ForecastPrediksi::insert($chunk);
                }
            });

            $this->newLine();
            $this->info('IMPORT FORECAST BERHASIL');
            $this->info('248 data berhasil disimpan.');
            $this->info('Snapshot forecast baru berhasil dibuat.');

            return self::SUCCESS;

        } catch (Throwable $e) {
            $this->error('IMPORT GAGAL: ' . $e->getMessage());

            return self::FAILURE;

        } finally {
            if (is_resource($handle)) {
                fclose($handle);
            }
        }
    }
}