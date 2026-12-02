<?php

namespace App\Http\Controllers;

use App\Models\Kamar;
use App\Models\Penghuni;
use App\Models\Penyewaan;
use App\Models\Transaksi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use RuntimeException;

class PenyewaanController extends Controller
{
    use Concerns\RespondsToRequests;

    public function index()
    {
        return redirect()->route('admin.dashboard', ['tab' => 'penghuni']);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'id_kamar' => ['required', 'string', 'exists:kamar,id_kamar'],
            'nama' => ['required', 'string', 'max:100'],
            'hp' => ['required', 'string', 'max:20'],
            'asal' => ['required', 'string', 'max:100'],
            'metode' => ['required', 'in:Tunai,Transfer'],
            'bukti' => ['required', 'image', 'mimes:jpg,jpeg,png', 'max:2048'],
        ]);

        $kamar = Kamar::whereKey($data['id_kamar'])->first();
        if (! $kamar) {
            return $this->gagal($request, 'Kamar tidak ditemukan.');
        }

        if ($kamar->status !== 'kosong') {
            return $this->gagal($request, 'Kamar sedang terisi. Silakan pilih kamar lain.');
        }

        $file = $request->file('bukti');
        $name = 'booking_'.uniqid().'.'.$file->getClientOriginalExtension();
        $path = $file->storeAs('bukti-booking', $name, 'public');

        try {
            DB::transaction(function () use ($data, $path) {
                $penghuni = Penghuni::create([
                    'nama_lengkap' => $data['nama'],
                    'no_hp' => $data['hp'],
                    'asal_daerah' => $data['asal'],
                ]);

                Penyewaan::create([
                    'id_penghuni' => $penghuni->id_penghuni,
                    'id_kamar' => $data['id_kamar'],
                    'tanggal_masuk' => now()->toDateString(),
                    'status_sewa' => 'Pending',
                    'bukti_booking' => $path,
                    'metode_bayar_awal' => $data['metode'],
                ]);
            });
        } catch (\Throwable $e) {
            Storage::disk('public')->delete($path);
            report($e);

            return $this->gagal($request, 'Gagal menyimpan data sewa.');
        }

        return $this->berhasil(
            $request,
            'Booking berhasil dikirim!',
            route('landing').'#kamar'
        );
    }

    public function approve(Request $request, Penyewaan $penyewaan)
    {
        try {
            DB::transaction(function () use ($penyewaan) {
                $sewa = Penyewaan::whereKey($penyewaan->id_sewa)->lockForUpdate()->firstOrFail();

                if ($sewa->status_sewa !== 'Pending') {
                    throw new RuntimeException('Status booking tidak valid.');
                }

                $kamar = Kamar::whereKey($sewa->id_kamar)->lockForUpdate()->firstOrFail();

                if ($kamar->status !== 'kosong') {
                    throw new RuntimeException('Kamar sudah terisi. Booking ini tidak dapat disetujui.');
                }

                $sewa->update(['status_sewa' => 'Aktif']);
                $kamar->update(['status' => 'terisi']);

                Transaksi::create([
                    'id_sewa' => $sewa->id_sewa,
                    'tanggal_bayar' => now()->toDateString(),
                    'keterangan' => 'Pembayaran Awal Sewa '.$sewa->id_kamar,
                    'nominal' => $kamar->harga,
                    'metode' => $sewa->metode_bayar_awal ?: 'Transfer',
                    'tipe' => 'Pemasukan',
                ]);
            });
        } catch (\Throwable $e) {
            report($e);

            return $this->gagal($request, 'Gagal validasi: '.$e->getMessage());
        }

        return $this->berhasil($request, 'Validasi sukses! Transaksi tercatat.');
    }

    public function destroy(Request $request, Penyewaan $penyewaan)
    {
        try {
            DB::transaction(function () use ($penyewaan) {
                $sewa = Penyewaan::with(['kamar', 'tagihan', 'keluhan'])->lockForUpdate()->findOrFail($penyewaan->id_sewa);

                foreach ($sewa->keluhan as $keluhan) {
                    if ($keluhan->foto_bukti) {
                        Storage::disk('public')->delete($keluhan->foto_bukti);
                    }
                    $keluhan->delete();
                }

                foreach ($sewa->tagihan as $tagihan) {
                    if ($tagihan->bukti_bayar) {
                        Storage::disk('public')->delete($tagihan->bukti_bayar);
                    }
                    Transaksi::where('id_tagihan', $tagihan->id_tagihan)->update(['id_tagihan' => null]);
                    $tagihan->delete();
                }

                if ($sewa->bukti_booking) {
                    Storage::disk('public')->delete($sewa->bukti_booking);
                }

                $kamar = $sewa->kamar;
                $sewa->delete();

                if ($kamar && ! $kamar->penyewaan()->whereIn('status_sewa', ['Aktif', 'Pending', 'Sanksi'])->exists()) {
                    $kamar->update(['status' => 'kosong']);
                }
            });
        } catch (\Throwable $e) {
            report($e);

            return $this->gagal($request, 'Gagal menghapus: '.$e->getMessage());
        }

        return $this->berhasil($request, 'Data dihapus & Kamar kosong kembali.');
    }

    public function reactivate(Request $request, Penyewaan $penyewaan)
    {
        if ($penyewaan->status_sewa !== 'Sanksi') {
            return $this->gagal($request, 'Hanya penyewaan berstatus Sanksi yang dapat diaktifkan kembali.');
        }

        DB::transaction(function () use ($penyewaan) {
            $penyewaan->update(['status_sewa' => 'Aktif']);
            $penyewaan->kamar?->update(['status' => 'terisi']);
        });

        return $this->berhasil($request, 'Penyewaan berhasil diaktifkan kembali.');
    }
}
