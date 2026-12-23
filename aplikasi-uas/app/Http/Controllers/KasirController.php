<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\Transaksi;
use App\Models\DetailTransaksi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class KasirController extends Controller
{
    // 1. Halaman Utama Kasir (Proses Pesanan & Cari Barang)
    public function index(Request $request)
    {
        $search = $request->query('search');

        $barang = Barang::when($search, function ($query, $search) {
            return $query->where('nama', 'like', "%{$search}%")
                         ->orWhere('deskripsi', 'like', "%{$search}%");
        })->get();

        // Daftar pesanan aktif (pesanan masuk / diproses / siap diambil)
        $pesananAktif = Transaksi::with(['pelanggan', 'details.barang'])
            ->whereIn('status_pesanan', ['pesanan_masuk', 'diproses', 'siap_diambil'])
            ->orderBy('waktu_tanggal_transaksi', 'desc')
            ->get();

        return view('kasir.index', compact('barang', 'pesananAktif', 'search'));
    }

    // 2. Proses Simpan Pesanan & Pelunasan (Tunai / QRIS)
    public function storeTransaksi(Request $request)
    {
        $request->validate([
            'items'             => 'required|array|min:1',
            'items.*.id_barang' => 'required|exists:barang,id',
            'items.*.qty'       => 'required|integer|min:1',
            'metode_pembayaran' => 'required|in:tunai,qris',
            'nominal'           => 'required|numeric|min:0',
            'tanggal_ambil'     => 'nullable|date',
        ]);

        return DB::transaction(function () use ($request) {
            $totalHarga = 0;
            $detailItems = [];

            foreach ($request->items as $item) {
                $barang = Barang::findOrFail($item['id_barang']);
                $subtotal = $barang->harga_jual * $item['qty'];
                $totalHarga += $subtotal;

                $detailItems[] = [
                    'id'             => 'DTL-' . strtoupper(Str::random(8)),
                    'id_barang'      => $barang->id,
                    'qty'            => $item['qty'],
                    'subtotal_harga' => $subtotal,
                ];
            }

            // Validasi pelunasan penuh (tidak ada DP)
            $nominal = $request->metode_pembayaran === 'qris' ? $totalHarga : $request->nominal;
            if ($nominal < $totalHarga) {
                return back()->withErrors(['nominal' => 'Nominal pembayaran kurang dari total belanja!']);
            }

            $kembalian = $nominal - $totalHarga;
            $idTransaksi = 'TRX-' . now()->format('YmdHis') . '-' . strtoupper(Str::random(3));

            $transaksi = Transaksi::create([
                'id'                      => $idTransaksi,
                'id_kasir'                => Auth::id(),
                'id_pelanggan'            => null,
                'metode_pembayaran'       => $request->metode_pembayaran,
                'status_pesanan'          => 'diproses',
                'waktu_tanggal_transaksi' => now(),
                'tanggal_ambil'           => $request->tanggal_ambil ?? now(),
                'qty_harga'               => $totalHarga,
                'nominal'                 => $nominal,
                'kembalian'               => $kembalian,
            ]);

            foreach ($detailItems as $detail) {
                $detail['id_transaksi'] = $transaksi->id;
                DetailTransaksi::create($detail);
            }

            return redirect()->route('kasir.struk', $transaksi->id)
                             ->with('success', 'Transaksi berhasil diproses!');
        });
    }

    // 3. Ubah Status Pesanan
    public function updateStatus(Request $request, string $id)
    {
        $request->validate([
            'status_pesanan' => 'required|in:pesanan_masuk,diproses,siap_diambil,selesai',
        ]);

        $transaksi = Transaksi::findOrFail($id);
        $transaksi->update([
            'status_pesanan' => $request->status_pesanan,
            'id_kasir'       => $transaksi->id_kasir ?? Auth::id(), // Catat kasir yang menangani
        ]);

        return back()->with('success', "Status pesanan {$transaksi->id} diperbarui.");
    }

    // 4. Riwayat Transaksi
    public function riwayat()
    {
        $transaksi = Transaksi::with(['kasir', 'pelanggan'])
            ->orderBy('waktu_tanggal_transaksi', 'asc')
            ->get();

        return view('kasir.riwayat', compact('transaksi'));
    }

    // 5. Detail Transaksi
    public function detail(string $id)
    {
        $transaksi = Transaksi::with(['kasir', 'pelanggan', 'details.barang'])->findOrFail($id);
        return view('kasir.detail', compact('transaksi'));
    }

    // 6. Cetak Struk Belanja
    public function cetakStruk(string $id)
    {
        $transaksi = Transaksi::with(['kasir', 'details.barang'])->findOrFail($id);
        return view('kasir.struk', compact('transaksi'));
    }
}