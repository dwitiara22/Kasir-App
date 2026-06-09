<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kasbons', function (Blueprint $table) {
            $table->id();

            $table->foreignId('anggota_id')
                  ->constrained('anggotas')
                  ->cascadeOnDelete();

            $table->foreignId('transaksi_id')
                  ->constrained('transaksis')
                  ->cascadeOnDelete();

            $table->decimal('jumlah', 12, 2);
            $table->decimal('sisa', 12, 2);

            $table->enum('status', ['belum_lunas', 'lunas'])
                  ->default('belum_lunas');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kasbons');
    }
};
