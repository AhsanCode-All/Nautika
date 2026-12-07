import os
import requests
import re
import pandas as pd

from urllib.parse import unquote
from datetime import datetime, timedelta
from zoneinfo import ZoneInfo

# ==========================================
# 1. KONFIGURASI
# ==========================================

BASE_URL = "https://srgi.big.go.id"

TOKEN_URL = f"{BASE_URL}/tides/access-token"
DATA_URL = f"{BASE_URL}/tides_data/prediksi/query"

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

TANGGAL_AKHIR = (
    TANGGAL_MULAI + timedelta(days=JUMLAH_HARI - 1)
)

START_DATE = TANGGAL_MULAI.isoformat()
END_DATE = TANGGAL_AKHIR.isoformat()

STATIONS = {
    "koli": {
        "nama": "Kolinlamil",
        "kelurahan": [
            "Cilincing",
            "Kalibaru",
            "Marunda",
            "Rorotan",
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
            "Papanggo",
            "Sungai Bambu",
            "Sunter Agung",
            "Sunter Jaya",
            "Tanjung Priok",
            "Warakas"
        ]
    },

    "sklp": {
        "nama": "Sunda Kelapa",
        "kelurahan": [
            "Ancol",
            "Pademangan Barat",
            "Pademangan Timur",
            "Kamal Muara",
            "Kapuk Muara",
            "Pejagalan",
            "Penjaringan",
            "Pluit"
        ]
    }
}

JUMLAH_HARI = 8

print("Tanggal mulai:", START_DATE)
print("Tanggal akhir:", END_DATE)
print("Jumlah hari:", JUMLAH_HARI)

# ==========================================
# 2. VALIDASI PEMETAAN STASIUN
# ==========================================

semua_kelurahan = [
    nama
    for station in STATIONS.values()
    for nama in station["kelurahan"]
]

assert len(STATIONS) == 2
assert len(semua_kelurahan) == 31
assert len(set(semua_kelurahan)) == 31

print("\nJumlah stasiun:", len(STATIONS))
print("Jumlah kelurahan:", len(semua_kelurahan))

for kode, station in STATIONS.items():
    print(
        station["nama"],
        ":",
        len(station["kelurahan"]),
        "kelurahan"
    )

# ==========================================
# 3. MEMBUKA SESSION SRGI
# ==========================================

session = requests.Session()

