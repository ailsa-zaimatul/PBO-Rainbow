@extends('layouts.app')

@section('title', 'Kasir - Rainbow Roll Snack')

@section('nav_links')
  <li class="nav-item">
    <a class="nav-link active" href="{{ route('kasir.index') }}">Kasir</a>
  </li>
  <li class="nav-item">
    <a class="nav-link" href="{{ route('kasir.riwayat') }}">Riwayat Transaksi</a>
  </li>
@endsection

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4">
  <div>
    <span class="eyebrow-label mb-1">Point of Sale</span>
    <h1 class="h2 mb-0">Kasir &amp; Antrean Pesanan</h1>
  </div>
  <a href="{{ route('kasir.riwayat') }}" class="btn btn-outline-crust btn-sm px-3">Lihat Riwayat Transaksi</a>
</div>

<div class="row g-4">
  <!-- BAGIAN KIRI: KATALOG & PESANAN AKTIF -->
  <div class="col-lg-7 col-xl-8">
    <div class="rainbow-card p-3 p-md-4 mb-4">
      <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <h2 class="h5 mb-0">Pilih Varian Snack</h2>
        <form method="GET" action="{{ route('kasir.index') }}" class="d-flex gap-2">
          <input type="text" name="search" value="{{ $search }}" class="form-control form-control-sm" placeholder="Cari nama snack..." style="min-width: 210px;">
          <button type="submit" class="btn btn-crust btn-sm px-3">Cari</button>
          @if($search)
            <a href="{{ route('kasir.index') }}" class="btn btn-outline-crust btn-sm px-3">Reset</a>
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
              <div class="p-3 d-flex flex-column flex-grow-1">
                <div class="d-flex justify-content-between align-items-start gap-2 mb-1">
                  <h3 class="h6 mb-0">{{ $item->nama }}</h3>
                  @if($item->status_po === 'pre_order')
                    <span class="badge-pill badge-po flex-shrink-0">Pre-Order</span>
                  @else
                    <span class="badge-pill badge-ready flex-shrink-0">Ready</span>
                  @endif
                </div>
                <p class="fw-bold text-berry mb-3">Rp {{ number_format($item->harga_jual, 0, ',', '.') }}</p>
                <button type="button"
                        class="btn btn-crust btn-sm w-100 mt-auto btn-tambah-item"
                        data-id="{{ $item->id }}"
                        data-nama="{{ $item->nama }}"
                        data-harga="{{ (float) $item->harga_jual }}">
                  + Tambah ke Keranjang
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

    <!-- MONITOR PESANAN AKTIF -->
    <div class="rainbow-card p-3 p-md-4">
      <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="h5 mb-0">Pesanan Aktif (Ubah Status)</h2>
        <span class="badge-pill badge-po">{{ $pesananAktif->count() }} Aktif</span>
      </div>

      <div class="table-responsive">
        <table class="table table-rainbow align-middle">
          <thead>
            <tr>
              <th>ID Transaksi</th>
              <th>Pemesan</th>
              <th>Total</th>
              <th>Status</th>
              <th class="text-end">Aksi</th>
            </tr>
          </thead>
          <tbody>
            @forelse($pesananAktif as $p)
              <tr>
                <td>
                  <a href="{{ route('kasir.detail', $p->id) }}" class="fw-semibold">{{ $p->id }}</a>
                  <div class="small text-ink-soft">{{ $p->waktu_tanggal_transaksi }}</div>
                </td>
                <td>{{ $p->pelanggan->nama ?? 'Walk-in' }}</td>
                <td class="fw-semibold">Rp {{ number_format($p->qty_harga, 0, ',', '.') }}</td>
                <td>
                  <form action="{{ route('kasir.status', $p->id) }}" method="POST">
                    @csrf
                    @method('PATCH')
                    <select name="status_pesanan" class="form-select form-select-sm" onchange="this.form.submit()">
                      <option value="pesanan_masuk" {{ $p->status_pesanan == 'pesanan_masuk' ? 'selected' : '' }}>Pesanan Masuk</option>
                      <option value="diproses" {{ $p->status_pesanan == 'diproses' ? 'selected' : '' }}>Diproses</option>
                      <option value="siap_diambil" {{ $p->status_pesanan == 'siap_diambil' ? 'selected' : '' }}>Siap Diambil</option>
                      <option value="selesai" {{ $p->status_pesanan == 'selesai' ? 'selected' : '' }}>Selesai (Diambil)</option>
                    </select>
                  </form>
                </td>
                <td class="text-end">
                  <a href="{{ route('kasir.struk', $p->id) }}" target="_blank" class="btn btn-outline-berry btn-sm px-3">Struk</a>
                </td>
              </tr>
            @empty
              <tr>
                <td colspan="5" class="text-center text-ink-soft py-4">Belum ada pesanan aktif saat ini.</td>
              </tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </div>
  </div>

  <!-- BAGIAN KANAN: KERANJANG & PEMBAYARAN -->
  <div class="col-lg-5 col-xl-4">
    <div class="rainbow-card-lg p-3 p-md-4 position-sticky" style="top: 86px;">
      <h2 class="h5 mb-3">Keranjang Pesanan</h2>

      <div id="kasir-client-error" class="alert alert-rainbow-danger small py-2 px-3 mb-3 d-none"></div>

      <form action="{{ route('kasir.store') }}" method="POST" id="form-kasir">
        @csrf

        <div class="table-responsive mb-3">
          <table class="table table-sm table-rainbow align-middle">
            <thead>
              <tr>
                <th>Barang</th>
                <th style="width: 72px;">Qty</th>
                <th class="text-end">Subtotal</th>
                <th style="width: 36px;"></th>
              </tr>
            </thead>
            <tbody id="keranjang-body">
              <tr id="keranjang-kosong">
                <td colspan="4" class="text-center text-ink-soft py-3 small">Belum ada barang di keranjang.</td>
              </tr>
            </tbody>
          </table>
        </div>

        <div class="d-flex justify-content-between align-items-center p-3 rounded-4 bg-cream-deep mb-3">
          <span class="fw-semibold text-crust">Total Belanja</span>
          <span class="font-display fs-4 fw-semibold text-berry">Rp <span id="total-display">0</span></span>
        </div>

        <div class="mb-3">
          <label for="tanggal_ambil" class="form-label">Tanggal Ambil (Opsional)</label>
          <input type="datetime-local" name="tanggal_ambil" id="tanggal_ambil" class="form-control">
        </div>

        <div class="mb-3">
          <label for="metode_pembayaran" class="form-label">Metode Pembayaran (Pelunasan)</label>
          <select name="metode_pembayaran" id="metode_pembayaran" class="form-select" onchange="togglePembayaran()">
            <option value="tunai">Tunai (Cash)</option>
            <option value="qris">Non-Tunai (QRIS)</option>
          </select>
        </div>

        <!-- Area Bayar Tunai -->
        <div id="area-tunai" class="p-3 rounded-4 bg-cream mb-3 border" style="border-color: var(--line) !important;">
          <label for="nominal" class="form-label">Uang Dibayarkan (Rp)</label>
          <input type="number" name="nominal" id="nominal" class="form-control mb-2" min="0" oninput="hitungKembalian()" value="0" required>
          <div class="d-flex flex-wrap gap-1 mb-2">
            <button type="button" class="btn btn-outline-crust btn-sm py-0 px-2" onclick="setUangPas()">Uang Pas</button>
            <button type="button" class="btn btn-outline-crust btn-sm py-0 px-2" onclick="setNominal(50000)">50rb</button>
            <button type="button" class="btn btn-outline-crust btn-sm py-0 px-2" onclick="setNominal(100000)">100rb</button>
          </div>
          <div class="d-flex justify-content-between small pt-1">
            <span class="text-ink-soft">Kembalian:</span>
            <strong class="text-crust">Rp <span id="kembalian-display">0</span></strong>
          </div>
        </div>

        <!-- Area Bayar Non-Tunai / QRIS -->
        <div id="area-qris" class="p-3 rounded-4 bg-cream mb-3 border text-center" style="display:none; border-color: var(--line) !important; border-style: dashed !important;">
          <p class="fw-semibold text-crust mb-2">Scan QRIS Rainbow Roll Snack</p>
          <img id="qr-img" src="https://api.qrserver.com/v1/create-qr-code/?size=160x160&data=RAINBOW-ROLL-SNACK" alt="Kode QRIS" class="rounded-3 mb-2 bg-white p-1 border">
          <p class="small text-ink-soft mb-0">Pastikan pelanggan sudah melunasi pembayaran sebelum klik proses.</p>
        </div>

        <button type="submit" class="btn btn-berry w-100 py-2">
          Proses &amp; Cetak Struk
        </button>
      </form>
    </div>
  </div>
