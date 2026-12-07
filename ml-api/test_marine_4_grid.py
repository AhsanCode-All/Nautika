import requests
import os
import pandas as pd
from datetime import datetime
from zoneinfo import ZoneInfo

# ==========================================
# 1. KONFIGURASI
# ==========================================

URL = "https://marine-api.open-meteo.com/v1/marine"

TANGGAL_MULAI = (
    datetime.strptime(
        os.getenv(
            "TANGGAL_MULAI",
            datetime.now(ZoneInfo("Asia/Jakarta")).date().isoformat()
        ),
        "%Y-%m-%d"
    ).date()
)

JUMLAH_HARI = 8

MODEL = "meteofrance_wave"

# ==========================================
# 2. PEMETAAN 4 GRID GELOMBANG
# ==========================================

GRID_GELOMBANG = [
    {
        "grid": 1,
        "latitude": -5.958336,
        "longitude": 106.70836,
        "kelurahan": [
            "Kamal Muara"
        ]
    },
    {
        "grid": 2,
        "latitude": -5.958336,
        "longitude": 106.79167,
        "kelurahan": [
            "Ancol",
            "Kapuk Muara",
            "Pejagalan",
            "Penjaringan",
            "Pluit"
        ]
    },
    {
        "grid": 3,
        "latitude": -5.958336,
        "longitude": 106.875015,
        "kelurahan": [
            "Kelapa Gading Timur",
            "Kelapa Gading Barat",
            "Pegangsaan Dua",
            "Koja",
            "Lagoa",
            "Rawa Badak Selatan",
            "Rawa Badak Utara",
            "Tugu Selatan",
            "Tugu Utara",
            "Pademangan Barat",
            "Pademangan Timur",
            "Kebon Bawang",
            "Papanggo",
            "Sungai Bambu",
            "Sunter Agung",
            "Sunter Jaya",
            "Tanjung Priok",
            "Warakas"
        ]
    },
    {
        "grid": 4,
        "latitude": -5.958336,
        "longitude": 106.95836,
        "kelurahan": [
            "Cilincing",
            "Kalibaru",
            "Marunda",
            "Rorotan",
            "Semper Barat",
            "Semper Timur",
            "Sukapura"
        ]
    }
]

# ==========================================
# 3. VALIDASI PEMETAAN
# ==========================================

total_kelurahan = sum(
    len(grid["kelurahan"])
    for grid in GRID_GELOMBANG
)

assert len(GRID_GELOMBANG) == 4
assert total_kelurahan == 31

semua_kelurahan = [
    nama
    for grid in GRID_GELOMBANG
    for nama in grid["kelurahan"]
]

assert len(semua_kelurahan) == len(set(semua_kelurahan)), (
    "Ada nama kelurahan yang terduplikasi!"
)

print("Jumlah grid:", len(GRID_GELOMBANG))
print("Jumlah kelurahan:", total_kelurahan)
print("Tanggal mulai:", TANGGAL_MULAI)
print("Jumlah hari:", JUMLAH_HARI)

# ==========================================
# 4. PENGAMBILAN DATA DARI OPEN-METEO
# ==========================================

seluruh_data = []

for grid in GRID_GELOMBANG:

    print("\n" + "=" * 50)
    print("MENGAMBIL DATA GRID", grid["grid"])
    print("=" * 50)

    params = {
        "latitude": grid["latitude"],
        "longitude": grid["longitude"],
        "daily": "wave_height_max",
        "timezone": "Asia/Jakarta",
        "forecast_days": JUMLAH_HARI,
        "cell_selection": "sea",
        "models": MODEL
    }

    response = requests.get(
        URL,
        params=params,
        timeout=60
    )

    print("Status HTTP:", response.status_code)
    response.raise_for_status()

    hasil = response.json()

    tanggal = hasil["daily"]["time"]
    gelombang = hasil["daily"]["wave_height_max"]

    if len(tanggal) != JUMLAH_HARI:
        raise ValueError(
            f"Grid {grid['grid']} hanya mengembalikan "
            f"{len(tanggal)} hari."
        )

    if len(gelombang) != JUMLAH_HARI:
        raise ValueError(
            f"Jumlah data gelombang Grid {grid['grid']} tidak sesuai."
        )

    print("Model diminta:", MODEL)
    print("URL request:", response.url)
    print("Koordinat grid hasil API:")
    print("Latitude:", hasil.get("latitude"))
    print("Longitude:", hasil.get("longitude"))

    # ======================================
