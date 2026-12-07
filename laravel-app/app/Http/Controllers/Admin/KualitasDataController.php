<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\DataHarian;
use App\Models\Kelurahan;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use Carbon\CarbonPeriod;

class KualitasDataController extends Controller
{
    public function index()
    {
        // =====================================================
        // 1. INFORMASI DASAR DATASET
        // =====================================================

        $totalData = DataHarian::count();
        $totalKelurahan = Kelurahan::count();

        $tanggalAwal = DataHarian::min('tanggal');
        $tanggalAkhir = DataHarian::max('tanggal');

        // Jumlah tanggal yang benar-benar memiliki data.
        $totalTanggal = DataHarian::distinct('tanggal')
            ->count('tanggal');

        // Jumlah hari kalender dari tanggal awal sampai akhir.
        // Tetap menghitung tanggal yang seluruh datanya hilang.
        $jumlahHariPeriode = 0;

        if ($tanggalAwal && $tanggalAkhir) {
            $jumlahHariPeriode = Carbon::parse($tanggalAwal)
                ->diffInDays(Carbon::parse($tanggalAkhir)) + 1;
        }

        // Target kombinasi kelurahan dan tanggal.
        $targetData = $totalKelurahan * $jumlahHariPeriode;


        // =====================================================
        // 2. PEMERIKSAAN KOMBINASI KELURAHAN DAN TANGGAL
        // =====================================================

        // Ambil kombinasi kelurahan dan tanggal yang unik.
        $kombinasiUnik = DB::table('data_harian')
            ->select('kelurahan_id', 'tanggal')
            ->groupBy('kelurahan_id', 'tanggal');

        $totalKombinasiTersedia = DB::query()
            ->fromSub($kombinasiUnik, 'kombinasi_unik')
            ->count();

        // Persentase berdasarkan kombinasi unik,
        // bukan jumlah seluruh baris termasuk duplikat.
        $persentaseKelengkapan = $targetData > 0
            ? round(
                min(($totalKombinasiTersedia / $targetData) * 100, 100),
                2
            )
            : 0;

        // Jumlah kombinasi yang belum tersedia.
        $totalKombinasiKurang = max(
            $targetData - $totalKombinasiTersedia,
            0
        );


        // =====================================================
        // 3. PEMERIKSAAN TANGGAL TIDAK LENGKAP
        // =====================================================

        // Hitung jumlah kelurahan unik pada setiap tanggal.
        $jumlahKelurahanPerTanggal = DB::table('data_harian')
            ->select('tanggal')
            ->selectRaw('COUNT(DISTINCT kelurahan_id) as total_kelurahan')
            ->groupBy('tanggal')
            ->get()
            ->keyBy(function ($item) {
                return Carbon::parse($item->tanggal)->format('Y-m-d');
            });

        $tanggalTidakLengkap = collect();

        // Periksa seluruh hari kalender, termasuk tanggal
        // yang sama sekali tidak memiliki data.
        if ($tanggalAwal && $tanggalAkhir) {
            $periode = CarbonPeriod::create(
                Carbon::parse($tanggalAwal),
                Carbon::parse($tanggalAkhir)
            );

            foreach ($periode as $tanggal) {
                $tanggalFormat = $tanggal->format('Y-m-d');

                $totalTerisi = (int) (
                    $jumlahKelurahanPerTanggal
                        ->get($tanggalFormat)
                        ->total_kelurahan ?? 0
                );

                if ($totalTerisi != $totalKelurahan) {
                    $tanggalTidakLengkap->push([
                        'tanggal' => $tanggalFormat,
                        'total_kelurahan_terisi' => $totalTerisi,
                        'kekurangan' => max(
                            $totalKelurahan - $totalTerisi,
                            0
                        ),
                    ]);
                }
            }
        }

        $totalTanggalTidakLengkap = $tanggalTidakLengkap->count();


        // =====================================================
        // 4. PEMERIKSAAN NILAI KOSONG
        // =====================================================

        $dataKosong = DataHarian::whereNull('curah_hujan')
            ->orWhereNull('pasang_tertinggi')
            ->orWhereNull('gelombang_tertinggi')
            ->count();

        $masterKosong = Kelurahan::whereNull('elevasi')
            ->orWhereNull('jarak_pantai')
            ->count();


        // =====================================================
        // 5. PEMERIKSAAN DUPLIKASI
        // =====================================================

        $totalDuplikat = DB::table('data_harian')
            ->select('kelurahan_id', 'tanggal')
            ->groupBy('kelurahan_id', 'tanggal')
            ->havingRaw('COUNT(*) > 1')
            ->get()
            ->count();


        // =====================================================
        // 6. DISTRIBUSI DATA SETIAP KELURAHAN
        // =====================================================

        $distribusiKelurahan = Kelurahan::query()
            ->select('kelurahan.*')
            ->withCount('dataHarian')
            ->addSelect([
                'tanggal_terisi_count' => DataHarian::selectRaw(
                    'COUNT(DISTINCT tanggal)'
                )
                    ->whereColumn(
                        'data_harian.kelurahan_id',
                        'kelurahan.id'
                    ),
            ])
            ->orderBy('nama_kelurahan')
            ->get();


        // =====================================================
        // 7. STATISTIK VARIABEL LINGKUNGAN
        // =====================================================

        $statistik = DB::table('data_harian')
            ->selectRaw('
                MIN(curah_hujan) as min_hujan,
                MAX(curah_hujan) as max_hujan,
                AVG(curah_hujan) as avg_hujan,

                MIN(pasang_tertinggi) as min_pasang,
                MAX(pasang_tertinggi) as max_pasang,
                AVG(pasang_tertinggi) as avg_pasang,

                MIN(gelombang_tertinggi) as min_gelombang,
                MAX(gelombang_tertinggi) as max_gelombang,
                AVG(gelombang_tertinggi) as avg_gelombang
            ')
            ->first();


        // =====================================================
        // 8. TAMPILKAN HALAMAN
        // =====================================================

        return view('admin.kualitas-data.index', compact(
            'totalData',
            'totalKelurahan',
            'totalTanggal',
            'jumlahHariPeriode',
            'targetData',
            'totalKombinasiTersedia',
            'totalKombinasiKurang',
            'persentaseKelengkapan',
            'tanggalTidakLengkap',
            'totalTanggalTidakLengkap',
            'dataKosong',
            'masterKosong',
            'totalDuplikat',
            'distribusiKelurahan',
            'tanggalAwal',
            'tanggalAkhir',
            'statistik'
        ));
    }
}