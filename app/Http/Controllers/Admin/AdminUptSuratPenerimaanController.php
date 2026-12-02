<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Mail\SuratPenerimaanDiterbitkan;
use App\Models\HasilSeleksi;
use App\Models\Pengajuan;
use App\Models\SuratPenerimaan;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;

class AdminUptSuratPenerimaanController extends Controller
{
    /**
     * Menampilkan daftar Surat Penerimaan peserta UPT TIKP.
     */
    public function index(Request $request)
    {
        $admin = auth('petugas')->user();

        $query = Pengajuan::with([
            'peserta',
            'periode',
            'hasilSeleksi',
            'suratPenerimaan',
        ])
            ->where('tujuan_magang', 'UPT TIKP')
            ->where(function ($q) {
                $q->whereHas('jadwalWawancara', function ($jadwal) {
                    $jadwal->where('status_pelaksanaan', '!=', 'Dibatalkan');
                })
                ->orWhereHas('hasilSeleksi');
            });

        // Filter pencarian peserta.
        if ($request->filled('cari')) {
            $cari = $request->cari;

            $query->whereHas('peserta', function ($q) use ($cari) {
                $q->where('nama', 'like', "%{$cari}%")
                    ->orWhere('nama_instansi', 'like', "%{$cari}%");
            });
        }

        // Filter jenjang pendidikan.
        if ($request->filled('jenjang') && $request->jenjang !== 'SEMUA') {
            $query->whereHas('peserta', function ($q) use ($request) {
                $q->where('jenjang_pendidikan', $request->jenjang);
            });
        }

        // Filter kategori hasil seleksi.
        if ($request->filled('kategori')) {
            if ($request->kategori === 'DISETUJUI') {
                $query->whereHas('hasilSeleksi', function ($q) {
                    $q->where('status', 'Diterima')
                        ->where('keputusan_pimpinan', 'Disetujui / ACC');
                });
            } elseif ($request->kategori === 'DITOLAK') {
                $query->whereHas('hasilSeleksi', function ($q) {
                    $q->where('status', 'Ditolak');
                });
            } elseif ($request->kategori === 'PERLU_SURAT') {
                $query->whereHas('hasilSeleksi', function ($q) {
                    $q->where('status', 'Diterima')
                        ->where('keputusan_pimpinan', 'Disetujui / ACC');
                })->whereDoesntHave('suratPenerimaan');
            }
        }

        $daftarPeserta = $query
            ->orderByDesc('id_pengajuan')
            ->get();

        // Ringkasan statistik.
        $pengajuanDiproses = Pengajuan::where('tujuan_magang', 'UPT TIKP')
            ->whereHas('hasilSeleksi');

        $totalDiprosesPimpinan = (clone $pengajuanDiproses)->count();

        $totalDisetujui = (clone $pengajuanDiproses)
            ->whereHas('hasilSeleksi', function ($q) {
                $q->where('status', 'Diterima')
                    ->where('keputusan_pimpinan', 'Disetujui / ACC');
            })->count();

        $totalDitolak = (clone $pengajuanDiproses)
            ->whereHas('hasilSeleksi', function ($q) {
                $q->where('status', 'Ditolak');
            })->count();

        $totalDokumenAktif = (clone $pengajuanDiproses)
            ->whereHas('suratPenerimaan')
            ->count();

        $totalPerluSurat = (clone $pengajuanDiproses)
            ->whereHas('hasilSeleksi', function ($q) {
                $q->where('status', 'Diterima')
                    ->where('keputusan_pimpinan', 'Disetujui / ACC');
            })
            ->whereDoesntHave('suratPenerimaan')
            ->count();

        return view('admin.upt.surat-penerimaan', compact(
            'admin',
            'daftarPeserta',
            'totalDiprosesPimpinan',
            'totalDisetujui',
            'totalDitolak',
            'totalDokumenAktif',
            'totalPerluSurat'
        ));
    }