# VERIFIKASI NILAI ASLI PER GRID
# ======================================

    print("\nNILAI ASLI GELOMBANG PER GRID:")

    df_grid = pd.DataFrame({
        "tanggal": tanggal,
        "gelombang_tertinggi": gelombang
    })

    print(df_grid.to_string(index=False))

    # ======================================
    # 5. PEMETAAN KE SELURUH KELURAHAN GRID
    # ======================================

    for i in range(len(tanggal)):

        nilai_gelombang = gelombang[i]

        if nilai_gelombang is None:
            raise ValueError(
                f"Data gelombang kosong pada Grid {grid['grid']}, "
                f"tanggal {tanggal[i]}"
            )

        for nama_kelurahan in grid["kelurahan"]:

            seluruh_data.append({
                "tanggal": tanggal[i],
                "kelurahan": nama_kelurahan,
                "gelombang_tertinggi": nilai_gelombang,
                "grid_id": grid["grid"],
                "latitude_grid": grid["latitude"],
                "longitude_grid": grid["longitude"]
            })

    print("Jumlah tanggal:", len(tanggal))
    print("Jumlah kelurahan:", len(grid["kelurahan"]))
    print("Data gelombang berhasil dipetakan.")

# ==========================================
# 6. MEMBENTUK DATASET
# ==========================================

df = pd.DataFrame(seluruh_data)

df["tanggal"] = pd.to_datetime(df["tanggal"])

df = df.sort_values(
    ["tanggal", "kelurahan"]
).reset_index(drop=True)

# ==========================================
# 7. VALIDASI HASIL
# ==========================================

print("\n" + "=" * 50)
print("VALIDASI DATASET GELOMBANG")
print("=" * 50)

print("Total baris:", len(df))
print("Jumlah kelurahan:", df["kelurahan"].nunique())
print("Jumlah tanggal:", df["tanggal"].nunique())
print("Jumlah grid:", df["grid_id"].nunique())

assert len(df) == 248, (
    f"Jumlah baris tidak sesuai: {len(df)}"
)

assert df["kelurahan"].nunique() == 31
assert df["tanggal"].nunique() == 8

assert not df["gelombang_tertinggi"].isna().any()

jumlah_per_kelurahan = df.groupby(
    "kelurahan"
).size()

assert (jumlah_per_kelurahan == 8).all()

print("\nSemua validasi berhasil!")

# ==========================================
# 8. SIMPAN DATASET
# ==========================================

nama_file = (
    f"hasil_gelombang_4_grid_"
    f"{TANGGAL_MULAI.strftime('%Y%m%d')}.csv"
)

df.to_csv(
    nama_file,
    index=False
)

print("\nFile berhasil disimpan:", nama_file)

# ==========================================
# 9. TAMPILKAN HASIL
# ==========================================

print("\n=== CONTOH HASIL DATASET ===")
print(df.head(15).to_string(index=False))

print("\n=== JUMLAH DATA PER GRID ===")
print(
    df.groupby("grid_id")["kelurahan"]
    .nunique()
)

# ==========================================
# 10. PERBANDINGAN NILAI ANTAR GRID
# ==========================================

print("\n=== PERBANDINGAN GELOMBANG ANTAR GRID ===")

df_perbandingan = df.pivot_table(
    index="tanggal",
    columns="grid_id",
    values="gelombang_tertinggi",
    aggfunc="first"
)

df_perbandingan.columns = [
    f"Grid_{kolom}"
    for kolom in df_perbandingan.columns
]

print(df_perbandingan.to_string())

print("\n=== JUMLAH NILAI UNIK SETIAP TANGGAL ===")

print(
    df_perbandingan.nunique(axis=1)
)

print("\n=== SELESAI ===")