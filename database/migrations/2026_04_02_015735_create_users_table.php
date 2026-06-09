<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB; // WAJIB TAMBAHKAN INI
use Illuminate\Support\Facades\Hash; // WAJIB TAMBAHKAN INI

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email')->unique();
            $table->string('nik', 16)->unique()->nullable();
            $table->string('no_loket')->nullable();
            $table->string('no_hp', 15)->nullable();
            $table->string('password');

            // 1 = Manager, 2 = Kasir, 3 = Anggota
            $table->tinyInteger('role')->default(3);
            $table->timestamps();
        });

        // LOGIKA INSERT DATA ADMIN OTOMATIS
        DB::table('users')->insert([
            'name'      => 'Administrator Kopmart',
            'email'     => 'admin@kopmart.com',
            'nik'       => '1234567890123456',
            'no_loket'  => 'ADM-01',
            'no_hp'     => '08123456789',
            'password'  => Hash::make('12345678'), // Password untuk login
            'role'      => 1, // Set sebagai Manager/Admin
            'created_at'=> now(),
            'updated_at'=> now(),
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('users');
    }
};
