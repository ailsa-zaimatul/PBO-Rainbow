<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Daftar Pelanggan &mdash; Rainbow Roll Snack</title>

  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Fraunces:ital,opsz,wght@0,9..144,400;0,9..144,500;0,9..144,600;1,9..144,400;1,9..144,500&family=DM+Sans:ital,opsz,wght@0,9..40,400;0,9..40,500;0,9..40,700;1,9..40,400&display=swap" rel="stylesheet">

  <link rel="stylesheet" href="{{ asset('crumb/css/vendor/bootstrap.min.css') }}">
  <link rel="stylesheet" href="{{ asset('css/rainbow-app.css') }}">
</head>
<body>
  <div class="auth-wrapper">
    <div class="container">
      <div class="row justify-content-center">
        <div class="col-md-7 col-lg-5">
          <div class="text-center mb-4">
            <a href="{{ url('/') }}" class="d-inline-flex align-items-center gap-2 text-decoration-none">
              <span class="brand-mark rainbow-mark" aria-hidden="true">🌈</span>
              <span class="font-display fs-3 fw-semibold text-crust">Rainbow Roll Snack</span>
            </a>
          </div>

          <div class="rainbow-card-lg p-4 p-md-5">
            <span class="eyebrow-label mb-2">Registrasi Akun</span>
            <h1 class="h3 mb-1">Daftar sebagai Pelanggan</h1>
            <p class="text-ink-soft small mb-4">Buat akun untuk ikut pre-order dan pantau status pesanan Anda.</p>

            @if($errors->any())
              <div class="alert alert-rainbow-danger small py-2 px-3 mb-3">
                <ul class="mb-0 ps-3">
                  @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                  @endforeach
                </ul>
              </div>
            @endif

            <form action="{{ route('register') }}" method="POST">
              @csrf
              <div class="mb-3">
                <label for="nama" class="form-label">Nama Lengkap</label>
                <input type="text" class="form-control" id="nama" name="nama"
                       value="{{ old('nama') }}" placeholder="Nama lengkap Anda" maxlength="100" required autofocus>
              </div>

              <div class="mb-3">
                <label for="nomer_telepon" class="form-label">Nomor Telepon</label>
                <input type="text" class="form-control" id="nomer_telepon" name="nomer_telepon"
                       value="{{ old('nomer_telepon') }}" placeholder="Contoh: 081234567890" maxlength="20" required>
              </div>

              <div class="mb-3">
                <label for="password" class="form-label">Password</label>
                <input type="password" class="form-control" id="password" name="password"
                       placeholder="Minimal 6 karakter" minlength="6" required>
              </div>

              <div class="mb-4">
                <label for="password_confirmation" class="form-label">Konfirmasi Password</label>
                <input type="password" class="form-control" id="password_confirmation" name="password_confirmation"
                       placeholder="Ulangi password" minlength="6" required>
              </div>

              <button type="submit" class="btn btn-berry w-100 py-2 mb-3">Daftar Sekarang</button>
            </form>

            <div class="text-center pt-3 border-top" style="border-color: var(--line) !important;">
              <p class="small text-ink-soft mb-2">
                Sudah punya akun?
                <a href="{{ route('login') }}" class="fw-semibold">Login di sini</a>
              </p>
              <a href="{{ url('/') }}" class="small text-crust fw-semibold">&larr; Kembali ke Beranda</a>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <script src="{{ asset('crumb/js/vendor/bootstrap.bundle.min.js') }}"></script>
</body>
</html>
