<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Scan QR Inventaris - UPA TIK</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <script src="https://unpkg.com/html5-qrcode" type="text/javascript"></script>
</head>
<body class="bg-light">

<nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow-sm">
    <div class="container">
        <a class="navbar-brand fw-bold" href="{{ route('barang.scan') }}">Inventaris UPA TIK</a>
        <div class="ms-auto">
            @auth
                <a href="{{ route('dashboard') }}" class="btn btn-light btn-sm">Ke Dashboard</a>
            @else
                <a href="{{ route('login') }}" class="btn btn-outline-light btn-sm">Login Admin</a>
            @endauth
        </div>
    </div>
</nav>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-white text-center py-3">
                    <h5 class="mb-0 fw-bold">Pindai QR Code Barang</h5>
                    <small class="text-muted">Arahkan kamera ke stiker QR pada perangkat UPA TIK</small>
                </div>
                <div class="card-body">
                    {{-- Area Kamera Scanner --}}
                    <div id="reader" class="w-100 rounded overflow-hidden border"></div>
                    <div id="scan-status" class="alert alert-info mt-3 d-none text-center"></div>

                    <hr class="my-4">

                    {{-- Input Manual Jika Kamera Tidak Tersedia --}}
                    <form id="manual-search-form">
                        <label for="kode_manual" class="form-label small text-muted">Atau masukkan Kode Inventaris secara manual:</label>
                        <div class="input-group">
                            <input type="text" id="kode_manual" class="form-control" placeholder="Contoh: INV-TIK-2026-001" required>
                            <button type="submit" class="btn btn-primary">Cek Barang</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    const statusBox = document.getElementById('scan-status');

    function redirectToBarang(decodedText) {
        statusBox.classList.remove('d-none');
        statusBox.textContent = 'QR Code terbaca! Membuka detail barang...';

        if (decodedText.startsWith('http://') || decodedText.startsWith('https://')) {
            window.location.href = decodedText;
        } else {
            window.location.href = `/cek-barang/${encodeURIComponent(decodedText.trim())}`;
        }
    }

    const html5QrcodeScanner = new Html5QrcodeScanner(
        "reader",
        {
            fps: 10,
            qrbox: { width: 250, height: 250 },
            rememberLastUsedCamera: true
        },
        false
    );

    html5QrcodeScanner.render(
        (decodedText) => {
            html5QrcodeScanner.clear();
            redirectToBarang(decodedText);
        },
        (errorMessage) => {
            // Abaikan error frame kosong saat kamera mencari fokus QR
        }
    );

    document.getElementById('manual-search-form').addEventListener('submit', function (e) {
        e.preventDefault();
        const kode = document.getElementById('kode_manual').value;
        if (kode) {
            redirectToBarang(kode);
        }
    });
</script>

</body>
</html>