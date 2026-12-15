<?php

namespace App\Http\Controllers;

use App\Models\CashEntry;
use App\Models\OrderDay;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    /**
     * Menampilkan riwayat hari operasional yang tersedia.
     */
    public function index()
    {
        $days = OrderDay::query()
            ->withCount('orders')
            ->orderByDesc('work_date')
            ->get();

        return view('laporan', compact('days'));
    }

    /**
     * Membuat dan mengunduh laporan PDF untuk satu hari operasional.
     */
    public function download(Request $request, OrderDay $orderDay)
    {
        $validated = $request->validate([
            'staff_names' => ['required', 'string', 'max:1000'],
        ], [
            'staff_names.required' => 'Nama karyawan yang bertugas wajib diisi.',
            'staff_names.max' => 'Daftar nama karyawan terlalu panjang.',
        ]);

        $staffNames = collect(preg_split('/[\r\n,]+/', $validated['staff_names']))
            ->map(fn ($name) => trim($name))
            ->filter()
            ->unique()
            ->values();

        if ($staffNames->isEmpty()) {
            return back()
                ->withErrors(['staff_names' => 'Masukkan minimal satu nama karyawan.'])
                ->withInput();
        }

        $orders = $orderDay->orders()
            ->with(['items.paymentDetails', 'payments.details'])
            ->get();

        $totalSales = 0;
        $unpaidAmount = 0;
        $cashTotal = 0;
        $qrisTotal = 0;

        foreach ($orders as $order) {
            foreach ($order->items as $item) {
                $quantity = (int) $item->quantity;
                $paidQuantity = (int) $item->paymentDetails->sum('quantity_paid');
                $remainingQuantity = max(0, $quantity - $paidQuantity);
                $unitPrice = (float) $item->unit_price;

                $totalSales += $unitPrice * $quantity;
                $unpaidAmount += $unitPrice * $remainingQuantity;
            }

            foreach ($order->payments as $payment) {
                $amount = (float) $payment->details->sum('amount');
                $method = strtolower((string) $payment->payment_method);

                if ($method === 'cash') {
                    $cashTotal += $amount;
                } elseif ($method === 'qris') {
                    $qrisTotal += $amount;
                }
            }
        }

        $entries = CashEntry::query()
            ->where('order_day_id', $orderDay->id)
            ->orderBy('created_at')
            ->get();

        $additionalEntries = $entries
            ->where('type', 'tambahan')
            ->values();

        $expenseEntries = $entries
            ->where('type', 'pengeluaran')
            ->values();

        $totalAdditional = (float) $additionalEntries->sum('amount');
        $totalExpenses = (float) $expenseEntries->sum('amount');

        $netSales = $cashTotal + $qrisTotal + $totalAdditional - $totalExpenses;

        $pdf = Pdf::loadView('pdf.laporan', [
            'orderDay' => $orderDay,
            'staffNames' => $staffNames,
            'totalSales' => $totalSales,
            'cashTotal' => $cashTotal,
            'qrisTotal' => $qrisTotal,
            'unpaidAmount' => $unpaidAmount,
            'additionalEntries' => $additionalEntries,
            'expenseEntries' => $expenseEntries,
            'totalAdditional' => $totalAdditional,
            'totalExpenses' => $totalExpenses,
            'netSales' => $netSales,
            'totalOrders' => $orders->count(),
            'logoPath' => public_path('images/logo-psc.png'),
        ])->setPaper('a4', 'portrait');

        $filename = 'Laporan-PSC-Coffee-' . $orderDay->work_date->format('Y-m-d') . '.pdf';

        return $pdf->download($filename);
    }
}
