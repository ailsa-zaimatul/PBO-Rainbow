@extends('layouts.app')

@section('title', 'Kelola Pengguna - Manajer')

@section('nav_links')
  <li class="nav-item">
    <a class="nav-link" href="{{ route('manajer.dashboard') }}">Laporan Penjualan</a>
  </li>
  <li class="nav-item">
    <a class="nav-link" href="{{ route('manajer.barang.index') }}">Data Barang</a>
  </li>
  <li class="nav-item">
    <a class="nav-link active" href="{{ route('manajer.pengguna.index') }}">Data Pengguna</a>
  </li>
  <li class="nav-item">
    <a class="nav-link" href="{{ route('manajer.riwayat') }}">Riwayat Transaksi</a>
  </li>
@endsection

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4">
  <div>
    <span class="eyebrow-label mb-1">Manajemen Akun</span>
    <h1 class="h2 mb-0">Kelola Data Pengguna</h1>
  </div>
  <button type="button" class="btn btn-berry btn-sm px-4" data-bs-toggle="modal" data-bs-target="#tambahPenggunaModal">
    + Tambah Pengguna Baru
  </button>
</div>

<!-- Tabel Daftar Pengguna -->
<div class="rainbow-card p-3 p-md-4">
  <div class="table-responsive">
    <table class="table table-rainbow align-middle">
      <thead>
        <tr>
          <th>ID</th>
          <th>Nama</th>
          <th>Nomor Telepon</th>
          <th>Role</th>
          <th class="text-end">Aksi</th>
        </tr>
      </thead>
      <tbody>
        @forelse($pengguna as $u)
          <tr>
            <td class="fw-semibold text-crust">{{ $u->id }}</td>
            <td class="fw-semibold">{{ $u->nama }}</td>
            <td>{{ $u->nomer_telepon }}</td>
            <td>
              @if($u->role === 'manajer')
                <span class="badge-pill badge-masuk">Manajer</span>
              @elseif($u->role === 'kasir')
                <span class="badge-pill badge-po">Kasir</span>
              @else
                <span class="badge-pill badge-ready">Pelanggan</span>
              @endif
            </td>
            <td class="text-end text-nowrap">
              <button type="button" class="btn btn-outline-crust btn-sm px-3"
                      data-bs-toggle="modal" data-bs-target="#editPenggunaModal-{{ $u->id }}">
                Edit
              </button>
              <form action="{{ route('manajer.pengguna.destroy', $u->id) }}" method="POST" class="d-inline"
                    onsubmit="return confirm('Hapus pengguna {{ addslashes($u->nama) }}?')">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-outline-berry btn-sm px-3">Hapus</button>
              </form>
            </td>
          </tr>
        @empty
          <tr>
            <td colspan="5" class="text-center text-ink-soft py-4">Belum ada data pengguna.</td>
          </tr>
        @endforelse
      </tbody>
    </table>
  </div>
</div>

<!-- Modal Tambah Pengguna -->
<div class="modal fade" id="tambahPenggunaModal" tabindex="-1" aria-labelledby="tambahPenggunaLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content rainbow-card-lg border-0">
      <div class="modal-header border-bottom" style="border-color: var(--line) !important;">
        <h2 class="modal-title h5 mb-0" id="tambahPenggunaLabel">Tambah Pengguna Baru</h2>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
      </div>
      <form action="{{ route('manajer.pengguna.store') }}" method="POST">
        @csrf
        <div class="modal-body">
          <div class="mb-3">
            <label for="add_nama" class="form-label">Nama Lengkap</label>
            <input type="text" id="add_nama" name="nama" class="form-control" placeholder="Nama lengkap" required>
          </div>
          <div class="mb-3">
            <label for="add_telp" class="form-label">Nomor Telepon</label>
            <input type="text" id="add_telp" name="nomer_telepon" class="form-control" placeholder="Contoh: 08123456789" required>
          </div>
          <div class="mb-3">
            <label for="add_role" class="form-label">Role</label>
            <select id="add_role" name="role" class="form-select" required>
              <option value="kasir">Kasir</option>
              <option value="manajer">Manajer</option>
              <option value="pelanggan">Pelanggan</option>
            </select>
          </div>
          <div class="mb-3">
            <label for="add_password" class="form-label">Password (minimal 6 karakter)</label>
            <input type="password" id="add_password" name="password" class="form-control" minlength="6" required>
          </div>
          <div class="mb-0">
            <label for="add_password_confirm" class="form-label">Konfirmasi Password</label>
            <input type="password" id="add_password_confirm" name="password_confirmation" class="form-control" minlength="6" required>
          </div>
        </div>
        <div class="modal-footer border-top" style="border-color: var(--line) !important;">
          <button type="button" class="btn btn-outline-crust btn-sm px-3" data-bs-dismiss="modal">Batal</button>
          <button type="submit" class="btn btn-berry btn-sm px-4">Tambah Pengguna</button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- Modal Edit per Pengguna -->
@foreach($pengguna as $u)
<div class="modal fade" id="editPenggunaModal-{{ $u->id }}" tabindex="-1" aria-labelledby="editPenggunaLabel-{{ $u->id }}" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content rainbow-card-lg border-0">
      <div class="modal-header border-bottom" style="border-color: var(--line) !important;">
        <h2 class="modal-title h5 mb-0" id="editPenggunaLabel-{{ $u->id }}">Edit Pengguna: {{ $u->id }}</h2>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
      </div>
      <form action="{{ route('manajer.pengguna.update', $u->id) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="modal-body">
          <div class="mb-3">
            <label class="form-label">Nama Lengkap</label>
            <input type="text" name="nama" class="form-control" value="{{ $u->nama }}" required>
          </div>
          <div class="mb-3">
            <label class="form-label">Nomor Telepon</label>
            <input type="text" name="nomer_telepon" class="form-control" value="{{ $u->nomer_telepon }}" required>
          </div>
          <div class="mb-3">
            <label class="form-label">Role</label>
            <select name="role" class="form-select" required>
              <option value="kasir" {{ $u->role == 'kasir' ? 'selected' : '' }}>Kasir</option>
              <option value="manajer" {{ $u->role == 'manajer' ? 'selected' : '' }}>Manajer</option>
              <option value="pelanggan" {{ $u->role == 'pelanggan' ? 'selected' : '' }}>Pelanggan</option>
            </select>
          </div>
          <div class="mb-3">
            <label class="form-label">Password Baru (Opsional)</label>
            <input type="password" name="password" class="form-control" placeholder="Kosongkan jika tidak ingin mengubah">
          </div>
          <div class="mb-0">
            <label class="form-label">Konfirmasi Password Baru</label>
            <input type="password" name="password_confirmation" class="form-control" placeholder="Ulangi password baru">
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
