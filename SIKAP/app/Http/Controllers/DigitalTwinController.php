<?php

namespace App\Http\Controllers;

use App\Models\DigitalTwinTable;
use Illuminate\Http\Request;

class DigitalTwinController extends Controller
{
    public function index()
    {
        $tables = DigitalTwinTable::orderByRaw(
            "CASE WHEN area = 'Indoor' THEN 1 ELSE 2 END"
        )->orderBy('code')->get();

        $tableData = $tables->map(function ($table) {
            return [
                'code' => $table->code,
                'name' => $table->name,
                'area' => $table->area,
                'type' => $table->table_type,
                'seats' => $table->seats,
                'status' => $table->status,
            ];
        })->values();

        $statusCounts = [
            'available' => $tables->where('status', 'available')->count(),
            'occupied' => $tables->where('status', 'occupied')->count(),
            'reserved' => $tables->where('status', 'reserved')->count(),
            'dirty' => $tables->where('status', 'dirty')->count(),
            'inactive' => $tables->where('status', 'inactive')->count(),
        ];

        $summary = [
            'total' => $tables->count(),
            'seats' => $tables->sum('seats'),
            'indoor' => $tables->where('area', 'Indoor')->count(),
            'outdoor' => $tables->where('area', 'Outdoor')->count(),
        ];

        return view('digital-twin', compact(
            'tables',
            'tableData',
            'statusCounts',
            'summary'
        ));
    }
public function updateStatus(Request $request, string $code)
{
    $validated = $request->validate([
        'status' => 'required|in:available,occupied,reserved,dirty,inactive',
    ]);

    $table = DigitalTwinTable::where('code', $code)->firstOrFail();

    $table->update([
        'status' => $validated['status'],
    ]);

    return response()->json([
        'success' => true,
        'message' => 'Status meja berhasil diperbarui.',
        'status' => $table->status,
    ]);
}

}
