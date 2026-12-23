@extends('layouts.app')

@section('title', 'Struk Transaksi ' . $transaksi->id . ' - Rainbow Roll Snack')

@section('nav_links')
  <li class="nav-item">
    <a class="nav-link" href="{{ route('kasir.index') }}">Kasir</a>
  </li>
  <li class="nav-item">
    <a class="nav-link" href="{{ route('kasir.riwayat') }}">Riwayat Transaksi</a>
  </li>
@endsection

@section('content')
<style>
  .struk-wrap {
    max-width: 300px;
    margin: 0 auto;
  }

  .struk-box {
    width: 100%;
    background: #fff;
    color: #000;
    font-family: "Courier New", Courier, monospace;
    font-size: 11px;
    line-height: 1.4;
    padding: 12px 10px;
    border: 1px solid #000;
  }

  .struk-box * {color: #000 !important; }

  .struk-center {
    text-align: center;
  }

  .struk-bold {
    font-weight: bold;
  }

  .struk-line {
    border-top: 1px dashed #000;
    margin: 6px 0;
  }

  .struk-row {
    display: flex;
    justify-content: space-between;
    gap: 8px;
  }

  .struk-row span:last-child {
    text-align: right;
    white-space: nowrap;
  }

  .struk-item {
    margin-bottom: 4px;
  }

  @media print {
    @page {
      size: 58mm auto;
      margin: 0;
    }

    body {
      background: #fff !important;
      margin: 0 !important;
      padding: 0 !important;
    }

    header, nav, footer, .navbar, .no-print {
      display: none !important;
    }

    .struk-wrap {
      max-width: 58mm;
      width: 58mm;
      margin: 0;
    }

    .struk-box {
      border: none;
      padding: 4px;
      width: 58mm;
      font-size: 10px;
    }
  }
</style>

<div class="struk-wrap">
  <div class="d-flex justify-content-between align-items-center mb-3 no-print">
    <a href="{{ route('kasir.index') }}" class="btn btn-outline-crust btn-sm">&larr; Kembali</a>
    <div class="d-flex gap-2">
      <a href="{{ route('kasir.riwayat') }}" class="btn btn-outline-berry btn-sm">Riwayat</a>
      <button type="button" onclick="window.print()" class="btn btn-berry btn-sm">Cetak Struk</button>
    </div>
  </div>

  <div class="struk-box">
    <div class="struk-center">
      <div class="struk-bold" style="font-size: 13px;">RAINBOW ROLL SNACK</div>
      <div>Jl. Pelangi Manis No. 18, Blok Cendana</div>
      <div>Kec. Sukamaju, Kota Bahagia 66118</div>
    </div>

    <div class="struk-line"></div>

    <div class="struk-row">
      <span>No</span>
      <span>{{ $transaksi->id }}</span>
    </div>
    <div class="struk-row">
      <span>Waktu</span>
      <span>{{ $transaksi->waktu_tanggal_transaksi }}</span>
    </div>
    <div class="struk-row">
      <span>Kasir</span>
      <span>{{ $transaksi->kasir->nama ?? '-' }}</span>
    </div>
    <div class="struk-row">
      <span>Ambil</span>
      <span>{{ $transaksi->tanggal_ambil ?? '-' }}</span>
    </div>
    <div class="struk-row">
      <span>Pelanggan</span>
      <span>{{ $transaksi->pelanggan->nama ?? 'Walk-in' }}</span>
    </div>
    <div class="struk-row">
      <span>Bayar</span>
      <span>{{ strtoupper($transaksi->metode_pembayaran) }}</span>
    </div>

    <div class="struk-line"></div>

    @foreach($transaksi->details as $d)
      <div class="struk-item">
        <div>{{ $d->barang->nama ?? 'Barang Dihapus' }}</div>
        <div class="struk-row">
          <span>{{ $d->qty }} x {{ number_format($d->barang->harga_jual ?? 0, 0, ',', '.') }}</span>
          <span>{{ number_format($d->subtotal_harga, 0, ',', '.') }}</span>
        </div>
      </div>
    @endforeach

    <div class="struk-line"></div>

    <div class="struk-row struk-bold">
      <span>TOTAL</span>
      <span>{{ number_format($transaksi->qty_harga, 0, ',', '.') }}</span>
    </div>
    <div class="struk-row">
      <span>TUNAI/BAYAR</span>
      <span>{{ number_format($transaksi->nominal, 0, ',', '.') }}</span>
    </div>
    <div class="struk-row">
      <span>KEMBALI</span>
      <span>{{ number_format($transaksi->kembalian, 0, ',', '.') }}</span>
    </div>

    <div class="struk-line"></div>

    <div class="struk-center">
      <div>Status: {{ ucwords(str_replace('_', ' ', $transaksi->status_pesanan)) }}</div>
      <div>Terima kasih atas pembelian Anda</div>
    </div>
  </div>
</div>
@endsection