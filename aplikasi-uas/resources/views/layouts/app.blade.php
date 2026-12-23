<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>@yield('title', 'Rainbow Roll Snack')</title>

  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Fraunces:ital,opsz,wght@0,9..144,400;0,9..144,500;0,9..144,600;1,9..144,400;1,9..144,500&family=DM+Sans:ital,opsz,wght@0,9..40,400;0,9..40,500;0,9..40,700;1,9..40,400&display=swap" rel="stylesheet">

  <link rel="stylesheet" href="{{ asset('crumb/css/vendor/bootstrap.min.css') }}">
  <link rel="stylesheet" href="{{ asset('css/rainbow-app.css') }}">
  @stack('styles')
</head>
<body>
  @hasSection('hide_nav')
  @else
    <nav class="navbar navbar-expand-lg rainbow-navbar sticky-top no-print" aria-label="Navigasi Aplikasi">
      <div class="container">
        <a class="navbar-brand" href="{{ url('/') }}">
          <span class="brand-mark rainbow-mark" aria-hidden="true">🌈</span>
          <span>Rainbow Roll Snack</span>
        </a>

        <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#appNavbar"
                aria-controls="appNavbar" aria-expanded="false" aria-label="Buka menu">
          <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="appNavbar">
          <ul class="navbar-nav mx-lg-auto my-2 my-lg-0 gap-1">
            @yield('nav_links')
          </ul>

          <div class="d-flex align-items-center gap-2 flex-wrap">
            @auth
              <span class="user-pill">
                <span>{{ Auth::user()->nama }}</span>
                <span class="role-tag">{{ Auth::user()->role }}</span>
              </span>
              <form action="{{ route('logout') }}" method="POST" class="d-inline">
                @csrf
                <button type="submit" class="btn btn-outline-crust btn-sm px-3">Logout</button>
              </form>
            @endauth
          </div>
        </div>
      </div>
    </nav>
  @endif

  <main class="flex-grow-1 py-4">
    <div class="container">
      @if(session('success'))
        <div class="alert alert-rainbow-success alert-dismissible fade show mb-4 no-print" role="alert">
          <strong>Berhasil!</strong> {{ session('success') }}
          <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
        </div>
      @endif

      @if($errors->any())
        <div class="alert alert-rainbow-danger alert-dismissible fade show mb-4 no-print" role="alert">
          <strong>Periksa kembali input Anda:</strong>
          <ul class="mb-0 mt-1 ps-3">
            @foreach($errors->all() as $error)
              <li>{{ $error }}</li>
            @endforeach
          </ul>
          <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
        </div>
      @endif

      @yield('content')
    </div>
  </main>

  @hasSection('hide_footer')
  @else
    <footer class="app-footer no-print">
      <div class="container d-flex flex-wrap justify-content-between align-items-center gap-2">
        <span>&copy; 2025&ndash;2026 Rainbow Roll Snack &mdash; Sistem Pemesanan &amp; Kasir</span>
        <a href="{{ url('/') }}" class="fw-semibold">Lihat Halaman Utama</a>
      </div>
    </footer>
  @endif

  <script src="{{ asset('crumb/js/vendor/bootstrap.bundle.min.js') }}"></script>
  @stack('scripts')
</body>
</html>
