@extends('layouts.app')

@section('title', 'Menu & Pemesanan - Rainbow Roll Snack')

@section('nav_links')
  <li class="nav-item">
    <a class="nav-link active" href="{{ route('pelanggan.menu') }}">Menu Snack</a>
  </li>
  <li class="nav-item">
    <a class="nav-link" href="{{ route('pelanggan.riwayat') }}">Riwayat Transaksi</a>
  </li>
@endsection

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4">
  <div>
    <span class="eyebrow-label mb-1">Pre-Order &amp; Ready Stock</span>
    <h1 class="h2 mb-0">Katalog Rainbow Roll Snack</h1>
  </div>
  <a href="{{ route('pelanggan.riwayat') }}" class="btn btn-outline-crust btn-sm px-3">Riwayat Transaksi Saya</a>
</div>

<!-- PANTAU STATUS PESANAN AKTIF -->
@if($pesananAktif->count() > 0)
  <div class="rainbow-card p-3 p-md-4 mb-4" style="background: linear-gradient(135deg, var(--sugar) 0%, var(--cream-deep) 100%);">
    <div class="d-flex justify-content-between align-items-center mb-3">
      <h2 class="h5 mb-0">Pantau Status Pesanan Aktif</h2>
      <span class="badge-pill badge-po">{{ $pesananAktif->count() }} Pesanan</span>
    </div>
    <div class="row g-2">
      @foreach($pesananAktif as $aktif)
        <div class="col-md-6">
          <div class="p-3 rounded-4 bg-sugar border d-flex flex-wrap justify-content-between align-items-center gap-2" style="border-color: var(--line) !important;">
            <div>
              <strong class="text-crust d-block">{{ $aktif->id }}</strong>
              <span class="small text-ink-soft">Ambil: {{ $aktif->tanggal_ambil }}</span>
            </div>
            <div class="d-flex align-items-center gap-2">
              @if($aktif->status_pesanan == 'pesanan_masuk')
                <span class="badge-pill badge-masuk">Menunggu Konfirmasi</span>
              @elseif($aktif->status_pesanan == 'diproses')
                <span class="badge-pill badge-proses">Sedang Diproses</span>
              @elseif($aktif->status_pesanan == 'siap_diambil')
                <span class="badge-pill badge-siap">Siap Diambil!</span>
              @endif
              <a href="{{ route('pelanggan.detail', $aktif->id) }}" class="btn btn-outline-berry btn-sm px-3">Detail</a>
            </div>
          </div>
        </div>
      @endforeach
    </div>
  </div>
@endif

