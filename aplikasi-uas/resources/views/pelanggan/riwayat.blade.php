@extends('layouts.app')

@section('title', 'Riwayat Pesanan Saya - Rainbow Roll Snack')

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
    <span class="eyebrow-label mb-1">Pesanan Anda</span>
    <h1 class="h2 mb-0">Riwayat Transaksi Saya</h1>
  </div>
  <a href="{{ route('pelanggan.menu') }}" class="btn btn-berry btn-sm px-3">+ Buat Pesanan Baru</a>
</div>

<div class="rainbow-card p-3 p-md-4">
  <div class="table-responsive">
    <table class="table table-rainbow align-middle">
      <thead>
        <tr>
          <th>ID Transaksi</th>
          <th>Waktu Pesan</th>
          <th>Tanggal Ambil</th>
          <th>Metode</th>
          <th>Total Pelunasan</th>
          <th>Status Pesanan</th>
          <th class="text-end">Aksi</th>
        </tr>
      </thead>
      <tbody>
        @forelse($transaksi as $t)
          <tr>
            <td class="fw-semibold text-crust">{{ $t->id }}</td>
            <td>{{ $t->waktu_tanggal_transaksi }}</td>
            <td>{{ $t->tanggal_ambil }}</td>
            <td><span class="badge-pill badge-po">{{ strtoupper($t->metode_pembayaran) }}</span></td>
            <td class="fw-semibold">Rp {{ number_format($t->qty_harga, 0, ',', '.') }}</td>
            <td>
              @if($t->status_pesanan == 'pesanan_masuk')
                <span class="badge-pill badge-masuk">Pesanan Masuk</span>
              @elseif($t->status_pesanan == 'diproses')
                <span class="badge-pill badge-proses">Diproses</span>
              @elseif($t->status_pesanan == 'siap_diambil')
                <span class="badge-pill badge-siap">Siap Diambil</span>
              @else
                <span class="badge-pill badge-selesai">Selesai</span>
              @endif
            </td>
            <td class="text-end">
              <a href="{{ route('pelanggan.detail', $t->id) }}" class="btn btn-outline-berry btn-sm px-3">Detail &amp; Pantau</a>
            </td>
          </tr>
        @empty
          <tr>
            <td colspan="7" class="text-center text-ink-soft py-4">Anda belum memiliki riwayat transaksi.</td>
          </tr>
        @endforelse
      </tbody>
    </table>
  </div>
</div>
@endsection
