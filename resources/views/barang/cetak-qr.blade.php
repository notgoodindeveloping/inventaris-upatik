<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Cetak Label QR - {{ $barang->kode_inventaris }}</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 0;
        }
        .label-box {
            border: 2px solid #000;
            border-radius: 8px;
            padding: 16px;
            width: 260px;
            text-align: center;
        }
        .header-title {
            font-size: 13px;
            font-weight: bold;
            letter-spacing: 0.5px;
            border-bottom: 1px solid #000;
            padding-bottom: 6px;
            margin-bottom: 12px;
        }
        .kode {
            font-size: 14px;
            font-weight: bold;
            margin-top: 10px;
        }
        .nama {
            font-size: 12px;
            color: #333;
            margin-top: 4px;
        }
        @media print {
            .no-print { display: none; }
        }
    </style>
</head>
<body onload="window.print()">
    <div>
        <div class="label-box">
            <div class="header-title">INVENTARIS UPA TIK</div>
            <div>{!! $qrSvg !!}</div>
            <div class="kode">{{ $barang->kode_inventaris }}</div>
            <div class="nama">{{ $barang->nama_barang }}</div>
        </div>
        <div class="no-print" style="text-align: center; margin-top: 12px;">
            <button onclick="window.print()">Cetak Ulang</button>
            <a href="{{ route('barang.show', $barang) }}" style="margin-left: 8px;">Kembali</a>
        </div>
    </div>
</body>
</html>