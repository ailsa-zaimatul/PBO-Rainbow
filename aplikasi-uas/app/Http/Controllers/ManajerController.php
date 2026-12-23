<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\DetailTransaksi;
use App\Models\Pengguna;
use App\Models\Transaksi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ManajerController extends Controller
{
   
//dashboard analisis penjualan
    public function dashboard(Request $request)
    {
        $tglMulai =$request->input('tgl_mulai', now()->startOfMonth()->toDateString());
        $tglSelesai =$request->input('tgl_selesai', now()->toDateString());

        // Ambil transaksi yang tidak dibatalkan dalam rentang tanggal
        $transaksiQuery = Transaksi::with('details.barang')
            ->whereDate('waktu_tanggal_transaksi', '>=', $tglMulai)
            ->whereDate('waktu_tanggal_transaksi', '<=', $tglSelesai);

        $daftarTransaksi =$transaksiQuery->get();

        $totalTransaksi = $daftarTransaksi->count();$totalOmzet = $daftarTransaksi->sum('qty_harga');$totalModal = 0;

        foreach ($daftarTransaksi as$trx) {
            foreach ($trx->details as$detail) {
                $hargaBeli =$detail->barang->harga_beli ?? 0;
                $totalModal += ($hargaBeli * $detail->qty);
            }
        }

        $labaBersih = $totalOmzet -$totalModal;

        // Produk Terlaris dalam rentang tanggal
        $produkTerlaris = DetailTransaksi::select('id_barang', DB::raw('SUM(qty) as total_terjual'), DB::raw('SUM(subtotal_harga) as total_pendapatan'))
            ->whereHas('transaksi', function ($q) use ($tglMulai,$tglSelesai) {
                $q->whereDate('waktu_tanggal_transaksi', '>=',$tglMulai)
                  ->whereDate('waktu_tanggal_transaksi', '<=', $tglSelesai);
            })
            ->with('barang')
            ->groupBy('id_barang')
            ->orderByDesc('total_terjual')
            ->limit(5)
            ->get();

        return view('manajer.dashboard', compact(
            'tglMulai',
            'tglSelesai',
            'totalTransaksi',
            'totalOmzet',
            'totalModal',
            'labaBersih',
            'produkTerlaris'
        ));
    }

    // Ekspor Laporan Penjualan ke CSV (Bisa dibuka langsung di Excel)
    public function eksporLaporan(Request $request)
    {
        $tglMulai =$request->input('tgl_mulai', now()->startOfMonth()->toDateString());
        $tglSelesai =$request->input('tgl_selesai', now()->toDateString());

        $transaksi = Transaksi::with(['kasir', 'pelanggan', 'details.barang'])
            ->whereDate('waktu_tanggal_transaksi', '>=', $tglMulai)
            ->whereDate('waktu_tanggal_transaksi', '<=', $tglSelesai)
            ->orderBy('waktu_tanggal_transaksi', 'asc')
            ->get();

        $fileName = "Laporan_Penjualan_RainbowRoll_{$tglMulai}_sd_{$tglSelesai}.csv";

        $headers = [
            "Content-type"        => "text/csv; charset=UTF-8",
            "Content-Disposition" => "attachment; filename=$fileName",
            "Pragma"              => "no-cache",
            "Cache-Control"       => "must-revalidate, post-check=0, pre-check=0",
            "Expires"             => "0"
        ];

        $callback = function () use ($transaksi) {$file = fopen('php://output', 'w');
            // UTF-8 BOM agar Excel membaca kolom dengan rapi
            fprintf($file, chr(0xEF) . chr(0xBB) . chr(0xBF));

            fputcsv($file, [
                'ID Transaksi',
                'Waktu Transaksi',
                'Kasir',
                'Pelanggan',
                'Metode Pembayaran',
                'Status Pesanan',
                'Rincian Barang',
                'Total Omzet (Rp)',
                'Total Modal (Rp)',
                'Laba Bersih (Rp)'
            ], ';');

            foreach ($transaksi as $t) {$modalTrx = 0;
                $listBarang = [];

                foreach ($t->details as$d) {
                    $namaBarang =$d->barang->nama ?? 'Item Dihapus';
                    $hargaBeli =$d->barang->harga_beli ?? 0;
                    $modalTrx += ($hargaBeli * $d->qty);$listBarang[] = "{$namaBarang} ({$d->qty}x)";
                }

                $labaTrx = $t->qty_harga -$modalTrx;

                fputcsv($file, [$t->id,
                    $t->waktu_tanggal_transaksi,$t->kasir->nama ?? '-',
                    $t->pelanggan->nama ?? 'Walk-in',
                    strtoupper($t->metode_pembayaran),$t->status_pesanan,
                    implode(', ', $listBarang),$t->qty_harga,
                    $modalTrx,$labaTrx
                ], ';');
            }

            fclose($file);
        };

        return response()->stream($callback, 200,$headers);
    }

 //data pengguna
    public function penggunaIndex()
    {
        $pengguna = Pengguna::orderBy('role')->orderBy('nama')->get();
        return view('manajer.pengguna', compact('pengguna'));
    }

    public function penggunaStore(Request $request)
    {
        $request->validate([
            'nama'          => 'required|string|max:100',
            'nomer_telepon' => 'required|string|max:20|unique:pengguna,nomer_telepon',
            'role'          => 'required|in:pelanggan,kasir,manajer',
            'password'      => 'required|string|min:6|confirmed',
        ]);

        Pengguna::create([
            'id'            => 'USR-' . strtoupper(Str::random(6)),
            'nama'          => $request->nama,
            'nomer_telepon' => $request->nomer_telepon,
            'role'          => $request->role,
            'password'      => Hash::make($request->password),
        ]);

        return back()->with('success', 'Pengguna berhasil ditambahkan.');
    }

    public function penggunaUpdate(Request $request,string $id)
    {
        $pengguna = Pengguna::findOrFail($id);

        $request->validate([
            'nama'          => 'required|string|max:100',
            'nomer_telepon' => 'required|string|max:20|unique:pengguna,nomer_telepon,' . $pengguna->id . ',id',
            'role'          => 'required|in:pelanggan,kasir,manajer',
            'password'      => 'nullable|string|min:6|confirmed',
        ]);

        $data = [
            'nama'          => $request->nama,
            'nomer_telepon' => $request->nomer_telepon,
            'role'          => $request->role,
        ];

        // Ubah password hanya jika kolom password diisi
        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        $pengguna->update($data);

        return back()->with('success', 'Data pengguna berhasil diperbarui.');
    }

    public function penggunaDestroy(string $id)
    {
        $pengguna = Pengguna::findOrFail($id);$pengguna->delete();

        return back()->with('success', 'Pengguna berhasil dihapus.');
    }

    //kelola data barang
    public function barangIndex(Request $request)
    {
        $search =$request->query('search');
        $barang = Barang::when($search, function ($q,$search) {
            return $q->where('nama', 'like', "%{$search}%")
                     ->orWhere('deskripsi', 'like', "%{$search}%");
        })->orderBy('nama')->get();

        return view('manajer.barang', compact('barang', 'search'));
    }

    public function barangStore(Request $request)
    {
        $request->validate([
            'nama'          => 'required|string|max:150',
            'harga_beli'    => 'required|numeric|min:0',
            'harga_jual'    => 'required|numeric|min:0',
            'foto'          => 'required|file',
            'deskripsi'     => 'nullable|string',
        ]);

        $pathGambar =$request->file('foto')->store('barang', 'public');

        Barang::create([
            'nama'          => $request->nama,
            'harga_beli'    => $request->harga_beli,
            'harga_jual'    => $request->harga_jual,
            'alamat_gambar' => $pathGambar,
            'deskripsi'     => $request->deskripsi,
            'status_po'     => 'pre_order',
        ]);

        return back()->with('success', 'Barang berhasil ditambahkan.');
    }

    public function barangUpdate(Request $request,string $id)
    {
        $barang = Barang::findOrFail($id);

        $request->validate([
            'nama'          => 'required|string|max:150',
            'harga_beli'    => 'required|numeric|min:0',
            'harga_jual'    => 'required|numeric|min:0',
            'foto'          => 'nullable|file',
            'deskripsi'     => 'nullable|string',
        ]);

        $data = [
            'nama'       => $request->nama,
            'harga_beli' => $request->harga_beli,
            'harga_jual' => $request->harga_jual,
            'deskripsi'  => $request->deskripsi,
            'status_po'  => 'pre_order',
        ];

        // Jika upload foto baru, hapus foto lama dan simpan yang baru
        if ($request->hasFile('foto')) {
            if ($barang->alamat_gambar && Storage::disk('public')->exists($barang->alamat_gambar)) {
                Storage::disk('public')->delete($barang->alamat_gambar);
            }
            $data['alamat_gambar'] =$request->file('foto')->store('barang', 'public');
        }

        $barang->update($data);

        return back()->with('success', 'Data barang berhasil diperbarui.');
    }

    public function barangDestroy(string $id)
    {
        $barang = Barang::findOrFail($id);

        if ($barang->alamat_gambar && Storage::disk('public')->exists($barang->alamat_gambar)) {
            Storage::disk('public')->delete($barang->alamat_gambar);
        }

        $barang->delete();

        return back()->with('success', 'Barang berhasil dihapus.');
    }

//riwayat dan detail transaksi
    public function riwayatTransaksi()
    {
        $transaksi = Transaksi::with(['kasir', 'pelanggan'])
            ->orderBy('waktu_tanggal_transaksi', 'desc')
            ->get();

        return view('manajer.riwayat', compact('transaksi'));
    }

    public function detailTransaksi(string $id)
    {
        $transaksi = Transaksi::with(['kasir', 'pelanggan', 'details.barang'])->findOrFail($id);
        return view('manajer.detail', compact('transaksi'));
    }
}