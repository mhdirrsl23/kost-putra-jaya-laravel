<?php

namespace App\Http\Controllers;

use App\Models\Kamar;
use App\Models\Keluhan;
use App\Models\Pengumuman;
use App\Models\Penyewaan;
use App\Models\Tagihan;
use App\Models\Transaksi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function admin(Request $request)
    {
        $rooms = Kamar::with('inventaris')->orderBy('id_kamar')->get();

        $roomsJson = $rooms->map(fn (Kamar $kamar) => [
            'id' => $kamar->id_kamar,
            'name' => $kamar->nama_kamar,
            'type' => $kamar->tipe,
            'status' => $kamar->status,
            'price' => (int) $kamar->harga,
            'floor' => $kamar->lantai,
            'img' => room_image($kamar->foto_kamar),
            'inventory' => daftar_inventaris($kamar),
        ])->values();

        $tenants = Penyewaan::with(['penghuni', 'kamar'])
            ->orderByDesc('tanggal_masuk')
            ->orderByDesc('id_sewa')
            ->get();

        $bills = Tagihan::with(['penyewaan.penghuni', 'penyewaan.kamar'])
            ->orderByDesc('jatuh_tempo')
            ->orderByDesc('id_tagihan')
            ->get();

        $pendingBills = $bills->where('status', 'Sedang Diproses');

        $finance = Transaksi::with(['penyewaan.penghuni'])
            ->orderByDesc('tanggal_bayar')
            ->orderByDesc('id_transaksi')
            ->get();

        $totalPemasukan = (float) Transaksi::where('tipe', 'Pemasukan')->sum('nominal');
        $totalPengeluaran = (float) Transaksi::where('tipe', 'Pengeluaran')->sum('nominal');
        $saldo = $totalPemasukan - $totalPengeluaran;
        $totalTransaksi = Transaksi::count();

        $complaints = Keluhan::with(['penyewaan.penghuni', 'penyewaan.kamar'])
            ->orderByDesc('tanggal_lapor')
            ->orderByDesc('id_keluhan')
            ->get();

        $announcements = Pengumuman::orderByDesc('tanggal')->orderByDesc('id')->get();

        $pendingCount = $tenants->where('status_sewa', 'Pending')->count() + $pendingBills->count();

        $activeTab = in_array($request->query('tab'), ['kamar', 'penghuni', 'keuangan', 'laporan', 'pengumuman'], true)
            ? $request->query('tab')
            : 'kamar';

        return view('admin.dashboard', compact(
            'rooms',
            'roomsJson',
            'tenants',
            'bills',
            'pendingBills',
            'finance',
            'totalPemasukan',
            'totalPengeluaran',
            'saldo',
            'totalTransaksi',
            'complaints',
            'announcements',
            'pendingCount',
            'activeTab'
        ));
    }

    public function tenant(Request $request)
    {
        $penghuni = Auth::user()->penghuni;

        $activeSewa = $penghuni
            ? $penghuni->penyewaan()->with('kamar')->where('status_sewa', 'Aktif')->latest('id_sewa')->first()
            : null;

        $latestSewa = $activeSewa
            ?: ($penghuni ? $penghuni->penyewaan()->with('kamar')->latest('id_sewa')->first() : null);

        $bills = $activeSewa
            ? Tagihan::where('id_sewa', $activeSewa->id_sewa)->orderBy('jatuh_tempo')->orderBy('id_tagihan')->get()
            : collect();

        $complaints = $activeSewa
            ? Keluhan::where('id_sewa', $activeSewa->id_sewa)->orderByDesc('tanggal_lapor')->orderByDesc('id_keluhan')->get()
            : collect();

        $activeTab = in_array($request->query('tab'), ['profil', 'pembayaran', 'keluhan'], true)
            ? $request->query('tab')
            : 'profil';

        return view('tenant.dashboard', compact(
            'penghuni',
            'activeSewa',
            'latestSewa',
            'bills',
            'complaints',
            'activeTab'
        ));
    }
}
