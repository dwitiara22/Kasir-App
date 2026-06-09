<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithCustomStartCell;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class RekapLaporanExport implements
    FromCollection,
    WithHeadings,
    WithMapping,
    ShouldAutoSize,
    WithStyles,
    WithCustomStartCell,
    WithEvents
{
    protected $data;
    protected $startDate;
    protected $endDate;
    private $rowNumber = 0;

    public function __construct($data, $startDate, $endDate)
    {
        $this->data = $data;
        $this->startDate = $startDate;
        $this->endDate = $endDate;
    }

    public function collection()
    {
        return $this->data;
    }

    // Menentukan sel awal tabel agar ada ruang untuk judul/periode di atas
    public function startCell(): string
    {
        return 'A4';
    }

    public function headings(): array
    {
        return [
            'No',
            'Kode Transaksi',
            'Tanggal',
            'Pelanggan',
            'Kasir',
            'Metode Pembayaran',
            'Total Transaksi'
        ];
    }

    public function map($t): array
    {
        $this->rowNumber++;
        return [
            $this->rowNumber,
            '#' . $t->kode_transaksi,
            \Carbon\Carbon::parse($t->tanggal)->format('d/m/Y'),
            $t->anggota ? $t->anggota->nama : 'Umum',
            $t->user->name,
            strtoupper($t->metode_pembayaran),
            $t->total
        ];
    }

    public function styles(Worksheet $sheet)
    {
        return [
            // Mewarnai header tabel (Baris 4)
            4    => [
                'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
                'fill' => [
                    'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                    'startColor' => ['rgb' => '4F81BD'] // Warna Biru
                ],
                'alignment' => ['horizontal' => 'center']
            ],
        ];
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function(AfterSheet $event) {
                $sheet = $event->sheet;

                // Menambahkan Judul dan Periode di paling atas
                $sheet->mergeCells('A1:G1');
                $sheet->setCellValue('A1', 'REKAP LAPORAN KEUANGAN');
                $sheet->getStyle('A1')->getFont()->setBold(true)->setSize(14);
                $sheet->getStyle('A1')->getAlignment()->setHorizontal('center');

                $sheet->mergeCells('A2:G2');
                $periode = "Periode: " . \Carbon\Carbon::parse($this->startDate)->format('d M Y') . " - " . \Carbon\Carbon::parse($this->endDate)->format('d M Y');
                $sheet->setCellValue('A2', $periode);
                $sheet->getStyle('A2')->getAlignment()->setHorizontal('center');

                // Menambahkan border ke seluruh tabel data
                $lastRow = $this->data->count() + 4;
                $sheet->getStyle('A4:G' . $lastRow)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);

                // Format angka mata uang di kolom G (Total Transaksi)
                $sheet->getStyle('G5:G' . $lastRow)->getNumberFormat()->setFormatCode('#,##0');
            },
        ];
    }
}