    /**
     * Menampilkan halaman kelola hasil akhir dan Surat Penerimaan.
     */
    public function create($id)
    {
        $pengajuan = Pengajuan::with([
            'peserta',
            'periode',
            'hasilSeleksi',
            'suratPenerimaan',
            'jadwalWawancara',
        ])
            ->where('tujuan_magang', 'UPT TIKP')
            ->where(function ($query) {
                // Peserta dengan jadwal wawancara yang masih dijadwalkan.
                $query->whereHas('jadwalWawancara', function ($jadwal) {
                    $jadwal->where('status_pelaksanaan', 'Dijadwalkan');
                })

                // Peserta yang sudah diterima dan perlu mengelola surat.
                ->orWhereHas('hasilSeleksi', function ($hasil) {
                    $hasil->where('status', 'Diterima');
                });
            })
            ->findOrFail($id);

        return view('admin.upt.kelola-surat-penerimaan', compact(
            'pengajuan'
        ));
    }

    /**
     * Menampilkan file Surat Penerimaan dengan nama unduhan aslinya.
     */
    public function lihatFile($id)
    {
        $surat = SuratPenerimaan::whereHas('pengajuan', function ($query) {
            $query->where('tujuan_magang', 'UPT TIKP');
        })->findOrFail($id);

        $disk = Storage::disk('public');
        abort_unless($disk->exists($surat->file_path), 404);

        return $disk->response(
            $surat->file_path,
            $surat->nama_berkas ?: basename($surat->file_path)
        );
    }

    /**
     * Menetapkan peserta diterima dan menerbitkan Surat Penerimaan.
     */
    public function store(Request $request, $id)
    {
        $admin = auth('petugas')->user();

        $pengajuan = Pengajuan::where('id_pengajuan', $id)
            ->where('tujuan_magang', 'UPT TIKP')
            ->firstOrFail();

        $validated = $request->validate([
            'kandidat_layak' => ['accepted'],
            'nomor_surat' => ['required', 'string', 'max:255'],
            'tanggal_terbit' => ['required', 'date'],
            'pejabat_penandatangan' => ['required', 'string', 'max:255'],
            'file_surat' => ['required', 'file', 'mimes:pdf', 'max:5120'],
            'kirim_notifikasi' => ['accepted'],
        ], [
            'kirim_notifikasi.accepted' => 'Silakan centang notifikasi email otomatis terlebih dahulu agar Surat Penerimaan dapat diterbitkan dan dikirim ke email peserta.',
        ]);

        // Pastikan peserta memiliki jadwal wawancara yang belum dibatalkan.
        $jadwal = $pengajuan->jadwalWawancara()
            ->where('status_pelaksanaan', '!=', 'Dibatalkan')
            ->orderByDesc('id_jadwal')
            ->first();

        if (!$jadwal) {
            return back()->withErrors([
                'file_surat' => 'Jadwal wawancara aktif tidak ditemukan.',
            ]);
        }

        if ($pengajuan->suratPenerimaan()->exists()) {
            return back()->withErrors([
                'file_surat' => 'Surat Penerimaan untuk peserta ini sudah diunggah.',
            ]);
        }

        if ($pengajuan->hasilSeleksi()->where('status', 'Ditolak')->exists()) {
            return back()->withErrors([
                'kandidat_layak' => 'Peserta sudah ditetapkan Tidak Diterima.',
            ]);
        }

        // Simpan file PDF.
        $filePath = $request->file('file_surat')->store(
            'surat-penerimaan',
            'public'
        );
        $namaBerkas = basename($request->file('file_surat')->getClientOriginalName());
        if (strtolower(pathinfo($namaBerkas, PATHINFO_EXTENSION)) !== 'pdf') {
            $namaBerkas = pathinfo($namaBerkas, PATHINFO_FILENAME) . '.pdf';
        }

        try {
            DB::transaction(function () use (
                $pengajuan,
                $jadwal,
                $admin,
                $validated,
                $filePath,
                $namaBerkas
            ) {
                HasilSeleksi::updateOrCreate(
                    ['id_pengajuan' => $pengajuan->id_pengajuan],
                    [
                        'id_petugas_input' => $admin->id_petugas,
                        'keputusan_pimpinan' => 'Disetujui / ACC',
                        'status' => 'Diterima',
                        'tanggal_penetapan' => now()->toDateString(),
                    ]
                );

                $pengajuan->update([
                    'status_pengajuan' => 'Diterima',
                ]);

                // Tandai wawancara sudah terlaksana.
                $jadwal->update([
                    'status_pelaksanaan' => 'Terlaksana',
                ]);

                // Simpan informasi Surat Penerimaan.
                $pengajuan->suratPenerimaan()->create([
                    'nomor_surat' => $validated['nomor_surat'],
                    'tanggal_terbit' => $validated['tanggal_terbit'],
                    'pejabat_penandatangan' => $validated['pejabat_penandatangan'],
                    'id_petugas_unggah' => $admin->id_petugas,
                    'file_path' => $filePath,
                    'nama_berkas' => $namaBerkas,
                    'tanggal_unggah' => now(),
                ]);
            });
        } catch (\Throwable $e) {
            Storage::disk('public')->delete($filePath);
            throw $e;
        }

        $statusEmail = 'Surat Penerimaan berhasil diterbitkan dan email notifikasi berhasil dikirim ke peserta.';

        try {
            $peserta = $pengajuan->peserta;

            if (!$peserta || blank($peserta->email)) {
                throw new \RuntimeException('Alamat email peserta tidak tersedia.');
            }

            Mail::mailer('smtp')
                ->to($peserta->email)
                ->send(new SuratPenerimaanDiterbitkan(
                    namaPeserta: $peserta->nama,
                    nomorSurat: $validated['nomor_surat'],
                    tanggalTerbit: Carbon::parse($validated['tanggal_terbit'])->format('d-m-Y'),
                    urlSurat: route('peserta.surat-keterangan.lihat', 'surat-penerimaan')
                ));
        } catch (\Throwable $e) {
            Log::error('Surat Penerimaan berhasil diterbitkan, tetapi email notifikasi gagal dikirim.', [
                'id_pengajuan' => $pengajuan->id_pengajuan,
                'exception' => $e,
            ]);

            return redirect()
                ->route('admin-upt.surat-penerimaan')
                ->with('success', 'Surat Penerimaan berhasil diterbitkan dan peserta ditetapkan Diterima.')
                ->with('warning', 'Surat berhasil diterbitkan, tetapi email notifikasi gagal dikirim. Periksa konfigurasi SMTP dan log aplikasi.');
        }

        return redirect()
            ->route('admin-upt.surat-penerimaan')
            ->with('success', $statusEmail);
    }

