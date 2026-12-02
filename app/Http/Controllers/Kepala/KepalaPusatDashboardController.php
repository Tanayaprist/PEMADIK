<?php

namespace App\Http\Controllers\Kepala;

use App\Http\Controllers\Controller;
use App\Models\Pengajuan;
use App\Models\PeriodePenerimaan;
use App\Models\KuotaPeriode;
use App\Models\HasilSeleksi;
use App\Models\SuratPenerimaan;
use Illuminate\Http\Request;

class KepalaPusatDashboardController extends Controller
{
    public function index(Request $request)
    {
        // ==========================================
        // 1. FILTER PERIODE
        // ==========================================

        $request->validate([
            'periode' => [
                'nullable',
                'integer',
                'exists:periode_penerimaan,id_periode',
            ],
        ]);

        $periodeTerpilih = $request->query('periode');

        $daftarPeriode = PeriodePenerimaan::query()
            ->orderByDesc('tanggal_mulai')
            ->get();

        $periodeAktif = $periodeTerpilih
            ? PeriodePenerimaan::find($periodeTerpilih)
            : $daftarPeriode->firstWhere(
                'status_tampilan',
                'Berjalan'
            );

        // ==========================================
        // 2. QUERY PENGAJUAN
        // ==========================================

        // Kepala Dinas memantau seluruh pengajuan.
        // Tidak membatasi tujuan atau subunit.

        $pengajuanDasar = Pengajuan::query()
            ->when($periodeTerpilih, function ($query) use ($periodeTerpilih) {
                $query->where('id_periode', $periodeTerpilih);
            });

        // ==========================================
        // 3. STATISTIK UTAMA
        // ==========================================

        $totalPendaftar = (clone $pengajuanDasar)->count();

        $menungguVerifikasi = (clone $pengajuanDasar)
            ->where('status_pengajuan', 'Diajukan')
            ->count();

        $totalTerverifikasi = (clone $pengajuanDasar)
            ->where('status_pengajuan', 'Terverifikasi')
            ->count();

        $totalWawancara = (clone $pengajuanDasar)
            ->where('status_pengajuan', 'Wawancara')
            ->count();

        $totalDiterima = (clone $pengajuanDasar)
            ->where('status_pengajuan', 'Diterima')
            ->count();

        $totalDitolak = (clone $pengajuanDasar)
            ->where('status_pengajuan', 'Ditolak')
            ->count();

        $sedangDiprosesUPT = $totalTerverifikasi + $totalWawancara;

        $totalLolosVerifikasi = $totalTerverifikasi
            + $totalWawancara
            + $totalDiterima;

        // ==========================================
        // 4. SURAT PENERIMAAN
        // ==========================================

        $totalSuratTerbit = (clone $pengajuanDasar)
            ->whereHas('suratPenerimaan')
            ->count();

        // ==========================================
        // 5. DATA TAHAPAN PENDAFTARAN
        // ==========================================

        $tahapanPengajuan = [
            [
                'nama' => 'Pendaftaran masuk',
                'jumlah' => $totalPendaftar,
                'persentase' => $totalPendaftar > 0 ? 100 : 0,
            ],
            [
                'nama' => 'Menunggu verifikasi',
                'jumlah' => $menungguVerifikasi,
                'persentase' => $totalPendaftar > 0
                    ? round($menungguVerifikasi / $totalPendaftar * 100)
                    : 0,
            ],
            [
                'nama' => 'Lolos verifikasi berkas',
                'jumlah' => $totalLolosVerifikasi,
                'persentase' => $totalPendaftar > 0
                    ? round($totalLolosVerifikasi / $totalPendaftar * 100)
                    : 0,
            ],
            [
                'nama' => 'Seleksi UPT TIKP',
                'jumlah' => $totalWawancara + $totalDiterima + $totalDitolak,
                'persentase' => $totalPendaftar > 0
                    ? round(
                        ($totalWawancara + $totalDiterima + $totalDitolak)
                        / $totalPendaftar * 100
                    )
                    : 0,
            ],
            [
                'nama' => 'Surat penerimaan terbit',
                'jumlah' => $totalSuratTerbit,
                'persentase' => $totalPendaftar > 0
                    ? round($totalSuratTerbit / $totalPendaftar * 100)
                    : 0,
            ],
        ];

        // ==========================================
        // 6. KOMPOSISI JENJANG PENDIDIKAN
        // ==========================================

        $dataPendidikan = (clone $pengajuanDasar)
            ->with('peserta:id_peserta,nama,jenjang_pendidikan,nama_instansi')
            ->get();

        $komposisiPendidikan = $dataPendidikan
            ->filter(fn ($item) => $item->peserta !== null)
            ->groupBy(
                fn ($item) => $item->peserta->jenjang_pendidikan
                    ?: 'Tidak diketahui'
            )
            ->map(fn ($items) => $items->count());

        $totalDataPendidikan = $komposisiPendidikan->sum();

        // ==========================================
        // 7. MONITORING KUOTA
        // ==========================================

        $daftarKuota = KuotaPeriode::query()
            ->when($periodeTerpilih, function ($query) use ($periodeTerpilih) {
                $query->where('id_periode', $periodeTerpilih);
            })
            ->where('unit_tujuan', 'UPT TIKP')
            ->orderBy('sub_unit')
            ->get()
            ->map(function ($kuota) use ($pengajuanDasar) {

                $pengajuanSubunit = (clone $pengajuanDasar)
                    ->where('id_periode', $kuota->id_periode)
                    ->where('sub_unit_penempatan', $kuota->sub_unit);

                $jumlahPengajuan = (clone $pengajuanSubunit)->count();

                $jumlahDiterima = (clone $pengajuanSubunit)
                    ->where('status_pengajuan', 'Diterima')
                    ->count();

                $kapasitas = (int) $kuota->kuota_penerimaan;

                $kuota->jumlah_pengajuan = $jumlahPengajuan;
                $kuota->jumlah_diterima = $jumlahDiterima;

                $kuota->sisa_kuota = max(
                    0,
                    $kapasitas - $jumlahDiterima
                );

                $kuota->persentase_terisi = $kapasitas > 0
                    ? min(100, round($jumlahDiterima / $kapasitas * 100))
                    : 0;

                return $kuota;
            });

        $totalKuota = $daftarKuota->sum('kuota_penerimaan');
        $totalKuotaTerpakai = $daftarKuota->sum('jumlah_diterima');
        $sisaKuota = max(0, $totalKuota - $totalKuotaTerpakai);

        // ==========================================
        // 8. RIWAYAT SELURUH PERIODE
        // ==========================================

        $riwayatPeriode = PeriodePenerimaan::query()
            ->withCount([
                'pengajuan as total_pendaftar',
                'pengajuan as total_verifikasi' => function ($query) {
                    $query->whereIn('status_pengajuan', [
                        'Terverifikasi',
                        'Wawancara',
                        'Diterima',
                    ]);
                },
                'pengajuan as total_diterima' => function ($query) {
                    $query->where('status_pengajuan', 'Diterima');
                },
            ])
            ->orderByDesc('tanggal_mulai')
            ->get();

        // ==========================================
        // 9. KEPUTUSAN TERBARU
        // ==========================================

        $keputusanTerbaru = HasilSeleksi::query()
            ->with(['pengajuan.peserta'])
            ->whereHas('pengajuan', function ($query) use ($periodeTerpilih) {
                $query->when($periodeTerpilih, function ($subQuery) use ($periodeTerpilih) {
                    $subQuery->where('id_periode', $periodeTerpilih);
                });
            })
            ->orderByDesc('tanggal_penetapan')
            ->limit(5)
            ->get();

        // ==========================================
        // 10. SURAT PENERIMAAN TERBARU
        // ==========================================

        $suratTerbaru = SuratPenerimaan::query()
            ->with(['pengajuan.peserta'])
            ->whereHas('pengajuan', function ($query) use ($periodeTerpilih) {
                $query->when($periodeTerpilih, function ($subQuery) use ($periodeTerpilih) {
                    $subQuery->where('id_periode', $periodeTerpilih);
                });
            })
            ->orderByDesc('tanggal_terbit')
            ->limit(5)
            ->get();

        // ==========================================
        // 11. RATA-RATA WAKTU PROSES
        // ==========================================

        $dataWaktu = (clone $pengajuanDasar)
            ->with(['hasilSeleksi', 'suratPenerimaan'])
            ->get();

        $durasiVerifikasi = [];
        $durasiSeleksi = [];
        $durasiSurat = [];
        $durasiTotal = [];

        foreach ($dataWaktu as $pengajuan) {

            // Waktu pengajuan sampai verifikasi
            if ($pengajuan->tanggal_pengajuan && $pengajuan->tanggal_verifikasi) {
                $awal = $pengajuan->tanggal_pengajuan;
                $akhir = $pengajuan->tanggal_verifikasi;

                if ($akhir->greaterThanOrEqualTo($awal)) {
                    $durasiVerifikasi[] = $awal->diffInDays($akhir);
                }
            }

            // Waktu verifikasi sampai penetapan seleksi
            if (
                $pengajuan->tanggal_verifikasi
                && $pengajuan->hasilSeleksi?->tanggal_penetapan
            ) {
                $awal = $pengajuan->tanggal_verifikasi->copy()->startOfDay();
                $akhir = $pengajuan->hasilSeleksi->tanggal_penetapan;

                if ($akhir->greaterThanOrEqualTo($awal)) {
                    $durasiSeleksi[] = $awal->diffInDays($akhir);
                }
            }

            // Waktu penetapan sampai penerbitan surat
            if (
                $pengajuan->hasilSeleksi?->tanggal_penetapan
                && $pengajuan->suratPenerimaan?->tanggal_terbit
            ) {
                $awal = $pengajuan->hasilSeleksi->tanggal_penetapan;
                $akhir = $pengajuan->suratPenerimaan->tanggal_terbit;

                if ($akhir->greaterThanOrEqualTo($awal)) {
                    $durasiSurat[] = $awal->diffInDays($akhir);
                }
            }

            // Total waktu pengajuan sampai surat terbit
            if (
                $pengajuan->tanggal_pengajuan
                && $pengajuan->suratPenerimaan?->tanggal_terbit
            ) {
                $awal = $pengajuan->tanggal_pengajuan->copy()->startOfDay();
                $akhir = $pengajuan->suratPenerimaan->tanggal_terbit;

                if ($akhir->greaterThanOrEqualTo($awal)) {
                    $durasiTotal[] = $awal->diffInDays($akhir);
                }
            }
        }

        $rataRata = function ($data) {
            return count($data) > 0
                ? round(array_sum($data) / count($data), 1)
                : null;
        };

        $rataRataVerifikasi = $rataRata($durasiVerifikasi);
        $rataRataSeleksi = $rataRata($durasiSeleksi);
        $rataRataSurat = $rataRata($durasiSurat);
        $rataRataProses = $rataRata($durasiTotal);

        // ==========================================
        // 12. TINGKAT KELULUSAN
        // ==========================================

        $tingkatKelulusan = ($totalDiterima + $totalDitolak) > 0
            ? round(
                $totalDiterima / ($totalDiterima + $totalDitolak) * 100,
                1
            )
            : 0;

        // ==========================================
        // 13. DATA UNTUK SIMULASI KUOTA
        // ==========================================

        $jumlahBulanPeriode = 6;

        $rataPendaftarPerBulan = $jumlahBulanPeriode > 0
            ? round($totalPendaftar / $jumlahBulanPeriode, 1)
            : 0;

        $tingkatVerifikasi = $totalPendaftar > 0
            ? round($totalLolosVerifikasi / $totalPendaftar * 100)
            : 0;

        $tingkatPenerimaan = $totalLolosVerifikasi > 0
            ? round($totalDiterima / $totalLolosVerifikasi * 100)
            : 0;

        // ==========================================
        // 14. RINGKASAN LAPORAN
        // ==========================================

        $ringkasanPeriode = [
            'total_pendaftar' => $totalPendaftar,
            'tingkat_kelulusan' => $tingkatKelulusan,
            'waktu_proses' => $rataRataProses,
            'surat_terbit' => $totalSuratTerbit,
            'rata_verifikasi' => $rataRataVerifikasi,
            'rata_seleksi' => $rataRataSeleksi,
            'rata_surat' => $rataRataSurat,
            'total_hari' => $rataRataProses,
        ];

        // ==========================================
        // 15. KIRIM DATA KE VIEW
        // ==========================================

        return view('kepala.pusat.dashboard', compact(
            'daftarPeriode',
            'periodeTerpilih',
            'periodeAktif',
            'totalPendaftar',
            'menungguVerifikasi',
            'totalTerverifikasi',
            'totalWawancara',
            'sedangDiprosesUPT',
            'totalDiterima',
            'totalDitolak',
            'totalLolosVerifikasi',
            'totalSuratTerbit',
            'tahapanPengajuan',
            'komposisiPendidikan',
            'totalDataPendidikan',
            'daftarKuota',
            'totalKuota',
            'totalKuotaTerpakai',
            'sisaKuota',
            'riwayatPeriode',
            'keputusanTerbaru',
            'suratTerbaru',
            'rataRataVerifikasi',
            'rataRataSeleksi',
            'rataRataSurat',
            'rataRataProses',
            'tingkatKelulusan',
            'jumlahBulanPeriode',
            'rataPendaftarPerBulan',
            'tingkatVerifikasi',
            'tingkatPenerimaan',
            'ringkasanPeriode'
        
        ));
    }

