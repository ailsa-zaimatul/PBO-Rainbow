@extends('layouts.app')

@section('title', 'Detail Transaksi ' . $transaksi->id . ' - Manajer')

@section('nav_links')
  <li class="nav-item">
    <a class="nav-link" href="{{ route('manajer.dashboard') }}">Laporan Penjualan</a>
  </li>
  <li class="nav-item">
    <a class="nav-link" href="{{ route('manajer.barang.index') }}">Data Barang</a>
  </li>
  <li class="nav-item">
    <a class="nav-link" href="{{ route('manajer.pengguna.index') }}">Data Pengguna</a>
  </li>
  <li class="nav-item">
    <a class="nav-link active" href="{{ route('manajer.riwayat') }}">Riwayat Transaksi</a>
  </li>
@endsection

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4">
  <div>
    <span class="eyebrow-label mb-1">Rincian Transaksi</span>
    <h1 class="h2 mb-0">{{ $transaksi->id }}</h1>
  </div>
  <a href="{{ route('manajer.riwayat') }}" class="btn btn-outline-crust btn-sm px-3">&larr; Kembali ke Riwayat Transaksi</a>
</div>

<div class="rainbow-card p-4 mb-4">
  <div class="row g-3">
    <div class="col-md-4">
      <span class="small text-ink-soft d-block">Waktu Transaksi</span>
      <strong>{{ $transaksi->waktu_tanggal_transaksi }}</strong>
    </div>
    <div class="col-md-4">
      <span class="small text-ink-soft d-block">Tanggal Ambil</span>
      <strong>{{ $transaksi->tanggal_ambil ?? '-' }}</strong>
    </div>
    <div class="col-md-4">
      <span class="small text-ink-soft d-block">Status Pesanan</span>
      @if($transaksi->status_pesanan == 'pesanan_masuk')
        <span class="badge-pill badge-masuk">Pesanan Masuk</span>
      @elseif($transaksi->status_pesanan == 'diproses')
        <span class="badge-pill badge-proses">Diproses</span>
      @elseif($transaksi->status_pesanan == 'siap_diambil')
        <span class="badge-pill badge-siap">Siap Diambil</span>
      @else
        <span class="badge-pill badge-selesai">Selesai</span>
      @endif
    </div>
    <div class="col-md-4">
      <span class="small text-ink-soft d-block">Kasir</span>
      <strong>{{ $transaksi->kasir->nama ?? '-' }}</strong>
    </div>
    <div class="col-md-4">
      <span class="small text-ink-soft d-block">Pelanggan</span>
      <strong>{{ $transaksi->pelanggan->nama ?? 'Walk-in' }}</strong>
    </div>
    <div class="col-md-4">
      <span class="small text-ink-soft d-block">Metode Pembayaran</span>
      <span class="badge-pill badge-po">{{ strtoupper($transaksi->metode_pembayaran) }}</span>
    </div>
  </div>
</div>

<div class="rainbow-card p-4">
  <h2 class="h5 mb-3">Rincian Barang</h2>
  <div class="table-responsive mb-3">
    <table class="table table-rainbow align-middle">
      <thead>
        <tr>
          <th>Nama Barang</th>
          <th class="text-end">Harga Jual</th>
          <th class="text-center">Qty</th>
          <th class="text-end">Subtotal</th>
        </tr>
      </thead>
      <tbody>
        @foreach($transaksi->details as $d)
          <tr>
            <td class="fw-semibold">{{ $d->barang->nama ?? 'Barang Dihapus' }}</td>
            <td class="text-end">Rp {{ number_format($d->barang->harga_jual ?? 0, 0, ',', '.') }}</td> //mata uang rupiah
            <td class="text-center">{{ $d->qty }}</td>
            <td class="text-end fw-semibold">Rp {{ number_format($d->subtotal_harga, 0, ',', '.') }}</td>
          </tr>
        @endforeach
      </tbody>
    </table>
  </div>

  <div class="row justify-content-end">
    <div class="col-md-5 col-lg-4">
      <div class="p-3 rounded-4 bg-cream-deep">
        <div class="d-flex justify-content-between mb-1">
          <span class="fw-semibold text-crust">Total</span>
          <span class="font-display fs-5 fw-semibold text-berry">Rp {{ number_format($transaksi->qty_harga, 0, ',', '.') }}</span>
        </div>
        <div class="d-flex justify-content-between small text-ink-soft mb-1">
          <span>Dibayar</span>
          <span>Rp {{ number_format($transaksi->nominal, 0, ',', '.') }}</span>
        </div>
        <div class="d-flex justify-content-between small text-ink-soft">
          <span>Kembalian</span>
          <span>Rp {{ number_format($transaksi->kembalian, 0, ',', '.') }}</span>
        </div>
      </div>
    </div>
  </div>
</div>
@endsection
