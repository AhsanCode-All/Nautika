import pandas as pd
import requests
from pathlib import Path
from datetime import datetime
from zoneinfo import ZoneInfo

# ==========================================
# 1. KONFIGURASI
# ==========================================

BASE_DIR = Path(__file__).resolve().parent

API_URL = "http://127.0.0.1:8001/predict/batch"

TANGGAL_SEKARANG = datetime.now(
    ZoneInfo("Asia/Jakarta")
)

TANGGAL_LABEL = TANGGAL_SEKARANG.strftime("%Y%m%d")

FILE_INPUT = BASE_DIR / (
    f"dataset_operasional_{TANGGAL_LABEL}.csv"
)

FILE_OUTPUT = BASE_DIR / (
    f"hasil_prediksi_operasional_{TANGGAL_LABEL}.csv"
)

FITUR = [
    "elevasi",
    "curah_hujan",
    "pasang_tertinggi",
    "gelombang_tertinggi",
    "jarak_pantai"
]

# ==========================================
# 2. MEMBACA DATASET
# ==========================================

print("=" * 60)
print("PREDIKSI DATA OPERASIONAL BANJIR ROB")
print("=" * 60)

print("\nMembaca dataset:", FILE_INPUT.name)

if not FILE_INPUT.exists():
    raise FileNotFoundError(
        f"Dataset tidak ditemukan: {FILE_INPUT}"
    )

df = pd.read_csv(FILE_INPUT)

print("Jumlah data:", len(df))
print("Jumlah kelurahan:", df["kelurahan"].nunique())
print("Jumlah tanggal:", df["tanggal"].nunique())

# ==========================================
# 3. VALIDASI DATASET
# ==========================================

kolom_wajib = [
    "tanggal",
    "kelurahan",
    *FITUR
]

kolom_hilang = [
    kolom for kolom in kolom_wajib
    if kolom not in df.columns
]

if kolom_hilang:
    raise ValueError(
        f"Kolom dataset tidak lengkap: {kolom_hilang}"
    )

if df[kolom_wajib].isnull().any().any():
    raise ValueError(
        "Dataset memiliki nilai kosong!"
    )

if len(df) != 248:
    raise ValueError(
        f"Jumlah data seharusnya 248, ditemukan {len(df)}"
    )

# ==========================================
# 4. MENYIAPKAN DATA UNTUK FASTAPI
# ==========================================

data_input = df[FITUR].to_dict(
    orient="records"
)

payload = {
    "data": data_input
}

print("\nJumlah data yang dikirim:", len(data_input))

# ==========================================
# 5. MENGIRIM DATA KE FASTAPI
# ==========================================

print("\nMenghubungkan ke FastAPI...")

try:
    response = requests.post(
        API_URL,
        json=payload,
        timeout=300
    )

    response.raise_for_status()

    hasil_api = response.json()

except requests.exceptions.RequestException as error:
    raise RuntimeError(
        f"Gagal menghubungi FastAPI: {error}"
    )

# ==========================================
# 6. MENGGABUNGKAN HASIL PREDIKSI
# ==========================================

hasil = hasil_api["results"]

if len(hasil) != len(df):
    raise ValueError(
        "Jumlah hasil prediksi tidak sama dengan jumlah data input!"
    )

df_hasil = df.copy()

df_hasil["prediction"] = [
    item["prediction"] for item in hasil
]

df_hasil["status_prediksi"] = [
    item["status"] for item in hasil
]

df_hasil["probabilitas_banjir"] = [
    item["probability"] for item in hasil
]

df_hasil["probabilitas_banjir_persen"] = (
    df_hasil["probabilitas_banjir"] * 100
).round(2)

# ==========================================
# 7. MENYIMPAN HASIL
# ==========================================

df_hasil.to_csv(
    FILE_OUTPUT,
    index=False
)

print("\nFile hasil prediksi berhasil disimpan:")
print(FILE_OUTPUT.name)

# ==========================================
# 8. RINGKASAN HASIL PREDIKSI
# ==========================================

jumlah_banjir = (
    df_hasil["prediction"] == 1
).sum()

jumlah_tidak_banjir = (
    df_hasil["prediction"] == 0
).sum()

print("\n" + "=" * 60)
print("RINGKASAN HASIL PREDIKSI")
print("=" * 60)

print("Total data:", len(df_hasil))
print("Prediksi Banjir:", jumlah_banjir)
print("Prediksi Tidak Banjir:", jumlah_tidak_banjir)

print("\nJumlah prediksi per tanggal:")
print(
    df_hasil.groupby(
        ["tanggal", "status_prediksi"]
    ).size().unstack(fill_value=0)
)

print("\nContoh hasil prediksi:")
print(
    df_hasil[
        [
            "tanggal",
            "kelurahan",
            "prediction",
            "status_prediksi",
            "probabilitas_banjir_persen"
        ]
    ].head(10).to_string(index=False)
)

print("\n[BERHASIL] Seluruh data berhasil diprediksi.")