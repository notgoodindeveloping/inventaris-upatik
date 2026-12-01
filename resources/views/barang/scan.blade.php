<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Scan QR Inventaris | UPA TIK</title>
    <link rel="stylesheet" href="{{ asset('vendor/bootstrap/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('vendor/bootstrap-icons/font/bootstrap-icons.min.css') }}">
    <script src="{{ asset('vendor/html5-qrcode/html5-qrcode.min.js') }}"></script>
</head>
<body class="bg-light">

<nav class="navbar navbar-dark bg-primary shadow-sm">
    <div class="container">
        <a class="navbar-brand fw-bold" href="{{ route('barang.scan') }}">
            <i class="bi bi-qr-code-scan me-2"></i>Inventaris UPA TIK
        </a>
        @auth
            <a href="{{ route('dashboard') }}" class="btn btn-outline-light btn-sm">
                <i class="bi bi-speedometer2 me-1"></i> Dashboard
            </a>
        @else
            <a href="{{ route('login') }}" class="btn btn-outline-light btn-sm">
                <i class="bi bi-box-arrow-in-right me-1"></i> Login Admin
            </a>
        @endauth
    </div>
</nav>

<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-white text-center py-3">
                    <h5 class="mb-0 fw-bold">Pindai QR Code Barang</h5>
                    <small class="text-muted">Arahkan kamera ke stiker QR pada perangkat UPA TIK</small>
                </div>
                <div class="card-body">
                    <div id="reader" class="w-100 rounded overflow-hidden"></div>
                    <div id="scan-status" class="alert alert-info mt-3 d-none" role="alert"></div>

                    <hr class="my-4">

                    <form id="manual-form">
                        <label for="kode_manual" class="form-label small text-muted">
                            Atau masukkan Kode Inventaris secara manual:
                        </label>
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

    function showStatus(message, type = 'info') {
        statusBox.className = `alert alert-${type} mt-3`;
        statusBox.textContent = message;
    }

    function onScanSuccess(decodedText) {
        const nilai = decodedText.trim();
        html5QrcodeScanner.clear().catch(() => {});

        try {
            const url = new URL(nilai);
            if (url.origin === window.location.origin) {
                showStatus('QR Code terverifikasi, membuka halaman detail barang...', 'success');
                window.location.href = url.href;
            } else {
                showStatus('QR Code ditolak: bukan label inventaris resmi UPA TIK.', 'danger');
            }
        } catch {
            showStatus(`Kode terbaca (${nilai}), mengalihkan...`, 'success');
            window.location.href = `/cek-barang/${encodeURIComponent(nilai)}`;
        }
    }

    const html5QrcodeScanner = new Html5QrcodeScanner(
        "reader",
        { fps: 10, qrbox: { width: 250, height: 250 } },
        false
    );
    html5QrcodeScanner.render(onScanSuccess);

    document.getElementById('manual-form').addEventListener('submit', function (e) {
        e.preventDefault();
        const kode = document.getElementById('kode_manual').value.trim();
        if (kode) {
            window.location.href = `/cek-barang/${encodeURIComponent(kode)}`;
        }
    });
</script>

</body>
</html>