    /**
     * Monitoring seleksi untuk Kepala Dinas Pusat.
     * Hanya menampilkan data (read-only).
     */
    public function monitoring(Request $request)
    {
        // 1. Validasi parameter filter
        $request->validate([
            'periode' => [
                'nullable',
                'integer',
                'exists:periode_penerimaan,id_periode',
            ],
            'tujuan' => [
                'nullable',
                'in:semua,UPT TIKP',
            ],
            'kategori' => [
                'nullable',
                'in:semua,verifikasi,seleksi_upt,surat_terbit',
            ],
        ]);

        // 2. Mengambil daftar periode
        $daftarPeriode = PeriodePenerimaan::query()
            ->orderByDesc('tanggal_mulai')
            ->get();

        // 3. Menentukan periode aktif
        $periodeAktif = $daftarPeriode->first(function ($periode) {
            return today()->between(
                $periode->tanggal_mulai,
                $periode->tanggal_selesai
            );
        });

        // 4. Menentukan periode yang dipilih
        $periodeId = $request->query('periode');

        if ($periodeId) {
            $periodeTerpilih = $daftarPeriode->firstWhere(
                'id_periode',
                (int) $periodeId
            );
        } else {
            $periodeTerpilih = $periodeAktif ?? $daftarPeriode->first();
        }

        $periodeId = $periodeTerpilih?->id_periode;

        // 5. Mengambil parameter pencarian dan filter
        $keyword = trim($request->query('cari', ''));
        $tab = $request->query('tab', 'semua');
        $statusFilter = $request->query('status', '');
        $tujuanFilter = $request->query('tujuan', 'semua');
        $kategoriFilter = $request->query('kategori', 'semua');

        // Memastikan nilai tab valid
        if (!in_array($tab, ['semua', 'seleksi', 'selesai'], true)) {
            $tab = 'semua';
        }

        // Memastikan nilai tujuan valid
        if (!in_array($tujuanFilter, ['semua', 'UPT TIKP'], true)) {
            $tujuanFilter = 'semua';
        }

        // Memastikan kategori valid
        if (!in_array(
            $kategoriFilter,
            ['semua', 'verifikasi', 'seleksi_upt', 'surat_terbit'],
            true
        )) {
            $kategoriFilter = 'semua';
        }

        // 6. Query seluruh pengajuan PEMADIK
        // Kepala Dinas dapat memantau seluruh tujuan magang.
        $query = Pengajuan::query()
            ->with([
                'peserta',
                'periode',
                'hasilSeleksi',
                'jadwalWawancara',
                'suratPenerimaan',
            ]);

        // Filter periode
        if ($periodeId) {
            $query->where('id_periode', $periodeId);
        }

        // Filter tujuan
        if ($tujuanFilter !== 'semua') {
            $query->where('tujuan_magang', $tujuanFilter);
        }

        // 7. Filter berdasarkan rincian statistik Dashboard
        if ($kategoriFilter === 'verifikasi') {
            // Pengajuan yang masih menunggu verifikasi
            $query->where('status_pengajuan', 'Diajukan');
        } elseif ($kategoriFilter === 'seleksi_upt') {
            // Pengajuan yang sedang diproses UPT TIKP
            $query->whereIn('status_pengajuan', [
                'Terverifikasi',
                'Wawancara',
            ]);
        } elseif ($kategoriFilter === 'surat_terbit') {
            // Pengajuan yang sudah memiliki surat penerimaan
            $query->whereHas('suratPenerimaan');
        }

        // 8. Filter tab monitoring yang sudah tersedia
        if ($tab === 'seleksi') {
            $query->whereIn('status_pengajuan', [
                'Diajukan',
                'Terverifikasi',
                'Wawancara',
            ]);
        } elseif ($tab === 'selesai') {
            $query->whereIn('status_pengajuan', [
                'Diterima',
                'Ditolak',
            ]);
        }

        // 9. Pencarian nama, email, dan instansi
        if ($keyword !== '') {
            $query->whereHas('peserta', function ($peserta) use ($keyword) {
                $peserta->where(function ($subQuery) use ($keyword) {
                    $subQuery->where('nama', 'like', "%{$keyword}%")
                        ->orWhere('email', 'like', "%{$keyword}%")
                        ->orWhere('nama_instansi', 'like', "%{$keyword}%");
                });
            });
        }

        // 10. Daftar status yang tersedia
        $daftarStatus = [
            'Diajukan',
            'Terverifikasi',
            'Wawancara',
            'Diterima',
            'Ditolak',
        ];

        // Filter status tambahan
        if (in_array($statusFilter, $daftarStatus, true)) {
            $query->where('status_pengajuan', $statusFilter);
        } else {
            $statusFilter = '';
        }

        // 11. Menghitung ringkasan jumlah pengajuan
        // Ringkasan mengikuti periode dan tujuan,
        // tidak terpengaruh pencarian, tab, atau kategori.
        $queryRingkasan = Pengajuan::query();

        if ($periodeId) {
            $queryRingkasan->where('id_periode', $periodeId);
        }

        if ($tujuanFilter !== 'semua') {
            $queryRingkasan->where('tujuan_magang', $tujuanFilter);
        }

        $totalSemua = (clone $queryRingkasan)->count();

        $totalSeleksi = (clone $queryRingkasan)
            ->whereIn('status_pengajuan', [
                'Diajukan',
                'Terverifikasi',
                'Wawancara',
            ])
            ->count();

        $totalSelesai = (clone $queryRingkasan)
            ->whereIn('status_pengajuan', [
                'Diterima',
                'Ditolak',
            ])
            ->count();

        // 12. Mengambil data dengan pagination
        $daftarPengajuan = $query
            ->orderByDesc('tanggal_pengajuan')
            ->orderByDesc('id_pengajuan')
            ->paginate(10)
            ->withQueryString();

        // 13. Mengirim data ke halaman Monitoring Seleksi
        return view('kepala.pusat.monitoring-seleksi', compact(
            'daftarPeriode',
            'periodeTerpilih',
            'keyword',
            'tab',
            'statusFilter',
            'tujuanFilter',
            'kategoriFilter',
            'daftarStatus',
            'daftarPengajuan',
            'totalSemua',
            'totalSeleksi',
            'totalSelesai'
        ));
    }

