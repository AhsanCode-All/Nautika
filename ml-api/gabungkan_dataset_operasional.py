import os
import pandas as pd
import sqlite3

from pathlib import Path
from datetime import datetime
from zoneinfo import ZoneInfo

# ==========================================
# 1. KONFIGURASI FOLDER
# ==========================================

BASE_DIR = Path(__file__).resolve().parent

DB_PATH = (
    BASE_DIR.parent
    / "laravel-app"
    / "database"
    / "database.sqlite"
)

if not DB_PATH.exists():
    raise FileNotFoundError(
        f"Database SQLite tidak ditemukan: {DB_PATH}"
    )

# ==========================================
# 2. MENCARI FILE CSV TERBARU
# ==========================================

def cari_file_pipeline(prefix):

    tanggal = os.getenv("TANGGAL_MULAI")

    if not tanggal:
        tanggal = datetime.now(
            ZoneInfo("Asia/Jakarta")
        ).date().isoformat()

    tanggal_label = tanggal.replace("-", "")

    file = BASE_DIR / (
        f"{prefix}_{tanggal_label}.csv"
    )

    if not file.exists():
        raise FileNotFoundError(
            f"File sumber untuk tanggal {tanggal} "
            f"tidak ditemukan: {file.name}"
        )

    return file


file_hujan = cari_file_pipeline(
    "hasil_curah_hujan_4_grid"
)

file_gelombang = cari_file_pipeline(
    "hasil_gelombang_4_grid"
)

file_pasut = cari_file_pipeline(
    "hasil_pasut_2_stasiun"
)

print("=== FILE SUMBER DATA ===")
print("Curah hujan :", file_hujan.name)
print("Gelombang   :", file_gelombang.name)
print("Pasang surut:", file_pasut.name)

# ==========================================
# 4. MEMBACA CSV
# ==========================================

df_hujan = pd.read_csv(file_hujan)
df_gelombang = pd.read_csv(file_gelombang)
df_pasut = pd.read_csv(file_pasut)

# Menyeragamkan nama kolom
df_hujan = df_hujan[
    ["tanggal", "kelurahan", "curah_hujan"]
].copy()

df_gelombang = df_gelombang[
    ["tanggal", "kelurahan", "gelombang_tertinggi"]
].copy()

df_pasut = df_pasut[
    ["tanggal", "kelurahan", "pasang_tertinggi"]
].copy()

# ==========================================
# 5. NORMALISASI DATA
# ==========================================

data_sumber = [
    df_hujan,
    df_gelombang,
    df_pasut
]

for df in data_sumber:
    df["tanggal"] = pd.to_datetime(
        df["tanggal"],
        errors="coerce"
    ).dt.normalize()

    df["kelurahan"] = (
        df["kelurahan"]
        .astype("string")
        .str.strip()
    )

    if df["tanggal"].isna().any():
        raise ValueError("Ada tanggal tidak valid.")

    if df["kelurahan"].isna().any():
        raise ValueError("Ada nama kelurahan kosong.")

    if df.duplicated(
        subset=["tanggal", "kelurahan"]
    ).any():
        raise ValueError(
            "Ada pasangan tanggal dan kelurahan yang duplikat."
        )

    if len(df) != 248:
        raise ValueError(
            f"Jumlah baris sumber tidak sesuai: {len(df)}"
        )

# ==========================================
# 6. VALIDASI KESESUAIAN TANGGAL DAN KELURAHAN
# ==========================================

kunci_hujan = set(
    zip(df_hujan["tanggal"], df_hujan["kelurahan"])
)

kunci_gelombang = set(
    zip(df_gelombang["tanggal"], df_gelombang["kelurahan"])
)

kunci_pasut = set(
    zip(df_pasut["tanggal"], df_pasut["kelurahan"])
)

if not (
    kunci_hujan == kunci_gelombang == kunci_pasut
):
    raise ValueError(
        "Tanggal atau daftar kelurahan ketiga sumber data tidak sama."
    )

print("\nSemua sumber memiliki tanggal dan kelurahan yang sama.")

# ==========================================
# 7. MENGAMBIL MASTER DATA DARI MYSQL
# ==========================================

print("\nMenghubungkan ke database SQLite Laravel...")

with sqlite3.connect(DB_PATH) as connection:

    query = """
        SELECT
            nama_kelurahan AS kelurahan,
            elevasi,
            jarak_pantai
        FROM kelurahan
    """

    df_master = pd.read_sql_query(
        query,
        connection
    )

df_master["kelurahan"] = (
    df_master["kelurahan"]
    .astype("string")
    .str.strip()
)

