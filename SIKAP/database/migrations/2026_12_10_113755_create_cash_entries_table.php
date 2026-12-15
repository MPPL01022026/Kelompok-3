<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('cash_entries', function (Blueprint $table) {
            $table->id();

            $table->foreignId('order_day_id')
                ->constrained('order_days')
                ->cascadeOnDelete();

            $table->string('type', 20); // tambahan / pengeluaran
            $table->string('description', 255);
            $table->decimal('amount', 12, 2);

            $table->timestamps();

            $table->index(['order_day_id', 'type']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cash_entries');
    }
};
