<?php

namespace App\Exports;

use App\Models\Pengajuan;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithTitle;

class KomposisiJenjangSheet implements FromCollection, WithHeadings, WithTitle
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
        $dataPengajuan = Pengajuan::query()
            ->with('peserta')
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
            })
            ->get()
            ->filter(fn ($item) => $item->peserta !== null);

        return collect([
            [
                'Perguruan Tinggi (D3/D4/S1)',
                $dataPengajuan->filter(
                    fn ($item) => $item->peserta->jenjang_pendidikan === 'MAHASISWA'
                )->count(),
            ],
            [
                'SMK',
                $dataPengajuan->filter(
                    fn ($item) => $item->peserta->jenjang_pendidikan === 'SMK'
                )->count(),
            ],
            [
                'Tidak diketahui',
                Pengajuan::query()
                    ->when($this->periode, function ($query) {
                        $query->where('id_periode', $this->periode);
                    })
                    ->whereDoesntHave('peserta')
                    ->count(),
            ],
        ]);
    }

    public function headings(): array
    {
        return [
            'Jenjang Pendidikan',
            'Jumlah Pengajuan',
        ];
    }

    public function title(): string
    {
        return 'Komposisi Jenjang';
    }
}
