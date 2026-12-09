<?php

namespace App\Models;

use App\Enums\StatusPesanan;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Pesanan extends Model
{
    protected $table = 'pesanan';

    protected $fillable = [
        'id_pelanggan',
        'id_menu',
        'jumlah',
        'total_harga',
        'tanggal_pesan',
        'status',
    ];

    protected $casts = [
        'jumlah'        => 'integer',
        'total_harga'   => 'integer',
        'tanggal_pesan' => 'date',
        'status'        => StatusPesanan::class,
    ];

    // Relasi ke tabel pelanggan
    public function pelanggan(): BelongsTo
    {
        return $this->belongsTo(Pelanggan::class, 'id_pelanggan');
    }

    // Relasi ke tabel menu
    public function menu(): BelongsTo
    {
        return $this->belongsTo(Menu::class, 'id_menu');
    }
}