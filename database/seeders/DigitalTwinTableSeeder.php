<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\DigitalTwinTable;

class DigitalTwinTableSeeder extends Seeder
{
    public function run(): void
    {
        $tables = [];

        // 2 meja keramik indoor, masing-masing 6 kursi
        for ($i = 1; $i <= 2; $i++) {
            $tables[] = [
                'code' => sprintf('IN-KR-%02d', $i),
                'name' => 'Meja Keramik ' . $i,
                'area' => 'Indoor',
                'table_type' => 'Keramik',
                'seats' => 6,
            ];
        }

        // 5 meja kayu indoor, masing-masing 4 kursi
        for ($i = 1; $i <= 5; $i++) {
            $tables[] = [
                'code' => sprintf('IN-KY-%02d', $i),
                'name' => 'Meja Kayu ' . $i,
                'area' => 'Indoor',
                'table_type' => 'Kayu',
                'seats' => 4,
            ];
        }

        // 12 meja outdoor, masing-masing 4 kursi
        for ($i = 1; $i <= 12; $i++) {
            $tables[] = [
                'code' => sprintf('OUT-%02d', $i),
                'name' => 'Meja Outdoor ' . $i,
                'area' => 'Outdoor',
                'table_type' => 'Outdoor',
                'seats' => 4,
            ];
        }

        foreach ($tables as $table) {
            DigitalTwinTable::updateOrCreate(
                ['code' => $table['code']],
                array_merge($table, [
                    'status' => 'available',
                ])
            );
        }
    }
}
