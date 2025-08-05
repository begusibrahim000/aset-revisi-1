<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{

public function up()
{
    Schema::create('barang_consumables', function (Blueprint $table) {
        $table->id();
        $table->string('kode')->unique();
        $table->string('nama');
        $table->foreignId('kategori_id')->constrained('kategori_barangs')->onDelete('restrict');
        $table->foreignId('brand_id')->nullable()->constrained('brands')->onDelete('set null');
        $table->foreignId('supplier_id')->nullable()->constrained('suppliers')->onDelete('set null');
        $table->integer('stok')->default(0);
        $table->decimal('harga_beli', 15, 2)->nullable();
        $table->text('deskripsi')->nullable();
        // $table->string('foto')->nullable()->after('deskripsi');
        $table->string('foto')->nullable();
        $table->timestamps();
    });
}

    public function down(): void
    {
        Schema::dropIfExists('barang_consumables');
    }
};
