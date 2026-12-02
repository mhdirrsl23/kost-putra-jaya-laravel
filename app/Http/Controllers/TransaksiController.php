<?php

namespace App\Http\Controllers;

use App\Models\Transaksi;
use Illuminate\Http\Request;

class TransaksiController extends Controller
{
    use Concerns\RespondsToRequests;

    public function index()
    {
        return redirect()->route('admin.dashboard', ['tab' => 'keuangan']);
    }

    public function storePengeluaran(Request $request)
    {
        $data = $request->validate([
            'tanggal_bayar' => ['required', 'date'],
            'keterangan' => ['required', 'string', 'max:255'],
            'nominal' => ['required', 'numeric', 'gt:0'],
            'metode' => ['required', 'in:Tunai,Transfer'],
        ]);

        Transaksi::create([
            'id_tagihan' => null,
            'id_sewa' => null,
            'tanggal_bayar' => $data['tanggal_bayar'],
            'keterangan' => $data['keterangan'],
            'nominal' => $data['nominal'],
            'metode' => $data['metode'],
            'tipe' => 'Pengeluaran',
        ]);

        return $this->berhasil($request, 'Pengeluaran berhasil dicatat.');
    }
}
