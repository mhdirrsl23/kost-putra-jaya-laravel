<?php

namespace App\Http\Controllers;

use App\Models\Pengumuman;
use Illuminate\Http\Request;

class PengumumanController extends Controller
{
    use Concerns\RespondsToRequests;

    public function index()
    {
        $pengumuman = Pengumuman::orderByDesc('tanggal')->orderByDesc('id')->get()
            ->map(fn (Pengumuman $item) => [
                'id' => $item->id,
                'title' => $item->judul,
                'date' => tanggal_id($item->tanggal),
                'content' => $item->isi,
                'author' => $item->penulis,
            ])->values();

        return response()->json($pengumuman);
    }

    public function adminIndex()
    {
        return redirect()->route('admin.dashboard', ['tab' => 'pengumuman']);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'judul' => ['required', 'string', 'max:150'],
            'isi' => ['required', 'string'],
            'penulis' => ['required', 'in:Admin,Manajemen,Keamanan'],
        ]);

        Pengumuman::create([
            'judul' => $data['judul'],
            'isi' => $data['isi'],
            'penulis' => $data['penulis'],
            'tanggal' => now()->toDateString(),
        ]);

        return $this->berhasil($request, 'Pengumuman berhasil diterbitkan!');
    }

    public function destroy(Request $request, Pengumuman $pengumuman)
    {
        $pengumuman->delete();

        return $this->berhasil($request, 'Pengumuman berhasil dihapus.');
    }
}
