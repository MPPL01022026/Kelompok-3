@extends('layouts.app')

@section('page_title', 'Kas & Operasional')

@section('content')
@php
    $formatRupiah = fn ($value) => 'Rp' . number_format((float) $value, 0, ',', '.');

    $maxBar = max(
        (float) $totalCash,
        (float) $totalTambahan,
        (float) $totalPengeluaran,
        1
    );
@endphp

<div class="cash-page">

    <div class="cash-heading">
        <div>
            <h1>Kas & Operasional</h1>
            <p>Kelola pemasukan tambahan dan pengeluaran operasional PSC Coffee.</p>
        </div>

        <div class="cash-date-label">
            <span>Tanggal aktif</span>
            <strong>{{ $selectedDay->work_date->locale('id')->translatedFormat('d F Y') }}</strong>
        </div>
    </div>

    @if(session('success'))
        <div class="cash-toast success" role="status" aria-live="polite">
            <span class="cash-toast-icon" aria-hidden="true">✓</span>
            <span class="cash-toast-message">{{ session('success') }}</span>
            <button type="button" class="cash-toast-close" aria-label="Tutup notifikasi">&times;</button>
        </div>
    @endif

    @if($errors->any())
        <div class="cash-toast error" role="alert" aria-live="assertive">
            <span class="cash-toast-icon" aria-hidden="true">!</span>
            <div class="cash-toast-message">
                <strong>Data belum berhasil disimpan.</strong>
                <ul>
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
            <button type="button" class="cash-toast-close" aria-label="Tutup notifikasi">&times;</button>
        </div>
    @endif

    {{-- PILIH TANGGAL --}}
    <section class="cash-panel">
        <div class="cash-section-heading">
            <div>
                <h2>Riwayat Tanggal Operasional</h2>
                <p>Pilih tanggal untuk melihat dan mengelola catatan kas.</p>
            </div>

            <form action="{{ route('kas-operasional.tanggal') }}"
                  method="POST"
                  class="cash-date-form">
                @csrf
                <input type="date"
                       name="tanggal"
                       value="{{ $selectedDay->work_date->format('Y-m-d') }}"
                       required>
                <button type="submit" class="cash-button primary">
                    Buka Tanggal
                </button>
            </form>
        </div>

        <div class="cash-day-tabs">
            @foreach($days as $day)
                <a href="{{ route('kas-operasional', ['hari' => $day->id]) }}"
                   class="cash-day-tab {{ $selectedDay->id === $day->id ? 'active' : '' }}">
                    <span>{{ $day->work_date->locale('id')->translatedFormat('l') }}</span>
                    <strong>{{ $day->work_date->locale('id')->translatedFormat('d F Y') }}</strong>
                </a>
            @endforeach
        </div>
    </section>

    {{-- RINGKASAN KAS --}}
    <section class="cash-summary-grid">

        <div class="cash-summary-card">
            <div class="cash-card-top">
                <span>Total Cash</span>
                <span class="cash-icon green"><svg viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="M7 9h5a2 2 0 0 1 0 4H9v3m0-3h4"/></svg></span>
            </div>
            <strong>{{ $formatRupiah($totalCash) }}</strong>
            <small>Otomatis dari pembayaran Cash Pesanan</small>
        </div>

        <div class="cash-summary-card">
            <div class="cash-card-top">
                <span>Total Tambahan</span>
                <span class="cash-icon blue"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 5v14M5 12h14"/></svg></span>
            </div>
            <strong>{{ $formatRupiah($totalTambahan) }}</strong>
            <small>Pemasukan tambahan pada tanggal ini</small>
        </div>

        <div class="cash-summary-card">
            <div class="cash-card-top">
                <span>Total Pengeluaran</span>
                <span class="cash-icon red"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M5 12h14"/></svg></span>
            </div>
            <strong>{{ $formatRupiah($totalPengeluaran) }}</strong>
            <small>Pengeluaran operasional pada tanggal ini</small>
        </div>

        <div class="cash-summary-card balance">
            <div class="cash-card-top">
                <span>Saldo Akhir</span>
                <span class="cash-icon dark"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M5 9h14M5 15h14"/></svg></span>
            </div>
            <strong>{{ $formatRupiah($saldoAkhir) }}</strong>
            <small>Cash + Tambahan − Pengeluaran</small>
        </div>

    </section>

    {{-- FORM TAMBAHAN DAN PENGELUARAN --}}
    <section class="cash-panel">
        <div class="cash-section-heading">
            <div>
                <h2>Tambah Catatan Kas</h2>
                <p>Masukkan pemasukan tambahan atau pengeluaran untuk tanggal aktif.</p>
            </div>
        </div>

        <form action="{{ route('kas-operasional.store') }}"
              method="POST"
              class="cash-entry-form">
            @csrf

            <input type="hidden"
                   name="order_day_id"
                   value="{{ $selectedDay->id }}">

            <div class="cash-field">
                <label for="cash-type">Jenis Catatan</label>
                <select name="type" id="cash-type" required>
                    <option value="tambahan" {{ old('type') === 'tambahan' ? 'selected' : '' }}>
                        Tambahan
                    </option>
                    <option value="pengeluaran" {{ old('type') === 'pengeluaran' ? 'selected' : '' }}>
                        Pengeluaran
                    </option>
                </select>
            </div>

            <div class="cash-field description-field">
                <label for="cash-description">Keterangan</label>
                <input type="text"
                       id="cash-description"
                       name="description"
                       value="{{ old('description') }}"
                       placeholder="Contoh: Modal tambahan, pembelian bahan..."
                       maxlength="255"
                       required>
            </div>

            <div class="cash-field amount-field">
                <label for="cash-amount">Nominal (Rp)</label>
                <input type="number"
                       id="cash-amount"
                       name="amount"
                       value="{{ old('amount') }}"
                       min="0.01"
                       step="0.01"
                       placeholder="0"
                       required>
            </div>

            <button type="submit" class="cash-button primary cash-submit">
                + Simpan Catatan
            </button>
        </form>
    </section>

    {{-- TABEL CATATAN --}}
    <section class="cash-panel">
        <div class="cash-section-heading">
            <div>
                <h2>Catatan Tambahan & Pengeluaran</h2>
                <p>
                    {{ $entries->count() }} catatan pada
                    {{ $selectedDay->work_date->translatedFormat('d F Y') }}.
                </p>
            </div>
        </div>

        <div class="cash-tables-grid">

            {{-- TABEL TAMBAHAN --}}
            <div class="cash-table-card">
                <div class="cash-table-heading">
                    <div>
                        <h3>Tambahan</h3>
                        <span>Pemasukan di luar transaksi Pesanan</span>
                    </div>
                    <strong class="positive">{{ $formatRupiah($totalTambahan) }}</strong>
                </div>

                <div class="cash-table-wrap">
                    <table class="cash-table">
                        <thead>
                            <tr>
                                <th>Keterangan</th>
                                <th>Nominal</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($entries->where('type', 'tambahan') as $entry)
                                <tr>
                                    <td>
                                        <form id="edit-cash-{{ $entry->id }}"
                                              action="{{ route('kas-operasional.update', $entry->id) }}"
                                              method="POST">
                                            @csrf
                                            @method('PUT')
                                            <input class="cash-edit-input"
                                                   type="text"
                                                   name="description"
                                                   value="{{ $entry->description }}"
                                                   maxlength="255"
                                                   required>
                                        </form>
                                    </td>
                                    <td>
                                        <input class="cash-edit-input amount-edit"
                                               type="text"
                                               inputmode="numeric"
                                               name="amount"
                                               form="edit-cash-{{ $entry->id }}"
                                               value="Rp{{ number_format((float) $entry->amount, 0, ',', '.') }}"
                                               required>
                                    </td>
                                    <td>
                                        <div class="cash-actions">
                                            <button type="submit"
                                                    form="edit-cash-{{ $entry->id }}"
                                                    class="cash-action save">
                                                Simpan
                                            </button>

                                            <form action="{{ route('kas-operasional.destroy', $entry->id) }}"
                                                  method="POST">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="cash-action delete">
                                                    Hapus
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="cash-empty">
                                        Belum ada catatan tambahan.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            {{-- TABEL PENGELUARAN --}}
            <div class="cash-table-card">
                <div class="cash-table-heading">
                    <div>
                        <h3>Pengeluaran</h3>
                        <span>Biaya operasional pada tanggal aktif</span>
                    </div>
                    <strong class="negative">{{ $formatRupiah($totalPengeluaran) }}</strong>
                </div>

                <div class="cash-table-wrap">
                    <table class="cash-table">
                        <thead>
                            <tr>
                                <th>Keterangan</th>
                                <th>Nominal</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($entries->where('type', 'pengeluaran') as $entry)
                                <tr>
                                    <td>
                                        <form id="edit-cash-{{ $entry->id }}"
                                              action="{{ route('kas-operasional.update', $entry->id) }}"
                                              method="POST">
                                            @csrf
                                            @method('PUT')
                                            <input class="cash-edit-input"
                                                   type="text"
                                                   name="description"
                                                   value="{{ $entry->description }}"
                                                   maxlength="255"
                                                   required>
                                        </form>
                                    </td>
                                    <td>
                                        <input class="cash-edit-input amount-edit"
                                               type="text"
                                               inputmode="numeric"
                                               name="amount"
                                               form="edit-cash-{{ $entry->id }}"
                                               value="Rp{{ number_format((float) $entry->amount, 0, ',', '.') }}"
                                               required>
                                    </td>
                                    <td>
                                        <div class="cash-actions">
                                            <button type="submit"
                                                    form="edit-cash-{{ $entry->id }}"
                                                    class="cash-action save">
                                                Simpan
                                            </button>

                                            <form action="{{ route('kas-operasional.destroy', $entry->id) }}"
                                                  method="POST">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="cash-action delete">
                                                    Hapus
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="cash-empty">
                                        Belum ada catatan pengeluaran.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </section>

    {{-- VISUALISASI RINGKAS --}}
    <section class="cash-panel">
        <div class="cash-section-heading">
            <div>
                <h2>Komposisi Kas Harian</h2>
                <p>Perbandingan nominal berdasarkan tanggal yang sedang dipilih.</p>
            </div>
        </div>

        <div class="cash-chart-list">
            <div class="cash-chart-row">
                <div class="cash-chart-label">
                    <span>Total Cash</span>
                    <strong>{{ $formatRupiah($totalCash) }}</strong>
                </div>
                <div class="cash-chart-track">
                    <div class="cash-chart-bar cash-bar-green"
                         style="width: {{ min(100, ((float) $totalCash / $maxBar) * 100) }}%">
                    </div>
                </div>
            </div>

            <div class="cash-chart-row">
                <div class="cash-chart-label">
                    <span>Total Tambahan</span>
                    <strong>{{ $formatRupiah($totalTambahan) }}</strong>
                </div>
                <div class="cash-chart-track">
                    <div class="cash-chart-bar cash-bar-blue"
                         style="width: {{ min(100, ((float) $totalTambahan / $maxBar) * 100) }}%">
                    </div>
                </div>
            </div>

            <div class="cash-chart-row">
                <div class="cash-chart-label">
                    <span>Total Pengeluaran</span>
                    <strong>{{ $formatRupiah($totalPengeluaran) }}</strong>
                </div>
                <div class="cash-chart-track">
                    <div class="cash-chart-bar cash-bar-red"
                         style="width: {{ min(100, ((float) $totalPengeluaran / $maxBar) * 100) }}%">
                    </div>
                </div>
            </div>
        </div>
    </section>

