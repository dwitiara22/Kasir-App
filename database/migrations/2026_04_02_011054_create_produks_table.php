<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('produks', function (Blueprint $table) {
            $table->id();
            $table->string('nama_produk');
            $table->string('barcode')->unique()->nullable(); // Beri nullable jika ada barang tanpa barcode
            $table->foreignId('kategori_id')
                  ->nullable()
                  ->constrained('kategori_produks')
                  ->onDelete('set null');

            $table->string('satuan')->default('pcs'); // e.g., pcs, box, kg

            // Keuangan
            $table->decimal('harga_beli', 12, 2)->comment('Harga modal per satuan');
            $table->decimal('harga_jual', 12, 2)->comment('Harga jual ke konsumen');

            // Stok (Sangat disarankan ada stok_awal)
            $table->integer('stok_awal')->default(0)->comment('Jumlah barang saat pertama kali input');
            $table->integer('stok')->default(0)->comment('Jumlah barang yang tersedia saat ini');
            $table->integer('min_stok')->default(5)->comment('Batas minimum untuk peringatan stok tipis');

            // Status & Deskripsi (Opsional tapi berguna)
            $table->text('deskripsi')->nullable();
            $table->boolean('is_active')->default(true);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('produks');
    }
};
