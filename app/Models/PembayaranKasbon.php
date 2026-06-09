<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PembayaranKasbon extends Model
{
    use HasFactory;

    protected $table = 'pembayaran_kasbons';

    protected $fillable = [
        'kasbon_id',
        'jumlah_bayar',
        'tanggal_bayar'
    ];

    // Relasi ke kasbon
    public function kasbon()
    {
        return $this->belongsTo(Kasbon::class);
    }
}