</div>

<script>
(function () {
    const amountInputs = document.querySelectorAll('.amount-edit');

    function digitsOnly(value) {
        return value.replace(/\D/g, '');
    }

    function formatThousands(value) {
        const digits = digitsOnly(value);
        return digits.replace(/\B(?=(\d{3})+(?!\d))/g, '.');
    }

    amountInputs.forEach(function (input) {
        input.addEventListener('focus', function () {
            input.value = digitsOnly(input.value);
        });

        input.addEventListener('input', function () {
            input.value = formatThousands(input.value);
        });

        input.addEventListener('blur', function () {
            const formatted = formatThousands(input.value);
            input.value = formatted ? 'Rp' + formatted : '';
        });
    });

    document.querySelectorAll('form[id^="edit-cash-"]').forEach(function (form) {
        form.addEventListener('submit', function () {
            const amountInput = document.querySelector(
                '.amount-edit[form="' + form.id + '"]'
            );

            if (amountInput) {
                amountInput.value = digitsOnly(amountInput.value);
            }
        });
    });
})();
</script>


<script>
document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.cash-toast').forEach(function (toast) {
        const closeToast = function () {
            toast.classList.add('is-hiding');
            window.setTimeout(function () {
                toast.remove();
            }, 300);
        };

        const closeButton = toast.querySelector('.cash-toast-close');
        if (closeButton) {
            closeButton.addEventListener('click', closeToast);
        }

        // Beri waktu lebih lama untuk membaca pesan validasi.
        window.setTimeout(closeToast, toast.classList.contains('error') ? 7000 : 4000);
    });
});
</script>

