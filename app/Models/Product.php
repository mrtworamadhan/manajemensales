<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
     use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    // TAMBAHKAN BLOK KODE INI
    protected $fillable = [
        'name',
        'brand',
        'photo', // <-- Tambahkan ini
        'description', 
        'price_satuan',
        'price_pak',
        'price_karton',
        'stock',
        'pak_contains',     // <-- Tambahkan ini
        'karton_contains',
    ];
}
