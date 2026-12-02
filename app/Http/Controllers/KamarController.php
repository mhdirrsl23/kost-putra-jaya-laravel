<?php

namespace App\Http\Controllers;

use App\Models\Kamar;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class KamarController extends Controller
{
    use Concerns\RespondsToRequests;

    public function index()
    {
        $rooms = Kamar::with('inventaris')->orderBy('id_kamar')->get()->map(fn (Kamar $kamar) => [
            'id' => $kamar->id_kamar,
            'name' => $kamar->nama_kamar,
            'type' => $kamar->tipe,
            'status' => $kamar->status,
            'price' => (int) $kamar->harga,
            'floor' => $kamar->lantai,
            'img' => room_image($kamar->foto_kamar),
            'inventory' => daftar_inventaris($kamar),
        ])->values();

        return response()->json($rooms);
    }

    public function adminIndex()
    {
        return redirect()->route('admin.dashboard', ['tab' => 'kamar']);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'id_kamar' => ['required', 'string', 'max:10'],
            'nama_kamar' => ['required', 'string', 'max:100'],
            'tipe' => ['required', 'in:AC,Non AC'],
            'lantai' => ['required', 'in:Lantai 1,Lantai 2,Lantai 3'],
            'harga' => ['required', 'numeric', 'min:0'],
            'status' => ['required', 'in:kosong,terisi'],
            'foto_kamar' => ['nullable', 'image', 'mimes:jpg,jpeg,png', 'max:2048'],
            'inventory' => ['nullable', 'array'],
            'inventory.*.nama_barang' => ['nullable', 'string', 'max:100'],
            'inventory.*.kondisi' => ['nullable', 'in:Baik,Rusak Ringan,Rusak Berat,Hilang'],
        ]);

        if (Kamar::whereKey($data['id_kamar'])->exists()) {
            return $this->gagal($request, 'ID Kamar sudah ada!');
        }

        $path = null;
        if ($request->hasFile('foto_kamar')) {
            $path = $this->simpanFoto($request->file('foto_kamar'));
        }

        try {
            DB::transaction(function () use ($data, $request, $path) {
                $kamar = Kamar::create([
                    'id_kamar' => $data['id_kamar'],
                    'nama_kamar' => $data['nama_kamar'],
                    'tipe' => $data['tipe'],
                    'lantai' => $data['lantai'],
                    'harga' => $data['harga'],
                    'status' => $data['status'],
                    'foto_kamar' => $path ?: 'default_room.jpg',
                ]);

                $this->simpanInventaris($kamar->id_kamar, $request->input('inventory', []));
            });
        } catch (\Throwable $e) {
            if ($path) {
                Storage::disk('public')->delete($path);
            }
            report($e);

            return $this->gagal($request, 'Gagal menyimpan data kamar.');
        }

        return $this->berhasil($request, 'Data berhasil disimpan ke Database!');
    }

    public function update(Request $request, Kamar $kamar)
    {
        $data = $request->validate([
            'nama_kamar' => ['required', 'string', 'max:100'],
            'tipe' => ['required', 'in:AC,Non AC'],
            'lantai' => ['required', 'in:Lantai 1,Lantai 2,Lantai 3'],
            'harga' => ['required', 'numeric', 'min:0'],
            'status' => ['required', 'in:kosong,terisi'],
            'foto_kamar' => ['nullable', 'image', 'mimes:jpg,jpeg,png', 'max:2048'],
            'inventory' => ['nullable', 'array'],
            'inventory.*.nama_barang' => ['nullable', 'string', 'max:100'],
            'inventory.*.kondisi' => ['nullable', 'in:Baik,Rusak Ringan,Rusak Berat,Hilang'],
        ]);

        $oldPhoto = $kamar->foto_kamar;
        $newPath = null;
        if ($request->hasFile('foto_kamar')) {
            $newPath = $this->simpanFoto($request->file('foto_kamar'));
        }

        try {
            DB::transaction(function () use ($data, $request, $kamar, $newPath) {
                $update = [
                    'nama_kamar' => $data['nama_kamar'],
                    'tipe' => $data['tipe'],
                    'lantai' => $data['lantai'],
                    'harga' => $data['harga'],
                    'status' => $data['status'],
                ];

                if ($newPath) {
                    $update['foto_kamar'] = $newPath;
                }

                $kamar->update($update);
                $this->simpanInventaris($kamar->id_kamar, $request->input('inventory', []));
            });
        } catch (\Throwable $e) {
            if ($newPath) {
                Storage::disk('public')->delete($newPath);
            }
            report($e);

            return $this->gagal($request, 'Gagal menyimpan data kamar.');
        }

        if ($newPath && $oldPhoto && $oldPhoto !== 'default_room.jpg') {
            Storage::disk('public')->delete($oldPhoto);
        }

        return $this->berhasil($request, 'Data berhasil disimpan ke Database!');
    }

    public function destroy(Request $request, Kamar $kamar)
    {
        if ($kamar->penyewaan()->exists()) {
            return $this->gagal($request, 'Gagal menghapus kamar. Pastikan tidak ada penghuni aktif.');
        }

        $photo = $kamar->foto_kamar;

        try {
            DB::transaction(function () use ($kamar) {
                $kamar->inventaris()->delete();
                $kamar->delete();
            });
        } catch (\Throwable $e) {
            report($e);

            return $this->gagal($request, 'Gagal menghapus kamar. Pastikan tidak ada penghuni aktif.');
        }

        if ($photo && $photo !== 'default_room.jpg') {
            Storage::disk('public')->delete($photo);
        }

        return $this->berhasil($request, 'Kamar berhasil dihapus.');
    }

    private function simpanFoto($file): string
    {
        $original = preg_replace('/[^A-Za-z0-9._-]/', '_', $file->getClientOriginalName());
        $name = 'room_'.time().'_'.$original;

        return $file->storeAs('kamar', $name, 'public');
    }

    private function simpanInventaris(string $idKamar, array $items): void
    {
        Kamar::whereKey($idKamar)->firstOrFail()->inventaris()->delete();

        foreach ($items as $item) {
            $nama = trim((string) ($item['nama_barang'] ?? ''));
            if ($nama === '') {
                continue;
            }

            $kondisi = $item['kondisi'] ?? 'Baik';
            if (! in_array($kondisi, ['Baik', 'Rusak Ringan', 'Rusak Berat', 'Hilang'], true)) {
                $kondisi = 'Baik';
            }

            Kamar::whereKey($idKamar)->firstOrFail()->inventaris()->create([
                'nama_barang' => $nama,
                'kondisi' => $kondisi,
            ]);
        }
    }
}
