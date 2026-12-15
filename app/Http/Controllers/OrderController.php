<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use App\Models\Order;
use App\Services\OrderService;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class OrderController extends Controller
{
    protected OrderService $orderService;

    public function __construct(OrderService $orderService)
    {
        $this->orderService = $orderService;
    }

    public function index(Request $request)
    {
        $today = $this->orderService->getOrCreateToday();

        $selectedDay = $request->filled('hari')
            ? $this->orderService->getDay((int) $request->hari)
            : $today;

        $orders = $this->orderService->getAll([
            'order_day_id' => $selectedDay->id,
            'search' => $request->search,
            'order_status' => $request->order_status,
        ]);

        $days = $this->orderService->getDays();
        $daySummary = $this->orderService->getDaySummary($selectedDay->id);

        $menus = Menu::where('status', true)
            ->orderBy('kategori')
            ->orderBy('nama_menu')
            ->get();

        $menuCategories = $menus->groupBy(function ($menu) {
            return $menu->kategori ?: 'Lainnya';
        });

        $paymentSummaries = [];
        $itemPaymentSummaries = [];

        foreach ($orders as $order) {
            $paymentSummaries[$order->id] = $this->orderService->getPaymentSummary($order);

            foreach ($order->items as $item) {
                $itemPaymentSummaries[$item->id] = $this->orderService->getItemPaymentSummary($item);
            }
        }

        return view('pesanan', compact(
            'orders',
            'menus',
            'menuCategories',
            'days',
            'selectedDay',
            'daySummary',
            'paymentSummaries',
            'itemPaymentSummaries'
        ));
    }

    public function createToday()
    {
        $day = $this->orderService->getOrCreateToday();
        return redirect()->route('pesanan.index', ['hari' => $day->id]);
    }

    public function show(Order $pesanan)
    {
        return response()->json($this->orderService->getById($pesanan->id));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'order_day_id' => 'required|exists:order_days,id',
            'customer_name' => 'nullable|string|max:100',
            'table_number' => 'nullable|string|max:20',
            'notes' => 'nullable|string',
            'items' => 'required|array|min:1',
            'items.*.menu_id' => 'required|exists:menus,id',
            'items.*.quantity' => 'required|integer|min:1',
            'items.*.notes' => 'nullable|string',
        ]);

        $order = $this->orderService->create($data);

        return redirect()->route('pesanan.index', ['hari' => $order->order_day_id])
            ->with('success', 'Pesanan berhasil dibuat.');
    }

    public function update(Request $request, Order $pesanan)
    {
        $this->authorizeProtectedAction($request, $pesanan);

        $data = $request->validate([
            'customer_name' => 'nullable|string|max:100',
            'notes' => 'nullable|string',
            'items' => 'required|array|min:1',
            'items.*.id' => 'nullable|integer',
            'items.*.menu_id' => 'required|integer|exists:menus,id',
            'items.*.quantity' => 'required|integer|min:1',
            'items.*.notes' => 'nullable|string',
            'items.*.paid_quantity' => 'nullable|integer|min:0',
            'items.*.payment_method' => 'nullable|in:cash,qris',
        ]);

        foreach ($data['items'] as $index => $item) {
            if ((int) ($item['paid_quantity'] ?? 0) > 0 && empty($item['payment_method'])) {
                throw ValidationException::withMessages([
                    "items.{$index}.payment_method" => 'Pilih metode pembayaran untuk menu yang sudah dibayar.',
                ]);
            }
        }

        $this->orderService->update($pesanan, $data);

        return redirect()->route('pesanan.index', ['hari' => $pesanan->order_day_id])
            ->with('success', 'Pesanan berhasil diperbarui.');
    }

    public function updateStatus(Request $request, Order $pesanan)
    {
        $data = $request->validate(['order_status' => 'required|in:dibuat,sudah_diantar']);
        $this->orderService->updateStatus($pesanan, $data['order_status']);
        return back()->with('success', 'Status pesanan berhasil diperbarui.');
    }

    public function recordPayment(Request $request, Order $pesanan)
    {
        $data = $request->validate([
            'payment_method' => 'required|in:cash,qris',
            'items' => 'required|array|min:1',
            'items.*.order_item_id' => 'required|exists:order_items,id',
            'items.*.quantity_paid' => 'required|integer|min:1',
            'notes' => 'nullable|string',
        ]);

        $this->orderService->recordPayment($pesanan, $data);
        return back()->with('success', 'Pembayaran berhasil dicatat.');
    }

    public function destroy(Request $request, Order $pesanan)
    {
        $this->authorizeProtectedAction($request, $pesanan);
        $dayId = $pesanan->order_day_id;
        $this->orderService->delete($pesanan);

        return redirect()->route('pesanan.index', ['hari' => $dayId])
            ->with('success', 'Pesanan berhasil dihapus.');
    }

    public function activities(Order $pesanan)
    {
        return response()->json($pesanan->activities()->latest()->get());
    }

    /** PIN hanya wajib jika pesanan memiliki catatan pembayaran. */
    private function authorizeProtectedAction(Request $request, Order $order): void
    {
        if (!$this->orderService->hasPayment($order)) {
            return;
        }

        $configuredPin = (string) config('sikap.order_protection_pin', '');
        $submittedPin = (string) $request->input('protection_pin', '');

        if ($configuredPin === '' || $submittedPin === '' || !hash_equals($configuredPin, $submittedPin)) {
            throw ValidationException::withMessages([
                'protection_pin' => 'PIN perlindungan salah atau belum dikonfigurasi. Proses dibatalkan.',
            ]);
        }
    }
}
