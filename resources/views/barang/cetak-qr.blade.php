<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cetak Label QR - {{ $barang->kode_inventaris }}</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 0;
            background-color: #f8f9fa;
        }
        .label-box {
            background-color: #ffffff;
            border: 2px solid #000000;
            border-radius: 8px;
            padding: 16px;
            width: 260px;
            text-align: center;
        }
        .header-title {
            font-size: 13px;
            font-weight: bold;
            letter-spacing: 0.5px;
            border-bottom: 1px solid #000000;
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
            color: #333333;
            margin-top: 4px;
        }
        .no-print {
            text-align: center;
            margin-top: 14px;
        }
        .btn-print {
            padding: 6px 14px;
            font-size: 13px;
            cursor: pointer;
        }
        .btn-back {
            margin-left: 8px;
            font-size: 13px;
            text-decoration: none;
            color: #0d6efd;
        }
        @media print {
            body {
                background-color: #ffffff;
            }
            .no-print {
                display: none;
            }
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
        <div class="no-print">
            <button type="button" class="btn-print" onclick="window.print()">Cetak Ulang</button>
            <a href="{{ route('barang.show', $barang) }}" class="btn-back">Kembali</a>
        </div>
    </div>
</body>
</html>