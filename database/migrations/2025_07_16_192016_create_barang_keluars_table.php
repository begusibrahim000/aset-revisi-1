<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
public function up()
{
    Schema::create('barang_keluars', function (Blueprint $table) {
        $table->id();
        $table->foreignId('barang_consumable_id')->constrained()->onDelete('restrict');
        $table->foreignId('departemen_id')->nullable()->constrained()->onDelete('set null');
        $table->date('tanggal_keluar');
        $table->integer('jumlah');
        $table->string('keperluan')->nullable();
        $table->timestamps();
    });
}

    public function down(): void
    {
        Schema::dropIfExists('barang_keluars');
    }
};
