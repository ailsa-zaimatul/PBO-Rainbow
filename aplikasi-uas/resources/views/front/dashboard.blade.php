<!DOCTYPE html>
<html lang="id">
<head>
  <script>document.documentElement.classList.add('js')</script>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Rainbow Roll Snack &mdash; Katalog &amp; Pre-Order</title>
  <meta name="description" content="Rainbow Roll Snack — camilan bolu gulung pelangi rumahan yang dipanggang segar sesuai jadwal kloter pre-order.">

  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Fraunces:ital,opsz,wght@0,9..144,400;0,9..144,500;0,9..144,600;1,9..144,400;1,9..144,500&family=DM+Sans:ital,opsz,wght@0,9..40,400;0,9..40,500;0,9..40,700;1,9..40,400&display=swap" rel="stylesheet">

  <link rel="stylesheet" href="{{ asset('crumb/css/vendor/bootstrap.min.css') }}">
  <link rel="stylesheet" href="{{ asset('crumb/css/style.css') }}">

  <style>
    /* 1. Pastikan teks menu & tombol navbar selalu 1 baris (tidak patah turun) */
    .site-nav .navbar-brand {
      white-space: nowrap;
      display: inline-flex;
      align-items: center;
      gap: 10px;
    }
    .site-nav .brand-mark.rainbow-mark {
      background: linear-gradient(135deg, #f87171, #fbbf24, #34d399, #60a5fa, #a78bfa);
      display: inline-flex;
      align-items: center;
      justify-content: center;
      font-size: 16px;
      border-radius: 50%;
      width: 34px;
      height: 34px;
      box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
    }
    .site-nav .brand-mark.rainbow-mark::before,
    .site-nav .brand-mark.rainbow-mark::after {
      display: none !important; /* Hilangkan ikon croissant bawaan CSS */
    }
    .site-nav .navbar-nav {
      gap: 6px;
    }
    .site-nav .nav-link,
    .site-nav .nav-actions .btn {
      white-space: nowrap;
    }
    .site-nav .nav-actions {
      display: inline-flex;
      align-items: center;
      gap: 10px;
      flex-shrink: 0;
    }
  </style>
</head>
<body>
  <a class="skip-link" href="#main">Lewati ke konten utama</a>

  <!-- ============ NAVBAR ============ -->
  <header>
    <nav class="site-nav navbar navbar-expand-lg" aria-label="Navigasi Utama">
      <div class="container">
        <a class="navbar-brand" href="#home">
          <span class="brand-mark rainbow-mark" aria-hidden="true">🌈</span> Rainbow Roll Snack
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#primary-nav"
                aria-controls="primary-nav" aria-expanded="false" aria-label="Buka navigasi">
          <span class="bar"></span><span class="bar"></span><span class="bar"></span>
        </button>

        <div class="collapse navbar-collapse" id="primary-nav">
          <ul class="navbar-nav mx-lg-auto mb-2 mb-lg-0">
            <li class="nav-item"><a class="nav-link active" href="#home">Beranda</a></li>
            <li class="nav-item"><a class="nav-link" href="#story">Cerita Kami</a></li>
            <li class="nav-item"><a class="nav-link" href="#menu">Menu PO</a></li>
            <li class="nav-item"><a class="nav-link" href="#bakers">Dapur Kami</a></li>
            <li class="nav-item"><a class="nav-link" href="#lokasi">Alamat Toko</a></li>
          </ul>
          <div class="nav-actions">
            @auth
              @if(Auth::user()->role === 'manajer')
                <a href="{{ route('manajer.dashboard') }}" class="btn btn-berry btn-sm">Dashboard Manajer</a>
              @elseif(Auth::user()->role === 'kasir')
                <a href="{{ route('kasir.index') }}" class="btn btn-berry btn-sm">Halaman Kasir</a>
              @else
                <a href="{{ route('pelanggan.menu') }}" class="btn btn-berry btn-sm">Menu &amp; Pesan</a>
              @endif
            @else
              <a href="{{ route('login') }}" class="btn btn-berry btn-sm">Login</a>
            @endauth
          </div>
        </div>
      </div>
    </nav>
  </header>

  <main id="main">

    <!-- ============ HERO ============ -->
    <section class="hero" id="home" data-section="home">
      <div class="container">
        <div class="hero-grid">
          <div class="hero-content">
            <span class="tag-fresh"><span class="dot" aria-hidden="true"></span>Dibuat fresh dari dapur kami di setiap kloter pre-order</span>
            <h1>Bahan pilihan, <em>tekstur lembut,</em> dibuat dengan penuh cinta</h1>
            <p class="hero-sub">Rainbow Roll Snack mengolah tepung berkualitas, mentega pilihan, dan krim lembut menjadi camilan gulung pelangi rumahan yang selalu layak ditunggu di setiap jadwal buka Pre-Order.</p>
            <div class="hero-cta">
              <a href="#featured" class="btn btn-berry btn-lg">Ikut Pre-Order Sekarang</a>
              <a href="#menu" class="btn btn-outline-crust btn-lg">Lihat Menu Pilihan</a>
            </div>
          </div>
          <div class="hero-media">
            <img class="hero-img" src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSRgXH_12bfPBszagAHiKvbpUzT5HVrmB8xh2NPVe4VrM1vYgm2I9Ex2Kg&s=10" width="900" height="1125"
                 fetchpriority="high" alt="Sajian bolu gulung pelangi lembut buatan dapur rumahan Rainbow Roll Snack">
            <div class="hero-badge">
              <span class="emoji" aria-hidden="true">🌈</span>
              <div>
                <strong>Sejak Nov 2025</strong>
                <span>Dipanggang segar per kloter PO</span>
              </div>
            </div>
          </div>
        </div>
      </div>
      <div class="hero-scallop" aria-hidden="true"></div>
    </section>

    <!-- ============ OUR STORY ============ -->
    <section class="section story" id="story" data-section="story">
      <div class="container">
        <div class="story-grid">
          <div class="story-media reveal">
            <img class="img-a" src="https://www.lemon8-app.com/seo/image?item_id=7525997678703673877&index=0&sign=861cb4dd242496665d6a5ff03729f73d" width="700" height="933" loading="lazy"
                 alt="Proses mengaduk adonan bolu pelangi secara manual di dapur rumahan">
            <img class="img-b" src="{{ asset('crumb/img/story-bread-detail.jpg') }}" width="500" height="500" loading="lazy"
                 alt="Detail tekstur bolu gulung lembut dengan isian krim merata">
          </div>
          <div class="story-copy reveal d1">
            <span class="eyebrow">Cerita kami</span>
            <h2 class="section-title">Dapur rumahan yang lahir <em>dari ketelatenan</em></h2>
            <p class="lead-muted">Berawal sejak November 2025 dari satu oven rumahan, kami selalu mengaduk adonan dari nol dan memanggang setiap lapis pelangi tepat sesuai jadwal kloter pre-order.</p>
            <p>Tidak ada stok beku atau kue yang dihangatkan ulang di dapur kami, karena setiap gulungan dibuat segar dengan ketelitian yang sama seperti untuk meja makan keluarga kami sendiri.</p>
            <div class="stat-row">
              <div class="stat">
                <span class="num"><span data-count="2025" data-suffix="">2025</span></span>
                <span class="lbl">Berdiri sejak Nov</span>
              </div>
              <div class="stat">
                <span class="num"><span data-count="100" data-suffix="%">100%</span></span>
                <span class="lbl">Made to order</span>
              </div>
              <div class="stat">
                <span class="num"><span data-count="0" data-suffix="%">0%</span></span>
                <span class="lbl">Tanpa bahan pengawet</span>
              </div>
            </div>
            <p class="sig">&mdash; Ails &amp; dapur Rainbow Roll Snack</p>
          </div>
        </div>
      </div>
    </section>

    <!-- ============ MENU (TABS) ============ -->
    <section class="section" id="menu" data-section="menu">
      <div class="container">
        <div class="reveal">
          <span class="eyebrow">Kloter PO minggu ini</span>
          <h2 class="section-title">Menu <em>Rainbow Roll</em></h2>
          <p class="lead-muted">Harga tertera per kotak (box) kecuali dicantumkan lain. Pilihan varian menyesuaikan jadwal kloter pre-order &mdash; ini yang sedang kami panggang minggu ini.</p>
        </div>

        <!-- Tombol Tab Kategori -->
        <div class="menu-tabs reveal d1" role="tablist">
          <button type="button" class="menu-tab active" role="tab" id="tab-klasik" data-menu="klasik" aria-controls="panel-klasik" aria-selected="true">Menu Kami</button>
        </div>

        <!-- Panel 1: Klasik & Krim -->
        <div class="menu-panel reveal d2" role="tabpanel" id="panel-klasik" data-panel="klasik" aria-labelledby="tab-klasik">
          <div class="menu-list">
            <div class="menu-item">
              <span class="mi-name">Original Vanilla Cloud <span class="mi-tag">Andalan</span></span>
              <span class="mi-lead" aria-hidden="true"></span>
              <span class="mi-price">Rp 45rb</span>
              <span class="mi-desc">Enam lapis bolu pelangi lembut dengan olesan krim vanila ringan yang tidak enek.</span>
            </div>
            <div class="menu-item">
              <span class="mi-name">Hokkaido Milk Roll <span class="mi-tag">Terlaris</span></span>
              <span class="mi-lead" aria-hidden="true"></span>
              <span class="mi-price">Rp 48rb</span>
              <span class="mi-desc">Krim susu segar bertekstur lembut dengan rasa manis yang pas dan ringan di mulut.</span>
            </div>
            <div class="menu-item">
              <span class="mi-name">Pandan Kaya Swirl</span>
              <span class="mi-lead" aria-hidden="true"></span>
              <span class="mi-price">Rp 48rb</span>
              <span class="mi-desc">Perpaduan aroma daun pandan wangi dengan olesan selai srikaya rumahan.</span>
            </div>
            <div class="menu-item">
              <span class="mi-name">Kopi Susu Caramel</span>
              <span class="mi-lead" aria-hidden="true"></span>
              <span class="mi-price">Rp 50rb</span>
              <span class="mi-desc">Krim kopi susu lembut dengan sentuhan karamel tipis yang harum.</span>
            </div>
          </div>
        </div>

        <!-- Panel 2: Buah & Segar -->
        <div class="menu-panel reveal d2" role="tabpanel" id="panel-buah" data-panel="buah" aria-labelledby="tab-buah" hidden>
          <div class="menu-list">
            <div class="menu-item">
              <span class="mi-name">Strawberry Milk Swirl <span class="mi-tag">Favorit</span></span>
              <span class="mi-lead" aria-hidden="true"></span>
              <span class="mi-price">Rp 50rb</span>
              <span class="mi-desc">Selai stroberi segar berpadu dengan krim susu lembut dan potongan buah asli.</span>
            </div>
            <div class="menu-item">
              <span class="mi-name">Mango Cream Velvet</span>
              <span class="mi-lead" aria-hidden="true"></span>
              <span class="mi-price">Rp 52rb</span>
              <span class="mi-desc">Krim mangga harum yang menyegarkan di antara lapisan bolu pelangi lembut.</span>
            </div>
            <div class="menu-item">
              <span class="mi-name">Blueberry Yogurt Roll</span>
              <span class="mi-lead" aria-hidden="true"></span>
              <span class="mi-price">Rp 52rb</span>
              <span class="mi-desc">Kombinasi selai bluberi asam-manis dan krim yogurt yang ringan.</span>
            </div>
          </div>
        </div>

        <!-- Panel 3: Cokelat & Keju -->
        <div class="menu-panel reveal d2" role="tabpanel" id="panel-cokelat" data-panel="cokelat" aria-labelledby="tab-cokelat" hidden>
          <div class="menu-list">
            <div class="menu-item">
              <span class="mi-name">Cheddar Cheese Velvet <span class="mi-tag">Terlaris</span></span>
              <span class="mi-lead" aria-hidden="true"></span>
              <span class="mi-price">Rp 52rb</span>
              <span class="mi-desc">Krim keju gurih-manis dengan taburan parutan keju cheddar melimpah.</span>
            </div>
            <div class="menu-item">
              <span class="mi-name">Belgian Choco Ganache</span>
              <span class="mi-lead" aria-hidden="true"></span>
              <span class="mi-price">Rp 55rb</span>
              <span class="mi-desc">Isian cokelat hitam pekat yang lumer dan seimbang dengan kelembutan bolu.</span>
            </div>
            <div class="menu-item">
              <span class="mi-name">Choco Crunchy Malt</span>
              <span class="mi-lead" aria-hidden="true"></span>
              <span class="mi-price">Rp 55rb</span>
              <span class="mi-desc">Krim cokelat malt dengan sensasi renyah di setiap gigitan gulungan pelangi.</span>
            </div>
          </div>
        </div>

        <!-- Panel 4: Paket Hampers -->
        <div class="menu-panel reveal d2" role="tabpanel" id="panel-paket" data-panel="paket" aria-labelledby="tab-paket" hidden>
          <div class="menu-list">
            <div class="menu-item">
              <span class="mi-name">Paket Mini Roll Campur <span class="mi-tag">Khusus PO</span></span>
              <span class="mi-lead" aria-hidden="true"></span>
              <span class="mi-price">Rp 65rb</span>
              <span class="mi-desc">Isi 4 gulung ukuran mini dengan empat varian rasa pilihan kloter minggu ini.</span>
            </div>
            <div class="menu-item">
              <span class="mi-name">Kotak Hantaran Spesial</span>
              <span class="mi-lead" aria-hidden="true"></span>
              <span class="mi-price">Rp 95rb</span>
              <span class="mi-desc">2 gulung ukuran penuh bebas pilih varian, lengkap dengan pita dan kartu ucapan.</span>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- ============ FEATURED PRODUCTS ============ -->
    <section class="section products" id="featured" data-section="featured">
      <div class="container">
        <div class="text-center reveal">
          <span class="eyebrow center">Favorit tiap kloter</span>
          <h2 class="section-title">Pilihan <em>paling dicari</em></h2>
          <p class="lead-muted center mx-auto">Masukkan varian favorit ke keranjang untuk mengamankan kuota kloter minggu ini. Semua dipanggang terbatas sesuai jumlah pesanan.</p>
        </div>

        <div class="product-grid mt-section">
          <article class="product-card reveal d1">
            <div class="pc-media">
              <span class="pc-badge">Andalan</span>
              <img src="{{ asset('crumb/img/product-sourdough.jpg') }}" width="640" height="480" loading="lazy"
                   alt="Original Vanilla Cloud Rainbow Roll">
            </div>
            <div class="pc-body">
              <h3>Original Vanilla Cloud</h3>
              <p class="pc-desc">Enam lapis bolu pelangi lembut dengan olesan krim vanila ringan. Cocok untuk teman minum teh sore.</p>
              <div class="pc-foot">
                <span class="pc-price">Rp 45.000</span>
                <button type="button" class="add-btn" data-id="vanilla-cloud" data-name="Original Vanilla Cloud" data-price="45000">
                  <span aria-hidden="true">＋</span> <span class="add-label">Tambah</span>
                </button>
              </div>
            </div>
          </article>

          <article class="product-card reveal d2">
            <div class="pc-media">
              <span class="pc-badge">Terlaris</span>
              <img src="{{ asset('crumb/img/product-layer-cake.jpg') }}" width="640" height="480" loading="lazy"
                   alt="Strawberry Milk Swirl Rainbow Roll">
            </div>
            <div class="pc-body">
              <h3>Strawberry Milk Swirl</h3>
              <p class="pc-desc">Selai stroberi segar berpadu dengan krim susu lembut dan potongan buah asli di setiap gulungan.</p>
              <div class="pc-foot">
                <span class="pc-price">Rp 50.000</span>
                <button type="button" class="add-btn" data-id="strawberry-milk" data-name="Strawberry Milk Swirl" data-price="50000">
                  <span aria-hidden="true">＋</span> <span class="add-label">Tambah</span>
                </button>
              </div>
            </div>
          </article>

          <article class="product-card reveal">
            <div class="pc-media">
              <span class="pc-badge">Terlaris</span>
              <img src="{{ asset('crumb/img/product-pain-au-chocolat.jpg') }}" width="640" height="480" loading="lazy"
                   alt="Cheddar Cheese Velvet Rainbow Roll">
            </div>
            <div class="pc-body">
              <h3>Cheddar Cheese Velvet</h3>
              <p class="pc-desc">Perpaduan krim keju gurih-manis dengan taburan parutan keju cheddar melimpah di bagian dalam dan atas.</p>
              <div class="pc-foot">
                <span class="pc-price">Rp 52.000</span>
                <button type="button" class="add-btn" data-id="cheddar-velvet" data-name="Cheddar Cheese Velvet" data-price="52000">
                  <span aria-hidden="true">＋</span> <span class="add-label">Tambah</span>
                </button>
              </div>
            </div>
          </article>

          <article class="product-card reveal d1">
            <div class="pc-media">
              <img src="{{ asset('crumb/img/product-morning-bun.jpg') }}" width="640" height="480" loading="lazy"
                   alt="Belgian Choco Ganache Rainbow Roll">
            </div>
            <div class="pc-body">
              <h3>Belgian Choco Ganache</h3>
              <p class="pc-desc">Isian cokelat hitam pekat yang lumer dan tidak terlalu manis, berpadu pas dengan kelembutan bolu.</p>
              <div class="pc-foot">
                <span class="pc-price">Rp 55.000</span>
                <button type="button" class="add-btn" data-id="belgian-choco" data-name="Belgian Choco Ganache" data-price="55000">
                  <span aria-hidden="true">＋</span> <span class="add-label">Tambah</span>
                </button>
              </div>
            </div>
          </article>

          <article class="product-card reveal d2">
            <div class="pc-media">
              <span class="pc-badge">Khusus PO</span>
              <img src="{{ asset('crumb/img/product-lemon-cake.jpg') }}" width="640" height="480" loading="lazy"
                   alt="Paket Mini Roll Campur">
            </div>
            <div class="pc-body">
              <h3>Paket Mini Roll Campur</h3>
              <p class="pc-desc">Satu kotak berisi empat gulung ukuran mini dengan empat varian rasa pilihan dalam satu kloter PO.</p>
              <div class="pc-foot">
                <span class="pc-price">Rp 65.000</span>
                <button type="button" class="add-btn" data-id="mini-assorted" data-name="Paket Mini Roll Campur" data-price="65000">
                  <span aria-hidden="true">＋</span> <span class="add-label">Tambah</span>
                </button>
              </div>
            </div>
          </article>
        </div>

        <div class="text-center mt-section reveal">
          @auth
            @if(Auth::user()->role === 'pelanggan')
              <a href="{{ route('pelanggan.menu') }}" class="btn btn-crust btn-lg">Lanjutkan ke Menu &amp; Pemesanan</a>
            @elseif(Auth::user()->role === 'kasir')
              <a href="{{ route('kasir.index') }}" class="btn btn-crust btn-lg">Buka Halaman Kasir</a>
            @else
              <a href="{{ route('manajer.dashboard') }}" class="btn btn-crust btn-lg">Buka Dashboard Manajer</a>
            @endif
          @else
            <a href="{{ route('login') }}" class="btn btn-crust btn-lg">Login untuk Mulai Pre-Order</a>
          @endauth
        </div>
      </div>
    </section>

    <!-- ============ CUSTOM CAKES / HAMPERS BAND ============ -->
    <section class="section cta-band" id="custom" data-section="custom">
      <div class="container">
        <div class="cta-band-inner reveal">
          <div class="cta-band-copy">
            <span class="eyebrow">Hantaran &amp; Pesanan Khusus</span>
            <h2>Berbagi manis di setiap <em>momen spesial</em></h2>
            <p>Ulang tahun, acara keluarga, hingga bingkisan hari raya &mdash; beri tahu kebutuhan Anda dan kami siapkan kemasan pita beserta kartu ucapan khusus. Pemesanan paket hantaran maksimal H-3 sebelum hari pengiriman.</p>
            <div class="hero-cta">
              <a href="{{ Auth::check() && Auth::user()->role === 'pelanggan' ? route('pelanggan.menu') : route('login') }}" class="btn btn-berry btn-lg">Buat Pesanan</a>
              <a href="#menu" class="btn btn-ghost btn-lg">Lihat Menu</a>
            </div>
          </div>
          <div class="cta-band-media">
            <img src="{{ asset('crumb/img/custom-cake.jpg') }}" width="700" height="560" loading="lazy"
                 alt="Paket hantaran Rainbow Roll Snack dengan pita dan kartu ucapan">
          </div>
        </div>
      </div>
    </section>

    <!-- ============ PROCESS + BAKERS ============ -->
    <section class="section" id="bakers" data-section="bakers">
      <div class="container">
        <div class="text-center reveal">
          <span class="eyebrow center">Dari dapur ke meja Anda</span>
          <h2 class="section-title">Alur sistem Pre-Order kami</h2>
          <p class="lead-muted center mx-auto">Tanpa stok lama. Setiap gulungan diproses berurutan begitu kuota kloter terpenuhi.</p>
        </div>

        <div class="process-steps mt-section">
          <div class="step reveal">
            <div class="step-ico" aria-hidden="true">📋</div>
            <span class="step-num">Tahap 01</span>
            <h3>Buka Kloter PO</h3>
            <p>Pilih varian favorit dan amankan slot pesanan Anda sebelum kuota kloter mingguan ditutup.</p>
          </div>
          <div class="step reveal d1">
            <div class="step-ico" aria-hidden="true">🥣</div>
            <span class="step-num">Tahap 02</span>
            <h3>Racik &amp; Panggang</h3>
            <p>Adonan enam warna diaduk dari nol dan dipanggang perlahan di pagi hari jadwal pengiriman.</p>
          </div>
          <div class="step reveal d2">
            <div class="step-ico" aria-hidden="true">🍰</div>
            <span class="step-num">Tahap 03</span>
            <h3>Oles &amp; Gulung</h3>
            <p>Setelah bolu mendingin sempurna, krim dioles merata lalu digulung rapi dengan tangan.</p>
          </div>
          <div class="step reveal d3">
            <div class="step-ico" aria-hidden="true">📦</div>
            <span class="step-num">Tahap 04</span>
            <h3>Kirim &amp; Ambil</h3>
            <p>Pesanan dikemas higienis dan siap diambil atau diantar dalam kondisi paling segar.</p>
          </div>
        </div>

        <div class="text-center reveal">
          <span class="eyebrow center">Di balik dapur rumahan</span>
          <h2 class="section-title">Kenali tim kami</h2>
        </div>

        <div class="team-grid mt-section">
          <div class="team-card reveal">
            <img class="avatar" src="{{ asset('crumb/img/team-elena.jpg') }}" width="480" height="480" loading="lazy"
                 alt="Ails, pendiri dan peracik resep Rainbow Roll Snack">
            <h3>Ails</h3>
            <p class="role">Pendiri &amp; Kepala Dapur</p>
            <p>Merintis Rainbow Roll Snack sejak November 2025. Teliti menjaga kelembutan tekstur bolu dan takaran manis di setiap loyang.</p>
          </div>
          <div class="team-card reveal d1">
            <img class="avatar" src="{{ asset('crumb/img/team-tomas.jpg') }}" width="480" height="480" loading="lazy"
                 alt="Kevin Tan, penanggung jawab krim dan isian">
            <h3>Kevin Tan</h3>
            <p class="role">Racikan Krim &amp; Isian</p>
            <p>Memastikan setiap olesan krim susu, selai buah, hingga lelehan cokelat terasa lembut dan tidak mudah enek.</p>
          </div>
          <div class="team-card reveal d2">
            <img class="avatar" src="{{ asset('crumb/img/team-priya.jpg') }}" width="480" height="480" loading="lazy"
                 alt="Felicia Wong, penata kemasan dan koordinasi PO">
            <h3>Felicia Wong</h3>
            <p class="role">Kemasan &amp; Jadwal PO</p>
            <p>Menata setiap kotak hantaran agar tiba dengan rapi sekaligus mengatur jadwal pengiriman tiap kloter pre-order.</p>
          </div>
        </div>
      </div>
    </section>

    <!-- ============ ALAMAT TOKO ============ -->
    <section class="section locations" id="lokasi" data-section="lokasi">
      <div class="container">
        <div class="text-center reveal">
          <span class="eyebrow center">Lokasi gerai</span>
          <h2 class="section-title">Alamat <em>Rainbow Roll Snack</em></h2>
          <p class="lead-muted center mx-auto">Kunjungi gerai kami sesuai alamat di bawah ini untuk melihat produk atau mengambil pesanan yang sudah disiapkan.</p>
        </div>

        <div class="loc-grid mt-section">
          <div class="loc-card reveal">
            <img src="{{ asset('crumb/img/shop-mill.jpg') }}" width="720" height="450" loading="lazy"
                 alt="Gerai Rainbow Roll Snack di Jalan Pelangi Manis">
            <div class="loc-body">
              <h3>Gerai Pelangi Manis</h3>
              <p class="loc-addr" id="alamat-1">Jl. Pelangi Manis No. 18, Blok Cendana, Kec. Sukamaju, Kota Bahagia 66118</p>
              <div class="d-flex flex-wrap gap-2 mt-3">
                <button type="button" class="btn btn-outline-crust btn-sm" data-copy-target="#alamat-1">Salin Alamat</button>
                <a href="https://maps.google.com/?q=Jl.+Pelangi+Manis+No.+18,+Blok+Cendana,+Kota+Bahagia"
                   target="_blank" rel="noopener noreferrer" class="btn btn-berry btn-sm">Buka Peta</a>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- ============ GALLERY ============ -->
    <section class="section" id="gallery" data-section="gallery">
      <div class="container">
        <div class="text-center reveal">
          <span class="eyebrow center">Baru keluar dari oven</span>
          <h2 class="section-title">Dari dapur kami ke meja Anda</h2>
        </div>

        <div class="gallery-grid mt-section reveal">
          <button class="g-item wide" type="button" data-full="{{ asset('crumb/img/gallery-1.jpg') }}" data-alt="Deretan bolu gulung pelangi segar siap kemas" aria-label="Buka gambar: bolu gulung pelangi">
            <img src="{{ asset('crumb/img/gallery-1.jpg') }}" width="1200" height="600" loading="lazy" alt="Deretan bolu gulung pelangi segar siap kemas">
          </button>
          <button class="g-item" type="button" data-full="{{ asset('crumb/img/gallery-2.jpg') }}" data-alt="Proses mengayak tepung dan menyiapkan adonan" aria-label="Buka gambar: persiapan adonan">
            <img src="{{ asset('crumb/img/gallery-2.jpg') }}" width="600" height="600" loading="lazy" alt="Proses mengayak tepung dan menyiapkan adonan">
          </button>
          <button class="g-item" type="button" data-full="{{ asset('crumb/img/gallery-3.jpg') }}" data-alt="Olesan krim lembut di atas lapisan bolu" aria-label="Buka gambar: olesan krim">
            <img src="{{ asset('crumb/img/gallery-3.jpg') }}" width="600" height="600" loading="lazy" alt="Olesan krim lembut di atas lapisan bolu">
          </button>
          <button class="g-item" type="button" data-full="{{ asset('crumb/img/gallery-4.jpg') }}" data-alt="Potongan Rainbow Roll menemani secangkir kopi" aria-label="Buka gambar: teman minum kopi">
            <img src="{{ asset('crumb/img/gallery-4.jpg') }}" width="600" height="600" loading="lazy" alt="Potongan Rainbow Roll menemani secangkir kopi">
          </button>
          <button class="g-item" type="button" data-full="{{ asset('crumb/img/gallery-5.jpg') }}" data-alt="Pilihan varian rasa dalam satu kloter" aria-label="Buka gambar: pilihan varian">
            <img src="{{ asset('crumb/img/gallery-5.jpg') }}" width="600" height="600" loading="lazy" alt="Pilihan varian rasa dalam satu kloter">
          </button>
          <button class="g-item" type="button" data-full="{{ asset('crumb/img/gallery-6.jpg') }}" data-alt="Proses memanggang adonan di oven" aria-label="Buka gambar: proses memanggang">
            <img src="{{ asset('crumb/img/gallery-6.jpg') }}" width="600" height="600" loading="lazy" alt="Proses memanggang adonan di oven">
          </button>
          <button class="g-item" type="button" data-full="{{ asset('crumb/img/gallery-7.jpg') }}" data-alt="Irisan bolu gulung dengan lapisan warna cerah" aria-label="Buka gambar: irisan bolu pelangi">
            <img src="{{ asset('crumb/img/gallery-7.jpg') }}" width="600" height="600" loading="lazy" alt="Irisan bolu gulung dengan lapisan warna cerah">
          </button>
          <button class="g-item" type="button" data-full="{{ asset('crumb/img/gallery-8.jpg') }}" data-alt="Kotak kemasan rapi siap kirim" aria-label="Buka gambar: kemasan siap kirim">
            <img src="{{ asset('crumb/img/gallery-8.jpg') }}" width="600" height="600" loading="lazy" alt="Kotak kemasan rapi siap kirim">
          </button>
        </div>

        <p class="insta-handle reveal">Tandai kami di <a href="#gallery">@rainbowrollsnack</a> &mdash; kami senang melihat momen camilan Anda.</p>
      </div>
    </section>

    <!-- ============ TESTIMONIALS ============ -->
    <section class="section products" id="reviews" data-section="reviews">
      <div class="container">
        <div class="text-center reveal">
          <span class="eyebrow center">Cerita pelanggan</span>
          <h2 class="section-title">Disukai sejak kloter pertama</h2>
        </div>

        <div class="testi-grid mt-section">
          <figure class="testi-card reveal">
            <span class="quote-mark" aria-hidden="true">&rdquo;</span>
            <div class="stars" aria-label="Penilaian 5 dari 5">★★★★★</div>
            <blockquote><p>Bolunya lembut banget dan krimnya tidak bikin enek sama sekali. Selalu ikut rebutan slot PO setiap akhir pekan.</p></blockquote>
            <figcaption class="testi-who">
              <img src="{{ asset('crumb/img/avatar-anna.jpg') }}" width="96" height="96" loading="lazy" alt="Foto profil Clarissa Wijaya">
              <div><strong>Clarissa Wijaya</strong><span>Pelanggan sejak Nov 2025</span></div>
            </figcaption>
          </figure>

          <figure class="testi-card reveal d1">
            <span class="quote-mark" aria-hidden="true">&rdquo;</span>
            <div class="stars" aria-label="Penilaian 5 dari 5">★★★★★</div>
            <blockquote><p>Pesan Paket Hantaran Spesial untuk acara keluarga, kemasannya rapi dan rasanya langsung habis dalam sekejap.</p></blockquote>
            <figcaption class="testi-who">
              <img src="{{ asset('crumb/img/avatar-marcus.jpg') }}" width="96" height="96" loading="lazy" alt="Foto profil Hendra Gunawan">
              <div><strong>Hendra Gunawan</strong><span>Pesanan hantaran</span></div>
            </figcaption>
          </figure>

          <figure class="testi-card reveal d2">
            <span class="quote-mark" aria-hidden="true">&rdquo;</span>
            <div class="stars" aria-label="Penilaian 5 dari 5">★★★★★</div>
            <blockquote><p>Varian Cheddar Cheese Velvet dan Hokkaido Milk-nya juara. Benar-benar terasa kualitas kue rumahan yang baru matang.</p></blockquote>
            <figcaption class="testi-who">
              <img src="{{ asset('crumb/img/avatar-sofia.jpg') }}" width="96" height="96" loading="lazy" alt="Foto profil Jessica Lim">
              <div><strong>Ligas</strong><span>Pelanggan setia PO</span></div>
            </figcaption>
          </figure>
        </div>
      </div>
    </section>

  </main>

  <!-- ============ FOOTER ============ -->
  <footer class="site-footer">
    <div class="container">
      <div class="row g-4">
        <div class="col-lg-4 col-md-6">
          <span class="footer-brand"><span class="brand-mark rainbow-mark" aria-hidden="true">🌈</span> Rainbow Roll Snack</span>
          <p>Dapur camilan rumahan sejak November 2025. Bolu gulung pelangi lembut yang dipanggang segar sesuai jadwal kloter pre-order.</p>
        </div>
        <div class="col-lg-2 col-md-6">
          <h4>Navigasi</h4>
          <ul class="footer-links">
            <li><a href="#home">Beranda</a></li>
            <li><a href="#story">Cerita Kami</a></li>
            <li><a href="#menu">Menu PO</a></li>
            <li><a href="#bakers">Dapur Kami</a></li>
          </ul>
        </div>
        <div class="col-lg-3 col-md-6">
          <h4>Informasi PO</h4>
          <ul class="footer-links">
            <li><a href="#lokasi">Alamat toko</a></li>
            <li><a href="#reviews">Testimoni</a></li>
            <li><a href="{{ route('login') }}">Masuk / Login</a></li>
            <li><a href="{{ route('register') }}">Daftar Pelanggan</a></li>
          </ul>
        </div>
        <div class="col-lg-3 col-md-6">
          <h4>Kontak</h4>
          <p>Masukkan pesanan Anda dan jangan lupa berikan bintang lima.</p>
        </div>
      </div>
      <div class="footer-bottom">
        <p>&copy; 2025&ndash;2026 Rainbow Roll Snack. Dibuat dengan sepenuh hati.</p>
      </div>
    </div>
  </footer>

  <!-- Lightbox -->
  <div class="lightbox" id="lightbox" role="dialog" aria-modal="true" aria-label="Penampil gambar" aria-hidden="true">
    <button class="lightbox-close" type="button" aria-label="Tutup gambar">✕</button>
    <button class="lightbox-nav prev" type="button" aria-label="Gambar sebelumnya">‹</button>
    <img src="" alt="">
    <button class="lightbox-nav next" type="button" aria-label="Gambar berikutnya">›</button>
    <p class="lightbox-cap"></p>
  </div>

  <!-- Toast -->
  <div class="toast-note" id="toast" role="status" aria-live="polite"></div>

  <script src="{{ asset('crumb/js/vendor/bootstrap.bundle.min.js') }}"></script>
  <script src="{{ asset('crumb/js/main.js') }}"></script>
  <script>
    (function () {
      function showToast(msg) {
        var t = document.getElementById("toast");
        if (!t) return;
        t.textContent = "🌈 " + msg;
        t.classList.add("show");
        clearTimeout(showToast._timer);
        showToast._timer = setTimeout(function () { t.classList.remove("show"); }, 2600);
      }

      document.querySelectorAll("[data-copy-target]").forEach(function (btn) {
        btn.addEventListener("click", function () {
          var target = document.querySelector(btn.getAttribute("data-copy-target"));
          if (!target) return;
          var text = target.textContent.trim();
          var original = btn.textContent;
          function done() {
            btn.textContent = "Alamat Disalin!";
            showToast("Alamat gerai berhasil disalin.");
            setTimeout(function () { btn.textContent = original; }, 1800);
          }
          if (navigator.clipboard && navigator.clipboard.writeText) {
            navigator.clipboard.writeText(text).then(done).catch(done);
          } else {
            var ta = document.createElement("textarea");
            ta.value = text;
            document.body.appendChild(ta);
            ta.select();
            try { document.execCommand("copy"); } catch (e) {}
            document.body.removeChild(ta);
            done();
          }
        });
      });
    })();
  </script>
</body>
</html>
