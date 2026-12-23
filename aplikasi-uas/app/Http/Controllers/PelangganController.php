<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\DetailTransaksi;
use App\Models\Transaksi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class PelangganController extends Controller
{
    // Halaman Menu & Cari Barang + Pemesanan
    public function index(Request $request)
    {
        $search =$request->query('search');

        $barang = Barang::when($search, function ($query,$search) {
            return $query->where('nama', 'like', "\%{$search}%")
                         ->orWhere('deskripsi', 'like', "%{$search}%");
        })->orderBy('nama')->get();

        // Ambil pesanan aktif milik pelanggan yang sedang login untuk dipantau statusnya
        $pesananAktif = Transaksi::with('details.barang')
            ->where('id_pelanggan', Auth::id())
            ->whereIn('status_pesanan', ['pesanan_masuk', 'diproses', 'siap_diambil'])
            ->orderBy('waktu_tanggal_transaksi', 'desc')
            ->get();

        return view('pelanggan.menu', compact('barang', 'pesananAktif', 'search'));
    }

    //Proses Buat Pesanan & Pelunasan (QRIS / Cash - Tanpa DP)
    public function storePesanan(Request $request)
    {
        $request->validate([
            'items'             => 'required|array|min:1',
            'items.*.id_barang' => 'required|exists:barang,id',
            'items.*.qty'       => 'required|integer|min:1',
            'metode_pembayaran' => 'required|in:tunai,qris',
            'tanggal_ambil'     => 'required|date|after_or_equal:now',
        ]);

        return DB::transaction(function () use ($request) {$totalHarga = 0;
            $detailItems = [];

            foreach ($request->items as $item) {$barang = Barang::findOrFail($item['id_barang']);$subtotal = $barang->harga_jual * $item['qty'];
                $totalHarga +=$subtotal;

                $detailItems[] = [
                    'id'             => 'DTL-' . strtoupper(Str::random(8)),
                    'id_barang'      => $barang->id,
                    'qty'            => $item['qty'],
                    'subtotal_harga' => $subtotal,
                ];
            }

            // Tanpa DP: langsung pelunasan penuh sesuai total harga
            $idTransaksi = 'TRX-' . now()->format('YmdHis') . '-' . strtoupper(Str::random(3));

            $transaksi = Transaksi::create([
                'id'                      => $idTransaksi,
                'id_kasir'                => null, // Akan terisi otomatis saat kasir memproses pesanan
                'id_pelanggan'            => Auth::id(),
                'metode_pembayaran'       => $request->metode_pembayaran,
                'status_pesanan'          => 'pesanan_masuk',
                'waktu_tanggal_transaksi' => now(),
                'tanggal_ambil'           => $request->tanggal_ambil,
                'qty_harga'               => $totalHarga,
                'nominal'                 => $totalHarga, // Pelunasan penuh
                'kembalian'               => 0,
            ]);

            foreach ($detailItems as$detail) {
                $detail['id_transaksi'] =$transaksi->id;
                DetailTransaksi::create($detail);
            }

            return redirect()->route('pelanggan.detail', $transaksi->id)
                             ->with('success', 'Pesanan berhasil dibuat! Silakan pantau status pesanan Anda.');
        });
    }

    //Riwayat Transaksi Pelanggan
    public function riwayat()
    {
        $transaksi = Transaksi::where('id_pelanggan', Auth::id())
            ->orderBy('waktu_tanggal_transaksi', 'desc')
            ->get();

        return view('pelanggan.riwayat', compact('transaksi'));
    }

    //Detail Transaksi & Pantau Status Pesanan
    public function detail(string $id)
    {
        // Pastikan pelanggan hanya bisa melihat transaksinya sendiri
        $transaksi = Transaksi::with(['kasir', 'details.barang'])
            ->where('id_pelanggan', Auth::id())
            ->findOrFail($id);

        return view('pelanggan.detail', compact('transaksi'));
    }
}