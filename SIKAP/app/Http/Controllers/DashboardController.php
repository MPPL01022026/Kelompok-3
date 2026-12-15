<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use Carbon\CarbonPeriod;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        // Filter bulan dan tahun.
        $bulan = (int) $request->input('bulan', now()->month);
        $tahun = (int) $request->input('tahun', now()->year);

        if ($bulan < 1 || $bulan > 12 || $tahun < 2020 || $tahun > 2100) {
            abort(404);
        }

        $namaBulan = [
            1 => 'Januari',
            2 => 'Februari',
            3 => 'Maret',
            4 => 'April',
            5 => 'Mei',
            6 => 'Juni',
            7 => 'Juli',
            8 => 'Agustus',
            9 => 'September',
            10 => 'Oktober',
            11 => 'November',
            12 => 'Desember',
        ];

        $awalBulan = Carbon::createFromDate($tahun, $bulan, 1)->startOfMonth();
        $akhirBulan = $awalBulan->copy()->endOfMonth();

        // Daftar tanggal dalam bulan terpilih.
        $tanggal = collect(
            CarbonPeriod::create($awalBulan, $akhirBulan)
        )->map(fn ($date) => $date->toDateString());

        // Grafik penjualan berdasarkan seluruh pesanan.
        $penjualanHarian = DB::table('order_items')
            ->join('orders', 'orders.id', '=', 'order_items.order_id')
            ->join('order_days', 'order_days.id', '=', 'orders.order_day_id')
            ->whereBetween('order_days.work_date', [
                $awalBulan->toDateString(),
                $akhirBulan->toDateString()
            ])
            ->selectRaw('order_days.work_date as tanggal')
            ->selectRaw('SUM(order_items.unit_price * order_items.quantity) as total')
            ->groupBy('order_days.work_date')
            ->pluck('total', 'tanggal');

        // Grafik pengeluaran harian.
        $pengeluaranHarian = DB::table('cash_entries')
            ->join('order_days', 'order_days.id', '=', 'cash_entries.order_day_id')
            ->where('cash_entries.type', 'pengeluaran')
            ->whereBetween('order_days.work_date', [
                $awalBulan->toDateString(),
                $akhirBulan->toDateString()
            ])
            ->selectRaw('order_days.work_date as tanggal')
            ->selectRaw('SUM(cash_entries.amount) as total')
            ->groupBy('order_days.work_date')
            ->pluck('total', 'tanggal');

        // Pembayaran Cash dan QRIS harian.
        $pembayaranHarian = DB::table('payments')
            ->join('orders', 'orders.id', '=', 'payments.order_id')
            ->join('order_days', 'order_days.id', '=', 'orders.order_day_id')
            ->whereBetween('order_days.work_date', [
                $awalBulan->toDateString(),
                $akhirBulan->toDateString()
            ])
            ->selectRaw('order_days.work_date as tanggal')
            ->selectRaw("
                SUM(
                    CASE
                        WHEN LOWER(payments.payment_method) = 'cash'
                        THEN payments.amount
                        ELSE 0
                    END
                ) as cash
            ")
            ->selectRaw("
                SUM(
                    CASE
                        WHEN LOWER(payments.payment_method) = 'qris'
                        THEN payments.amount
                        ELSE 0
                    END
                ) as qris
            ")
            ->groupBy('order_days.work_date')
            ->get()
            ->keyBy('tanggal');

        // Top 5 menu terlaris berdasarkan seluruh pesanan.
        $menuTerlaris = DB::table('order_items')
            ->join('orders', 'orders.id', '=', 'order_items.order_id')
            ->join('order_days', 'order_days.id', '=', 'orders.order_day_id')
            ->whereBetween('order_days.work_date', [
                $awalBulan->toDateString(),
                $akhirBulan->toDateString()
            ])
            ->select('order_items.menu_name')
            ->selectRaw('SUM(order_items.quantity) as total_terjual')
            ->groupBy('order_items.menu_name')
            ->orderByDesc('total_terjual')
            ->limit(5)
            ->get();

        // Jumlah penjualan setiap menu berdasarkan ID menu.
        $penjualanMenu = DB::table('order_items')
            ->join('orders', 'orders.id', '=', 'order_items.order_id')
            ->join('order_days', 'order_days.id', '=', 'orders.order_day_id')
            ->whereBetween('order_days.work_date', [
                $awalBulan->toDateString(),
                $akhirBulan->toDateString()
            ])
            ->whereNotNull('order_items.menu_id')
            ->select('order_items.menu_id')
            ->selectRaw('SUM(order_items.quantity) as total_terjual')
            ->groupBy('order_items.menu_id');

        // Top 5 menu paling sedikit terjual, termasuk nol penjualan.
        $menuTidakTerlaris = Menu::query()
            ->leftJoinSub($penjualanMenu, 'penjualan', function ($join) {
                $join->on('menus.id', '=', 'penjualan.menu_id');
            })
            ->select(
                'menus.nama_menu',
                DB::raw('COALESCE(penjualan.total_terjual, 0) as total_terjual')
            )
            ->orderBy('total_terjual')
            ->limit(5)
            ->get();

        // Mengisi tanggal tanpa transaksi dengan nilai nol.
        $grafikPenjualan = $tanggal->map(
            fn ($date) => (float) ($penjualanHarian[$date] ?? 0)
        );

        $grafikPengeluaran = $tanggal->map(
            fn ($date) => (float) ($pengeluaranHarian[$date] ?? 0)
        );

        $grafikCash = $tanggal->map(
            fn ($date) => (float) ($pembayaranHarian[$date]->cash ?? 0)
        );

        $grafikQris = $tanggal->map(
            fn ($date) => (float) ($pembayaranHarian[$date]->qris ?? 0)
        );

        // Total ringkasan periode.
        $totalPenjualan = $grafikPenjualan->sum();
        $totalPengeluaran = $grafikPengeluaran->sum();
        $totalCash = $grafikCash->sum();
        $totalQris = $grafikQris->sum();

        // Kirim seluruh data ke Dashboard.
        return view('dashboard', compact(
            'bulan',
            'tahun',
            'namaBulan',
            'tanggal',
            'grafikPenjualan',
            'grafikPengeluaran',
            'grafikCash',
            'grafikQris',
            'menuTerlaris',
            'menuTidakTerlaris',
            'totalPenjualan',
            'totalPengeluaran',
            'totalCash',
            'totalQris'
        ));
    }
}
