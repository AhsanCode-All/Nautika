<style>
    /* =========================================================
       NAUTIKA - Peta Prediksi Banjir Rob
       Tema navy, teal, mint; tile layer tetap OpenStreetMap.
       ========================================================= */

    .peta-rob {
        --rob-navy: #183B63;
        --rob-blue: #315F8C;
        --rob-teal: #0F766E;
        --rob-teal-dark: #115E59;
        --rob-mint: #E8F5F1;
        --rob-mint-soft: #F5FAF8;
        --rob-border: #D9E8E5;
        --rob-text: #334155;
        --rob-muted: #64748B;

        color: var(--rob-text);
        font-family: 'Inter', sans-serif;
        overflow: hidden;
        background: #FFFFFF;
        border: 1px solid var(--rob-border);
        border-radius: 20px;
        box-shadow: 0 10px 30px rgba(24, 59, 99, .08);
    }

    /* Header */
    .peta-rob .peta-header {
        position: relative;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 18px;
        overflow: hidden;
        padding: 25px 28px;
        color: #FFFFFF;
        background: linear-gradient(115deg, #183B63 0%, #245B78 58%, #0F766E 100%);
        border-bottom: 3px solid #65C7B2;
    }

    .peta-rob .peta-header::after {
        content: "";
        position: absolute;
        width: 230px;
        height: 230px;
        top: -125px;
        right: -55px;
        border-radius: 50%;
        background: rgba(255, 255, 255, .08);
        pointer-events: none;
    }

    .peta-rob .header-copy {
        position: relative;
        z-index: 1;
    }

    .peta-rob .header-eyebrow {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        margin-bottom: 8px;
        color: #BDE8DE;
        font-size: 10px;
        font-weight: 800;
        letter-spacing: 1.3px;
        text-transform: uppercase;
    }

    .peta-rob .header-eyebrow::before {
        content: "";
        width: 7px;
        height: 7px;
        border-radius: 50%;
        background: #70D6BE;
        box-shadow: 0 0 0 4px rgba(112, 214, 190, .16);
    }

    .peta-rob .peta-header h2 {
        margin: 0 0 7px;
        color: #FFFFFF !important;
        font-size: 22px;
        font-weight: 800;
        letter-spacing: -.4px;
    }

    .peta-rob .peta-header p {
        margin: 0;
        color: #D7E9F0 !important;
        font-size: 13px;
    }

    .peta-rob .peta-brand {
        position: relative;
        z-index: 1;
        display: flex;
        align-items: center;
        gap: 9px;
        flex-shrink: 0;
        padding: 8px 13px;
        border: 1px solid rgba(255,255,255,.22);
        border-radius: 12px;
        background: rgba(255,255,255,.10);
        color: #FFFFFF;
        font-size: 12px;
        font-weight: 800;
        letter-spacing: .8px;
    }

    .peta-rob .peta-brand-mark {
        display: grid;
        place-items: center;
        width: 30px;
        height: 30px;
        border-radius: 9px;
        background: rgba(255,255,255,.16);
        color: #BDE8DE;
    }

    /* Panel tanggal */
    .peta-rob .control-panel {
        display: flex;
        align-items: center;
        gap: 12px;
        flex-wrap: wrap;
        padding: 19px 28px;
        background: #F7FAFC;
        border-bottom: 1px solid #E5EDF2;
    }

    .peta-rob .control-panel label {
        color: var(--rob-navy);
        font-size: 13px;
        font-weight: 700;
    }

    .peta-rob .control-panel input,
    .peta-rob .control-panel select {
        min-height: 42px;
        padding: 9px 13px;
        border: 1px solid #CBDCE5;
        border-radius: 10px;
        background: #FFFFFF;
        color: var(--rob-text);
        font-family: inherit;
        font-size: 13px;
        outline: none;
        transition: border-color .2s ease, box-shadow .2s ease;
    }

    .peta-rob .control-panel input:focus,
    .peta-rob .control-panel select:focus {
        border-color: #4B9D9A;
        box-shadow: 0 0 0 3px rgba(15, 118, 110, .12);
    }

    .peta-rob .control-panel input:disabled {
        background: #F1F5F9;
        color: #94A3B8;
        cursor: not-allowed;
    }

    .peta-rob .control-panel button {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        min-height: 42px;
        padding: 9px 19px;
        border: 0;
        border-radius: 10px;
        background: linear-gradient(135deg, #245B78, #0F766E);
        color: #FFFFFF;
        font-family: inherit;
        font-size: 13px;
        font-weight: 700;
        cursor: pointer;
        box-shadow: 0 4px 10px rgba(15, 118, 110, .18);
        transition: transform .2s ease, box-shadow .2s ease, filter .2s ease;
    }

    .peta-rob .control-panel button:hover {
        transform: translateY(-1px);
        box-shadow: 0 7px 15px rgba(15, 118, 110, .22);
        filter: brightness(1.04);
    }

    .peta-rob .control-panel button:disabled {
        background: #CBD5E1;
        box-shadow: none;
        cursor: not-allowed;
        transform: none;
    }

    /* Informasi status */
    .peta-rob #info {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 13px 28px;
        background: #EDF7F5;
        color: #245B59;
        border-bottom: 1px solid #DCEDE8;
        font-size: 13px;
        line-height: 1.6;
    }

    .peta-rob #info::before {
        content: "";
        width: 8px;
        height: 8px;
        flex: 0 0 8px;
        border-radius: 50%;
        background: #0F9F8F;
        box-shadow: 0 0 0 4px rgba(15, 159, 143, .13);
    }

    /* Statistik */
    .peta-rob .summary-container {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 15px;
        padding: 22px 28px 15px;
        background: #FFFFFF;
    }

    .peta-rob .summary-card {
        --accent: #315F8C;
        --accent-bg: #EAF1F8;
        --accent-text: #315F8C;

        position: relative;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        overflow: hidden;
        min-width: 0;
        padding: 19px;
        border: 1px solid #E2EAF0;
        border-radius: 14px;
        background: #FFFFFF;
        box-shadow: 0 4px 13px rgba(24, 59, 99, .045);
        transition: transform .2s ease, box-shadow .2s ease;
    }

    .peta-rob .summary-card::before {
        content: "";
        position: absolute;
        top: 0;
        bottom: 0;
        left: 0;
        width: 4px;
        background: var(--accent);
    }

    .peta-rob .summary-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 19px rgba(24, 59, 99, .09);
    }

    .peta-rob .summary-card.flood {
        --accent: #E87979;
        --accent-bg: #FFF0F0;
        --accent-text: #C65353;
    }

    .peta-rob .summary-card.safe {
        --accent: #35A987;
        --accent-bg: #E8F7F1;
        --accent-text: #238568;
    }

    .peta-rob .summary-card.neutral {
        --accent: #D5A33B;
        --accent-bg: #FFF7E5;
        --accent-text: #A8791F;
    }

    .peta-rob .summary-copy {
        min-width: 0;
    }

    .peta-rob .summary-label {
        color: #64748B;
        font-size: 12px;
        font-weight: 600;
        line-height: 1.45;
    }

    .peta-rob .summary-value {
        margin-top: 7px;
        color: var(--rob-navy);
        font-size: 31px;
        font-weight: 800;
        line-height: 1.1;
        letter-spacing: -1px;
    }

    .peta-rob .summary-unit {
        margin-top: 4px;
        color: #94A3B8;
        font-size: 11px;
    }

    .peta-rob .summary-icon {
        display: grid;
        place-items: center;
        width: 43px;
        height: 43px;
        flex: 0 0 43px;
        border-radius: 12px;
        background: var(--accent-bg);
        color: var(--accent-text);
    }

    /* Legenda */
    .peta-rob .legend {
        display: flex;
        align-items: center;
        gap: 9px;
        flex-wrap: wrap;
        padding: 8px 28px 18px;
        background: #FFFFFF;
        color: #526477;
        font-size: 11px;
    }

    .peta-rob .legend-title {
        margin-right: 3px;
        color: var(--rob-navy);
        font-size: 11px;
        font-weight: 800;
    }

    .peta-rob .legend-item {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 6px 10px;
        border: 1px solid #E2EBEF;
        border-radius: 999px;
        background: #F8FBFC;
    }

    .peta-rob .color-box {
        width: 11px;
        height: 11px;
        border: 1px solid rgba(100, 116, 139, .14);
        border-radius: 4px;
        flex: 0 0 11px;
    }

    /* Peta */
    .peta-rob .map-wrap {
        padding: 0 28px 28px;
    }

    .peta-rob #map {
        width: 100%;
        height: 68vh;
        min-height: 450px;
        border: 1px solid #D8E5E8;
        border-radius: 15px;
        background: #EAF2F7;
        box-shadow: 0 5px 16px rgba(24, 59, 99, .06);
        z-index: 1;
    }

    /* Popup Leaflet */
    .peta-rob .leaflet-popup-content-wrapper {
        border-radius: 12px;
        box-shadow: 0 7px 22px rgba(24, 59, 99, .15);
    }

    .peta-rob .leaflet-popup-content {
        margin: 15px 17px;
        font-family: 'Inter', sans-serif;
    }

    .peta-rob .leaflet-popup-tip {
        box-shadow: none;
    }

    .peta-rob .leaflet-control-zoom a {
        color: #0F766E !important;
    }

    .peta-rob .leaflet-control-attribution {
        font-size: 10px;
    }

    /* Flatpickr */
    .rob-calendar.flatpickr-calendar {
        width: 320px;
        padding: 12px;
        border: 1px solid #D9E8E5;
        border-radius: 15px;
        box-shadow: 0 12px 32px rgba(24, 59, 99, .15);
        font-family: 'Inter', sans-serif;
        box-sizing: border-box;
    }

    .rob-calendar .flatpickr-months {
        align-items: center;
        margin-bottom: 12px;
    }

    .rob-calendar .flatpickr-current-month {
        padding-top: 5px;
        color: #183B63;
        font-size: 15px;
        font-weight: 700;
    }

    .rob-calendar .flatpickr-monthDropdown-months {
        padding: 6px 24px 6px 9px;
        border: 1px solid #D9E8E5;
        border-radius: 8px;
        background: #F3F8F7;
        color: #183B63;
        font-family: inherit;
        font-size: 14px;
        font-weight: 700;
    }

    /* Dropdown tahun custom */
    .rob-calendar .numInputWrapper {
        display: none !important;
    }

    .rob-calendar .rob-year-select {
        min-width: 76px;
        height: 34px;
        padding: 0 25px 0 9px;
        border: 1px solid #D9E8E5;
        border-radius: 8px;
        background: #F3F8F7;
        color: #183B63;
        font-family: inherit;
        font-size: 14px;
        font-weight: 700;
        cursor: pointer;
        outline: none;
    }

    .rob-calendar .rob-year-select:focus {
        border-color: #0F9F8F;
        box-shadow: 0 0 0 3px rgba(15, 118, 110, .12);
    }

    .rob-calendar .flatpickr-prev-month,
    .rob-calendar .flatpickr-next-month {
        top: 13px;
        padding: 6px;
        border-radius: 8px;
    }

    .rob-calendar .flatpickr-prev-month:hover,
    .rob-calendar .flatpickr-next-month:hover {
        background: #E8F5F1;
    }

    .rob-calendar span.flatpickr-weekday {
        color: #718096;
        font-size: 11px;
        font-weight: 700;
    }

    /* Jangan mengubah layout .flatpickr-day dan .dayContainer */
    .rob-calendar .flatpickr-day {
        border-radius: 9px;
        font-size: 13px;
        color: #374151;
    }

    .rob-calendar .flatpickr-day:hover {
        background: #E8F5F1;
        border-color: #E8F5F1;
    }

    .rob-calendar .flatpickr-day.selected,
    .rob-calendar .flatpickr-day.selected:hover {
        background: #0F766E;
        border-color: #0F766E;
        color: #FFFFFF;
    }

    .rob-calendar .flatpickr-day.flatpickr-disabled {
        color: #D1D5DB;
        opacity: .5;
    }

    .rob-calendar .flatpickr-day.today {
        border-color: #0F9F8F;
    }

    .peta-rob .control-panel .flatpickr-input {
        border-color: #CBDCE5;
        border-radius: 10px;
    }

    @media (max-width: 700px) {
        .peta-rob .peta-header,
        .peta-rob .control-panel,
        .peta-rob #info {
            padding-left: 17px;
            padding-right: 17px;
        }

        .peta-rob .peta-header {
            padding-top: 21px;
            padding-bottom: 21px;
        }

        .peta-rob .peta-brand {
            display: none;
        }

        .peta-rob .summary-container {
            grid-template-columns: 1fr;
            padding: 15px 17px 12px;
            gap: 10px;
        }

        .peta-rob .summary-card {
            padding: 16px;
        }

        .peta-rob .summary-value {
            font-size: 27px;
        }

        .peta-rob .legend {
            padding: 7px 17px 15px;
            gap: 7px;
        }

        .peta-rob .legend-title {
            width: 100%;
        }

        .peta-rob .map-wrap {
            padding: 0 17px 18px;
        }

        .peta-rob #map {
            height: 62vh;
            min-height: 380px;
        }
    }
