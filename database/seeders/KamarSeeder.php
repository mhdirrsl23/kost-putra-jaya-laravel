<?php

namespace Database\Seeders;

use App\Models\Inventaris;
use App\Models\Kamar;
use App\Models\Penghuni;
use App\Models\Penyewaan;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class KamarSeeder extends Seeder
{
    public function run(): void
    {
        $rooms = [
            [
                'id_kamar' => 'K001',
                'nama_kamar' => 'Kamar Melati',
                'tipe' => 'AC',
                'lantai' => 'Lantai 1',
                'harga' => 800000,
                'status' => 'kosong',
                'foto_kamar' => 'images/kamar-melati.jpg',
            ],
            [
                'id_kamar' => 'K002',
                'nama_kamar' => 'Kamar Mawar',
                'tipe' => 'Non AC',
                'lantai' => 'Lantai 1',
                'harga' => 600000,
                'status' => 'kosong',
                'foto_kamar' => 'images/kamar-mawar.jpg',
            ],
            [
                'id_kamar' => 'K003',
                'nama_kamar' => 'Kamar Anggrek',
                'tipe' => 'AC',
                'lantai' => 'Lantai 2',
                'harga' => 900000,
                'status' => 'terisi',
                'foto_kamar' => 'images/kamar-anggrek.jpg',
            ],
        ];

        foreach ($rooms as $room) {
            $kamar = Kamar::firstOrCreate(
                ['id_kamar' => $room['id_kamar']],
                $room
            );

            if ($kamar->foto_kamar === 'default_room.jpg') {
                $kamar->update(['foto_kamar' => $room['foto_kamar']]);
            }

            foreach (default_inventory() as $item) {
                Inventaris::firstOrCreate(
                    ['id_kamar' => $kamar->id_kamar, 'nama_barang' => $item['name']],
                    ['kondisi' => $item['cond']]
                );
            }
        }

        $user = User::firstOrCreate(
            ['username' => 'K003'],
            [
                'password' => Hash::make('penghuni123'),
                'role' => 'penghuni',
            ]
        );

        $budi = Penghuni::firstOrCreate(
            ['no_hp' => '081234567890'],
            [
                'nama_lengkap' => 'Budi Santoso',
                'asal_daerah' => 'Pekanbaru',
                'id_user' => $user->id,
            ]
        );

        if (! $budi->id_user) {
            $budi->update(['id_user' => $user->id]);
        }

        $sewa = Penyewaan::firstOrCreate(
            [
                'id_penghuni' => $budi->id_penghuni,
                'id_kamar' => 'K003',
                'status_sewa' => 'Aktif',
            ],
            [
                'tanggal_masuk' => now()->toDateString(),
                'metode_bayar_awal' => 'Transfer',
            ]
        );

        if ($sewa->exists) {
            Kamar::whereKey('K003')->update(['status' => 'terisi']);
        }
    }
}
