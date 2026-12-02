<?php

namespace App\Http\Controllers;

use App\Models\Kamar;
use App\Models\Pengumuman;
use Illuminate\Support\Facades\Auth;

class LandingController extends Controller
{
    public function index()
    {
        if (Auth::check() && Auth::user()->role === 'admin') {
            return redirect()->route('admin.dashboard');
        }

        $kamars = Kamar::with('inventaris')->orderBy('id_kamar')->get();
        $pengumuman = Pengumuman::orderByDesc('tanggal')->orderByDesc('id')->get();

        $roomsJson = $kamars->map(fn (Kamar $kamar) => [
            'id' => $kamar->id_kamar,
            'name' => $kamar->nama_kamar,
            'type' => $kamar->tipe,
            'status' => $kamar->status,
            'price' => (int) $kamar->harga,
            'floor' => $kamar->lantai,
            'img' => room_image($kamar->foto_kamar),
            'inventory' => daftar_inventaris($kamar),
        ])->values();

        $prefill = null;
        if (Auth::check() && Auth::user()->role === 'penghuni') {
            $penghuni = Auth::user()->penghuni;
            if ($penghuni) {
                $prefill = [
                    'nama' => $penghuni->nama_lengkap,
                    'hp' => $penghuni->no_hp,
                    'asal' => $penghuni->asal_daerah,
                ];
            }
        }

        return view('landing.index', compact('kamars', 'pengumuman', 'roomsJson', 'prefill'));
    }
}
