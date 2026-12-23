@extends('layouts.app')

@section('title', 'Kelola Barang - Manajer')

@section('nav_links')
  <li class="nav-item">
    <a class="nav-link" href="{{ route('manajer.dashboard') }}">Laporan Penjualan</a>
  </li>
  <li class="nav-item">
    <a class="nav-link active" href="{{ route('manajer.barang.index') }}">Data Barang</a>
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
    <span class="eyebrow-label mb-1">Manajemen Produk</span>
    <h1 class="h2 mb-0">Kelola Data Barang</h1>
  </div>
  <button type="button" class="btn btn-berry btn-sm px-4" data-bs-toggle="modal" data-bs-target="#tambahBarangModal">
    + Tambah Barang Baru
  </button>
</div>

<!-- cari barang -->
<div class="rainbow-card p-3 p-md-4 mb-4">
  <form method="GET" action="{{ route('manajer.barang.index') }}" class="row g-2 align-items-center">
    <div class="col-sm-8 col-md-6">
      <input type="text" name="search" value="{{ $search }}" class="form-control" placeholder="Cari nama atau deskripsi barang...">
    </div>
    <div class="col-auto d-flex gap-2">
      <button type="submit" class="btn btn-crust px-4">Cari</button>
      @if($search)
        <a href="{{ route('manajer.barang.index') }}" class="btn btn-outline-crust px-3">Reset</a>
      @endif
    </div>
  </form>
</div>

<!-- Daftar Barang -->
<div class="rainbow-card p-3 p-md-4">
  <div class="table-responsive">
    <table class="table table-rainbow align-middle">
      <thead>
        <tr>
          <th>Foto</th>
          <th>Nama Barang</th>
          <th>Harga Beli</th>
          <th>Harga Jual</th>
          <th>Status</th>
          <th>Deskripsi</th>
          <th class="text-end">Aksi</th>
        </tr>
      </thead>
      <tbody>
        @forelse($barang as $b)
          <tr>
            <td>
              @if($b->alamat_gambar)
                <img src="{{ asset('storage/' . $b->alamat_gambar) }}" alt="{{ $b->nama }}" class="rounded-3 border" style="width: 64px; height: 64px; object-fit: cover;">
              @else
                <div class="rounded-3 bg-cream-deep d-grid place-items-center text-center" style="width: 64px; height: 64px; line-height: 64px;">🍰</div>
              @endif
            </td>
            <td class="fw-semibold text-crust">{{ $b->nama }}</td>
            <td>Rp {{ number_format($b->harga_beli, 0, ',', '.') }}</td>
            <td class="fw-semibold text-berry">Rp {{ number_format($b->harga_jual, 0, ',', '.') }}</td>
            <td>
              <span class="badge-pill badge-po">Pre-Order</span>
            </td>
            <td class="small text-ink-soft" style="max-width: 260px;">{{ $b->deskripsi ?: '-' }}</td>
            <td class="text-end text-nowrap">
              <button type="button" class="btn btn-outline-crust btn-sm px-3"
                      data-bs-toggle="modal" data-bs-target="#editBarangModal-{{ $b->id }}">
                Edit
              </button>
              <form action="{{ route('manajer.barang.destroy', $b->id) }}" method="POST" class="d-inline"
                    onsubmit="return confirm('Hapus barang {{ addslashes($b->nama) }}? Barang yang sudah ada di riwayat transaksi tidak dapat dihapus.')">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-outline-berry btn-sm px-3">Hapus</button>
              </form>
            </td>
          </tr>
        @empty
          <tr>
            <td colspan="7" class="text-center text-ink-soft py-4">Belum ada data barang.</td>
          </tr>
        @endforelse
      </tbody>
    </table>
  </div>
</div>

