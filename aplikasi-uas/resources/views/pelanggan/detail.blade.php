@extends('layouts.app')

@section('title', 'Detail Pesanan ' . $transaksi->id . ' - Rainbow Roll Snack')

@section('nav_links')
  <li class="nav-item">
    <a class="nav-link" href="{{ route('pelanggan.menu') }}">Menu Snack</a>
  </li>
  <li class="nav-item">
    <a class="nav-link active" href="{{ route('pelanggan.riwayat') }}">Riwayat Transaksi</a>
  </li>
@endsection

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4">
  <div>
    <span class="eyebrow-label mb-1">Pelacakan Pesanan</span>
    <h1 class="h2 mb-0">{{ $transaksi->id }}</h1>
  </div>
  <div class="d-flex gap-2">
    <a href="{{ route('pelanggan.riwayat') }}" class="btn btn-outline-crust btn-sm px-3">&larr; Riwayat</a>
    <a href="{{ route('pelanggan.menu') }}" class="btn btn-berry btn-sm px-3">Pesan Lagi</a>
  </div>
</div>

<!-- Visual Pelacakan Status Pesanan -->
<div class="rainbow-card p-4 mb-4">
  <h2 class="h5 mb-3">Status Pesanan Saat Ini</h2>
  <div class="order-tracker">
    <div class="tracker-step {{ in_array($transaksi->status_pesanan, ['pesanan_masuk', 'diproses', 'siap_diambil', 'selesai']) ? 'active' : '' }}">
      <span class="step-num">01</span>
      Pesanan Masuk
    </div>
    <div class="tracker-step {{ in_array($transaksi->status_pesanan, ['diproses', 'siap_diambil', 'selesai']) ? 'active' : '' }}">
      <span class="step-num">02</span>
      Diproses
    </div>
    <div class="tracker-step {{ in_array($transaksi->status_pesanan, ['siap_diambil', 'selesai']) ? 'active' : '' }}">
      <span class="step-num">03</span>
      Siap Diambil
    </div>
    <div class="tracker-step {{ $transaksi->status_pesanan === 'selesai' ? 'active' : '' }}">
      <span class="step-num">04</span>
      Selesai
    </div>
  </div>
</div>

<div class="rainbow-card p-4 mb-4">
  <div class="row g-3">
    <div class="col-md-3 col-6">
      <span class="small text-ink-soft d-block">Waktu Pesan</span>
      <strong>{{ $transaksi->waktu_tanggal_transaksi }}</strong>
    </div>
    <div class="col-md-3 col-6">
      <span class="small text-ink-soft d-block">Jadwal Pengambilan</span>
      <strong class="text-berry">{{ $transaksi->tanggal_ambil }}</strong>
    </div>
    <div class="col-md-3 col-6">
      <span class="small text-ink-soft d-block">Diproses oleh Kasir</span>
      <strong>{{ $transaksi->kasir->nama ?? 'Menunggu konfirmasi kasir' }}</strong>
    </div>
    <div class="col-md-3 col-6">
      <span class="small text-ink-soft d-block">Metode Pembayaran</span>
      <span class="badge-pill badge-po">{{ strtoupper($transaksi->metode_pembayaran) }} (Lunas)</span>
    </div>
  </div>
</div>

<div class="rainbow-card p-4">
  <h2 class="h5 mb-3">Rincian Item Pesanan</h2>
  <div class="table-responsive mb-3">
    <table class="table table-rainbow align-middle">
      <thead>
        <tr>
          <th>Nama Barang</th>
          <th class="text-end">Harga Satuan</th>
          <th class="text-center">Qty</th>
          <th class="text-end">Subtotal</th>
        </tr>
      </thead>
      <tbody>
        @foreach($transaksi->details as $d)
          <tr>
            <td class="fw-semibold">{{ $d->barang->nama ?? 'Barang Dihapus' }}</td>
            <td class="text-end">Rp {{ number_format($d->barang->harga_jual ?? 0, 0, ',', '.') }}</td>
            <td class="text-center">{{ $d->qty }}</td>
            <td class="text-end fw-semibold">Rp {{ number_format($d->subtotal_harga, 0, ',', '.') }}</td>
          </tr>
        @endforeach
      </tbody>
    </table>
  </div>

  <div class="d-flex justify-content-end">
    <div class="p-3 rounded-4 bg-cream-deep" style="min-width: 260px;">
      <div class="d-flex justify-content-between align-items-center">
        <span class="fw-semibold text-crust">Total Dibayar (Lunas)</span>
        <span class="font-display fs-5 fw-semibold text-berry">Rp {{ number_format($transaksi->qty_harga, 0, ',', '.') }}</span>
      </div>
    </div>
  </div>
</div>
@endsection
