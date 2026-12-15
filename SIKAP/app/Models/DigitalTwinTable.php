<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DigitalTwinTable extends Model
{
    protected $fillable = [
        'code',
        'name',
        'area',
        'table_type',
        'seats',
        'position',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'seats' => 'integer',
            'position' => 'array',
        ];
    }
}
