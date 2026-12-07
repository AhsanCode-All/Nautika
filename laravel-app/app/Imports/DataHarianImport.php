<?php

namespace App\Imports;

use App\Models\Kelurahan;
use App\Models\DataHarian;
use Illuminate\Support\Collection;
use Carbon\Carbon;
use PhpOffice\PhpSpreadsheet\Shared\Date;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithStartRow;
use RuntimeException;

class DataHarianImport implements ToCollection, WithStartRow
{
    public int $imporId;

    public int $totalData = 0;
    public int $dataBerhasil = 0;
    public int $dataGagal = 0;

    public function __construct(int $imporId)
    {
        $this->imporId = $imporId;
    }

    public function startRow(): int
    {
        return 2;
    }

    public function collection(Collection $rows): void
    {
        // 1. Abaikan baris yang benar-benar kosong
        $rows = $rows->filter(function ($row) {
            return $row->filter(
                fn ($value) => $value !== null && $value !== ''
            )->isNotEmpty();
        })->values();

        $this->totalData = $rows->count();

        if ($this->totalData === 0) {
            throw new RuntimeException('File Excel tidak memiliki data.');
        }

        // 2. Ambil master kelurahan
        $masterKelurahan = Kelurahan::all()
            ->keyBy(fn ($item) => trim($item->nama_kelurahan));

        if ($masterKelurahan->count() !== 31) {
            throw new RuntimeException(
                'Data master kelurahan harus berjumlah 31.'
            );
        }

        // 3. Siapkan data untuk divalidasi
        $dataValid = [];
        $kelurahanPerTanggal = [];
        $pasanganUnik = [];
        $dataMasterKelurahan = [];

        foreach ($rows as $index => $row) {
            $nomorBaris = $index + 2;

            // Pastikan tujuh kolom tersedia
            if ($row->count() < 7) {
                throw new RuntimeException(
                    "Kolom tidak lengkap pada baris Excel {$nomorBaris}."
                );
            }

            // Validasi nama kelurahan
            $nama = trim((string) $row[1]);

            if ($nama === '' || !$masterKelurahan->has($nama)) {
                throw new RuntimeException(
                    "Kelurahan '{$nama}' tidak ditemukan pada baris {$nomorBaris}."
                );
            }

            $kelurahan = $masterKelurahan->get($nama);

            // Validasi tanggal
            try {
                if ($row[0] instanceof \DateTimeInterface) {
                    $tanggal = Carbon::instance($row[0])->format('Y-m-d');
                } elseif (is_numeric($row[0])) {
                    $tanggal = Carbon::instance(
                        Date::excelToDateTimeObject($row[0])
                    )->format('Y-m-d');
                } else {
                    $tanggal = Carbon::parse($row[0])->format('Y-m-d');
                }
            } catch (\Throwable $e) {
                throw new RuntimeException(
                    "Tanggal tidak valid pada baris {$nomorBaris}."
                );
            }

            // Validasi lima fitur numerik
            $nilai = [];

            foreach ([2, 3, 4, 5, 6] as $kolom) {
                if (
                    !is_numeric($row[$kolom]) ||
                    !is_finite((float) $row[$kolom])
                ) {
                    throw new RuntimeException(
                        "Nilai numerik tidak valid pada baris {$nomorBaris}."
                    );
                }

                $nilai[$kolom] = (float) $row[$kolom];
            }

            // Validasi duplikasi tanggal dan kelurahan
            $kunci = $tanggal . '|' . $kelurahan->id;

            if (isset($pasanganUnik[$kunci])) {
                throw new RuntimeException(
                    "Duplikasi data tanggal {$tanggal} dan kelurahan {$nama}."
                );
            }

            $pasanganUnik[$kunci] = true;

            // Hitung jumlah kelurahan pada setiap tanggal
            $kelurahanPerTanggal[$tanggal][$kelurahan->id] = true;

            // Siapkan data untuk upsert
            $dataValid[] = [
                'kelurahan_id' => $kelurahan->id,
                'tanggal' => $tanggal,
                'curah_hujan' => $nilai[3],
                'pasang_tertinggi' => $nilai[4],
                'gelombang_tertinggi' => $nilai[5],
                'impor_id' => $this->imporId,
                'created_at' => now(),
                'updated_at' => now(),
            ];

            // Simpan data master terbaru
            $dataMasterKelurahan[$kelurahan->id] = [
                'model' => $kelurahan,
                'elevasi' => $nilai[2],
                'jarak_pantai' => $nilai[6],
            ];
        }

        // 4. Pastikan terdapat tepat 31 kelurahan
        $seluruhKelurahan = collect($dataValid)
            ->pluck('kelurahan_id')
            ->unique();

        if ($seluruhKelurahan->count() !== 31) {
            throw new RuntimeException(
                'Dataset harus memiliki tepat 31 kelurahan.'
            );
        }

        // 5. Pastikan setiap tanggal memiliki 31 kelurahan
        foreach ($kelurahanPerTanggal as $tanggal => $kelurahan) {
            if (count($kelurahan) !== 31) {
                throw new RuntimeException(
                    "Tanggal {$tanggal} hanya memiliki "
                    . count($kelurahan)
                    . ' kelurahan. Setiap tanggal wajib memiliki 31 kelurahan.'
                );
            }
        }

        /*
         * 6. Simpan data menggunakan Append + Update.
         *
         * Tidak ada penghapusan seluruh data_harian.
         * Data lama di luar periode impor tetap dipertahankan.
         */

        // Perbarui elevasi dan jarak pantai
        foreach ($dataMasterKelurahan as $item) {
            $item['model']->update([
                'elevasi' => $item['elevasi'],
                'jarak_pantai' => $item['jarak_pantai'],
            ]);
        }

        // Insert data baru atau update data yang sudah ada
        foreach (array_chunk($dataValid, 500) as $batch) {
            DataHarian::upsert(
                $batch,
                ['kelurahan_id', 'tanggal'],
                [
                    'curah_hujan',
                    'pasang_tertinggi',
                    'gelombang_tertinggi',
                    'impor_id',
                    'updated_at',
                ]
            );
        }

        $this->dataBerhasil = count($dataValid);
    }
}