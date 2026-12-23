@extends('layouts.app')

@section('title', 'Dashboard Manajer - Rainbow Roll Snack')

@section('nav_links')
  <li class="nav-item">
    <a class="nav-link active" href="{{ route('manajer.dashboard') }}">Laporan Penjualan</a>
  </li>
  <li class="nav-item">
    <a class="nav-link" href="{{ route('manajer.barang.index') }}">Data Barang</a>
  </li>
  <li class="nav-item">
    <a class="nav-link" href="{{ route('manajer.pengguna.index') }}">Data Pengguna</a>
  </li>
  <li class="nav-item">
    <a class="nav-link" href="{{ route('manajer.riwayat') }}">Riwayat Transaksi</a>
  </li>
@endsection

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4">
  <div>
    <span class="eyebrow-label mb-1">Ringkasan Bisnis</span>
    <h1 class="h2 mb-0">Laporan Analisis Penjualan</h1>
  </div>
  <a href="{{ route('manajer.laporan.ekspor', ['tgl_mulai' => $tglMulai, 'tgl_selesai' => $tglSelesai]) }}"
     class="btn btn-berry btn-sm px-4">
    Ekspor Laporan (CSV / Excel)
  </a>
</div>

<!-- Filter Tanggal -->
<div class="rainbow-card p-3 p-md-4 mb-4">
  <form method="GET" action="{{ route('manajer.dashboard') }}" class="row g-3 align-items-end">
    <div class="col-sm-5 col-md-4">
      <label for="tgl_mulai" class="form-label">Dari Tanggal</label>
      <input type="date" id="tgl_mulai" name="tgl_mulai" value="{{ $tglMulai }}" class="form-control">
    </div>
    <div class="col-sm-5 col-md-4">
      <label for="tgl_selesai" class="form-label">Sampai Tanggal</label>
      <input type="date" id="tgl_selesai" name="tgl_selesai" value="{{ $tglSelesai }}" class="form-control">
    </div>
    <div class="col-sm-2 col-md-4 d-flex gap-2">
      <button type="submit" class="btn btn-crust px-4">Terapkan Filter</button>
      <a href="{{ route('manajer.dashboard') }}" class="btn btn-outline-crust px-3">Reset</a>
    </div>
  </form>
</div>

<!-- Ringkasan Analisis -->
<div class="row g-3 mb-4">
  <div class="col-sm-6 col-xl-3">
    <div class="stat-card">
      <div class="stat-label">Total Transaksi</div>
      <div class="stat-value">{{ $totalTransaksi }} <span class="fs-6 fw-normal text-ink-soft">Pesanan</span></div>
    </div>
  </div>
  <div class="col-sm-6 col-xl-3">
    <div class="stat-card">
      <div class="stat-label">Total Omzet (Penjualan)</div>
      <div class="stat-value">Rp {{ number_format($totalOmzet, 0, ',', '.') }}</div>
    </div>
  </div>
  <div class="col-sm-6 col-xl-3">
    <div class="stat-card">
      <div class="stat-label">Total Modal (HPP)</div>
      <div class="stat-value">Rp {{ number_format($totalModal, 0, ',', '.') }}</div>
    </div>
  </div>
  <div class="col-sm-6 col-xl-3">
    <div class="stat-card accent">
      <div class="stat-label text-berry">Laba Bersih</div>
      <div class="stat-value text-berry">Rp {{ number_format($labaBersih, 0, ',', '.') }}</div>
    </div>
  </div>
</div>

<!-- Tabel 5 Produk Terlaris -->
<div class="rainbow-card p-3 p-md-4">
  <div class="d-flex justify-content-between align-items-center mb-3">
    <h2 class="h5 mb-0">Top 5 Snack Terlaris</h2>
    <span class="small text-ink-soft">{{ $tglMulai }} s.d. {{ $tglSelesai }}</span>
  </div>
  <div class="table-responsive">
    <table class="table table-rainbow align-middle">
      <thead>
        <tr>
          <th style="width: 60px;">No</th>
          <th>Nama Barang</th>
          <th>Jumlah Terjual</th>
          <th class="text-end">Total Pendapatan</th>
        </tr>
      </thead>
      <tbody>
        @forelse($produkTerlaris as $index => $item)
          <tr>
            <td class="fw-semibold">{{ $index + 1 }}</td>
            <td class="fw-semibold text-crust">{{ $item->barang->nama ?? 'Barang Dihapus' }}</td>
            <td><span class="badge-pill badge-po">{{ $item->total_terjual }} pcs</span></td>
            <td class="text-end fw-semibold text-berry">Rp {{ number_format($item->total_pendapatan, 0, ',', '.') }}</td>
          </tr>
        @empty
          <tr>
            <td colspan="4" class="text-center text-ink-soft py-4">Belum ada data penjualan pada rentang tanggal ini.</td>
          </tr>
        @endforelse
      </tbody>
    </table>
  </div>
</div>
@endsection
