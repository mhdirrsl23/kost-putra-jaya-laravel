<?php

namespace App\Http\Controllers;

use App\Models\Penyewaan;
use App\Models\Tagihan;
use App\Models\Transaksi;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use RuntimeException;

class TagihanController extends Controller
{
    use Concerns\RespondsToRequests;

    public function index()
    {
        return redirect()->route('admin.dashboard', ['tab' => 'penghuni']);
    }

    public function tenantIndex()
    {
        return redirect()->route('penghuni.dashboard', ['tab' => 'pembayaran']);
    }

    public function generate(Request $request)
    {
        $request->validate([
            'bulan' => ['nullable', 'date_format:Y-m'],
        ]);

        $bulan = $request->filled('bulan')
            ? Carbon::createFromFormat('Y-m', $request->input('bulan'))->startOfMonth()
            : now()->startOfMonth();

        $label = $bulan->copy()->locale('id')->translatedFormat('F Y');
        $prefix = 'TAG-'.$bulan->format('Ym').'-';

        $dibuat = 0;
        $dilewati = 0;

        DB::transaction(function () use ($bulan, $label, $prefix, &$dibuat, &$dilewati) {
            $daftarSewa = Penyewaan::with('kamar')
                ->where('status_sewa', 'Aktif')
                ->orderBy('id_sewa')
                ->get();

            foreach ($daftarSewa as $sewa) {
                if (Tagihan::where('id_sewa', $sewa->id_sewa)->where('bulan_tagihan', $label)->exists()) {
                    $dilewati++;
                    continue;
                }

                $idTagihan = $prefix.str_pad((string) $sewa->id_sewa, 4, '0', STR_PAD_LEFT);

                if (Tagihan::whereKey($idTagihan)->exists()) {
                    $dilewati++;
                    continue;
                }

                Tagihan::create([
                    'id_tagihan' => $idTagihan,
                    'id_sewa' => $sewa->id_sewa,
                    'bulan_tagihan' => $label,
                    'jatuh_tempo' => $bulan->copy()->day(5)->toDateString(),
                    'nominal' => $sewa->kamar->harga,
                    'status' => 'Belum Lunas',
                ]);

                $dibuat++;
            }
        });

        return $this->berhasil(
            $request,
            "Berhasil membuat {$dibuat} tagihan. {$dilewati} dilewati (sudah ada)."
        );
    }

    public function approve(Request $request, Tagihan $tagihan)
    {
        try {
            DB::transaction(function () use ($tagihan) {
                $bill = Tagihan::whereKey($tagihan->id_tagihan)->lockForUpdate()->firstOrFail();

                if ($bill->status !== 'Sedang Diproses') {
                    throw new RuntimeException('Status tagihan tidak valid.');
                }

                $bill->update(['status' => 'Lunas']);

                Transaksi::create([
                    'id_tagihan' => $bill->id_tagihan,
                    'id_sewa' => $bill->id_sewa,
                    'tanggal_bayar' => now()->toDateString(),
                    'keterangan' => 'Pembayaran Tagihan Bulan '.$bill->bulan_tagihan,
                    'nominal' => $bill->nominal,
                    'metode' => 'Transfer',
                    'tipe' => 'Pemasukan',
                ]);
            });
        } catch (\Throwable $e) {
            report($e);

            return $this->gagal($request, 'Gagal validasi: '.$e->getMessage());
        }

        return $this->berhasil($request, 'Tagihan lunas & transaksi tercatat.');
    }

    public function reject(Request $request, Tagihan $tagihan)
    {
        if ($tagihan->status !== 'Sedang Diproses') {
            return $this->gagal($request, 'Hanya tagihan berstatus Sedang Diproses yang dapat ditolak.');
        }

        if ($tagihan->bukti_bayar) {
            Storage::disk('public')->delete($tagihan->bukti_bayar);
        }

        $tagihan->update([
            'status' => 'Belum Lunas',
            'bukti_bayar' => null,
        ]);

        return $this->berhasil($request, "Pembayaran ditolak. Status tagihan kembali 'Belum Lunas.'");
    }

    public function pay(Request $request, Tagihan $tagihan)
    {
        $request->validate([
            'bukti' => ['required', 'image', 'mimes:jpg,jpeg,png', 'max:2048'],
        ]);

        $penghuni = Auth::user()->penghuni;

        $sewa = $penghuni
            ? $penghuni->penyewaan()->where('status_sewa', 'Aktif')->latest('id_sewa')->first()
            : null;

        abort_unless($sewa && $tagihan->id_sewa === $sewa->id_sewa, 403);

        if ($tagihan->status !== 'Belum Lunas') {
            return $this->gagal($request, 'Tagihan ini tidak dapat dibayar.');
        }

        $file = $request->file('bukti');
        $name = 'bill_'.$tagihan->id_tagihan.'_'.time().'.'.$file->getClientOriginalExtension();
        $path = $file->storeAs('bukti-bayar', $name, 'public');

        try {
            if ($tagihan->bukti_bayar) {
                Storage::disk('public')->delete($tagihan->bukti_bayar);
            }

            $tagihan->update([
                'status' => 'Sedang Diproses',
                'bukti_bayar' => $path,
            ]);
        } catch (\Throwable $e) {
            Storage::disk('public')->delete($path);
            report($e);

            return $this->gagal($request, 'Gagal mengupload bukti pembayaran.');
        }

        return $this->berhasil($request, 'Bukti berhasil diupload. Menunggu verifikasi admin.');
    }
}
