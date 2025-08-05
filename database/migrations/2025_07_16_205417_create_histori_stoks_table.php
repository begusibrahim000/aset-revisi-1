<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        // Schema::create('histori_stoks', function (Blueprint $table) {
        //     $table->id();
        //     $table->foreignId('barang_consumables_id')->constrained()->onDelete('restrict');
        //     // $table->foreignId('barang_habis_pakai_id')->constrained()->onDelete('restrict');
        //     $table->enum('jenis', ['masuk', 'keluar']);
        //     $table->integer('jumlah');
        //     $table->string('sumber')->nullable(); // e.g. BarangMasuk #23
        //     $table->text('keterangan')->nullable();
        //     $table->dateTime('waktu');
        //     $table->timestamps();
        // });

        // v revisi 1
        Schema::create('histori_stoks', function (Blueprint $table) {
            $table->id();
            
            // Kedua kolom nullable karena hanya satu yang akan terisi tergantung jenis barang
            $table->foreignId('barang_consumables_id')->nullable()->constrained()->onDelete('restrict');
            $table->foreignId('barang_tetaps_id')->nullable()->constrained()->onDelete('restrict');

            $table->enum('jenis', ['masuk', 'keluar']);
            $table->integer('jumlah');
            $table->string('sumber')->nullable(); // e.g. BarangMasuk #23
            $table->text('keterangan')->nullable();
            $table->dateTime('waktu');
            $table->timestamps();
        });

    }

    public function down(): void
    {
        Schema::dropIfExists('histori_stoks');
    }
};
