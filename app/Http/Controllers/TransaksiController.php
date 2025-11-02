<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\Transaksi;
use Illuminate\Http\Request;

class TransaksiController extends Controller
{
  public function index()
  {
    $dataTransaksi = Transaksi::with('barang')->get();

    return view('dashboard.cart.index', compact('dataTransaksi'));
  }

  public function store(Request $request)
  {
      $request->validate([
          'barang_id' => 'required',
          'jumlah' => 'required|integer|min:1',
          'bayar' => 'required|numeric|min:0',
      ]);
  
      // Cek apakah barang ada
      $dataBarang = Barang::where('kode_barang', $request->barang_id)->first();
      if (!$dataBarang) {
          return redirect()->route('transaksi.index')->with('error', 'Data barang tidak ditemukan');
      }
  
      // Ambil kode transaksi terakhir dan buat kode baru
      $lastTransaksi = Transaksi::latest('id')->first();
      $lastKode = $lastTransaksi ? substr($lastTransaksi->kode_transaksi, 4) : 0;
      $newKode = 'TRX-' . str_pad($lastKode + 1, 5, '0', STR_PAD_LEFT);
  
      // Hitung total dan kembalian
      $total = $request->jumlah * $dataBarang->harga_jual;
  
      if ($request->bayar >= $total) {
          $kembalian = $request->bayar - $total;
      } else {
          return redirect()->route('transaksi.index')->with('error', 'Uang yang dibayarkan tidak mencukupi.');
      }
  
      $data = [
        'kode_transaksi' => $newKode,
        'barang_id' => $dataBarang->kode_barang,
        'jumlah' => $request->jumlah,
        'total' => $total,
        'bayar' => $request->bayar,
        'kembalian' => $kembalian
      ];

      if(!$data) {
        return redirect()->route('transaksi.index')->with('error', 'Gagal insert');
      }

      Transaksi::create($data);
  
      return redirect()->route('transaksi.index')->with('success', 'Transaksi berhasil');
  }
  

  public function destroy($id)
  {
    $transaksi = Transaksi::find($id);

    if ($transaksi) {
      $transaksi->delete();
      return redirect()->route('transaksi.index')->with('success', 'Transaksi berhasil dihapus');
    }

    return redirect()->route('transaksi.index')->with('error', 'Transaksi tidak ditemukan');
  }

  public function getBarang(Request $request)
  {
      // Ambil kode barang dari permintaan
      $kodeBarang = $request->query('kode_barang');
  
      // Temukan barang berdasarkan kode barang
      $barang = Barang::where('kode_barang', $kodeBarang)->first();
  
      // Jika barang ditemukan, kembalikan sebagai JSON
      if ($barang) {
          return response()->json([
              'kode_barang' => $barang->kode_barang,
              'nama_barang' => $barang->nama_barang,
              'harga_jual' => $barang->harga_jual,
              'stock' => $barang->stock,
          ]);
      }
  
      // Jika barang tidak ditemukan, kembalikan pesan error
      return response()->json(['error' => 'Barang tidak ditemukan'], 404);
  }
  
}
