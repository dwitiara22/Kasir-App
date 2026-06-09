<?php

namespace App\Exports;

use App\Models\Produk;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings; // Wajib
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class ProdukExport implements FromCollection, WithHeadings, ShouldAutoSize, WithStyles
{
    public function collection()
    {
        // Mengambil data dengan relasi kategori agar bisa muncul Nama-nya
        return Produk::with('kategori')->get()->map(function($produk) {
            return [
                'nama_produk' => $produk->nama_produk,
                'barcode'     => $produk->barcode,
                'kategori'    => $produk->kategori->nama_kategori ?? 'Tanpa Kategori',
                'satuan'      => $produk->satuan,
                'harga_beli'  => $produk->harga_beli,
                'harga_jual'  => $produk->harga_jual,
                'stok'        => $produk->stok,
                'min_stok'    => $produk->min_stok,
            ];
        });
    }

    /**
     * INI ADALAH FUNGSI YANG HILANG (Penyebab Error)
     */
    public function headings(): array
    {
        return [
            'Nama Produk',
            'Barcode',
            'Kategori',
            'Satuan',
            'Harga Modal (Beli)',
            'Harga Jual',
            'Stok Sekarang',
            'Peringatan Stok Minim'
        ];
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => ['font' => ['bold' => true]], // Baris 1 jadi Tebal
        ];
    }
}
