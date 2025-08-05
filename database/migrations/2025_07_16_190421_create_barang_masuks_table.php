<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
public function up()
{
    Schema::create('barang_masuks', function (Blueprint $table) {
        $table->id();
        $table->foreignId('barang_consumable_id')->nullable()->constrained()->onDelete('restrict');
        $table->foreignId('barang_tetap_id')->nullable()->constrained()->onDelete('restrict');
        $table->foreignId('supplier_id')->nullable()->constrained()->onDelete('set null');
        $table->date('tanggal_masuk');
        $table->integer('jumlah');
        $table->decimal('harga_satuan', 15, 2)->nullable();
        $table->text('keterangan')->nullable();
        $table->timestamps();
    });
}

    public function down(): void
    {
        Schema::dropIfExists('barang_masuks');
    }
};
