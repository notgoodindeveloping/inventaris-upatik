<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login | Inventaris UPA TIK</title>

    <link rel="stylesheet" href="{{ asset('vendor/bootstrap-icons/font/bootstrap-icons.min.css') }}">
    <link rel="stylesheet" href="{{ asset('adminlte/dist/css/adminlte.min.css') }}">
</head>
<body class="login-page bg-body-secondary min-vh-100 d-flex align-items-center justify-content-center p-3">
    <div class="login-box" style="width: 100%; max-width: 400px;">
        <div class="card card-outline card-primary shadow-sm">
            <div class="card-header text-center py-3">
                <a href="{{ route('login') }}" class="link-body-emphasis text-decoration-none">
                    <h3 class="mb-0 fw-bold">
                        <i class="bi bi-qr-code-scan text-primary me-1"></i>
                        Inventaris <span class="fw-normal">UPA TIK</span>
                    </h3>
                </a>
            </div>

            <div class="card-body login-card-body">
                <p class="login-box-msg text-secondary">Masuk menggunakan Username atau Email</p>

                @if ($errors->any())
                    <div class="alert alert-danger py-2 small" role="alert">
                        <i class="bi bi-exclamation-circle-fill me-1"></i>{{ $errors->first() }}
                    </div>
                @endif

                <form action="{{ route('login.post') }}" method="POST">
                    @csrf
                    <div class="input-group mb-3">
                        <div class="form-floating">
                            <input type="text"
                                   name="login"
                                   id="login"
                                   class="form-control @error('login') is-invalid @enderror"
                                   value="{{ old('login') }}"
                                   placeholder="Username atau Email"
                                   required
                                   autofocus>
                            <label for="login">Username atau Email</label>
                        </div>
                        <div class="input-group-text">
                            <span class="bi bi-person"></span>
                        </div>
                    </div>

                    <div class="input-group mb-3">
                        <div class="form-floating">
                            <input type="password"
                                   name="password"
                                   id="password"
                                   class="form-control @error('password') is-invalid @enderror"
                                   placeholder="Password"
                                   required>
                            <label for="password">Password</label>
                        </div>
                        <div class="input-group-text">
                            <span class="bi bi-lock-fill"></span>
                        </div>
                    </div>

                    <div class="row align-items-center">
                        <div class="col-6">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="remember" id="remember">
                                <label class="form-check-label" for="remember">Ingat saya</label>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="d-grid">
                                <button type="submit" class="btn btn-primary">
                                    <i class="bi bi-box-arrow-in-right me-1"></i> Masuk
                                </button>
                            </div>
                        </div>
                    </div>
                </form>

                <hr class="my-3">
                <div class="text-center">
                    <a href="{{ route('barang.scan') }}" class="text-decoration-none small">
                        <i class="bi bi-camera me-1"></i>Buka Halaman Scan QR Barang
                    </a>
                </div>
            </div>
        </div>
    </div>

    <script src="{{ asset('vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('adminlte/dist/js/adminlte.min.js') }}"></script>
</body>
</html>