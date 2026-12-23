<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Login &mdash; Rainbow Roll Snack</title>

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
            <span class="eyebrow-label mb-2">Selamat Datang</span>
            <h1 class="h3 mb-1">Masuk ke Akun Anda</h1>
            <p class="text-ink-soft small mb-4">Masuk sebagai Pelanggan, Kasir, atau Manajer menggunakan nomor telepon Anda.</p>

            @if(session('success'))
              <div class="alert alert-rainbow-success small py-2 px-3 mb-3">
                {{ session('success') }}
              </div>
            @endif

            @if($errors->any())
              <div class="alert alert-rainbow-danger small py-2 px-3 mb-3">
                {{ $errors->first() }}
              </div>
            @endif

            <form action="{{ route('login') }}" method="POST">
              @csrf
              <div class="mb-3">
                <label for="nomer_telepon" class="form-label">Nomor Telepon</label>
                <input type="text" class="form-control" id="nomer_telepon" name="nomer_telepon"
                       value="{{ old('nomer_telepon') }}" placeholder="Contoh: 0812345678" required autofocus>
              </div>

              <div class="mb-4">
                <label for="password" class="form-label">Password</label>
                <input type="password" class="form-control" id="password" name="password"
                       placeholder="Masukkan password" required>
              </div>

              <button type="submit" class="btn btn-berry w-100 py-2 mb-3">Masuk</button>
            </form>

            <div class="text-center pt-3 border-top" style="border-color: var(--line) !important;">
              <p class="small text-ink-soft mb-2">
                Belum punya akun?
                <a href="{{ route('register') }}" class="fw-semibold">Daftar sebagai Pelanggan</a>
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
