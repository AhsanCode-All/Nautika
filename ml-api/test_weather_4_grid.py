import requests
import os
import pandas as pd
from datetime import datetime
from zoneinfo import ZoneInfo

# ==========================================
# 1. KONFIGURASI
# ==========================================

URL = "https://api.open-meteo.com/v1/forecast"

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

# ==========================================
# 2. PEMETAAN 4 GRID CURAH HUJAN
# ==========================================

GRID_CURAH_HUJAN = [
    {
        "grid": 1,
        "latitude": -6.151142,
        "longitude": 106.766914,
        "kelurahan": [
            "Kamal Muara",
            "Kapuk Muara",
            "Pejagalan",
            "Pluit"
        ]
    },
    {
        "grid": 2,
        "latitude": -6.151142,
        "longitude": 106.8421,
        "kelurahan": [
            "Ancol",
            "Pademangan Barat",
            "Pademangan Timur",
            "Penjaringan",
            "Papanggo",
            "Sunter Agung",
            "Sunter Jaya",
            "Warakas"
        ]
    },
    {
        "grid": 3,
        "latitude": -6.151142,
        "longitude": 106.91729,
        "kelurahan": [
            "Cilincing",
            "Kalibaru",
            "Semper Barat",
            "Semper Timur",
            "Sukapura",
            "Kelapa Gading Barat",
            "Kelapa Gading Timur",
            "Pegangsaan Dua",
            "Koja",
            "Lagoa",
            "Rawa Badak Selatan",
            "Rawa Badak Utara",
            "Tugu Selatan",
            "Tugu Utara",
            "Kebon Bawang",
            "Sungai Bambu",
            "Tanjung Priok"
        ]
    },
    {
        "grid": 4,
        "latitude": -6.151142,
        "longitude": 106.99248,
        "kelurahan": [
            "Marunda",
            "Rorotan"
        ]
    }
]

# ==========================================
# 3. VALIDASI PEMETAAN
# ==========================================

semua_kelurahan = [
    nama
    for grid in GRID_CURAH_HUJAN
    for nama in grid["kelurahan"]
]

assert len(GRID_CURAH_HUJAN) == 4
assert len(semua_kelurahan) == 31
assert len(set(semua_kelurahan)) == 31

print("Jumlah grid:", len(GRID_CURAH_HUJAN))
print("Jumlah kelurahan:", len(semua_kelurahan))
print("Tanggal mulai:", TANGGAL_MULAI)
print("Jumlah hari:", JUMLAH_HARI)

# ==========================================
# 4. REQUEST OPEN-METEO
# ==========================================

seluruh_data = []

for grid in GRID_CURAH_HUJAN:

    print("\n" + "=" * 50)
    print("MENGAMBIL DATA GRID", grid["grid"])
    print("=" * 50)

    params = {
        "latitude": grid["latitude"],
        "longitude": grid["longitude"],
        "daily": "precipitation_sum",
        "timezone": "Asia/Jakarta",
        "forecast_days": JUMLAH_HARI,
        "precipitation_unit": "mm"
    }

    response = requests.get(
        URL,
        params=params,
        timeout=60
    )

    print("Status HTTP:", response.status_code)

    response.raise_for_status()

    data = response.json()

    print("URL request:", response.url)

    print("Koordinat grid hasil API:")
    print("Latitude:", data["latitude"])
    print("Longitude:", data["longitude"])

    print("Zona waktu:", data["timezone"])

    daily = data["daily"]

    tanggal = daily["time"]
    curah_hujan = daily["precipitation_sum"]

    if len(tanggal) != JUMLAH_HARI:
        raise ValueError(
            f"Jumlah tanggal Grid {grid['grid']} tidak sesuai."
        )

    if len(curah_hujan) != JUMLAH_HARI:
        raise ValueError(
            f"Jumlah data hujan Grid {grid['grid']} tidak sesuai."
        )

    # ======================================
    # 5. PEMETAAN KE KELURAHAN
    # ======================================

    for i in range(len(tanggal)):

        nilai_hujan = curah_hujan[i]

        if nilai_hujan is None:
            raise ValueError(
                f"Curah hujan kosong pada Grid {grid['grid']}, "
                f"tanggal {tanggal[i]}"
            )

        for nama_kelurahan in grid["kelurahan"]:

            seluruh_data.append({
                "tanggal": tanggal[i],
                "kelurahan": nama_kelurahan,
                "curah_hujan": nilai_hujan,
                "grid_id": grid["grid"],
                "latitude_grid": grid["latitude"],
                "longitude_grid": grid["longitude"]
            })

    print("Jumlah tanggal:", len(tanggal))
    print("Jumlah kelurahan:", len(grid["kelurahan"]))
    print("Data curah hujan berhasil dipetakan.")

# ==========================================
# 6. MEMBENTUK DATASET
# ==========================================

df = pd.DataFrame(seluruh_data)

df["tanggal"] = pd.to_datetime(df["tanggal"])

df = df.sort_values(
    ["tanggal", "kelurahan"]
).reset_index(drop=True)

# ==========================================
# 7. VALIDASI DATASET
# ==========================================

print("\n" + "=" * 50)
print("VALIDASI DATASET CURAH HUJAN")
print("=" * 50)

print("Total baris:", len(df))
print("Jumlah kelurahan:", df["kelurahan"].nunique())
print("Jumlah tanggal:", df["tanggal"].nunique())
print("Jumlah grid:", df["grid_id"].nunique())

assert len(df) == 248
assert df["kelurahan"].nunique() == 31
assert df["tanggal"].nunique() == 8
assert df["grid_id"].nunique() == 4

assert not df["curah_hujan"].isna().any()

jumlah_per_kelurahan = df.groupby(
    "kelurahan"
).size()

assert (jumlah_per_kelurahan == 8).all()

print("\nSemua validasi berhasil!")

# ==========================================
# 8. EKSPOR DATASET
# ==========================================

nama_file = (
    f"hasil_curah_hujan_4_grid_"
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

print("\n=== JUMLAH KELURAHAN PER GRID ===")
print(
    df.groupby("grid_id")["kelurahan"].nunique()
)

print("\n=== SELESAI ===")