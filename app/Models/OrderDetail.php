<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class OrderDetail extends Model
{
    use HasFactory;

    /**
     * Properti untuk Mass Assignment
     */
    protected $fillable = [
        'order_id',
        'product_id',
        'unit',
        'quantity',
        'price_per_item',
        'subtotal',
    ];

    /**
     * Relasi ke Order: Satu detail ini milik satu Order
     */
    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    /**
     * Relasi ke Product: Satu detail ini merujuk ke satu Product
     */
    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }
}