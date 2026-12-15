<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan PSC Coffee</title>
    <style>
        @page { margin: 30px 38px 35px; }
        body { font-family: DejaVu Sans, sans-serif; color: #26323A; font-size: 10px; }
        .header { text-align: center; border-bottom: 2px solid #24543D; padding-bottom: 12px; }
        .logo { max-height: 62px; max-width: 150px; margin-bottom: 5px; }
        .brand { color: #24543D; font-size: 18px; font-weight: bold; margin: 0; }
        .subtitle { color: #66736a; font-size: 9px; margin-top: 4px; }
        .date { margin-top: 9px; font-size: 11px; font-weight: bold; }
        .staff { margin: 13px 0 16px; padding: 9px 11px; background: #f2f6f2; }
        .staff strong { display: block; margin-bottom: 5px; color: #24543D; }
        .section-title { margin: 16px 0 7px; color: #24543D; font-size: 11px; font-weight: bold; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #dce4dc; padding: 7px 8px; }
        th { background: #f0f4f0; text-align: left; }
        .amount { text-align: right; white-space: nowrap; }
        .summary td { padding: 8px; }
        .summary .total { background: #edf4ee; font-weight: bold; font-size: 12px; }
        .summary .net { background: #24543D; color: #fff; font-weight: bold; font-size: 12px; }
        .muted { color: #718078; }
        .empty { color: #87928a; font-style: italic; }
        .signature { width: 230px; margin: 45px 0 0 auto; text-align: center; }
        .signature-space { height: 65px; }
        .signature-line { border-top: 1px solid #26323A; padding-top: 6px; font-weight: bold; }
        .footer { margin-top: 25px; text-align: center; color: #87928a; font-size: 8px; }
    </style>
</head>
<body>
    <div class="header">
        @if (is_file($logoPath))
            <img class="logo" src="{{ $logoPath }}" alt="Logo PSC Coffee">
        @endif
        <p class="brand">PSC COFFEE</p>
        <div class="subtitle">Laporan Penjualan dan Operasional</div>
        <div class="date">
            {{ $orderDay->work_date->translatedFormat('l, d F Y') }}
        </div>
    </div>

    <div class="staff">
        <strong>Karyawan yang Bertugas</strong>
        {{ $staffNames->implode(', ') }}
    </div>

    <div class="section-title">Ringkasan Penjualan</div>
    <table class="summary">
        <tr>
            <td>Total Penjualan</td>
            <td class="amount">Rp {{ number_format($totalSales, 0, ',', '.') }}</td>
        </tr>
        <tr>
            <td>Pembayaran Cash</td>
            <td class="amount">Rp {{ number_format($cashTotal, 0, ',', '.') }}</td>
        </tr>
        <tr>
            <td>Pembayaran QRIS</td>
            <td class="amount">Rp {{ number_format($qrisTotal, 0, ',', '.') }}</td>
        </tr>
        @if ($unpaidAmount > 0)
            <tr>
                <td>Belum Dibayar</td>
                <td class="amount">Rp {{ number_format($unpaidAmount, 0, ',', '.') }}</td>
            </tr>
        @endif
        <tr>
            <td>Jumlah Pesanan</td>
            <td class="amount">{{ $totalOrders }}</td>
        </tr>
    </table>

    <div class="section-title">Rincian Pengeluaran</div>
    <table>
        <thead>
            <tr>
                <th style="width: 8%;">No.</th>
                <th>Keterangan</th>
                <th class="amount" style="width: 30%;">Jumlah</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($expenseEntries as $entry)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $entry->description }}</td>
                    <td class="amount">Rp {{ number_format((float) $entry->amount, 0, ',', '.') }}</td>
                </tr>
            @empty
                <tr><td colspan="3" class="empty">Tidak ada pengeluaran.</td></tr>
            @endforelse
            <tr>
                <th colspan="2">Total Pengeluaran</th>
                <th class="amount">Rp {{ number_format($totalExpenses, 0, ',', '.') }}</th>
            </tr>
        </tbody>
    </table>

    <div class="section-title">Rincian Tambahan Pemasukan</div>
    <table>
        <thead>
            <tr>
                <th style="width: 8%;">No.</th>
                <th>Keterangan</th>
                <th class="amount" style="width: 30%;">Jumlah</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($additionalEntries as $entry)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $entry->description }}</td>
                    <td class="amount">Rp {{ number_format((float) $entry->amount, 0, ',', '.') }}</td>
                </tr>
            @empty
                <tr><td colspan="3" class="empty">Tidak ada tambahan pemasukan.</td></tr>
            @endforelse
            <tr>
                <th colspan="2">Total Tambahan Pemasukan</th>
                <th class="amount">Rp {{ number_format($totalAdditional, 0, ',', '.') }}</th>
            </tr>
        </tbody>
    </table>

    <div class="section-title">Perhitungan Akhir</div>
    <table class="summary">
        <tr>
            <td>Cash + QRIS</td>
            <td class="amount">Rp {{ number_format($cashTotal + $qrisTotal, 0, ',', '.') }}</td>
        </tr>
        <tr>
            <td>Tambahan Pemasukan</td>
            <td class="amount">Rp {{ number_format($totalAdditional, 0, ',', '.') }}</td>
        </tr>
        <tr>
            <td>Pengeluaran</td>
            <td class="amount">- Rp {{ number_format($totalExpenses, 0, ',', '.') }}</td>
        </tr>
        <tr class="net">
            <td>Penjualan Bersih / Uang Diterima</td>
            <td class="amount">Rp {{ number_format($netSales, 0, ',', '.') }}</td>
        </tr>
    </table>

    <div class="signature">
        <div>Mengesahkan,</div>
        <div class="signature-space"></div>
        <div class="signature-line">Manager PSC Coffee</div>
    </div>

    <div class="footer">Dokumen laporan operasional PSC Coffee.</div>
</body>
</html>
