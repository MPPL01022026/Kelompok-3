<?php

namespace App\Http\Controllers;

use App\Models\CashEntry;
use App\Models\OrderDay;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CashOperasionalController extends Controller
{
    public function index(Request $request)
    {
        // Pastikan tanggal hari ini tersedia.
        $today = OrderDay::firstOrCreate([
            'work_date' => today()->toDateString(),
        ]);

        // Pilih tanggal berdasarkan tab yang diklik.
        $selectedDay = $request->filled('hari')
            ? OrderDay::findOrFail($request->hari)
            : $today;

        // Daftar tanggal operasional yang sudah tersedia.
        $days = OrderDay::orderByDesc('work_date')->get();

        // Ambil catatan tambahan dan pengeluaran.
        $entries = CashEntry::where('order_day_id', $selectedDay->id)
            ->orderByDesc('created_at')
            ->get();

        // Total pembayaran Cash dari transaksi Pesanan.
        $totalCash = Payment::where('payment_method', 'cash')
            ->whereHas('order', function ($query) use ($selectedDay) {
                $query->where('order_day_id', $selectedDay->id);
            })
            ->sum('amount');

        // Total tambahan manual.
        $totalTambahan = $entries
            ->where('type', 'tambahan')
            ->sum('amount');

        // Total pengeluaran manual.
        $totalPengeluaran = $entries
            ->where('type', 'pengeluaran')
            ->sum('amount');

        // Perhitungan saldo akhir.
        $saldoAkhir = $totalCash
            + $totalTambahan
            - $totalPengeluaran;

        return view('kas-operasional', compact(
            'days',
            'selectedDay',
            'entries',
            'totalCash',
            'totalTambahan',
            'totalPengeluaran',
            'saldoAkhir'
        ));
    }

    /**
     * Membuat atau membuka tanggal operasional.
     */
    public function selectDate(Request $request)
    {
        $data = $request->validate([
            'tanggal' => 'required|date',
        ]);

        $day = OrderDay::firstOrCreate([
            'work_date' => $data['tanggal'],
        ]);

        return redirect()->route('kas-operasional', [
            'hari' => $day->id,
        ]);
    }

    /**
     * Menyimpan tambahan atau pengeluaran.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'order_day_id' => 'required|exists:order_days,id',
            'type' => 'required|in:tambahan,pengeluaran',
            'description' => 'required|string|max:255',
            'amount' => 'required|numeric|min:0.01|max:9999999999.99',
        ]);

        CashEntry::create($data);

        return redirect()->route('kas-operasional', [
            'hari' => $data['order_day_id'],
        ])->with('success', 'Catatan kas berhasil ditambahkan.');
    }

    /**
     * Memperbarui catatan.
     */
    public function update(Request $request, CashEntry $entry)
    {
        $data = $request->validate([
            'description' => 'required|string|max:255',
            'amount' => 'required|numeric|min:0.01|max:9999999999.99',
        ]);

        $entry->update($data);

        return redirect()->route('kas-operasional', [
            'hari' => $entry->order_day_id,
        ])->with('success', 'Catatan kas berhasil diperbarui.');
    }

    /**
     * Menghapus catatan.
     */
    public function destroy(CashEntry $entry)
    {
        $dayId = $entry->order_day_id;

        $entry->delete();

        return redirect()->route('kas-operasional', [
            'hari' => $dayId,
        ])->with('success', 'Catatan kas berhasil dihapus.');
    }
}