<div class="row g-4">
  <!-- KIRI: CARI & KATALOG SNACK -->
  <div class="col-lg-7 col-xl-8">
    <div class="rainbow-card p-3 p-md-4">
      <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <h2 class="h5 mb-0">Pilihan Varian</h2>
        <form method="GET" action="{{ route('pelanggan.menu') }}" class="d-flex gap-2">
          <input type="text" name="search" value="{{ $search }}" class="form-control form-control-sm" placeholder="Cari varian snack..." style="min-width: 210px;">
          <button type="submit" class="btn btn-crust btn-sm px-3">Cari</button>
          @if($search)
            <a href="{{ route('pelanggan.menu') }}" class="btn btn-outline-crust btn-sm px-3">Reset</a>
          @endif
        </form>
      </div>

      <div class="row g-3">
        @forelse($barang as $item)
          <div class="col-sm-6 col-xl-4">
            <div class="product-item-card">
              @if($item->alamat_gambar)
                <img src="{{ asset('storage/' . $item->alamat_gambar) }}" alt="{{ $item->nama }}" class="product-thumb">
              @else
                <div class="product-thumb-placeholder" aria-hidden="true">🍰</div>
              @endif
              <div class="p-3 d-flex flex-column flexgrow-1">
                <div class="d-flex justify-content-between align-items-start gap-2 mb-1">
                  <h3 class="h6 mb-0">{{ $item->nama }}</h3>
                  @if($item->status_po === 'pre_order')
                    <span class="badge-pill badge-po flexshrink-0">Pre-Order</span>
                  @else
                    <span class="badge-pill badge-ready flexshrink-0">Ready</span>
                  @endif
                </div>
                <p class="fw-bold text-berry mb-2">Rp {{ number_format($item->harga_jual, 0, ',', '.') }}</p>
                <p class="small text-ink-soft mb-3 flexgrow-1">{{ $item->deskripsi }}</p>
                <button type="button"
                        class="btn btn-berry btn-sm w-100 mt-auto btn-tambah-pesanan"
                        data-id="{{ $item->id }}"
                        data-nama="{{ $item->nama }}"
                        data-harga="{{ (float) $item->harga_jual }}">
                  + Tambah ke Pesanan
                </button>
              </div>
            </div>
          </div>
        @empty
          <div class="col-12">
            <div class="text-center py-4 text-ink-soft">
              Snack tidak ditemukan.
            </div>
          </div>
        @endforelse
      </div>
    </div>
  </div>

  <!-- KANAN: KERANJANG & PEMBAYARAN -->
  <div class="col-lg-5 col-xl-4">
    <div class="rainbow-card-lg p-3 p-md-4 position-sticky" style="top: 86px;">
      <h2 class="h5 mb-3">Pesanan Anda</h2>

      <div id="pelanggan-client-error" class="alert alert-rainbow-danger small py-2 px-3 mb-3 d-none"></div>

      <form action="{{ route('pelanggan.pesan') }}" method="POST" id="form-pelanggan">
        @csrf

        <div class="table-responsive mb-3">
          <table class="table table-sm table-rainbow align-middle">
            <thead>
              <tr>
                <th>Snack</th>
                <th style="width: 72px;">Qty</th>
                <th class="text-end">Subtotal</th>
                <th style="width: 36px;"></th>
              </tr>
            </thead>
            <tbody id="keranjang-body">
              <tr>
                <td colspan="4" class="text-center text-ink-soft py-3 small">Belum ada snack dipilih.</td>
              </tr>
            </tbody>
          </table>
        </div>

        <div class="d-flex justify-content-between align-items-center p-3 rounded-4 bg-cream-deep mb-3">
          <span class="fw-semibold text-crust">Total Pelunasan</span>
          <span class="font-display fs-4 fw-semibold text-berry">Rp <span id="total-display">0</span></span>
        </div>

        <div class="mb-3">
          <label for="tanggal_ambil" class="form-label">Tanggal &amp; Jam Pengambilan</label>
          <input type="datetime-local" name="tanggal_ambil" id="tanggal_ambil" class="form-control" required>
        </div>

        <div class="mb-3">
          <label for="metode_pembayaran" class="form-label">Metode Pembayaran (Langsung Lunas)</label>
          <select name="metode_pembayaran" id="metode_pembayaran" class="form-select" onchange="togglePembayaran()">
            <option value="qris">QRIS (Non-Tunai)</option>
            <option value="tunai">Cash (Bayar Penuh saat Ambil / di Kasir)</option>
          </select>
        </div>

        <!-- Tampilan QRIS -->
        <div id="area-qris" class="p-3 rounded-4 bg-cream mb-3 border text-center" style="border-color: var(--line) !important; border-style: dashed !important;">
          <p class="fw-semibold text-crust mb-2">Scan QRIS Rainbow Roll Snack</p>
          <img id="qr-img" src="https://api.qrserver.com/v1/create-qr-code/?size=160x160&data=RAINBOW-ROLL-SNACK" alt="QRIS" class="rounded-3 mb-2 bg-white p-1 border">
          <p class="small text-ink-soft mb-0">Lakukan pelunasan sesuai total di atas sebelum menekan tombol Buat Pesanan.</p>
        </div>

        <!-- Info Cash -->
        <div id="area-cash" class="p-3 rounded-4 bg-cream mb-3 border small text-ink-soft" style="display:none; border-color: var(--line) !important;">
          Pembayaran dilakukan secara penuh (Cash / tanpa DP) sebesar <strong class="text-crust">Rp <span id="total-cash">0</span></strong> di kasir Rainbow Roll Snack.
        </div>

        <button type="submit" class="btn btn-berry w-100 py-2">
          Buat Pesanan Sekarang
        </button>
      </form>
    </div>
  </div>
</div>
@endsection

