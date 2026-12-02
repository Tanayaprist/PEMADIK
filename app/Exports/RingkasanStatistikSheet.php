<?php

namespace App\Exports;

use App\Models\Pengajuan;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithTitle;

class RingkasanStatistikSheet implements FromCollection, WithHeadings, WithTitle
{
    protected $periode;
    protected $jenjang;

    public function __construct($periode = null, $jenjang = 'semua')
    {
        $this->periode = $periode;
        $this->jenjang = $jenjang;
    }

    public function collection(): Collection
    {
        $pengajuan = Pengajuan::query()
            ->when($this->periode, function ($query) {
                $query->where('id_periode', $this->periode);
            })
            ->when($this->jenjang !== 'semua', function ($query) {
                $query->whereHas('peserta', function ($pesertaQuery) {
                    $pesertaQuery->where(
                        'jenjang_pendidikan',
                        $this->jenjang
                    );
                });
            });

        $totalPengajuan = (clone $pengajuan)->count();

        $antreanVerifikasi = (clone $pengajuan)
            ->where('status_pengajuan', 'Diajukan')
            ->count();

        $berkasTerverifikasi = (clone $pengajuan)
            ->whereIn('status_pengajuan', [
                'Terverifikasi',
                'Wawancara',
                'Diterima',
            ])
            ->count();

        $pengajuanDitolak = (clone $pengajuan)
            ->where('status_pengajuan', 'Ditolak')
            ->count();

        return collect([
            [
                'Total Pengajuan',
                $totalPengajuan,
            ],
            [
                'Antrean Verifikasi',
                $antreanVerifikasi,
            ],
            [
                'Berkas Terverifikasi / Diteruskan',
                $berkasTerverifikasi,
            ],
            [
                'Pengajuan Ditolak',
                $pengajuanDitolak,
            ],
        ]);
    }

    public function headings(): array
    {
        return [
            'Indikator',
            'Jumlah',
        ];
    }

    public function title(): string
    {
        return 'Ringkasan Statistik';
    }
}