print("Data master berhasil dibaca.")
print("Jumlah kelurahan master:", len(df_master))

# ==========================================
# 8. VALIDASI MASTER KELURAHAN
# ==========================================

if len(df_master) != 31:
    raise ValueError(
        f"Master kelurahan harus 31 baris, ditemukan {len(df_master)}."
    )

if df_master["kelurahan"].duplicated().any():
    raise ValueError(
        "Ada nama kelurahan duplikat di tabel master."
    )

if df_master[
    ["elevasi", "jarak_pantai"]
].isna().any().any():
    raise ValueError(
        "Ada elevasi atau jarak pantai yang kosong."
    )

kelurahan_sumber = set(df_hujan["kelurahan"].unique())
kelurahan_master = set(df_master["kelurahan"])

if kelurahan_sumber != kelurahan_master:
    raise ValueError(
        "Nama kelurahan pada dataset tidak sama dengan tabel master."
    )

# ==========================================
# 9. MENGGABUNGKAN TIGA SUMBER DINAMIS
# ==========================================

df_gabungan = df_hujan.merge(
    df_gelombang,
    on=["tanggal", "kelurahan"],
    how="inner",
    validate="one_to_one"
)

df_gabungan = df_gabungan.merge(
    df_pasut,
    on=["tanggal", "kelurahan"],
    how="inner",
    validate="one_to_one"
)

# ==========================================
# 10. MENAMBAHKAN ELEVASI DAN JARAK PANTAI
# ==========================================

df_gabungan = df_gabungan.merge(
    df_master,
    on="kelurahan",
    how="left",
    validate="many_to_one",
    indicator=True
)

if not (df_gabungan["_merge"] == "both").all():
    raise ValueError(
        "Ada kelurahan yang tidak cocok dengan master data."
    )

df_gabungan.drop(
    columns=["_merge"],
    inplace=True
)

# ==========================================
# 11. MENYUSUN URUTAN KOLOM
# ==========================================

df_gabungan = df_gabungan[
    [
        "tanggal",
        "kelurahan",
        "elevasi",
        "curah_hujan",
        "pasang_tertinggi",
        "gelombang_tertinggi",
        "jarak_pantai"
    ]
]

df_gabungan = df_gabungan.sort_values(
    ["tanggal", "kelurahan"]
).reset_index(drop=True)

# ==========================================
# 12. VALIDASI DATASET FINAL
# ==========================================

print("\n" + "=" * 55)
print("VALIDASI DATASET OPERASIONAL")
print("=" * 55)

print("Total baris:", len(df_gabungan))
print("Jumlah kelurahan:", df_gabungan["kelurahan"].nunique())
print("Jumlah tanggal:", df_gabungan["tanggal"].nunique())

fitur = [
    "elevasi",
    "curah_hujan",
    "pasang_tertinggi",
    "gelombang_tertinggi",
    "jarak_pantai"
]

print("\nJumlah nilai kosong:")
print(df_gabungan[fitur].isna().sum())

assert len(df_gabungan) == 248
assert df_gabungan["kelurahan"].nunique() == 31
assert df_gabungan["tanggal"].nunique() == 8

assert not df_gabungan.duplicated(
    subset=["tanggal", "kelurahan"]
).any()

assert not df_gabungan[fitur].isna().any().any()

jumlah_per_kelurahan = df_gabungan.groupby(
    "kelurahan"
).size()

assert (jumlah_per_kelurahan == 8).all()

print("\nSemua validasi dataset berhasil!")

# ==========================================
# 13. EKSPOR DATASET
# ==========================================

tanggal_label = (
    df_gabungan["tanggal"]
    .min()
    .strftime("%Y%m%d")
)

nama_csv = (
    f"dataset_operasional_{tanggal_label}.csv"
)

nama_excel = (
    f"dataset_operasional_{tanggal_label}.xlsx"
)

df_gabungan.to_csv(
    BASE_DIR / nama_csv,
    index=False
)

df_gabungan.to_excel(
    BASE_DIR / nama_excel,
    index=False
)

print("\nFile berhasil disimpan:")
print(nama_csv)
print(nama_excel)

# ==========================================
# 14. MENAMPILKAN HASIL
# ==========================================

print("\n=== CONTOH DATASET OPERASIONAL ===")

print(
    df_gabungan.head(15).to_string(index=False)
)

print("\n=== STATISTIK DESKRIPTIF FITUR ===")

print(
    df_gabungan[fitur].describe()
)

print("\n=== SELESAI ===")