</div>
@endsection

@push('scripts')
<script>
  let keranjang = [];

  document.querySelectorAll('.btn-tambah-item').forEach(function (btn) {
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
      tbody.innerHTML = '<tr><td colspan="4" class="text-center text-ink-soft py-3 small">Belum ada barang di keranjang.</td></tr>';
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
    document.getElementById('qr-img').src = `https://api.qrserver.com/v1/create-qr-code/?size=160x160&data=RAINBOW-ROLL-TOTAL-${total}`;

    if (document.getElementById('metode_pembayaran').value === 'qris') {
      document.getElementById('nominal').value = total;
    }
    hitungKembalian();
  }

  function togglePembayaran() {
    let metode = document.getElementById('metode_pembayaran').value;
    let total = keranjang.reduce((sum, item) => sum + (item.harga * item.qty), 0);

    if (metode === 'qris') {
      document.getElementById('area-tunai').style.display = 'none';
      document.getElementById('area-qris').style.display = 'block';
      document.getElementById('nominal').value = total;
    } else {
      document.getElementById('area-tunai').style.display = 'block';
      document.getElementById('area-qris').style.display = 'none';
      document.getElementById('nominal').value = 0;
      hitungKembalian();
    }
  }

  function setUangPas() {
    let total = keranjang.reduce((sum, item) => sum + (item.harga * item.qty), 0);
    document.getElementById('nominal').value = total;
    hitungKembalian();
  }

  function setNominal(val) {
    document.getElementById('nominal').value = val;
    hitungKembalian();
  }

  function hitungKembalian() {
    let total = keranjang.reduce((sum, item) => sum + (item.harga * item.qty), 0);
    let bayar = parseFloat(document.getElementById('nominal').value) || 0;
    let kembali = bayar - total;
    document.getElementById('kembalian-display').innerText = (kembali >= 0 ? kembali : 0).toLocaleString('id-ID');
  }

  function showClientError(msg) {
    const box = document.getElementById('kasir-client-error');
    box.textContent = msg;
    box.classList.remove('d-none');
  }

  function hideClientError() {
    const box = document.getElementById('kasir-client-error');
    box.classList.add('d-none');
  }

  document.getElementById('form-kasir').addEventListener('submit', function (e) {
    if (keranjang.length === 0) {
      e.preventDefault();
      showClientError('Tambahkan minimal 1 snack ke keranjang terlebih dahulu.');
      return;
    }
    let metode = document.getElementById('metode_pembayaran').value;
    let total = keranjang.reduce((sum, item) => sum + (item.harga * item.qty), 0);
    let bayar = parseFloat(document.getElementById('nominal').value) || 0;
    if (metode === 'tunai' && bayar < total) {
      e.preventDefault();
      showClientError('Nominal pembayaran tunai kurang dari total belanja.');
    }
  });
</script>
@endpush
