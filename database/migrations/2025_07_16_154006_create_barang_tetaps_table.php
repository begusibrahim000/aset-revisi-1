<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('barang_tetaps', function (Blueprint $table) {
            $table->id();
            $table->string('kode')->unique();
            $table->string('nama');
            $table->foreignId('kategori_id')->constrained('kategori_barangs')->onDelete('restrict');
            $table->foreignId('brand_id')->nullable()->constrained('brands')->onDelete('set null');
            $table->foreignId('tipe_id')->nullable()->constrained('tipe_barangs')->onDelete('set null');
            $table->foreignId('lokasi_id')->constrained('lokasis')->onDelete('restrict');
            $table->foreignId('kondisi_id')->constrained('kondisis')->onDelete('restrict');
            $table->foreignId('pemilik_id')->constrained('pemilik_asets')->onDelete('restrict');
            $table->foreignId('supplier_id')->nullable()->constrained('suppliers')->onDelete('set null');
            $table->string('serial_number')->nullable();
            $table->string('warna')->nullable();
            $table->integer('tahun_perolehan')->nullable();
            $table->decimal('harga_beli', 15, 2)->nullable();
             // $table->enum('status', ['ready', 'dipinjam', 'rusak', 'perbaikan', 'perawatan', 'hilang'])->default('ready'); // revisi 1
             $table->enum('status', ['ready', 'dipinjam', 'rusak', 'perbaikan', 'perawatan', 'hilang', 'selesai', 'batal'])->default('ready'); // revisi 1 lengkap
            $table->text('deskripsi')->nullable();
            $table->string('foto')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('barang_tetaps');
    }
};
