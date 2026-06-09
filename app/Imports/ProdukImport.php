<?php

namespace App\Imports;

use App\Models\Produk;
use App\Models\KategoriProduk;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithStartRow;

class ProdukImport implements ToCollection, WithStartRow
{
    public $newCount = 0;
    public $incompleteRows = []; // Untuk mencatat baris yang datanya bolong

    public function startRow(): int { return 2; }

    public function collection(Collection $rows)
    {
        foreach ($rows as $index => $row) {
            $rowNumber = $index + 2;

            // 1. CEK BARCODE DUPLIKAT (Jika ada, abaikan total)
            $cekProduk = Produk::where('barcode', $row[1])->first();
            if ($cekProduk) {
                continue; // Dilewati, $newCount tidak bertambah
            }

            // 2. CEK KELENGKAPAN DATA (Nama, Harga Beli, Harga Jual, Stok)
            $isComplete = true;
            $missingColumns = [];
            
            if (empty($row[0])) { $isComplete = false; $missingColumns[] = "Nama"; }
            if (empty($row[4])) { $isComplete = false; $missingColumns[] = "Harga Beli"; }
            if (empty($row[5])) { $isComplete = false; $missingColumns[] = "Harga Jual"; }
            
            if (!$isComplete) {
                $this->incompleteRows[] = "Baris $rowNumber (" . implode(", ", $missingColumns) . ")";
            }

            // 3. LOGIKA KATEGORI OTOMATIS
            $namaKategori = !empty($row[2]) ? $row[2] : 'Belum Diisi';
            $kategori = KategoriProduk::firstOrCreate(['nama_kategori' => $namaKategori]);

            // 4. SIMPAN DATA (Tetap simpan meskipun ada kolom kosong)
            Produk::create([
                'nama_produk' => $row[0] ?? 'Produk Tanpa Nama',
                'barcode'     => $row[1],
                'kategori_id' => $kategori->id,
                'satuan'      => $row[3] ?? 'pcs',
                'harga_beli'  => $row[4] ?? 0,
                'harga_jual'  => $row[5] ?? 0,
                'stok'        => $row[6] ?? 0,
                'stok_awal'   => $row[6] ?? 0,
                'min_stok'    => $row[7] ?? 5,
                'is_active'   => 1,
            ]);

            $this->newCount++;
        }
    }
}
