<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
public function up()
{
    Schema::create('perawatans', function (Blueprint $table) {
        $table->id();
        $table->foreignId('barang_tetap_id')->constrained()->onDelete('restrict');
        $table->date('tanggal_masuk');
        $table->date('tanggal_selesai')->nullable();
        $table->string('deskripsi_kerusakan');
        $table->string('status')->default('perbaikan'); // perbaikan / selesai / batal
        $table->timestamps();
    });
}

    public function down(): void
    {
        Schema::dropIfExists('perawatans');
    }
};
