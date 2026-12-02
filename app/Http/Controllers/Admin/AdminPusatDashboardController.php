<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pengajuan;
use App\Models\PeriodePenerimaan;
use App\Exports\DashboardAdminPusatExport;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class AdminPusatDashboardController extends Controller
{
    public function index(Request $request)
    {
        // Validasi filter periode dan jenjang
        $request->validate([
            'periode' => [
                'nullable',
                'integer',
                'exists:periode_penerimaan,id_periode',
            ],
            'jenjang' => [
                'nullable',
                'in:semua,MAHASISWA,SMK',
            ],
        ]);

        // Mengambil filter yang dipilih
        $periodeTerpilih = $request->query('periode');
        $jenjangTerpilih = $request->query('jenjang', 'semua');

        // Mengambil seluruh daftar periode
        $daftarPeriode = PeriodePenerimaan::query()
            ->orderByDesc('tanggal_mulai')
            ->get();

        // Query dasar pengajuan berdasarkan periode dan jenjang
        $pengajuanDasar = Pengajuan::query()
            ->when($periodeTerpilih, function ($query) use ($periodeTerpilih) {
                $query->where('id_periode', $periodeTerpilih);
            })
            ->when($jenjangTerpilih !== 'semua', function ($query) use ($jenjangTerpilih) {
                $query->whereHas('peserta', function ($pesertaQuery) use ($jenjangTerpilih) {
                    $pesertaQuery->where(
                        'jenjang_pendidikan',
                        $jenjangTerpilih
                    );
                });
            });

        // Total seluruh pengajuan
        $totalPengajuan = (clone $pengajuanDasar)->count();

        // Pengajuan yang menunggu verifikasi
        $antreanVerifikasi = (clone $pengajuanDasar)
            ->where('status_pengajuan', 'Diajukan')
            ->count();

        // Pengajuan yang sudah lolos verifikasi Admin Pusat
        $berkasTerverifikasi = (clone $pengajuanDasar)
            ->whereIn('status_pengajuan', [
                'Terverifikasi',
                'Wawancara',
                'Diterima',
            ])
            ->count();

        // Pengajuan yang sudah diteruskan ke UPT TIKP
        $totalBerkasDiteruskan = (clone $pengajuanDasar)
            ->whereIn('status_pengajuan', [
                'Terverifikasi',
                'Wawancara',
                'Diterima',
            ])
            ->count();

        // Pengajuan yang ditolak
        $pengajuanDitolak = (clone $pengajuanDasar)
            ->where('status_pengajuan', 'Ditolak')
            ->count();

        // Mengambil data komposisi pendidikan
        $dataPendidikan = (clone $pengajuanDasar)
            ->with('peserta:id_peserta,jenjang_pendidikan')
            ->get();

        $komposisiPendidikan = $dataPendidikan
            ->filter(fn ($item) => $item->peserta !== null)
            ->groupBy(function ($item) {
                return $item->peserta->jenjang_pendidikan
                    ?: 'Tidak diketahui';
            })
            ->map(fn ($items) => $items->count());

        // Mengambil antrean verifikasi sesuai filter
        $daftarAntrean = (clone $pengajuanDasar)
            ->with(['peserta', 'periode'])
            ->where('status_pengajuan', 'Diajukan')
            ->orderByDesc('tanggal_pengajuan')
            ->limit(5)
            ->get();

        return view('admin.pusat.dashboard', compact(
            'daftarPeriode',
            'periodeTerpilih',
            'jenjangTerpilih',
            'totalPengajuan',
            'antreanVerifikasi',
            'berkasTerverifikasi',
            'pengajuanDitolak',
            'totalBerkasDiteruskan',
            'komposisiPendidikan',
            'daftarAntrean'
        ));
    }

    // Ekspor ringkasan dashboard ke Excel
    public function export(Request $request)
    {
        $request->validate([
            'periode' => [
                'nullable',
                'integer',
                'exists:periode_penerimaan,id_periode',
            ],
            'jenjang' => [
                'nullable',
                'in:semua,MAHASISWA,SMK',
            ],
        ]);

        $periode = $request->query('periode');
        $jenjang = $request->query('jenjang', 'semua');

        return Excel::download(
            new DashboardAdminPusatExport($periode, $jenjang),
            'ringkasan-dashboard-pemadik.xlsx'
        );
    }
}