</style>

<div class="peta-rob">
    <div class="peta-header">
        <div class="header-copy">
            <div class="header-eyebrow">NAUTIKA • Monitoring Wilayah Pesisir</div>
            <h2>Peta Prediksi Banjir Rob</h2>
            <p>Wilayah Administrasi Jakarta Utara</p>
        </div>

        <div class="peta-brand">
            <span class="peta-brand-mark" aria-hidden="true">
                <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 17c2.2 0 2.2-2 4.4-2s2.2 2 4.4 2 2.2-2 4.4-2 2.2 2 4.4 2M3 21c2.2 0 2.2-2 4.4-2s2.2 2 4.4 2 2.2-2 4.4-2 2.2 2 4.4 2M12 3v9m-4-4 4 4 4-4"/>
                </svg>
            </span>
            NAUTIKA
        </div>
    </div>

    <div class="control-panel">
        <label for="tanggal">Pilih tanggal prediksi:</label>

        <input
            type="text"
            id="tanggal"
            placeholder="Pilih tanggal prediksi"
            readonly
            autocomplete="off"
            style="min-width: 200px; background: white; cursor: pointer;"
            {{ $tanggalPrediksi->isEmpty() ? 'disabled' : '' }}
        >

        <button
            type="button"
            id="btnTampilkan"
            {{ $tanggalPrediksi->isEmpty() ? 'disabled' : '' }}
        >
            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                <circle cx="11" cy="11" r="7"/>
                <path stroke-linecap="round" d="m16 16 4 4"/>
            </svg>
            Tampilkan
        </button>
    </div>

    <div id="info">Memuat peta...</div>

    <div class="summary-container">
        <div class="summary-card flood">
            <div class="summary-copy">
                <div class="summary-label">Terindikasi Banjir Rob</div>
                <div class="summary-value" id="totalBanjir">-</div>
                <div class="summary-unit">Kelurahan</div>
            </div>
            <div class="summary-icon" aria-hidden="true">
                <svg width="23" height="23" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 3 2.5 20h19L12 3Zm0 6v5m0 3h.01"/>
                </svg>
            </div>
        </div>

        <div class="summary-card safe">
            <div class="summary-copy">
                <div class="summary-label">Tidak Terindikasi</div>
                <div class="summary-value" id="totalTidakBanjir">-</div>
                <div class="summary-unit">Kelurahan</div>
            </div>
            <div class="summary-icon" aria-hidden="true">
                <svg width="23" height="23" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.5 11 14.5 15.5 10M12 3l7 3v6c0 4.5-3 7.5-7 9-4-1.5-7-4.5-7-9V6l7-3Z"/>
                </svg>
            </div>
        </div>

        <div class="summary-card neutral">
            <div class="summary-copy">
                <div class="summary-label">Total Data Prediksi</div>
                <div class="summary-value" id="totalData">-</div>
                <div class="summary-unit">Kelurahan</div>
            </div>
            <div class="summary-icon" aria-hidden="true">
                <svg width="23" height="23" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 19V9m6 10V5m6 14v-7m4 7H2"/>
                </svg>
            </div>
        </div>
    </div>

    <div class="legend">
        <span class="legend-title">Keterangan:</span>
        <div class="legend-item">
            <div class="color-box" style="background:#FCA5A5"></div>
            Terindikasi banjir rob
        </div>

        <div class="legend-item">
            <div class="color-box" style="background:#86DDB8"></div>
            Tidak terindikasi
        </div>

        <div class="legend-item">
            <div class="color-box" style="background:#CBD5E1"></div>
            Belum diprediksi
        </div>
    </div>

    <div class="map-wrap">
        <div id="map"></div>
    </div>
