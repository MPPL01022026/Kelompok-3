<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Order extends Model
{
    protected $fillable = [
        'order_day_id',
        'order_number',
        'customer_name',
        'table_number',
        'order_status',
        'notes',
    ];

    public function orderDay(): BelongsTo
    {
        return $this->belongsTo(OrderDay::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }

    public function activities(): HasMany
    {
        return $this->hasMany(OrderActivity::class);
    }
}
