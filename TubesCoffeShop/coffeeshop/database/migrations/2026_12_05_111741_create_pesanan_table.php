<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pesanan', function (Blueprint $table) {
            $table->id();
            $table->foreignId('id_pelanggan')->constrained('pelanggan')->cascadeOnDelete();
            $table->foreignId('id_menu')->constrained('menu')->cascadeOnDelete();
            $table->unsignedInteger('jumlah');
            $table->unsignedInteger('total_harga');
            $table->date('tanggal_pesan');
            $table->string('status')->default('diproses'); // diproses, selesai, dibatalkan
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pesanan');
    }
};