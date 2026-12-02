<?php

namespace App\Console\Commands;

use App\Models\Tagihan;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;

class CekTunggakan extends Command
{
    protected $signature = 'kost:cek-tunggakan';

    protected $description = 'Menandai penyewaan aktif yang menunggak lebih dari 24 jam sebagai Sanksi tanpa menghapus data';

    public function handle(): int
    {
        $batas = now()->subDay()->toDateString();

        $daftarTagihan = Tagihan::with('penyewaan')
            ->where('status', 'Belum Lunas')
            ->where('jatuh_tempo', '<=', $batas)
            ->get();

        $diubah = [];

        foreach ($daftarTagihan as $tagihan) {
            $sewa = $tagihan->penyewaan;

            if (! $sewa || $sewa->status_sewa !== 'Aktif' || in_array($sewa->id_sewa, $diubah, true)) {
                continue;
            }

            $sewa->update(['status_sewa' => 'Sanksi']);
            $diubah[] = $sewa->id_sewa;

            $this->line("Tagihan {$tagihan->id_tagihan} ({$tagihan->bulan_tagihan}) telat. Penyewaan #{$sewa->id_sewa} diubah menjadi Sanksi.");
        }

        $jumlah = count($diubah);

        $pesan = "Selesai. {$jumlah} penyewaan diubah menjadi Sanksi. Tidak ada data yang dihapus.";
        $this->info($pesan);
        Log::info($pesan);

        return self::SUCCESS;
    }
}
