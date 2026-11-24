
@extends('layouts.app')

@section('page_title', 'Dashboard')

@section('content')

<style>
    /* =================================
       SIKAP - MINIMAL MODERN DASHBOARD
    ================================= */

    .dash {
        --green: #24543D;
        --green-dark: #193F2D;
        --sage: #A9BDA9;
        --text: #263D30;
        --muted: #879389;
        --border: #E8EDE6;
        --bg-soft: #F5F7F3;

        display: flex;
        flex-direction: column;
        gap: 23px;
        color: var(--text);
    }

    .dash * {
        box-sizing: border-box;
    }

    /* WELCOME */

    .dash-welcome {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 15px;
    }

    .dash-welcome h1 {
        font-size: 23px;
        font-weight: 800;
        letter-spacing: -.7px;
        margin-bottom: 7px;
    }

    .dash-welcome p {
        color: var(--muted);
        font-size: 11px;
        line-height: 1.7;
    }

    .dash-date {
        text-align: right;
        flex-shrink: 0;
    }

    .dash-date span {
        display: block;
        margin-bottom: 5px;
        color: var(--muted);
        font-size: 9px;
    }

    .dash-date strong {
        color: var(--green);
        font-size: 11px;
        font-weight: 700;
    }

    /* SIMULATION */

    .dash-notice {
        display: flex;
        align-items: center;
        gap: 9px;
        padding: 11px 14px;
        border: 1px solid #EEE6D5;
        border-radius: 10px;
        background: #FFFAF0;
        color: #987746;
        font-size: 10px;
        line-height: 1.6;
    }

    .dash-notice-icon {
        width: 20px;
        height: 20px;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        border-radius: 50%;
        background: #F5E9CE;
        font-weight: 800;
    }

    /* SECTION */

    .dash-section-head {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        margin-bottom: 14px;
    }

    .dash-section-head h2 {
        font-size: 14px;
        font-weight: 800;
    }

    .dash-section-head p {
        margin-top: 5px;
        color: var(--muted);
        font-size: 10px;
    }

    /* KPI */

    .dash-kpis {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 13px;
    }

    .dash-card {
        min-width: 0;
        padding: 17px;
        background: #FFFFFF;
        border: 1px solid var(--border);
        border-radius: 14px;
        box-shadow: 0 3px 13px rgba(38,61,48,.025);
        transition: transform .2s ease, box-shadow .2s ease;
    }

    .dash-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 9px 22px rgba(38,61,48,.07);
    }

    .dash-card-top {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 8px;
        margin-bottom: 17px;
    }

    .dash-card-label {
        color: var(--muted);
        font-size: 9px;
        font-weight: 700;
        letter-spacing: .35px;
    }

    .dash-icon {
        width: 34px;
        height: 34px;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        border-radius: 10px;
        background: #EDF3ED;
        color: var(--green);
    }

    .dash-icon.orange {
        background: #FFF4E5;
        color: #B17B35;
    }

    .dash-icon.blue {
        background: #EDF5F8;
        color: #527D91;
    }

    .dash-icon.red {
        background: #FCEEEE;
        color: #B65C5C;
    }

    .dash-icon svg {
        width: 18px;
        height: 18px;
        fill: none;
        stroke: currentColor;
        stroke-width: 1.8;
        stroke-linecap: round;
        stroke-linejoin: round;
    }

    .dash-value {
        color: var(--text);
        font-size: clamp(17px, 1.7vw, 23px);
        font-weight: 800;
        letter-spacing: -.8px;
        overflow-wrap: anywhere;
    }

    .dash-description {
        margin-top: 7px;
        color: #9AA59B;
        font-size: 9px;
        line-height: 1.6;
    }

    /* ANALYTICS GRID */

    .dash-analytics {
        display: grid;
        grid-template-columns: minmax(0, 1.6fr) minmax(260px, 1fr);
        gap: 14px;
    }

    .dash-panel {
        min-width: 0;
        padding: 19px;
        background: #FFFFFF;
        border: 1px solid var(--border);
        border-radius: 14px;
        box-shadow: 0 3px 13px rgba(38,61,48,.025);
    }

    .dash-panel-heading {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 10px;
        margin-bottom: 20px;
    }

    .dash-panel-heading h3 {
        font-size: 12px;
        font-weight: 800;
    }

    .dash-panel-heading p {
        margin-top: 5px;
        color: var(--muted);
        font-size: 9px;
    }

    /* PERIOD BUTTONS */

    .dash-period {
        display: flex;
        align-items: center;
        gap: 3px;
        padding: 3px;
        border-radius: 8px;
        background: var(--bg-soft);
    }

    .dash-period button {
        padding: 7px 9px;
        border: 0;
        border-radius: 6px;
        background: transparent;
        color: var(--muted);
        font-size: 9px;
        font-weight: 700;
        cursor: pointer;
        transition: .2s;
    }

    .dash-period button:hover {
        color: var(--green);
    }

    .dash-period button.active {
        background: var(--green);
        color: white;
        box-shadow: 0 2px 5px rgba(36,84,61,.15);
    }

    /* BAR CHART */

    .dash-chart {
        height: 195px;
        display: flex;
        align-items: stretch;
        justify-content: space-around;
        gap: 10px;
        padding: 0 5px;
        border-bottom: 1px solid var(--border);
        background: repeating-linear-gradient(
            to bottom,
            transparent 0,
            transparent 47px,
            #F0F3EF 48px,
            transparent 49px
        );
    }

    .dash-chart-column {
        height: 100%;
        min-width: 0;
        flex: 1;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: flex-end;
        gap: 8px;
    }

    .dash-bar {
        position: relative;
        width: min(100%, 39px);
        min-height: 5px;
        border-radius: 6px 6px 2px 2px;
        background: #B7C9B7;
        transition: height .35s ease, background .2s;
    }

    .dash-bar:hover,
    .dash-bar.best {
        background: var(--green);
    }

    .dash-day {
        padding-bottom: 8px;
        color: var(--muted);
        font-size: 9px;
    }

    .dash-chart-legend {
        display: flex;
        align-items: center;
        gap: 7px;
        margin-top: 13px;
        color: var(--muted);
        font-size: 9px;
    }

    .dash-legend-dot {
        width: 8px;
        height: 8px;
        border-radius: 50%;
        background: var(--green);
    }

    /* PAYMENT */

    .dash-payment-total {
        margin: 2px 0 22px;
        color: var(--green);
        font-size: 25px;
        font-weight: 800;
        letter-spacing: -.8px;
    }

    .dash-payment-row {
        margin-bottom: 19px;
    }

    .dash-payment-heading {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 8px;
        margin-bottom: 9px;
    }

    .dash-payment-name {
        display: flex;
        align-items: center;
        gap: 8px;
        font-size: 10px;
        font-weight: 700;
    }

    .dash-payment-dot {
        width: 8px;
        height: 8px;
        border-radius: 50%;
        background: var(--green);
    }

    .dash-payment-dot.qris {
        background: var(--sage);
    }

    .dash-payment-value {
        font-size: 10px;
        font-weight: 700;
    }

    .dash-progress {
        height: 8px;
        overflow: hidden;
        border-radius: 20px;
        background: #EFF3EE;
    }

    .dash-progress-fill {
        height: 100%;
        border-radius: 20px;
    }

    .dash-progress-fill.cash {
        width: 51%;
        background: var(--green);
    }

    .dash-progress-fill.qris {
        width: 49%;
        background: var(--sage);
    }

    .dash-payment-note {
        margin-top: 23px;
        padding: 11px;
        border-radius: 9px;
        background: var(--bg-soft);
        color: var(--muted);
        font-size: 9px;
        line-height: 1.7;
    }

    /* BOTTOM SECTION */

    .dash-bottom {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 14px;
    }

    .dash-order {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        padding: 12px 0;
        border-bottom: 1px solid #EFF2EE;
    }

    .dash-order:last-child {
        border-bottom: 0;
        padding-bottom: 0;
    }

    .dash-order-info {
        display: flex;
        align-items: center;
        gap: 10px;
        min-width: 0;
    }

    .dash-order-icon {
        width: 33px;
        height: 33px;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        border-radius: 9px;
        background: #FFF4E5;
        color: #B17B35;
        font-size: 13px;
        font-weight: 800;
    }

    .dash-order-icon.green {
        background: #EDF3ED;
        color: var(--green);
    }

    .dash-order-info strong {
        display: block;
        font-size: 10px;
        font-weight: 700;
    }

    .dash-order-info small {
        display: block;
        margin-top: 4px;
        color: var(--muted);
        font-size: 9px;
    }

    .dash-status {
        padding: 6px 8px;
        border-radius: 7px;
        background: #FFF4E5;
        color: #A77835;
        font-size: 8px;
        font-weight: 800;
        white-space: nowrap;
    }

    .dash-status.success {
        background: #EAF3E9;
        color: #47734D;
    }

    /* INSIGHT */

    .dash-insight {
        display: flex;
        align-items: flex-start;
        gap: 11px;
        padding: 12px;
        border-radius: 10px;
        background: #F3F7F1;
    }

    .dash-insight + .dash-insight {
        margin-top: 10px;
    }

    .dash-insight.warning {
        background: #FFFAF0;
    }

    .dash-insight-icon {
        width: 28px;
        height: 28px;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        border-radius: 8px;
        background: #E1EDE0;
        color: var(--green);
        font-size: 12px;
        font-weight: 800;
    }

    .dash-insight.warning .dash-insight-icon {
        background: #F5E9CE;
        color: #A77835;
    }

    .dash-insight strong {
        display: block;
        margin-bottom: 4px;
        font-size: 10px;
    }

    .dash-insight p {
        color: var(--muted);
        font-size: 9px;
        line-height: 1.7;
    }

    /* RESPONSIVE */

    @media (max-width: 1050px) {
        .dash-kpis {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .dash-analytics {
            grid-template-columns: 1fr;
        }
    }

    @media (max-width: 650px) {
        .dash-welcome {
            align-items: flex-start;
        }

        .dash-welcome h1 {
            font-size: 20px;
        }

        .dash-date {
            display: none;
        }

        .dash-bottom {
            grid-template-columns: 1fr;
        }

        .dash-panel {
            padding: 16px;
        }

        .dash-chart {
            height: 170px;
        }
    }

    @media (max-width: 380px) {
        .dash-kpis {
            grid-template-columns: 1fr;
        }
    }
</style>

<div class="dash">

    <!-- WELCOME -->
    <section class="dash-welcome">

        <div>
            <h1>Selamat Datang di SIKAP!</h1>

            <p>
                Kelola dan pantau aktivitas bisnis PSC Coffee
                dengan lebih mudah dalam satu dashboard.
            </p>
        </div>

        <div class="dash-date">
            <span>Hari ini</span>
            <strong id="dashDate">Memuat tanggal...</strong>
        </div>

    </section>

    <!-- SIMULATION NOTICE -->
    <div class="dash-notice">
        <span class="dash-notice-icon">i</span>
        Dashboard saat ini menggunakan data simulasi untuk
        kebutuhan pengembangan sistem.
    </div>

    <!-- SUMMARY -->
    <section>

        <div class="dash-section-head">
            <div>
                <h2>Ringkasan Hari Ini</h2>
                <p>Informasi utama aktivitas usaha PSC Coffee.</p>
            </div>
        </div>

        <div class="dash-kpis">

            <!-- PENJUALAN -->
            <div class="dash-card">

                <div class="dash-card-top">
                    <span class="dash-card-label">TOTAL PENJUALAN</span>

                    <div class="dash-icon">
                        <svg viewBox="0 0 24 24">
                            <path d="M3 3v18h18"/>
                            <path d="m7 14 4-4 4 4 6-7"/>
                        </svg>
                    </div>
                </div>

                <div class="dash-value">Rp2.450.000</div>

                <div class="dash-description">
                    Total penjualan hari ini
                </div>

            </div>

            <!-- PENGELUARAN -->
            <div class="dash-card">

                <div class="dash-card-top">
                    <span class="dash-card-label">PENGELUARAN</span>

                    <div class="dash-icon orange">
                        <svg viewBox="0 0 24 24">
                            <path d="M12 3v18"/>
                            <path d="M17 7H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H7"/>
                        </svg>
                    </div>
                </div>

                <div class="dash-value">Rp650.000</div>

                <div class="dash-description">
                    Pengeluaran operasional
                </div>

            </div>

            <!-- CASH -->
            <div class="dash-card">

                <div class="dash-card-top">
                    <span class="dash-card-label">PEMBAYARAN CASH</span>

                    <div class="dash-icon blue">
                        <svg viewBox="0 0 24 24">
                            <rect x="2.5" y="5" width="19" height="14" rx="2"/>
                            <circle cx="12" cy="12" r="3"/>
                            <path d="M6 9h.01M18 15h.01"/>
                        </svg>
                    </div>
                </div>

                <div class="dash-value">Rp1.250.000</div>

                <div class="dash-description">
                    51% dari total penjualan
                </div>

            </div>

            <!-- QRIS -->
            <div class="dash-card">

                <div class="dash-card-top">
                    <span class="dash-card-label">PEMBAYARAN QRIS</span>

                    <div class="dash-icon">
                        <svg viewBox="0 0 24 24">
                            <rect x="3" y="3" width="7" height="7" rx="1"/>
                            <rect x="14" y="3" width="7" height="7" rx="1"/>
                            <rect x="3" y="14" width="7" height="7" rx="1"/>
                            <path d="M14 14h3v3h-3zM20 14v2M14 20h2"/>
                        </svg>
                    </div>
                </div>

                <div class="dash-value">Rp1.200.000</div>

                <div class="dash-description">
                    49% dari total penjualan
                </div>

            </div>

        </div>

    </section>

    <!-- ANALYTICS -->
    <section>

        <div class="dash-section-head">
            <div>
                <h2>Statistik Penjualan</h2>
                <p>Pantau penjualan dan metode pembayaran.</p>
            </div>
        </div>

        <div class="dash-analytics">

            <!-- CHART -->
            <div class="dash-panel">

                <div class="dash-panel-heading">
                    <div>
                        <h3>Grafik Penjualan</h3>
                        <p>Aktivitas penjualan selama 7 hari terakhir.</p>
                    </div>

                    <div class="dash-period" id="dashPeriod">
                        <button type="button" class="active" data-period="7">7 Hari</button>
                        <button type="button" data-period="14">14 Hari</button>
                        <button type="button" data-period="30">30 Hari</button>
                    </div>
                </div>

                <div class="dash-chart" id="dashChart">

                    <div class="dash-chart-column">
                        <div class="dash-bar" style="height:54%"></div>
                        <span class="dash-day">Sen</span>
                    </div>

                    <div class="dash-chart-column">
                        <div class="dash-bar" style="height:65%"></div>
                        <span class="dash-day">Sel</span>
                    </div>

                    <div class="dash-chart-column">
                        <div class="dash-bar" style="height:46%"></div>
                        <span class="dash-day">Rab</span>
                    </div>

                    <div class="dash-chart-column">
                        <div class="dash-bar" style="height:78%"></div>
                        <span class="dash-day">Kam</span>
                    </div>

                    <div class="dash-chart-column">
                        <div class="dash-bar" style="height:69%"></div>
                        <span class="dash-day">Jum</span>
                    </div>

                    <div class="dash-chart-column">
                        <div class="dash-bar best" style="height:100%"></div>
                        <span class="dash-day">Sab</span>
                    </div>

                    <div class="dash-chart-column">
                        <div class="dash-bar" style="height:80%"></div>
                        <span class="dash-day">Min</span>
                    </div>

                </div>

                <div class="dash-chart-legend">
                    <span class="dash-legend-dot"></span>
                    Penjualan · Data simulasi
                </div>

            </div>

            <!-- PAYMENT -->
            <div class="dash-panel">

                <div class="dash-panel-heading">
                    <div>
                        <h3>Komposisi Pembayaran</h3>
                        <p>Perbandingan metode pembayaran.</p>
                    </div>
                </div>

                <div class="dash-payment-total">
                    Rp2.450.000
                </div>

                <div class="dash-payment-row">

                    <div class="dash-payment-heading">
                        <div class="dash-payment-name">
                            <span class="dash-payment-dot"></span>
                            Cash
                        </div>

                        <span class="dash-payment-value">51%</span>
                    </div>

                    <div class="dash-progress">
                        <div class="dash-progress-fill cash"></div>
                    </div>

                    <div class="dash-description">
                        Rp1.250.000
                    </div>

                </div>

                <div class="dash-payment-row">

                    <div class="dash-payment-heading">
                        <div class="dash-payment-name">
                            <span class="dash-payment-dot qris"></span>
                            QRIS
                        </div>

                        <span class="dash-payment-value">49%</span>
                    </div>

                    <div class="dash-progress">
                        <div class="dash-progress-fill qris"></div>
                    </div>

                    <div class="dash-description">
                        Rp1.200.000
                    </div>

                </div>

                <div class="dash-payment-note">
                    Perbandingan pembayaran berdasarkan data simulasi.
                </div>

            </div>

        </div>

    </section>

    <!-- OPERATIONAL -->
    <section>

        <div class="dash-section-head">
            <div>
                <h2>Aktivitas Operasional</h2>
                <p>Ringkasan kondisi pembayaran dan pesanan.</p>
            </div>
        </div>

        <div class="dash-bottom">

            <!-- ORDER STATUS -->
            <div class="dash-panel">

                <div class="dash-panel-heading">
                    <div>
                        <h3>Status Pembayaran</h3>
                        <p>Ringkasan transaksi simulasi.</p>
                    </div>
                </div>

                <div class="dash-order">

                    <div class="dash-order-info">
                        <div class="dash-order-icon green">✓</div>

                        <div>
                            <strong>Pembayaran Cash</strong>
                            <small>Rp1.250.000</small>
                        </div>
                    </div>

                    <span class="dash-status success">Tercatat</span>

                </div>

                <div class="dash-order">

                    <div class="dash-order-info">
                        <div class="dash-order-icon green">✓</div>

                        <div>
                            <strong>Pembayaran QRIS</strong>
                            <small>Rp1.200.000</small>
                        </div>
                    </div>

                    <span class="dash-status success">Tercatat</span>

                </div>

                <div class="dash-order">

                    <div class="dash-order-info">
                        <div class="dash-order-icon">!</div>

                        <div>
                            <strong>Belum Dibayar</strong>
                            <small>4 pesanan · Rp320.000</small>
                        </div>
                    </div>

                    <span class="dash-status">Menunggu</span>

                </div>

            </div>

            <!-- INSIGHT -->
            <div class="dash-panel">

                <div class="dash-panel-heading">
                    <div>
                        <h3>Informasi Penting</h3>
                        <p>Hal yang perlu diperhatikan pengelola.</p>
                    </div>
                </div>

                <div class="dash-insight warning">

                    <div class="dash-insight-icon">!</div>

                    <div>
                        <strong>Pesanan Belum Dibayar</strong>
                        <p>
                            Terdapat 4 pesanan dengan total
                            Rp320.000 yang belum dibayarkan.
                        </p>
                    </div>

                </div>

                <div class="dash-insight">

                    <div class="dash-insight-icon">↗</div>

                    <div>
                        <strong>Ringkasan Penjualan</strong>
                        <p>
                            Total penjualan simulasi hari ini
                            sebesar Rp2.450.000.
                        </p>
                    </div>

                </div>

            </div>

        </div>

    </section>

</div>

<script>
    (function () {

        /* TANGGAL OTOMATIS */

        const dateElement = document.getElementById('dashDate');

        if (dateElement) {
            dateElement.textContent = new Date().toLocaleDateString(
                'id-ID',
                {
                    weekday: 'long',
                    day: 'numeric',
                    month: 'long',
                    year: 'numeric',
                    timeZone: 'Asia/Jakarta'
                }
            );
        }

        /*
         * INTERAKSI PILIHAN PERIODE
         * Tombol mengubah pilihan aktif.
         * Grafik tetap memakai data simulasi 7 hari.
         */

        const periodButtons = document.querySelectorAll(
            '#dashPeriod button'
        );

        periodButtons.forEach(function (button) {

            button.addEventListener('click', function () {

                periodButtons.forEach(function (item) {
                    item.classList.remove('active');
                });

                button.classList.add('active');

            });

        });

    })();
</script>

@endsection