<style>

/* =========================================================
   SIKAP PSC — KAS & OPERASIONAL
   Investor Dashboard theme: forest green, soft semantic accents
   ========================================================= */
.cash-page {
    --green: #24543D;
    --green-dark: #193F2D;
    --green-deep: #142F24;
    --sage: #A9BDA9;
    --text: #F2FAF4;
    --muted: #B5CEBC;
    --line: rgba(173,220,188,.20);
    --surface: linear-gradient(145deg,#193F2D 0%,#24543D 62%,#1D4934 100%);
    --canvas: #172F26;
    width: 100%;
    color: var(--text);
    font-family: Inter, sans-serif;
    font-size: 12px;
}

.cash-page *, .cash-page *::before, .cash-page *::after { box-sizing: border-box; }

/* Animasi lembut saat halaman pertama kali dibuka */
@keyframes cashPageEnter {
    from {
        opacity: 0;
        transform: translateY(14px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}
@keyframes cashItemEnter {
    from {
        opacity: 0;
        transform: translateY(10px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}
.cash-page > .cash-heading,
.cash-page > .cash-panel,
.cash-page > .cash-summary-grid {
    animation: cashPageEnter .55s cubic-bezier(.2,.7,.25,1) both;
}
.cash-page > .cash-heading { animation-delay: .04s; }
.cash-page > .cash-panel:nth-of-type(1) { animation-delay: .10s; }
.cash-page > .cash-summary-grid { animation-delay: .16s; }
.cash-page > .cash-panel:nth-of-type(2) { animation-delay: .22s; }
.cash-page > .cash-panel:nth-of-type(3) { animation-delay: .28s; }
.cash-page > .cash-panel:nth-of-type(4) { animation-delay: .34s; }

.cash-summary-card {
    animation: cashItemEnter .48s cubic-bezier(.2,.7,.25,1) both;
}
.cash-summary-card:nth-child(1) { animation-delay: .18s; }
.cash-summary-card:nth-child(2) { animation-delay: .24s; }
.cash-summary-card:nth-child(3) { animation-delay: .30s; }
.cash-summary-card:nth-child(4) { animation-delay: .36s; }

.cash-day-tab {
    animation: cashItemEnter .4s ease both;
}
.cash-day-tab:nth-child(1) { animation-delay: .12s; }
.cash-day-tab:nth-child(2) { animation-delay: .16s; }
.cash-day-tab:nth-child(3) { animation-delay: .20s; }
.cash-day-tab:nth-child(4) { animation-delay: .24s; }
.cash-day-tab:nth-child(5) { animation-delay: .28s; }

.cash-table-card {
    animation: cashItemEnter .5s ease both;
}
.cash-table-card:nth-child(2) { animation-delay: .12s; }

.cash-chart-row {
    animation: cashItemEnter .45s ease both;
}
.cash-chart-row:nth-child(1) { animation-delay: .10s; }
.cash-chart-row:nth-child(2) { animation-delay: .17s; }
.cash-chart-row:nth-child(3) { animation-delay: .24s; }

@media (prefers-reduced-motion: reduce) {
    .cash-page *,
    .cash-page *::before,
    .cash-page *::after {
        animation-duration: .01ms !important;
        animation-delay: 0ms !important;
        transition-duration: .01ms !important;
        scroll-behavior: auto !important;
    }
}

.cash-heading {
    position: relative;
    isolation: isolate;
    overflow: hidden;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 20px;
    margin: 0 0 15px;
    padding: 20px 23px;
    min-height: 112px;
    border: 1px solid rgba(173,220,188,.24);
    border-radius: 12px;
    color: #F5FBF7;
    background:
        radial-gradient(circle at 88% 18%,rgba(139,224,176,.16),transparent 25%),
        linear-gradient(112deg,#193F2D 0%,#24543D 58%,#1D4934 100%);
    box-shadow: 0 6px 18px rgba(25,63,45,.13);
}
.cash-heading::before {
    content: "";
    position: absolute;
    z-index: -1;
    left: 0; top: 0; bottom: 0; width: 4px;
    background: linear-gradient(180deg,#D2F4DE,#78C99A);
}
.cash-heading::after {
    content: "PSC";
    position: absolute;
    z-index: -1;
    right: 24px; top: 50%;
    transform: translateY(-50%);
    color: rgba(221,248,229,.12);
    font-size: 54px; font-weight: 900; font-style: italic;
    letter-spacing: -4px; pointer-events: none;
}
.cash-heading > div, .cash-date-label { position: relative; z-index: 1; }
.cash-heading h1 {
    margin: 0 0 6px;
    color: #F5FBF7;
    font-size: clamp(20px,2vw,23px);
    line-height: 1.22;
    font-weight: 800;
    letter-spacing: -.7px;
}
.cash-heading p { margin: 0; color: #C1D8C9; font-size: 11px; line-height: 1.55; }
.cash-date-label {
    min-width: 175px;
    padding: 11px 14px;
    text-align: right;
    border: 1px solid rgba(221,248,229,.17);
    border-radius: 9px;
    background: rgba(221,248,229,.09);
}
.cash-date-label span, .cash-date-label strong { display: block; }
.cash-date-label span {
    color: #BCEBCC; font-size: 9px; font-weight: 800;
    letter-spacing: .8px; text-transform: uppercase; margin-bottom: 5px;
}
.cash-date-label strong { color: #fff; font-size: 12px; font-weight: 800; }

.cash-panel, .cash-summary-card {
    position: relative;
    background: var(--surface);
    border: 1px solid var(--line);
    border-radius: 12px;
    box-shadow: 0 5px 16px rgba(25,63,45,.12);
}
.cash-panel {
    overflow: hidden;
    padding: 15px;
    margin-bottom: 12px;
}
.cash-section-heading, .cash-card-top, .cash-table-heading, .cash-chart-label {
    display: flex; align-items: center; justify-content: space-between; gap: 12px;
}
.cash-section-heading { margin-bottom: 13px; }
.cash-section-heading h2 {
    margin: 0 0 4px; color: #F2FAF4;
    font-size: 12px; font-weight: 800; letter-spacing: -.15px;
}
.cash-section-heading p { margin: 0; color: #B5CEBC; font-size: 9px; line-height: 1.5; }

.cash-date-form { display: flex; align-items: center; gap: 7px; }
.cash-date-form input, .cash-field input, .cash-field select {
    min-width: 0; height: 34px; padding: 0 10px;
    border: 1px solid rgba(190,225,198,.22);
    border-radius: 7px;
    color: #F2FAF4;
    background: rgba(238,249,241,.09);
    font: inherit; font-size: 10px;
    outline: none; transition: .18s ease;
    color-scheme: dark;
}
.cash-date-form input:focus, .cash-field input:focus, .cash-field select:focus {
    border-color: #78D9A0;
    background: rgba(238,249,241,.13);
    box-shadow: 0 0 0 3px rgba(120,217,160,.12);
}
.cash-field select option { color: #F2FAF4; background: #193F2D; }
.cash-button {
    min-height: 34px; padding: 0 12px;
    border: 1px solid rgba(169,240,196,.25);
    border-radius: 7px;
    font-size: 10px; font-weight: 800; cursor: pointer; transition: .18s ease;
}
.cash-button.primary {
    color: #E9FFF1;
    background: linear-gradient(135deg,#28734D,#24543D);
    box-shadow: 0 4px 10px rgba(8,35,21,.18);
}
.cash-button.primary:hover {
    transform: translateY(-2px);
    border-color: rgba(190,241,207,.58);
    box-shadow: 0 8px 16px rgba(8,35,21,.25);
}

.cash-day-tabs { display: flex; flex-wrap: wrap; gap: 7px; padding-top: 2px; }
.cash-day-tab {
    min-width: 96px; padding: 8px 10px;
    display: flex; flex-direction: column; gap: 4px;
    border: 1px solid rgba(221,248,229,.12);
    border-radius: 8px;
    color: #D7E9DC; text-decoration: none;
    background: rgba(238,249,241,.07);
    transition: .18s ease;
}
.cash-day-tab:hover {
    border-color: rgba(169,240,196,.4);
    background: rgba(103,223,160,.13);
    transform: translateY(-2px);
}
.cash-day-tab span { color: #A9C5B1; font-size: 9px; font-weight: 800; text-transform: uppercase; }
.cash-day-tab strong { color: #EDF8F0; font-size: 10px; font-weight: 800; }
.cash-day-tab.active {
    color: #173F2C; border-color: #A9F0C4;
    background: linear-gradient(135deg,#A9F0C4,#6FD99B);
    box-shadow: 0 4px 12px rgba(103,223,160,.16);
}
.cash-day-tab.active span, .cash-day-tab.active strong { color: #173F2C; }

.cash-summary-grid {
    display: grid; grid-template-columns: repeat(4,minmax(0,1fr));
    gap: 9px; margin-bottom: 12px;
}
.cash-summary-card {
    --metric: #78E6A9;
    --metric-soft: rgba(120,230,169,.17);
    position: relative; isolation: isolate;
    overflow: hidden; min-width: 0;
    padding: 12px 13px 11px;
    border-color: rgba(176,225,192,.22);
    background: linear-gradient(145deg,#193F2D 0%,#24543D 58%,#2D6549 100%);
    transition: transform .22s ease,box-shadow .22s ease,border-color .22s ease;
}
.cash-summary-card::before {
    content: ""; position: absolute; z-index: -1;
    left: 0; top: 0; width: 100%; height: 3px;
    background: linear-gradient(90deg,var(--metric),rgba(255,255,255,.15));
}
.cash-summary-card::after {
    content: ""; position: absolute; z-index: -1;
    width: 115px; height: 115px; right: -42px; bottom: -58px;
    border-radius: 50%; background: var(--metric-soft);
}
.cash-summary-card:hover {
    transform: translateY(-3px);
    border-color: color-mix(in srgb,var(--metric) 45%,transparent);
    box-shadow: 0 10px 22px rgba(10,35,22,.22);
}
.cash-summary-card:nth-child(1) { --metric:#66DFA0; --metric-soft:rgba(102,223,160,.16); }
.cash-summary-card:nth-child(2) { --metric:#66D8EA; --metric-soft:rgba(102,216,234,.16); }
.cash-summary-card:nth-child(3) { --metric:#FFAA82; --metric-soft:rgba(255,170,130,.16); }
.cash-summary-card:nth-child(4) { --metric:#FFD078; --metric-soft:rgba(255,208,120,.16); }
.cash-card-top {
    position: relative; z-index: 1; margin-bottom: 9px;
    color: var(--metric); font-size: 8px; font-weight: 800;
    letter-spacing: .65px; text-transform: uppercase;
}
.cash-summary-card > strong {
    position: relative; z-index: 1; display: block; margin-bottom: 5px;
    color: #fff; font-size: clamp(15px,1.5vw,20px);
    line-height: 1.2; font-weight: 850; letter-spacing: -.5px;
    overflow-wrap: anywhere;
}
.cash-summary-card small {
    position: relative; z-index: 1; display: block;
    color: #C1D8C9; font-size: 9px; line-height: 1.5;
}
.cash-icon {
    width: 29px; height: 29px; display: grid; place-items: center;
    border-radius: 8px; color: var(--metric);
    background: var(--metric-soft);
    border: 1px solid color-mix(in srgb,var(--metric) 35%,transparent);
    box-shadow: 0 3px 10px var(--metric-soft);
}
.cash-icon svg {
    width: 16px; height: 16px; fill: none; stroke: currentColor;
    stroke-width: 1.9; stroke-linecap: round; stroke-linejoin: round;
}

.cash-entry-form {
    display: grid; grid-template-columns: 155px minmax(180px,1fr) 165px auto;
    align-items: end; gap: 10px; padding: 12px;
    border: 1px solid rgba(173,220,188,.18);
    border-radius: 9px;
    background: rgba(238,249,241,.07);
}
.cash-field { display: flex; flex-direction: column; gap: 6px; min-width: 0; }
.cash-field label { color: #C5DFCC; font-size: 9px; font-weight: 800; }
.cash-field input, .cash-field select { width: 100%; height: 35px; }
.cash-field input::placeholder { color: #8FA99A; }
.cash-submit { white-space: nowrap; }

.cash-tables-grid { display: grid; grid-template-columns: repeat(2,minmax(0,1fr)); gap: 10px; }
.cash-table-card {
    min-width: 0; overflow: hidden;
    border: 1px solid rgba(173,220,188,.20);
    border-radius: 9px;
    background: rgba(12,39,27,.22);
}
.cash-table-heading {
    min-height: 65px; padding: 11px 12px;
    border-bottom: 1px solid rgba(221,248,229,.12);
    background: rgba(238,249,241,.07);
}
.cash-table-card:nth-child(2) .cash-table-heading {
    background: rgba(240,154,120,.08);
}
.cash-table-heading h3 { margin: 0 0 4px; color: #F2FAF4; font-size: 11px; font-weight: 850; }
.cash-table-heading span { color: #B5CEBC; font-size: 9px; line-height: 1.4; }
.cash-table-heading > strong { font-size: 11px; font-weight: 900; white-space: nowrap; }
.positive { color: #8DEAB1; }
.negative { color: #FFB49A; }
.cash-table-wrap { overflow-x: auto; }
.cash-table { width: 100%; border-collapse: separate; border-spacing: 0; font-size: 10px; }
.cash-table th, .cash-table td {
    padding: 9px 10px;
    border-bottom: 1px solid rgba(221,248,229,.09);
    text-align: left; vertical-align: middle;
}
.cash-table tbody tr:last-child td { border-bottom: 0; }
.cash-table tbody tr { transition: background .15s ease; }
.cash-table tbody tr:hover { background: rgba(221,248,229,.07); }
.cash-table th {
    color: #A9C5B1; background: rgba(8,31,20,.18);
    font-size: 9px; font-weight: 850; letter-spacing: .35px; white-space: nowrap;
}
.cash-edit-input {
    width: 100%; min-width: 100px; height: 31px; padding: 0 8px;
    border: 1px solid transparent; border-radius: 6px;
    background: rgba(238,249,241,.06);
    color: #EDF8F0; font: inherit; font-size: 10px; transition: .15s ease;
}
.cash-edit-input:hover { background: rgba(238,249,241,.12); border-color: rgba(221,248,229,.12); }
.cash-edit-input:focus {
    outline: none; border-color: #78D9A0;
    background: rgba(238,249,241,.13);
    box-shadow: 0 0 0 3px rgba(120,217,160,.10);
}
.cash-edit-input.amount-edit { min-width: 100px; color: #A9F0C4; font-weight: 850; font-variant-numeric: tabular-nums; }
.cash-actions { display: flex; align-items: center; gap: 5px; white-space: nowrap; }
.cash-actions form { margin: 0; }
.cash-action {
    border: 1px solid transparent; border-radius: 6px; padding: 7px 9px;
    font-size: 9px; font-weight: 850; cursor: pointer;
    transition: .15s ease; white-space: nowrap;
}
.cash-action:hover { transform: translateY(-1px); }
.cash-action.save {
    color: #A9F0C4; background: rgba(103,223,160,.13);
    border-color: rgba(103,223,160,.18);
}
.cash-action.save:hover { background: rgba(103,223,160,.22); }
.cash-action.delete {
    color: #FFC0A3; background: rgba(240,154,120,.13);
    border-color: rgba(240,154,120,.18);
}
.cash-action.delete:hover { background: rgba(240,154,120,.22); }
.cash-empty {
    padding: 25px 10px !important;
    color: #A9C5B1; text-align: center !important; font-size: 10px;
}

.cash-chart-list { display: flex; flex-direction: column; gap: 14px; padding: 2px 1px; }
.cash-chart-label { margin-bottom: 7px; font-size: 10px; }
.cash-chart-label span { color: #C1D8C9; font-weight: 750; }
.cash-chart-label strong { color: #F2FAF4; font-size: 10px; font-weight: 850; font-variant-numeric: tabular-nums; }
.cash-chart-track {
    height: 10px; overflow: hidden; border-radius: 30px;
    background: rgba(225,245,230,.14);
    box-shadow: inset 0 1px 2px rgba(5,25,15,.12);
}
.cash-chart-bar { height: 100%; min-width: 0; border-radius: 30px; transition: width .4s ease; }
.cash-bar-green { background: linear-gradient(90deg,#42C982,#A9F0C5); box-shadow: 0 0 10px rgba(103,223,160,.18); }
.cash-bar-blue { background: linear-gradient(90deg,#35BBD0,#A7F0F7); box-shadow: 0 0 10px rgba(102,216,234,.15); }
.cash-bar-red { background: linear-gradient(90deg,#D9785E,#FFC09E); box-shadow: 0 0 10px rgba(240,154,120,.14); }

.cash-toast {
    position: fixed;
    top: 22px;
    right: 24px;
    z-index: 9999;
    display: flex;
    align-items: flex-start;
    gap: 10px;
    width: max-content;
    max-width: min(390px, calc(100vw - 32px));
    padding: 12px 13px;
    border-radius: 11px;
    font-size: 11px;
    line-height: 1.5;
    box-shadow: 0 12px 35px rgba(0, 18, 10, .32);
    backdrop-filter: blur(12px);
    -webkit-backdrop-filter: blur(12px);
    opacity: 1;
    transform: translateY(0);
    transition: opacity .3s ease, transform .3s ease;
}
.cash-toast.success {
    color: #C8F8D9;
    background: rgba(25, 72, 49, .97);
    border: 1px solid rgba(103,223,160,.42);
}
.cash-toast.error {
    color: #FFD0BC;
    background: rgba(82, 43, 34, .97);
    border: 1px solid rgba(240,154,120,.42);
}
.cash-toast-icon {
    display: grid;
    place-items: center;
    flex: 0 0 21px;
    width: 21px;
    height: 21px;
    border-radius: 50%;
    font-size: 12px;
    font-weight: 900;
    background: rgba(103,223,160,.17);
    color: #8FE5AF;
}
.cash-toast.error .cash-toast-icon {
    color: #FFB18E;
    background: rgba(240,154,120,.18);
}
.cash-toast-message { flex: 1; min-width: 0; }
.cash-toast-message ul { margin: 5px 0 0; padding-left: 17px; }
.cash-toast-close {
    flex: 0 0 auto;
    border: 0;
    padding: 0 2px;
    margin: -3px -2px 0 3px;
    background: transparent;
    color: inherit;
    opacity: .7;
    font-size: 20px;
    line-height: 1;
    cursor: pointer;
}
.cash-toast-close:hover { opacity: 1; }
.cash-toast.is-hiding {
    opacity: 0;
    transform: translateY(-8px);
    pointer-events: none;
}
@media (max-width: 560px) {
    .cash-toast { top: 12px; right: 12px; }
}

@media (max-width: 1150px) {
    .cash-summary-grid { grid-template-columns: repeat(2,minmax(0,1fr)); }
    .cash-entry-form { grid-template-columns: repeat(2,minmax(0,1fr)); }
    .cash-submit { width: 100%; }
}
@media (max-width: 780px) {
    .cash-heading, .cash-section-heading { align-items: flex-start; flex-direction: column; }
    .cash-date-label { width: 100%; text-align: left; }
    .cash-date-form { width: 100%; flex-wrap: wrap; }
    .cash-date-form input { flex: 1; min-width: 150px; }
    .cash-tables-grid { grid-template-columns: 1fr; }
    .cash-panel { padding: 13px; }
}
@media (max-width: 560px) {
    .cash-heading { padding: 17px 16px; border-radius: 10px; }
    .cash-heading h1 { font-size: 18px; }
    .cash-heading:after { right: 13px; font-size: 39px; }
    .cash-summary-grid, .cash-entry-form { grid-template-columns: 1fr; }
    .cash-summary-card { padding: 11px; }
    .cash-summary-card > strong { font-size: 18px; }
    .cash-day-tab { min-width: calc(50% - 5px); }
    .cash-date-form button { width: 100%; }
    .cash-table th, .cash-table td { padding: 8px 7px; }
    .cash-actions { gap: 4px; }
    .cash-action { padding: 6px 7px; }
}



/* =========================================================
   CATATAN TAMBAHAN & PENGELUARAN — PEMBEDA WARNA
   Hanya mengubah tampilan dua kartu tabel, tanpa mengubah fungsi.
   ========================================================= */

/* Kartu pemasukan: hijau terang dan kontras */
.cash-tables-grid > .cash-table-card:first-child {
    background: #F0FAF3;
    border: 1px solid #A8DDB9;
    box-shadow: 0 5px 16px rgba(25, 92, 54, .10);
}
.cash-tables-grid > .cash-table-card:first-child .cash-table-heading {
    background: linear-gradient(115deg, #D8F3E1 0%, #ECF9F0 100%);
    border-bottom: 1px solid #B9E3C6;
}
.cash-tables-grid > .cash-table-card:first-child .cash-table-heading h3 {
    color: #176338;
}
.cash-tables-grid > .cash-table-card:first-child .cash-table-heading span {
    color: #477B59;
}
.cash-tables-grid > .cash-table-card:first-child .cash-table-heading > strong,
.cash-tables-grid > .cash-table-card:first-child .positive {
    color: #087A3C;
}
.cash-tables-grid > .cash-table-card:first-child .cash-table th {
    color: #176338;
    background: #DDF2E3;
    border-bottom-color: #C5E6CE;
}
.cash-tables-grid > .cash-table-card:first-child .cash-table td {
    color: #244B32;
    border-bottom-color: #D7EBDD;
}
.cash-tables-grid > .cash-table-card:first-child .cash-table tbody tr:hover {
    background: #E3F5E8;
}
.cash-tables-grid > .cash-table-card:first-child .cash-edit-input {
    color: #214B30;
    background: #FFFFFF;
    border-color: #C5E3CD;
}
.cash-tables-grid > .cash-table-card:first-child .cash-edit-input.amount-edit {
    color: #087A3C;
    font-weight: 850;
}
.cash-tables-grid > .cash-table-card:first-child .cash-edit-input:focus {
    border-color: #36A866;
    background: #FFFFFF;
    box-shadow: 0 0 0 3px rgba(54,168,102,.14);
}
.cash-tables-grid > .cash-table-card:first-child .cash-action.save {
    color: #FFFFFF;
    background: #21864B;
    border-color: #21864B;
}
.cash-tables-grid > .cash-table-card:first-child .cash-action.save:hover {
    background: #176B3A;
}
.cash-tables-grid > .cash-table-card:first-child .cash-action.delete {
    color: #A33B35;
    background: #FCEAE8;
    border-color: #F2C7C2;
}
.cash-tables-grid > .cash-table-card:first-child .cash-action.delete:hover {
    background: #F8D9D5;
}
.cash-tables-grid > .cash-table-card:first-child .cash-empty {
    color: #578064;
}

/* Kartu pengeluaran: merah muda lembut dan kontras */
.cash-tables-grid > .cash-table-card:nth-child(2) {
    background: #FFF5F3;
    border: 1px solid #F0BDB5;
    box-shadow: 0 5px 16px rgba(133, 48, 39, .09);
}
.cash-tables-grid > .cash-table-card:nth-child(2) .cash-table-heading {
    background: linear-gradient(115deg, #FBE0DC 0%, #FFF1EE 100%);
    border-bottom: 1px solid #F1C8C2;
}
.cash-tables-grid > .cash-table-card:nth-child(2) .cash-table-heading h3 {
    color: #9D302B;
}
.cash-tables-grid > .cash-table-card:nth-child(2) .cash-table-heading span {
    color: #A85C55;
}
.cash-tables-grid > .cash-table-card:nth-child(2) .cash-table-heading > strong,
.cash-tables-grid > .cash-table-card:nth-child(2) .negative {
    color: #C43D35;
}
.cash-tables-grid > .cash-table-card:nth-child(2) .cash-table th {
    color: #96352F;
    background: #F9E2DE;
    border-bottom-color: #F0CBC5;
}
.cash-tables-grid > .cash-table-card:nth-child(2) .cash-table td {
    color: #65312D;
    border-bottom-color: #F3DCD8;
}
.cash-tables-grid > .cash-table-card:nth-child(2) .cash-table tbody tr:hover {
    background: #FCEAE7;
}
.cash-tables-grid > .cash-table-card:nth-child(2) .cash-edit-input {
    color: #65312D;
    background: #FFFFFF;
    border-color: #EFCFCB;
}
.cash-tables-grid > .cash-table-card:nth-child(2) .cash-edit-input.amount-edit {
    color: #C43D35;
    font-weight: 850;
}
.cash-tables-grid > .cash-table-card:nth-child(2) .cash-edit-input:focus {
    border-color: #D96B60;
    background: #FFFFFF;
    box-shadow: 0 0 0 3px rgba(217,107,96,.13);
}
.cash-tables-grid > .cash-table-card:nth-child(2) .cash-action.save {
    color: #FFFFFF;
    background: #B94A40;
    border-color: #B94A40;
}
.cash-tables-grid > .cash-table-card:nth-child(2) .cash-action.save:hover {
    background: #96372F;
}
.cash-tables-grid > .cash-table-card:nth-child(2) .cash-action.delete {
    color: #FFFFFF;
    background: #D34C43;
    border-color: #D34C43;
}
.cash-tables-grid > .cash-table-card:nth-child(2) .cash-action.delete:hover {
    background: #B93831;
}
.cash-tables-grid > .cash-table-card:nth-child(2) .cash-empty {
    color: #A7655E;
}

/* Transisi halus dan keterbacaan tabel */
.cash-tables-grid .cash-table-card {
    transition: transform .2s ease, box-shadow .2s ease;
}
.cash-tables-grid .cash-table-card:hover {
    transform: translateY(-2px);
}
.cash-tables-grid .cash-table th {
    font-size: 9px;
    font-weight: 900;
}
.cash-tables-grid .cash-table td {
    font-size: 10px;
}
@media (prefers-reduced-motion: reduce) {
    .cash-tables-grid .cash-table-card {
        transition: none;
    }
}

</style>
@endsection