    /**
     * Halaman Keputusan & Surat Kepala Dinas.
     * Hanya menampilkan keputusan dan surat yang sudah tercatat (read-only).
     */
    public function keputusanSurat(Request $request)
    {
        $request->validate([
            'periode' => ['nullable', 'integer', 'exists:periode_penerimaan,id_periode'],
        ]);

        $daftarPeriode = PeriodePenerimaan::query()
            ->orderByDesc('tanggal_mulai')
            ->get();

        $periodeId = $request->query('periode');
        $periodeTerpilih = $periodeId
            ? $daftarPeriode->firstWhere('id_periode', (int) $periodeId)
            : $daftarPeriode->firstWhere('status_tampilan', 'Berjalan');

        $periodeTerpilih = $periodeTerpilih ?? $daftarPeriode->first();
        $periodeId = $periodeTerpilih?->id_periode;

        // Pengajuan yang sudah memasuki proses seleksi UPT TIKP.
        // Pengajuan Diajukan (masih verifikasi Admin Pusat) tidak dihitung menunggu keputusan.
        $pengajuanDasar = Pengajuan::query()
            ->when($periodeId, fn ($query) => $query->where('id_periode', $periodeId));

        $totalMenungguKeputusan = (clone $pengajuanDasar)
            ->whereIn('status_pengajuan', ['Terverifikasi', 'Wawancara'])
            ->whereDoesntHave('hasilSeleksi', function ($query) {
                $query->whereIn('status', ['Diterima', 'Ditolak']);
            })
            ->count();

        $totalDiterima = (clone $pengajuanDasar)
            ->whereHas('hasilSeleksi', function ($query) {
                $query->where('status', 'Diterima');
            })
            ->count();

        $totalDitolak = (clone $pengajuanDasar)
            ->whereHas('hasilSeleksi', function ($query) {
                $query->where('status', 'Ditolak');
            })
            ->count();

        $queryDaftar = Pengajuan::query()
            ->with([
                'peserta',
                'periode',
                'hasilSeleksi',
                'suratPenerimaan',
            ])
            ->when($periodeId, fn ($query) => $query->where('id_periode', $periodeId))
            ->where(function ($query) {
                $query->whereIn('status_pengajuan', [
                    'Terverifikasi', 'Wawancara', 'Diterima', 'Ditolak',
                ]);
                $query->orWhereHas('hasilSeleksi', function ($hasil) {
                    $hasil->whereIn('status', ['Diterima', 'Ditolak']);
                });
            });

        $daftarKeputusanSurat = $queryDaftar
            ->orderByDesc('tanggal_pengajuan')
            ->orderByDesc('id_pengajuan')
            ->paginate(10)
            ->withQueryString();

        $totalPesertaPeriode = (clone $pengajuanDasar)
            ->where('tujuan_magang', 'UPT TIKP')
            ->count();

        return view('kepala.pusat.keputusan-surat', compact(
            'daftarPeriode',
            'periodeTerpilih',
            'totalMenungguKeputusan',
            'totalDiterima',
            'totalDitolak',
            'totalPesertaPeriode',
            'daftarKeputusanSurat'
        ));
    }

    /**
     * Riwayat peserta yang diterima dari seluruh periode.
     * Kepala Dinas hanya dapat melihat data (read-only).
     */
    public function riwayatPesertaLolos()
    {
        $daftarPeserta = Pengajuan::query()
            ->with([
                'peserta',
                'periode',
                'hasilSeleksi',
            ])
            ->whereHas('hasilSeleksi', function ($query) {
                $query->where('status', 'Diterima');
            })
            ->orderByDesc('tanggal_pengajuan')
            ->orderByDesc('id_pengajuan')
            ->paginate(10);

        return view('kepala.pusat.riwayat-peserta-lolos', compact(
            'daftarPeserta'
        ));
    }

}

