<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan_{{ $anggota->nama }}</title>
    <style>
        body {
            font-family: 'Helvetica', Arial, sans-serif;
            font-size: 11px;
            color: #333;
            line-height: 1.5;
            margin: 0;
            padding: 10px;
        }

        /* Kop Surat & Logo */
        .kop-surat {
            border-bottom: 3px solid #000;
            padding-bottom: 10px;
            margin-bottom: 20px;
            text-align: center;
        }
        .logo {
            width: 110px;
            margin-bottom: 5px;
        }
        .instansi {
            font-size: 16px;
            font-weight: bold;
            margin: 0;
            text-transform: uppercase;
        }
        .alamat-kop {
            font-size: 10px;
            margin: 0;
            font-style: italic;
        }

        /* Informasi Anggota */
        .info-table { width: 100%; margin-bottom: 15px; border-collapse: collapse; }
        .info-table td { vertical-align: top; padding: 2px 0; }
        .label { color: #718096; width: 100px; }
        .titik-dua { width: 10px; }

        /* Tabel Utama */
        .data-table { width: 100%; border-collapse: collapse; margin-bottom: 15px; }

        .tr-parent { background-color: #edf2f7; }
        .tr-parent td {
            border: 1px solid #cbd5e0;
            padding: 8px;
            font-weight: bold;
        }

        .detail-container { padding: 0; border: 1px solid #cbd5e0; border-top: none; }
        .table-inner { width: 100%; border-collapse: collapse; }
        .table-inner th {
            background-color: #f8fafc;
            text-align: left;
            padding: 5px 10px;
            font-size: 9px;
            color: #64748b;
            border-bottom: 1px solid #e2e8f0;
            text-transform: uppercase;
        }
        .table-inner td {
            padding: 6px 10px;
            border-bottom: 1px dotted #e2e8f0;
        }

        .text-right { text-align: right; }
        .text-center { text-align: center; }
        .badge { padding: 2px 6px; border-radius: 3px; font-size: 9px; font-weight: bold; }
        .bg-lunas { background: #d1fae5; color: #065f46; }
        .bg-hutang { background: #fee2e2; color: #991b1b; }

        .summary-box { width: 250px; margin-left: auto; margin-top: 10px; }
        .summary-box table { width: 100%; border-collapse: collapse; }
        .summary-box td { padding: 4px 0; border-bottom: 1px solid #eee; }

        .footer {
            position: fixed; bottom: 0; width: 100%;
            font-size: 8px; color: #94a3b8; text-align: center;
        }
    </style>
</head>
<body>
    <div class="kop-surat">
        <img src="{{ public_path('image/logo.png') }}" class="logo">
        <h2 class="instansi">KOPERASI SUPM NEGERI PARIAMAN</h2>
        <p class="alamat-kop">Simpang, Toboh Gadang, Kec. Pariaman Utara, Kabupaten Padang Pariaman, Sumatera Barat 25501</p>
    </div>

    <div style="text-align: center; margin-bottom: 15px;">
        <h3 style="margin: 0; text-decoration: underline;">LAPORAN DETAIL TRANSAKSI</h3>
        <p style="margin: 5px 0;">
            Periode:
            @if($request->start_date && $request->end_date)
                {{ date('d/m/Y', strtotime($request->start_date)) }} s/d {{ date('d/m/Y', strtotime($request->end_date)) }}
            @elseif($transaksi->isNotEmpty())
                {{ date('d/m/Y', strtotime($transaksi->min('tanggal'))) }} s/d {{ date('d/m/Y', strtotime($transaksi->max('tanggal'))) }}
            @else
                -
            @endif
        </p>
    </div>

    <table class="info-table">
        <tr>
            <td class="label">Nomor Anggota</td>
            <td class="titik-dua">:</td>
            <td><strong>{{ $anggota->no_anggota }}</strong></td>
        </tr>
        <tr>
            <td class="label">Nama Anggota</td>
            <td class="titik-dua">:</td>
            <td colspan="2"><strong>{{ $anggota->nama }}</strong></td>
        </tr>
         <tr>
            <td class="label">WhatsApp:</td>
            <td class="titik-dua">:</td>
            <td colspan="2"><strong>{{ $anggota->no_hp ?? '-' }}</strong></td>
        </tr>
        <tr>
            <td class="label">Alamat</td>
            <td class="titik-dua">:</td>
            <td colspan="2">{{ $anggota->alamat ?? '-' }}</td>
        </tr>
    </table>

    @forelse($transaksi as $t)
    <table class="data-table">
        <thead>
            <tr class="tr-parent">
                <td width="20%">{{ date('d/m/Y', strtotime($t->tanggal)) }}</td>
                <td width="30%">INV: {{ $t->kode_transaksi }}</td>
                <td width="20%" class="text-center">
                    @if($t->metode_pembayaran == 'kasbon')
                        <span class="badge {{ ($t->kasbon && $t->kasbon->status == 'lunas') ? 'bg-lunas' : 'bg-hutang' }}">
                            {{ ($t->kasbon && $t->kasbon->status == 'lunas') ? 'LUNAS' : 'BELUM BAYAR' }}
                        </span>
                    @else
                        <span class="badge" style="background:#e2e8f0">CASH</span>
                    @endif
                </td>
                <td width="30%" class="text-right">Rp {{ number_format($t->total, 0, ',', '.') }}</td>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td colspan="4" class="detail-container">
                    <table class="table-inner">
                        <thead>
                            <tr>
                                <th width="45%">Nama Produk</th>
                                <th width="25%" class="text-center">Jumlah</th>
                                <th width="30%" class="text-right">Harga Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($t->details as $detail)
                            <tr>
                                <td>{{ $detail->produk->nama_produk }}</td>
                                <td class="text-center">
                                    {{ $detail->qty }} {{ $detail->produk->satuan }}
                                </td>
                                <td class="text-right">Rp {{ number_format($detail->subtotal, 0, ',', '.') }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </td>
            </tr>
        </tbody>
    </table>
    @empty
        <p class="text-center" style="padding: 20px; border: 1px dashed #ccc;">Tidak ada data transaksi pada periode ini.</p>
    @endforelse

    <div class="summary-box">
        <table>
            <tr>
                <td>Total Belanja Periode Ini</td>
                <td class="text-right">Rp {{ number_format($totalBelanja, 0, ',', '.') }}</td>
            </tr>
            <tr style="color: #b91c1c; font-weight: bold; font-size: 12px;">
                <td>Total Hutang Saat Ini</td>
                <td class="text-right">Rp {{ number_format($anggota->total_piutang ?? 0, 0, ',', '.') }}</td>
            </tr>
        </table>
    </div>

    <div class="footer">
        Laporan ini diterbitkan secara resmi oleh Koperasi SUPM Pariaman pada {{ date('d/m/Y H:i') }}
    </div>
</body>
</html>
