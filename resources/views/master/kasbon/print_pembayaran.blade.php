<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kwitansi_{{ $pembayaran->id }}</title>
    <style>
        body { font-family: 'Courier New', monospace; width: 58mm; font-size: 10px; padding: 5px; color: #000; }
        .text-center { text-align: center; }
        .text-right { text-align: right; }
        .line { border-bottom: 1px dashed #000; margin: 5px 0; }
        .lunas-badge {
            border: 2px solid #000;
            display: inline-block;
            padding: 5px 15px;
            margin: 10px 0;
            font-weight: bold;
            font-size: 16px;
            transform: rotate(-5deg);
        }
        @media print { .no-print { display: none; } }
    </style>
</head>
<body onload="window.print(); window.onafterprint = function(){ window.close(); }">
    <div class="text-center">
        <strong style="font-size: 12px;">KOPMART SUPM</strong><br>
        BUKTI PEMBAYARAN CICILAN
    </div>
    <div class="line"></div>
    <table width="100%">
        <tr><td>Tanggal</td><td>: {{ date('d/m/Y', strtotime($pembayaran->tanggal_bayar)) }}</td></tr>
        <tr><td>Anggota</td><td>: {{ $pembayaran->kasbon->anggota->nama }}</td></tr>
        <tr><td>Ref Nota</td><td>: #{{ $pembayaran->kasbon->transaksi->kode_transaksi }}</td></tr>
    </table>
    <div class="line"></div>
    <div class="text-center">
        <p style="margin:2px 0">JUMLAH DIBAYAR</p>
        <strong style="font-size: 14px;">Rp {{ number_format($pembayaran->jumlah_bayar, 0, ',', '.') }}</strong>
    </div>
    <div class="line"></div>
    <table width="100%">
        <tr><td>Total Kasbon</td><td class="text-right">Rp {{ number_format($pembayaran->kasbon->jumlah, 0, ',', '.') }}</td></tr>
        <tr><td>Sisa Hutang</td><td class="text-right"><strong>Rp {{ number_format($pembayaran->kasbon->sisa, 0, ',', '.') }}</strong></td></tr>
    </table>

    <div class="text-center">
        @if($pembayaran->kasbon->status == 'lunas')
            <div class="lunas-badge uppercase">*** LUNAS ***</div>
        @else
            <div class="line"></div>
            <p style="margin-top: 5px;">STATUS: BELUM LUNAS</p>
        @endif
        <p style="font-size: 8px; margin-top: 10px;">Terima kasih atas kerjasamanya.</p>
    </div>
</body>
</html>