@push('scripts')
<script>
  let keranjang = [];

  (function setMinPickupTime() {
    const input = document.getElementById('tanggal_ambil');
    if (!input) return;
    const now = new Date();
    const pad = n => String(n).padStart(2, '0');
    const localMin = `${now.getFullYear()}-${pad(now.getMonth() + 1)}-${pad(now.getDate())}T${pad(now.getHours())}:${pad(now.getMinutes())}`;
    input.min = localMin;
    if (!input.value) {
      const plus2h = new Date(now.getTime() + 2 * 60 * 60 * 1000);
      input.value = `${plus2h.getFullYear()}-${pad(plus2h.getMonth() + 1)}-${pad(plus2h.getDate())}T${pad(plus2h.getHours())}:${pad(plus2h.getMinutes())}`;
    }
  })();

  document.querySelectorAll('.btn-tambah-pesanan').forEach(function (btn) {
    btn.addEventListener('click', function () {
      const id = parseInt(btn.getAttribute('data-id'), 10);
      const nama = btn.getAttribute('data-nama');
      const harga = parseFloat(btn.getAttribute('data-harga'));
      tambahItem(id, nama, harga);
    });
  });

  function tambahItem(id, nama, harga) {
    hideClientError();
    let ada = keranjang.find(i => i.id === id);
    if (ada) {
      ada.qty++;
    } else {
      keranjang.push({ id, nama, harga, qty: 1 });
    }
    renderKeranjang();
  }

  function updateQty(index, value) {
    let qty = parseInt(value, 10);
    if (isNaN(qty) || qty < 1) qty = 1;
    keranjang[index].qty = qty;
    renderKeranjang();
  }

  function hapusItem(index) {
    keranjang.splice(index, 1);
    renderKeranjang();
  }

  function escapeHtml(str) {
    return String(str).replace(/[&<>"']/g, function (m) {
      return ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' })[m];
    });
  }

  function renderKeranjang() {
    let tbody = document.getElementById('keranjang-body');
    tbody.innerHTML = '';
    let total = 0;

    if (keranjang.length === 0) {
      tbody.innerHTML = '<tr><td colspan="4" class="text-center text-ink-soft py-3 small">Belum ada snack dipilih.</td></tr>';
    } else {
      keranjang.forEach((item, index) => {
        let subtotal = item.harga * item.qty;
        total += subtotal;
        tbody.innerHTML += `
          <tr>
            <td class="small fw-semibold">
              ${escapeHtml(item.nama)}
              <input type="hidden" name="items[${index}][id_barang]" value="${item.id}">
            </td>
            <td>
              <input type="number" name="items[${index}][qty]" value="${item.qty}" min="1"
                     class="form-control form-control-sm px-2 text-center"
                     onchange="updateQty(${index}, this.value)">
            </td>
            <td class="text-end small fw-semibold">Rp ${subtotal.toLocaleString('id-ID')}</td>
            <td class="text-end">
              <button type="button" class="btn btn-sm btn-outline-berry py-0 px-2" onclick="hapusItem(${index})">&times;</button>
            </td>
          </tr>
        `;
      });
    }

    document.getElementById('total-display').innerText = total.toLocaleString('id-ID');
    document.getElementById('total-cash').innerText = total.toLocaleString('id-ID');
    document.getElementById('qr-img').src = `https://api.qrserver.com/v1/create-qr-code/?size=160x160&data=RAINBOW-ROLL-PELANGGAN-${total}`;
  }

  function togglePembayaran() {
    let metode = document.getElementById('metode_pembayaran').value;
    if (metode === 'qris') {
      document.getElementById('area-qris').style.display = 'block';
      document.getElementById('area-cash').style.display = 'none';
    } else {
      document.getElementById('area-qris').style.display = 'none';
      document.getElementById('area-cash').style.display = 'block';
    }
  }

  function showClientError(msg) {
    const box = document.getElementById('pelanggan-client-error');
    box.textContent = msg;
    box.classList.remove('d-none');
  }

  function hideClientError() {
    const box = document.getElementById('pelanggan-client-error');
    box.classList.add('d-none');
  }

  document.getElementById('form-pelanggan').addEventListener('submit', function (e) {
    if (keranjang.length === 0) {
      e.preventDefault();
      showClientError('Pilih minimal 1 snack terlebih dahulu sebelum membuat pesanan.');
    }
  });
</script>
@endpush