<!-- Modal Tambah Barang -->
<div class="modal fade" id="tambahBarangModal" tabindex="-1" aria-labelledby="tambahBarangLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content rainbow-card-lg border-0">
      <div class="modal-header border-bottom" style="border-color: var(--line) !important;">
        <h2 class="modal-title h5 mb-0" id="tambahBarangLabel">Input Barang Baru</h2>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
      </div>
      <form action="{{ route('manajer.barang.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="modal-body">
          <div class="mb-3">
            <label for="store_foto" class="form-label">Foto Produk</label>
            <input type="file" id="store_foto" name="foto" class="form-control" required>
          </div>
          <div class="mb-3">
            <label for="store_nama" class="form-label">Nama Barang</label>
            <input type="text" id="store_nama" name="nama" class="form-control" placeholder="Contoh: Matcha Cream Roll" required>
          </div>
          <div class="row g-3 mb-3">
            <div class="col-6">
              <label for="store_harga_beli" class="form-label">Harga Beli (Modal)</label>
              <input type="number" id="store_harga_beli" name="harga_beli" class="form-control" min="0" step="any" placeholder="25000" required>
            </div>
            <div class="col-6">
              <label for="store_harga_jual" class="form-label">Harga Jual</label>
              <input type="number" id="store_harga_jual" name="harga_jual" class="form-control" min="0" step="any" placeholder="45000" required>
            </div>
          </div>
          <div class="mb-3">
            <label for="store_status_po" class="form-label">Status Ketersediaan</label>
            <select id="store_status_po" name="status_po" class="form-select">
              <option value="pre_order" selected>Pre-Order</option>
            </select>
          </div>
          <div class="mb-0">
            <label for="store_deskripsi" class="form-label">Deskripsi</label>
            <textarea id="store_deskripsi" name="deskripsi" class="form-control" rows="3" placeholder="Deskripsi singkat varian snack..."></textarea>
          </div>
        </div>
        <div class="modal-footer border-top" style="border-color: var(--line) !important;">
          <button type="button" class="btn btn-outline-crust btn-sm px-3" data-bs-dismiss="modal">Batal</button>
          <button type="submit" class="btn btn-berry btn-sm px-4">Simpan Barang</button>
        </div>
      </form>
    </div>
  </div>
</div>

{{-- Edit Barang --}}
@foreach($barang as $b)
<div class="modal fade" id="editBarangModal-{{ $b->id }}" tabindex="-1" aria-labelledby="editBarangLabel-{{ $b->id }}" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content rainbow-card-lg border-0">
      <div class="modal-header border-bottom" style="border-color: var(--line) !important;">
        <h2 class="modal-title h5 mb-0" id="editBarangLabel-{{ $b->id }}">Edit Barang: {{ $b->nama }}</h2>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
      </div>
      <form action="{{ route('manajer.barang.update', $b->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        <div class="modal-body">
          <div class="mb-3">
            <label class="form-label">Foto Baru (Opsional)</label>
            <input type="file" name="foto" class="form-control">
          </div>
          <div class="mb-3">
            <label class="form-label">Nama Barang</label>
            <input type="text" name="nama" class="form-control" value="{{ $b->nama }}" required>
          </div>
          <div class="row g-3 mb-3">
            <div class="col-6">
              <label class="form-label">Harga Beli (Modal)</label>
              <input type="number" name="harga_beli" class="form-control" value="{{ (float) $b->harga_beli }}" min="0" step="any" required>
            </div>
            <div class="col-6">
              <label class="form-label">Harga Jual</label>
              <input type="number" name="harga_jual" class="form-control" value="{{ (float) $b->harga_jual }}" min="0" step="any" required>
            </div>
          </div>
          <div class="mb-3">
            <label class="form-label">Status Ketersediaan</label>
            <select name="status_po" class="form-select">
              <option value="pre_order" selected>Pre-Order</option>
            </select>
          </div>
          <div class="mb-0">
            <label class="form-label">Deskripsi</label>
            <textarea name="deskripsi" class="form-control" rows="3">{{ $b->deskripsi }}</textarea>
          </div>
        </div>
        <div class="modal-footer border-top" style="border-color: var(--line) !important;">
          <button type="button" class="btn btn-outline-crust btn-sm px-3" data-bs-dismiss="modal">Batal</button>
          <button type="submit" class="btn btn-berry btn-sm px-4">Simpan Perubahan</button>
        </div>
      </form>
    </div>
  </div>
</div>
@endforeach
@endsection