    /**
     * Menetapkan peserta tidak diterima.
     */
    public function tolak($id)
    {
        $admin = auth('petugas')->user();

        $pengajuan = Pengajuan::where('id_pengajuan', $id)
            ->where('tujuan_magang', 'UPT TIKP')
            ->firstOrFail();

        // Pastikan peserta memiliki jadwal wawancara yang belum dibatalkan.
        $jadwal = $pengajuan->jadwalWawancara()
            ->where('status_pelaksanaan', '!=', 'Dibatalkan')
            ->orderByDesc('id_jadwal')
            ->first();

        if (!$jadwal) {
            return back()->withErrors([
                'status' => 'Jadwal wawancara aktif tidak ditemukan.',
            ]);
        }

        // Jangan mengubah peserta yang sudah memiliki Surat Penerimaan.
        if ($pengajuan->suratPenerimaan()->exists()) {
            return back()->withErrors([
                'status' => 'Surat Penerimaan sudah diterbitkan. Keputusan tidak dapat diubah.',
            ]);
        }

        // Jangan mengubah keputusan Diterima menjadi Ditolak.
        if ($pengajuan->hasilSeleksi()->where('status', 'Diterima')->exists()) {
            return back()->withErrors([
                'status' => 'Peserta sudah ditetapkan diterima.',
            ]);
        }

        DB::transaction(function () use ($pengajuan, $jadwal, $admin) {
            HasilSeleksi::updateOrCreate(
                ['id_pengajuan' => $pengajuan->id_pengajuan],
                [
                    'id_petugas_input' => $admin->id_petugas,
                    'keputusan_pimpinan' => 'Ditolak',
                    'catatan_disposisi' => null,
                    'status' => 'Ditolak',
                    'tanggal_penetapan' => now()->toDateString(),
                ]
            );

            // Perbarui status pengajuan.
            $pengajuan->update([
                'status_pengajuan' => 'Ditolak',
            ]);

            // Tandai wawancara sudah terlaksana.
            $jadwal->update([
                'status_pelaksanaan' => 'Terlaksana',
            ]);
        });

        return redirect()
            ->route('admin-upt.surat-penerimaan')
            ->with('success', 'Peserta berhasil ditetapkan tidak diterima.');
    }
}