try:

    page = session.get(
        f"{BASE_URL}/tides/koli",
        headers={
            "User-Agent": "Mozilla/5.0"
        },
        timeout=30
    )

    page.raise_for_status()

    # ======================================
    # 4. MENGAMBIL CSRF TOKEN
    # ======================================

    match = re.search(
        r'<meta[^>]+name=["\']csrf-token["\'][^>]+content=["\']([^"\']+)',
        page.text,
        re.IGNORECASE
    )

    if not match:
        match = re.search(
            r'<meta[^>]+content=["\']([^"\']+)["\'][^>]+name=["\']csrf-token["\']',
            page.text,
            re.IGNORECASE
        )

    if not match:
        raise RuntimeError(
            "CSRF token tidak ditemukan"
        )

    csrf_token = match.group(1)

    xsrf_cookie = session.cookies.get(
        "XSRF-TOKEN"
    )

    if not xsrf_cookie:
        raise RuntimeError(
            "Cookie XSRF-TOKEN tidak ditemukan"
        )

    xsrf_token = unquote(xsrf_cookie)

    print("\nSession SRGI berhasil dibuka.")
    print("CSRF token berhasil diperoleh.")

    # ======================================
    # 5. MENGAMBIL ACCESS TOKEN
    # ======================================

    token_response = session.post(
        TOKEN_URL,
        json={},
        headers={
            "Accept": "application/json",
            "Content-Type": "application/json",
            "Origin": BASE_URL,
            "Referer": f"{BASE_URL}/tides/koli",
            "X-Requested-With": "XMLHttpRequest",
            "X-CSRF-TOKEN": csrf_token,
            "X-XSRF-TOKEN": xsrf_token
        },
        timeout=30
    )

    token_response.raise_for_status()

    access_token = token_response.json()[
        "access_token"
    ]

    print("Access token berhasil diperoleh!")

    # ======================================
    # 6. MENGAMBIL DATA DUA STASIUN
    # ======================================

    seluruh_data = []
    seluruh_hasil = []

    for kode, station in STATIONS.items():

        nama = station["nama"]

        print("\n" + "=" * 50)
        print(f"MENGAMBIL DATA {nama.upper()}")
        print("=" * 50)

        params = {
            "station": kode,
            "start_date": START_DATE,
            "end_date": END_DATE,
            "timezone": "UTC",
            "datum": "MSL",
            "source": "harmonic",
            "interval_minutes": 1
        }

        response = session.get(
            DATA_URL,
            params=params,
            headers={
                "Accept": "application/json",
                "Authorization": f"Bearer {access_token}",
                "Referer": f"{BASE_URL}/tides/{kode}"
            },
            timeout=120
        )

        response.raise_for_status()

        result = response.json()

        if result.get("status") != "ok":
            raise RuntimeError(
                f"Respons SRGI gagal untuk {nama}"
            )

        records = result.get("series", [])

        if not records:
            raise RuntimeError(
                f"Data series kosong untuk {nama}"
            )

        print("Status HTTP:", response.status_code)
        print("Jumlah data per menit:", len(records))

        # ==================================
        # 7. MENGOLAH DATA PER MENIT
        # ==================================

        df = pd.DataFrame(records)

        if "date" not in df.columns:
            raise ValueError(
                f"Kolom date tidak ditemukan untuk {nama}"
            )

        if "value" not in df.columns:
            raise ValueError(
                f"Kolom value tidak ditemukan untuk {nama}"
            )

        df["value"] = pd.to_numeric(
            df["value"],
            errors="coerce"
        )

        if df["value"].isna().any():
            raise ValueError(
                f"Terdapat nilai pasang kosong untuk {nama}"
            )

        df["tanggal"] = pd.to_datetime(
            df["date"],
            errors="coerce"
        ).dt.date

        if df["tanggal"].isna().any():
            raise ValueError(
                f"Terdapat tanggal tidak valid untuk {nama}"
            )

        df["kode_stasiun"] = kode
        df["nama_stasiun"] = nama

        # ==================================
        # 8. MENGHITUNG PASANG MAKSIMUM
        # ==================================

        hasil = (
            df.groupby("tanggal")["value"]
            .max()
            .reset_index()
        )

        hasil.columns = [
            "tanggal",
            "pasang_tertinggi"
        ]

        hasil["kode_stasiun"] = kode
        hasil["nama_stasiun"] = nama

        # Memastikan 8 tanggal tersedia
        tanggal_seharusnya = {
            (TANGGAL_MULAI + timedelta(days=i))
            for i in range(JUMLAH_HARI)
        }

        tanggal_diperoleh = set(hasil["tanggal"])

        if tanggal_diperoleh != tanggal_seharusnya:
            raise ValueError(
                f"Tanggal hasil SRGI untuk {nama} "
                "tidak sesuai dengan periode yang diminta."
            )

        seluruh_data.append(df)
        seluruh_hasil.append(hasil)

        print("Jumlah tanggal:", len(hasil))
        print("Jumlah kelurahan:", len(station["kelurahan"]))
        print(f"Berhasil mengolah {nama}!")

    # ==========================================
    # 9. MENGGABUNGKAN HASIL DUA STASIUN
    # ==========================================

    hasil_stasiun = pd.concat(
        seluruh_hasil,
        ignore_index=True
    )

    # ==========================================
    # 10. MEMETAKAN KE 31 KELURAHAN
    # ==========================================

    seluruh_data_kelurahan = []

    for kode, station in STATIONS.items():

        data_stasiun = hasil_stasiun[
            hasil_stasiun["kode_stasiun"] == kode
        ]

        for _, row in data_stasiun.iterrows():

            for nama_kelurahan in station["kelurahan"]:

                seluruh_data_kelurahan.append({
                    "tanggal": row["tanggal"],
                    "kelurahan": nama_kelurahan,
                    "pasang_tertinggi": row["pasang_tertinggi"],
                    "kode_stasiun": kode,
                    "nama_stasiun": station["nama"]
                })

    df_final = pd.DataFrame(
        seluruh_data_kelurahan
    )

    df_final["tanggal"] = pd.to_datetime(
        df_final["tanggal"]
    )

    df_final = df_final.sort_values(
        ["tanggal", "kelurahan"]
    ).reset_index(drop=True)

    # ==========================================
    # 11. VALIDASI DATASET
    # ==========================================

    print("\n" + "=" * 50)
    print("VALIDASI DATASET PASANG SURUT")
    print("=" * 50)

    print("Total baris:", len(df_final))
    print("Jumlah kelurahan:", df_final["kelurahan"].nunique())
    print("Jumlah tanggal:", df_final["tanggal"].nunique())
    print("Jumlah stasiun:", df_final["kode_stasiun"].nunique())

    assert len(df_final) == 248
    assert df_final["kelurahan"].nunique() == 31
    assert df_final["tanggal"].nunique() == 8
    assert not df_final["pasang_tertinggi"].isna().any()

    assert not df_final.duplicated(
        subset=["tanggal", "kelurahan"]
    ).any()

    jumlah_per_kelurahan = df_final.groupby(
        "kelurahan"
    ).size()

    assert (jumlah_per_kelurahan == 8).all()

    print("\nSemua validasi berhasil!")

    # ==========================================
    # 12. MENAMPILKAN HASIL PASANG PER STASIUN
    # ==========================================

    print("\n=== HASIL PASANG TERTINGGI PER STASIUN ===")

    print(
        hasil_stasiun.to_string(index=False)
    )

    # ==========================================
    # 13. MENAMPILKAN JUMLAH KELURAHAN
    # ==========================================

    print("\n=== JUMLAH KELURAHAN PER STASIUN ===")

    print(
        df_final.groupby(
            ["kode_stasiun", "nama_stasiun"]
        )["kelurahan"].nunique()
    )

    # ==========================================
    # 14. EKSPOR DATASET
    # ==========================================

    nama_file = (
        f"hasil_pasut_2_stasiun_"
        f"{TANGGAL_MULAI.strftime('%Y%m%d')}.csv"
    )

    df_final.to_csv(
        nama_file,
        index=False
    )

    print("\nFile berhasil disimpan:", nama_file)

    # ==========================================
    # 15. CONTOH HASIL DATASET
    # ==========================================

    print("\n=== CONTOH DATASET PASANG SURUT ===")

    print(
        df_final.head(15).to_string(index=False)
    )

    print("\n=== SELESAI ===")

except Exception as e:

    print("\nPengujian gagal:", e)

finally:

    session.close()