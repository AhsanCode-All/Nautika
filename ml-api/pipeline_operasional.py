import subprocess
import sys
import os
from pathlib import Path
from datetime import datetime
from zoneinfo import ZoneInfo

# ==========================================
# 1. KONFIGURASI
# ==========================================

BASE_DIR = Path(__file__).resolve().parent
PROJECT_DIR = BASE_DIR.parent
LARAVEL_DIR = PROJECT_DIR / "laravel-app"

DAFTAR_SCRIPT = [
    "test_weather_4_grid.py",
    "test_marine_4_grid.py",
    "test_pasut_2_stasiun.py",
    "gabungkan_dataset_operasional.py",
    "prediksi_operasional.py"
]

WAKTU_MULAI = datetime.now(ZoneInfo("Asia/Jakarta"))
TANGGAL_PIPELINE = WAKTU_MULAI.date()
TANGGAL_LABEL = TANGGAL_PIPELINE.strftime("%Y%m%d")

ENV_PIPELINE = os.environ.copy()
ENV_PIPELINE["TANGGAL_MULAI"] = TANGGAL_PIPELINE.isoformat()

print("=" * 60)
print("PIPELINE OPERASIONAL PREDIKSI BANJIR ROB")
print("=" * 60)

print("Waktu mulai:", WAKTU_MULAI.strftime("%Y-%m-%d %H:%M:%S"))
print("Folder kerja:", BASE_DIR)

# ==========================================
# 2. VALIDASI FILE
# ==========================================

for nama_script in DAFTAR_SCRIPT:
    path_script = BASE_DIR / nama_script

    if not path_script.exists():
        raise FileNotFoundError(
            f"Script tidak ditemukan: {nama_script}"
        )

if not (LARAVEL_DIR / "artisan").exists():
    raise FileNotFoundError(
        f"Laravel artisan tidak ditemukan: {LARAVEL_DIR}"
    )

# ==========================================
# 3. JALANKAN PIPELINE PYTHON
# ==========================================

for nomor, nama_script in enumerate(DAFTAR_SCRIPT, start=1):
    print("\n" + "=" * 60)
    print(f"TAHAP {nomor}/{len(DAFTAR_SCRIPT) + 1}")
    print(f"Menjalankan: {nama_script}")
    print("=" * 60)

    subprocess.run(
        [sys.executable, str(BASE_DIR / nama_script)],
        cwd=BASE_DIR,
        env=ENV_PIPELINE,
        check=True
    )

    print(f"[BERHASIL] {nama_script}")

# ==========================================
# 4. VALIDASI HASIL PREDIKSI
# ==========================================

file_prediksi = BASE_DIR / (
    f"hasil_prediksi_operasional_{TANGGAL_LABEL}.csv"
)

if not file_prediksi.exists():
    raise FileNotFoundError(
        f"Hasil prediksi tidak ditemukan: {file_prediksi}"
    )

print("\n[OK] File hasil prediksi ditemukan.")

# ==========================================
# 5. IMPOR OTOMATIS KE LARAVEL
# ==========================================

print("\n" + "=" * 60)
print("TAHAP IMPOR KE DATABASE LARAVEL")
print("=" * 60)

subprocess.run(
    [
        "php",
        "artisan",
        "app:import-forecast-prediksi",
        str(file_prediksi)
    ],
    cwd=LARAVEL_DIR,
    env=ENV_PIPELINE,
    check=True
)

print("[BERHASIL] Hasil forecast masuk ke database Laravel.")

# ==========================================
# 6. RINGKASAN
# ==========================================

WAKTU_SELESAI = datetime.now(ZoneInfo("Asia/Jakarta"))
DURASI = (WAKTU_SELESAI - WAKTU_MULAI).total_seconds()

print("\n" + "=" * 60)
print("PIPELINE OPERASIONAL SELESAI")
print("=" * 60)

print("Waktu mulai :", WAKTU_MULAI.strftime("%Y-%m-%d %H:%M:%S"))
print("Waktu selesai:", WAKTU_SELESAI.strftime("%Y-%m-%d %H:%M:%S"))
print(f"Durasi      : {DURASI:.2f} detik")
print("File prediksi:", file_prediksi.name)

print("\n[BERHASIL] Seluruh proses selesai.")