<?php

namespace App\Http\Controllers;

use App\Models\Penghuni;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class PenghuniController extends Controller
{
    use Concerns\RespondsToRequests;

    public function register(Request $request)
    {
        $data = $request->validate([
            'kode_kamar' => ['required', 'string', 'max:10'],
            'no_hp' => ['required', 'string', 'max:20'],
            'password' => ['required', 'string', 'min:6'],
        ]);

        $penghuni = Penghuni::where('no_hp', $data['no_hp'])
            ->whereHas('penyewaan', function ($query) use ($data) {
                $query->where('id_kamar', $data['kode_kamar'])
                    ->where('status_sewa', 'Aktif');
            })
            ->first();

        if (! $penghuni) {
            return $this->gagal($request, 'Data tidak cocok! Pastikan Kode Kamar dan No HP sesuai data sewa aktif.');
        }

        if (User::where('username', $data['kode_kamar'])->exists()) {
            return $this->gagal($request, 'Akun untuk kamar ini sudah ada. Silakan login atau hubungi admin.');
        }

        DB::transaction(function () use ($data, $penghuni) {
            $user = User::create([
                'username' => $data['kode_kamar'],
                'password' => Hash::make($data['password']),
                'role' => 'penghuni',
            ]);

            $penghuni->update(['id_user' => $user->id]);
        });

        $message = 'Akun berhasil dibuat! Silakan login dengan Kode Kamar Anda.';

        return $this->berhasil($request, $message, route('login'));
    }
}
