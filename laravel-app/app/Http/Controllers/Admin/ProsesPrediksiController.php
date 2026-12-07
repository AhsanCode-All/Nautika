<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Jobs\ProsesPrediksiPeriode;
use App\Models\DataHarian;
use App\Models\ProsesPrediksi;
use App\Jobs\ProsesPrediksiTanggal;
use App\Models\StatusPrediksi;
use Carbon\Carbon;
use Illuminate\Http\Request;

class ProsesPrediksiController extends Controller
{
    /**
     * Memulai prediksi untuk rentang tanggal.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'tanggal_mulai' => ['required', 'date'],
            'tanggal_akhir' => [
                'required',
                'date',
                'after_or_equal:tanggal_mulai',
            ],
        ]);

        // Pastikan tersedia data pada rentang tanggal tersebut.
        $totalTanggal = DataHarian::query()
            ->whereDate('tanggal', '>=', $validated['tanggal_mulai'])
            ->whereDate('tanggal', '<=', $validated['tanggal_akhir'])
            ->distinct('tanggal')
            ->count('tanggal');

        if ($totalTanggal === 0) {
            return back()
                ->withInput()
                ->withErrors([
                    'tanggal_mulai' => 'Tidak ditemukan data pada rentang tanggal tersebut.',
                ]);
        }

        // Buat catatan proses prediksi.
        $proses = ProsesPrediksi::create([
            'tanggal_mulai' => $validated['tanggal_mulai'],
            'tanggal_akhir' => $validated['tanggal_akhir'],
            'total_tanggal' => 0,
            'tanggal_selesai' => 0,
            'total_berhasil' => 0,
            'total_gagal' => 0,
            'status' => 'menunggu',
            'pesan' => 'Menunggu proses prediksi dimulai.',
            'user_id' => $request->user()?->getAuthIdentifier(),
        ]);

        // Masukkan pekerjaan ke antrean.
        ProsesPrediksiPeriode::dispatch($proses->id);

        return redirect()
            ->route('admin.peta.index')
            ->with('success', 'Permintaan prediksi periode berhasil dimasukkan ke antrean.')
            ->with('proses_prediksi_id', $proses->id);
    }


    /**
     * Mengulang seluruh tanggal yang gagal dalam suatu proses prediksi.
     */
    public function retry(Request $request, $id)
    {
        $prosesLama = ProsesPrediksi::findOrFail($id);

        // Pastikan pengguna merupakan pembuat proses.
        if (
            $prosesLama->user_id !== null &&
            (string) $prosesLama->user_id !==
            (string) $request->user()?->getAuthIdentifier()
        ) {
            abort(403);
        }

        // Proses harus sudah selesai dan memiliki tanggal gagal.
        if (
            $prosesLama->status !== 'gagal' ||
            $prosesLama->total_gagal < 1 ||
            $prosesLama->tanggal_selesai < $prosesLama->total_tanggal
        ) {
            return back()->with(
                'error',
                'Proses belum selesai atau tidak memiliki tanggal gagal.'
            );
        }

        // Cegah proses lain dengan rentang yang sama berjalan bersamaan.
        $prosesAktif = ProsesPrediksi::query()
            ->where('tanggal_mulai', $prosesLama->tanggal_mulai)
            ->where('tanggal_akhir', $prosesLama->tanggal_akhir)
            ->whereIn('status', ['menunggu', 'diproses'])
            ->exists();

        if ($prosesAktif) {
            return back()->with(
                'error',
                'Masih ada proses prediksi aktif untuk rentang tanggal tersebut.'
            );
        }

        // Ambil tanggal yang saat ini berstatus gagal.
        $tanggalGagal = StatusPrediksi::query()
            ->whereDate('tanggal', '>=', $prosesLama->tanggal_mulai)
            ->whereDate('tanggal', '<=', $prosesLama->tanggal_akhir)
            ->where('status', 'gagal')
            ->orderBy('tanggal')
            ->pluck('tanggal')
            ->map(fn ($tanggal) => Carbon::parse($tanggal)->toDateString());

        if ($tanggalGagal->isEmpty()) {
            return back()->with(
                'error',
                'Tidak ditemukan tanggal gagal yang perlu diulang.'
            );
        }

        // Buat catatan proses retry baru.
        $prosesRetry = ProsesPrediksi::create([
            'tanggal_mulai' => $prosesLama->tanggal_mulai,
            'tanggal_akhir' => $prosesLama->tanggal_akhir,
            'total_tanggal' => $tanggalGagal->count(),
            'tanggal_selesai' => 0,
            'total_berhasil' => 0,
            'total_gagal' => 0,
            'status' => 'menunggu',
            'pesan' => 'Menunggu proses retry tanggal yang gagal.',
            'user_id' => $request->user()?->getAuthIdentifier(),
        ]);

        // Kirim job hanya untuk tanggal yang gagal.
        foreach ($tanggalGagal as $tanggal) {
            ProsesPrediksiTanggal::dispatch(
                $prosesRetry->id,
                $tanggal
            );
        }

        return redirect()
            ->route('admin.peta.index')
            ->with('success', 'Proses retry berhasil dimasukkan ke antrean.')
            ->with('proses_prediksi_id', $prosesRetry->id);
    }

    /**
     * Mengambil perkembangan proses prediksi.
     */
    public function status(Request $request, $id)
    {
        $proses = ProsesPrediksi::findOrFail($id);

        // Batasi akses berdasarkan pengguna pembuat proses.
        if (
            $proses->user_id !== null &&
            (string) $proses->user_id !== (string) $request->user()?->getAuthIdentifier()
        ) {
            abort(403);
        }

        $persentase = $proses->total_tanggal > 0
            ? round(
                ($proses->tanggal_selesai / $proses->total_tanggal) * 100,
                2
            )
            : 0;

        return response()->json([
            'id' => $proses->id,
            'tanggal_mulai' => $proses->tanggal_mulai->format('Y-m-d'),
            'tanggal_akhir' => $proses->tanggal_akhir->format('Y-m-d'),
            'total_tanggal' => $proses->total_tanggal,
            'tanggal_selesai' => $proses->tanggal_selesai,
            'total_berhasil' => $proses->total_berhasil,
            'total_gagal' => $proses->total_gagal,
            'persentase' => $persentase,
            'status' => $proses->status,
            'pesan' => $proses->pesan,
        ]);
    }
}