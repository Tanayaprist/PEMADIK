<?php

namespace App\Exports;

use App\Models\Pengajuan;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithTitle;

class StatusVerifikasiSheet implements FromCollection, WithHeadings, WithTitle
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

        $daftarStatus = [
            'Diajukan',
            'Terverifikasi',
            'Wawancara',
            'Diterima',
            'Ditolak',
        ];

        return collect($daftarStatus)->map(function ($status) use ($pengajuan) {
            return [
                'Status Pengajuan' => $status,
                'Jumlah' => (clone $pengajuan)
                    ->where('status_pengajuan', $status)
                    ->count(),
            ];
        });
    }

    public function headings(): array
    {
        return [
            'Status Pengajuan',
            'Jumlah',
        ];
    }

    public function title(): string
    {
        return 'Status Verifikasi';
    }
}
