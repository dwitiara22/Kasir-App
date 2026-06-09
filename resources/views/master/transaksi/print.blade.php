<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Struk Kopmart SUPM - {{ $transaksi->kode_transaksi }}</title>
    <style>
        body {
            font-family: 'Monaco', 'Consolas', 'Courier New', monospace;
            width: 58mm; /* Sesuaikan ke 80mm jika printer Anda besar */
            margin: 0 auto;
            padding: 5px;
            font-size: 11px;
            line-height: 1.2;
            color: #000;
        }
        .header { text-align: center; margin-bottom: 10px; }
        .header h3 { margin: 0; font-size: 13px; text-transform: uppercase; letter-spacing: 1px; }
        .header p { margin: 1px 0; font-size: 9px; font-weight: bold; }
        .header span { font-size: 8px; display: block; }

        .divider { border-top: 1px dashed #000; margin: 5px 0; }

        table { width: 100%; border-collapse: collapse; }
        .text-right { text-align: right; }
        .bold { font-weight: bold; }
        .footer { text-align: center; margin-top: 15px; font-size: 9px; }
        .footer p { margin: 2px 0; }

        @media print {
            .no-print { display: none; }
            body { width: 100%; padding: 0; margin: 0; }
            @page { margin: 0; }
        }
    </style>
</head>
<body onload="window.print();">

    <div class="header">
        <h3>KOPMART SUPM</h3>
        <p>SUPM NEGERI PARIAMAN</p>
        <span>Jl. Syekh Burhanuddin No.1, Pariaman</span>
        <span>Telp: (0751) 91160</span>
    </div>

    <div class="divider"></div>

    {{-- Info Header Transaksi --}}
    <table>
        <tr>
            <td style="width: 30%">No. Nota</td>
            <td>: {{ $transaksi->kode_transaksi }}</td>
        </tr>
        <tr>
            <td>Tanggal</td>
            <td>: {{ $transaksi->created_at->format('d/m/y H:i') }}</td>
        </tr>
        <tr>
            <td>Kasir</td>
            <td>: {{ explode(' ', $transaksi->user->name)[0] }}</td>
        </tr>
        <tr>
            <td>Member</td>
            <td>: {{ $transaksi->anggota->nama ?? '-' }}</td>
        </tr>
    </table>

    <div class="divider"></div>

    {{-- Daftar Barang --}}
    <table>
        @foreach($transaksi->details as $item)
        <tr>
            <td colspan="2" style="padding-top: 4px;">{{ $item->produk->nama_produk }}</td>
        </tr>
        <tr>
            <td>{{ $item->qty }} x {{ number_format($item->harga, 0, ',', '.') }}</td>
            <td class="text-right">{{ number_format($item->subtotal, 0, ',', '.') }}</td>
        </tr>
        @endforeach
    </table>

    <div class="divider"></div>

    {{-- Perhitungan Pembayaran --}}
    <table>
        <tr class="bold">
            <td>TOTAL</td>
            <td class="text-right">{{ number_format($transaksi->total, 0, ',', '.') }}</td>
        </tr>

        @if($transaksi->metode_pembayaran == 'cash')
        <tr>
            <td>BAYAR</td>
            <td class="text-right">{{ number_format($transaksi->bayar, 0, ',', '.') }}</td>
        </tr>
        <tr class="bold">
            <td>KEMBALI</td>
            <td class="text-right">{{ number_format($transaksi->kembalian, 0, ',', '.') }}</td>
        </tr>
        @else
        <tr>
            <td>METODE</td>
            <td class="text-right uppercase">{{ $transaksi->metode_pembayaran }}</td>
        </tr>
        <tr class="bold">
            <td>STATUS</td>
            <td class="text-right uppercase">
                {{ $transaksi->metode_pembayaran == 'kasbon' ? 'PIUTANG' : 'LUNAS' }}
            </td>
        </tr>
        @endif
    </table>

    <div class="divider"></div>

    <div class="footer">
        <p class="bold text-uppercase">Terima Kasih</p>
        <p>Barang yang sudah dibeli tidak dapat ditukar</p>
        <p>KOPMART SUPM PARIAMAN</p>
    </div>

</body>
</html>
