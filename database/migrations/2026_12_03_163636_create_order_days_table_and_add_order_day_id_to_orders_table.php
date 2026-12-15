
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Carbon;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('order_days', function (Blueprint $table) {
            $table->id();
            $table->date('work_date')->unique();
            $table->timestamps();
        });

        Schema::table('orders', function (Blueprint $table) {
            $table->foreignId('order_day_id')
                ->nullable()
                ->after('id')
                ->constrained('order_days')
                ->nullOnDelete();
        });

        // Buat lembar harian untuk tanggal yang sudah memiliki pesanan.
        $dates = DB::table('orders')
            ->selectRaw('DATE(created_at) as work_date')
            ->whereNotNull('created_at')
            ->distinct()
            ->orderBy('work_date')
            ->pluck('work_date');

        foreach ($dates as $date) {
            $orderDayId = DB::table('order_days')->insertGetId([
                'work_date' => $date,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            DB::table('orders')
                ->whereDate('created_at', $date)
                ->update(['order_day_id' => $orderDayId]);
        }
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropConstrainedForeignId('order_day_id');
        });

        Schema::dropIfExists('order_days');
    }
};
