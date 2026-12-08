<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Menu extends Model
{
    use HasFactory;

    protected $table = 'menu';

    protected $fillable = [
        'kode_menu',
        'nama_menu',
        'kategori',
        'harga',
        'stok',
    ];

    protected $casts = [
        'harga' => 'integer',
        'stok'  => 'integer',
    ];

    // Relasi: Satu menu bisa muncul di banyak pesanan
    public function pesanan(): HasMany
    {
        return $this->hasMany(Pesanan::class, 'id_menu');
    }
}