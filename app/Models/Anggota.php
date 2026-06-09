<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Anggota extends Model
{
    use HasFactory;

    protected $table = 'anggotas';

    protected $fillable = [
        'no_anggota',
        'nama',
        'nik',
        'alamat',
        'no_hp',
        'saldo_kasbon',
    ];

    protected $casts = [
        'saldo_kasbon' => 'decimal:2',
    ];

    /**
     * Relasi ke tabel Transaksi
     * Satu anggota bisa memiliki banyak riwayat belanja (transaksi)
     */
    public function transaksis()
    {
        // Parameter kedua adalah foreign key di tabel 'transaksis'
        return $this->hasMany(Transaksi::class, 'anggota_id');
    }

    /**
     * Relasi ke tabel Kasbon
     * Satu anggota bisa memiliki banyak catatan hutang (kasbon)
     */
    public function kasbons()
    {
        // Parameter kedua adalah foreign key di tabel 'kasbons'
        return $this->hasMany(Kasbon::class, 'anggota_id');
    }
}
