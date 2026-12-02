<?php

namespace App\Http\Controllers;

use App\Models\Keluhan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class KeluhanController extends Controller
{
    use Concerns\RespondsToRequests;

    public const JUDUL = [
        'Kerusakan Fasilitas Kamar',
        'Kerusakan Fasilitas Umum',
        'Kebersihan',
        'Keamanan',
        'Lainnya',
    ];

    public function adminIndex()
    {
        return redirect()->route('admin.dashboard', ['tab' => 'laporan']);
    }

    public function tenantIndex()
    {
        return redirect()->route('penghuni.dashboard', ['tab' => 'keluhan']);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'judul' => ['required', 'in:'.implode(',', self::JUDUL)],
            'deskripsi' => ['required', 'string'],
            'foto_bukti' => ['nullable', 'image', 'mimes:jpg,jpeg,png', 'max:2048'],
        ]);

        $penghuni = Auth::user()->penghuni;
        $sewa = $penghuni
            ? $penghuni->penyewaan()->where('status_sewa', 'Aktif')->latest('id_sewa')->first()
            : null;

        if (! $sewa) {
            return $this->gagal($request, 'Anda belum memiliki sewa aktif.');
        }

        $path = null;
        if ($request->hasFile('foto_bukti')) {
            $file = $request->file('foto_bukti');
            $name = 'keluhan_'.uniqid().'.'.$file->getClientOriginalExtension();
            $path = $file->storeAs('keluhan', $name, 'public');
        }

        try {
            Keluhan::create([
                'id_sewa' => $sewa->id_sewa,
                'judul' => $data['judul'],
                'deskripsi' => $data['deskripsi'],
                'foto_bukti' => $path,
                'status' => 'Pending',
                'tanggal_lapor' => now(),
            ]);
        } catch (\Throwable $e) {
            if ($path) {
                Storage::disk('public')->delete($path);
            }
            report($e);

            return $this->gagal($request, 'Gagal mengirim keluhan.');
        }

        return $this->berhasil($request, 'Laporan keluhan berhasil dikirim.');
    }

    public function updateStatus(Request $request, Keluhan $keluhan)
    {
        $data = $request->validate([
            'status' => ['required', 'in:Pending,Proses,Selesai'],
        ]);

        $keluhan->update(['status' => $data['status']]);

        return $this->berhasil($request, 'Status keluhan berhasil diperbarui.');
    }
}
