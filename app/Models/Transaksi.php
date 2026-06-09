<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Transaksi extends Model
{
    use HasFactory;

    protected $table = 'transaksis';

    protected $fillable = [
        'kode_transaksi',
        'tanggal',
        'anggota_id',
        'user_id',
        'total',
        'bayar',
        'kembalian',
        'metode_pembayaran'
    ];

    /**
     * Casting atribut agar otomatis menjadi tipe data yang benar.
     * Ini penting agar 'total', 'bayar', dan 'kembalian' tidak terbaca sebagai string.
     */
    protected $casts = [
        'tanggal' => 'date',
        'total' => 'decimal:2',
        'bayar' => 'decimal:2',
        'kembalian' => 'decimal:2',
    ];

    // Relasi ke anggota
    public function anggota()
    {
        // Mendefinisikan foreign key secara eksplisit agar lebih aman
        return $this->belongsTo(Anggota::class, 'anggota_id');
    }

    // Relasi ke user (kasir)
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    // Relasi ke detail transaksi
    public function details()
    {
        // Nama fungsi 'details' ini yang dipanggil di Controller: Transaksi::with('details')
        return $this->hasMany(TransaksiDetail::class, 'transaksi_id');
    }

    // Relasi ke kasbon (Opsional jika ada fitur kredit/kasbon)
    public function kasbon()
    {
        return $this->hasOne(Kasbon::class, 'transaksi_id');
    }
}