</div>

<!-- Leaflet -->
<link
    rel="stylesheet"
    href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"
>

<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

<!-- Flatpickr -->
<link
    rel="stylesheet"
    href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css"
>

<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
<script src="https://cdn.jsdelivr.net/npm/flatpickr/dist/l10n/id.js"></script>

<script>
(function () {
    const root = document.querySelector('.peta-rob');

    if (!root || typeof L === 'undefined') {
        console.error('Elemen peta atau Leaflet tidak tersedia.');
        return;
    }

    const map = L.map(root.querySelector('#map'))
        .setView([-6.13, 106.88], 11);

    // Tetap menggunakan OpenStreetMap seperti kode asli.
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; OpenStreetMap contributors',
        maxZoom: 19
    }).addTo(map);

    let geojsonLayer = null;
    let dataPrediksi = {};
    let modelVersi = '-';

    const endpointPrediksi = @json(route('peta.data'));
    const tanggalTersedia = @json($tanggalPrediksi);

    const tanggalInput = root.querySelector('#tanggal');
    const tombolTampilkan = root.querySelector('#btnTampilkan');
    const info = root.querySelector('#info');

    // Inisialisasi kalender dengan dropdown tahun custom.
    if (tanggalTersedia.length > 0) {
        const tahunAwal = Math.min(
            ...tanggalTersedia.map(tanggal =>
                Number(tanggal.substring(0, 4))
            )
        );

        const tahunSekarang = new Date().getFullYear();

        const tahunAkhir = Math.max(
            tahunSekarang + 3,
            Math.max(
                ...tanggalTersedia.map(tanggal =>
                    Number(tanggal.substring(0, 4))
                )
            ) + 1
        );

        const tahunTersedia = [];

        for (let tahun = tahunAwal; tahun <= tahunAkhir; tahun++) {
            tahunTersedia.push(tahun);
        }

        flatpickr(tanggalInput, {
            locale: 'id',
            dateFormat: 'Y-m-d',
            altInput: true,
            altFormat: 'd F Y',
            enable: tanggalTersedia,
            defaultDate: tanggalTersedia[0],
            allowInput: false,
            disableMobile: true,
            animate: true,
            showMonths: 1,
            weekNumbers: false,
            monthSelectorType: 'dropdown',

            onReady: function(selectedDates, dateStr, instance) {
                const calendar = instance.calendarContainer;
                calendar.classList.add('rob-calendar');

                const yearWrapper = calendar.querySelector('.numInputWrapper');

                if (!yearWrapper) return;

                const yearSelect = document.createElement('select');
                yearSelect.className = 'rob-year-select';

                tahunTersedia.forEach(tahun => {
                    const option = document.createElement('option');
                    option.value = tahun;
                    option.textContent = tahun;
                    yearSelect.appendChild(option);
                });

                yearSelect.value = instance.currentYear;

                yearSelect.addEventListener('change', function() {
                    instance.changeYear(Number(this.value));
                });

                yearWrapper.parentNode.insertBefore(
                    yearSelect,
                    yearWrapper
                );

                instance._robYearSelect = yearSelect;
            },

            onMonthChange: function(selectedDates, dateStr, instance) {
                if (instance._robYearSelect) {
                    instance._robYearSelect.value = instance.currentYear;
                }
            },

            onYearChange: function(selectedDates, dateStr, instance) {
                if (instance._robYearSelect) {
                    instance._robYearSelect.value = instance.currentYear;
                }
            }
        });
    }

    function normalisasiNama(nama) {
        return String(nama || '').trim().toLowerCase();
    }

    function tanggalTerpilih() {
        return tanggalInput.value;
    }

    function warnaWilayah(feature) {
        const nama = normalisasiNama(feature.properties.kelurahan);
        const hasil = dataPrediksi[nama];

        if (!hasil) return '#CBD5E1';

        return Number(hasil.is_banjir) === 1
            ? '#FCA5A5'
            : '#86DDB8';
    }

    function tampilkanPopup(feature, layer) {
        const nama = normalisasiNama(feature.properties.kelurahan);
        const hasil = dataPrediksi[nama];

        const namaKelurahan = feature.properties.kelurahan;
        const kecamatan = feature.properties.kecamatan;

        let isiPopup = `
            <div style="min-width:220px">
                <h3 style="margin:0 0 6px;color:#183B63;font-weight:800">
                    ${namaKelurahan}
                </h3>

                <div style="font-size:12px;color:#64748b">
                    Kecamatan ${kecamatan}
                </div>

                <hr style="border:0;border-top:1px solid #D9E8E5">
        `;

        if (hasil) {
            const terindikasi = Number(hasil.is_banjir) === 1;
            const status = terindikasi
                ? 'Terindikasi banjir rob'
                : 'Tidak terindikasi banjir rob';

            const warna = terindikasi ? '#DC7474' : '#269B72';
            const probabilitas = (hasil.probabilitas * 100).toFixed(2);

            isiPopup += `
                <div style="
                    padding:8px;
                    background:${terindikasi ? '#FFF1F1' : '#EAFBF2'};
                    color:${warna};
                    border-radius:7px;
                    font-weight:bold;
                    font-size:13px;
                ">
                    ${status}
                </div>

                <p style="margin:12px 0 4px;font-size:12px;color:#64748b">
                    Probabilitas indikasi banjir rob
                </p>

                <div style="font-size:24px;font-weight:bold;color:${warna}">
                    ${probabilitas}%
                </div>

                <div style="
                    background:#F1F5F9;
                    height:8px;
                    border-radius:10px;
                    overflow:hidden;
                    margin-top:6px;
                ">
                    <div style="
                        background:${warna};
                        width:${probabilitas}%;
                        height:8px;
                    "></div>
                </div>

                <p style="font-size:11px;color:#64748b;margin-top:12px">
                    Tanggal prediksi: ${tanggalTerpilih()}
                </p>

                <p style="font-size:11px;color:#64748b">
                    Model: ${modelVersi}
                </p>
            `;
        } else {
            isiPopup += `
                <div style="
                    padding:8px;
                    background:#F1F5F9;
                    color:#64748B;
                    border-radius:7px;
                    font-size:13px;
                ">
                    Belum tersedia hasil prediksi.
                </div>
            `;
        }

        isiPopup += '</div>';

        layer.bindPopup(isiPopup);
    }

    function muatPrediksi() {
        const tanggal = tanggalTerpilih();

        if (!tanggal) {
            alert('Belum ada tanggal prediksi yang tersedia.');
            return;
        }

        info.textContent = 'Mengambil hasil prediksi...';

        fetch(`${endpointPrediksi}?tanggal=${encodeURIComponent(tanggal)}`)
            .then(response => {
                if (!response.ok) {
                    throw new Error('Gagal mengambil data prediksi.');
                }

                return response.json();
            })
            .then(response => {
                dataPrediksi = {};
                modelVersi = response.model_versi || '-';

                if (response.tersedia) {
                    response.data.forEach(item => {
                        dataPrediksi[normalisasiNama(item.nama_kelurahan)] = item;
                    });
                }

                if (geojsonLayer) {
                    geojsonLayer.setStyle(feature => ({
                        color: '#527B83',
                        weight: 1.1,
                        opacity: 0.85,
                        fillColor: warnaWilayah(feature),
                        fillOpacity: 0.48
                    }));

                    geojsonLayer.eachLayer(layer => {
                        tampilkanPopup(layer.feature, layer);
                    });
                }

                root.querySelector('#totalBanjir').textContent =
                    response.tersedia ? response.total_banjir : '0';

                root.querySelector('#totalTidakBanjir').textContent =
                    response.tersedia ? response.total_tidak_banjir : '0';

                root.querySelector('#totalData').textContent =
                    response.tersedia ? response.total_data : '0';

                info.textContent = response.tersedia
                    ? `Prediksi tanggal ${tanggal}: ${response.total_data} kelurahan berhasil dimuat.`
                    : `Belum ada hasil prediksi untuk tanggal ${tanggal}.`;
            })
            .catch(error => {
                console.error(error);
                info.textContent = 'Gagal mengambil hasil prediksi. Periksa koneksi server.';
            });
    }

    fetch('/data/kelurahan.geojson')
        .then(response => {
            if (!response.ok) {
                throw new Error('GeoJSON gagal dimuat.');
            }

            return response.json();
        })
        .then(data => {
            geojsonLayer = L.geoJSON(data, {
                style: {
                    color: '#527B83',
                    weight: 1.1,
                    opacity: 0.85,
                    fillColor: '#CBD5E1',
                    fillOpacity: 0.48
                },
                onEachFeature: tampilkanPopup
            }).addTo(map);

            map.fitBounds(geojsonLayer.getBounds());

            if (tanggalTersedia.length > 0) {
                muatPrediksi();
            } else {
                info.textContent = 'Belum tersedia hasil prediksi.';
            }
        })
        .catch(error => {
            console.error(error);
            info.textContent = 'Gagal memuat peta wilayah. Periksa file GeoJSON.';
        });

    tombolTampilkan.addEventListener('click', muatPrediksi);

    setTimeout(() => map.invalidateSize(), 200);
})();
</script>
