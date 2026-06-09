<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Produk extends Model
{
    use HasFactory;

    protected $table = 'produks';

    // Daftarkan semua kolom yang ada di migration agar bisa disimpan ke database
    protected $fillable = [
        'nama_produk',
        'barcode',
        'kategori_id',
        'satuan',
        'harga_beli',
        'harga_jual',
        'stok_awal',
        'stok',
        'min_stok',
        'deskripsi',
        'is_active'
    ];

    /**
     * Relasi ke kategori produk
     * Menggunakan model KategoriProduk dan foreign key kategori_id
     */
    public function kategori()
    {
        return $this->belongsTo(KategoriProduk::class, 'kategori_id');
    }

    /**
     * Opsional: Casting untuk memastikan tipe data konsisten
     */
    protected $casts = [
        'harga_beli' => 'double',
        'harga_jual' => 'double',
        'is_active'  => 'boolean',
    ];
}
