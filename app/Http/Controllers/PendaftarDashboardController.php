<?php

namespace App\Http\Controllers;

use App\Models\Pengajuan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PendaftarDashboardController extends Controller
{
    /**
     * Dashboard peserta.
     */
    public function index(Request $request)
    {
        $peserta = auth('peserta')->user();

        // Mengambil pengajuan terbaru milik peserta.
        $pengajuan = Pengajuan::with([
            'hasilSeleksi',
            'suratPenerimaan',
            'laporanAkhir',
            'sertifikatMagang',
        ])
            ->where('id_peserta', $peserta->id_peserta)
            ->latest('id_pengajuan')
            ->first();

        // Memeriksa apakah pengajuan sudah dikirim.
        $sudahDikirim = $pengajuan
            ? Storage::disk('private')->exists(
                "status-pengajuan/{$pengajuan->id_pengajuan}/terkirim.flag"
            )
            : false;

        // Mengambil jadwal wawancara terbaru yang masih dijadwalkan.
        $jadwalWawancara = $pengajuan
            ? $pengajuan->jadwalWawancara()
                ->where('status_pelaksanaan', 'Dijadwalkan')
                ->orderByDesc('tanggal')
                ->orderByDesc('waktu')
                ->first()
            : null;

        $hasilSeleksi = $pengajuan?->hasilSeleksi;
        $suratPenerimaan = $pengajuan?->suratPenerimaan;
        $laporanAkhir = $pengajuan?->laporanAkhir;
        $sertifikat = $pengajuan?->sertifikatMagang;

        return view('peserta.dashboard', compact(
            'peserta',
            'pengajuan',
            'jadwalWawancara',
            'hasilSeleksi',
            'suratPenerimaan',
            'laporanAkhir',
            'sertifikat',
            'sudahDikirim'
        ));
    }
}
