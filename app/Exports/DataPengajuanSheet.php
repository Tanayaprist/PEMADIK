<?php

namespace App\Exports;

use App\Models\Pengajuan;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithTitle;

class DataPengajuanSheet implements FromCollection, WithHeadings, WithTitle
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
        return Pengajuan::query()
            ->with(['peserta', 'periode'])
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
            ->orderByDesc('tanggal_pengajuan')
            ->get()
            ->map(function ($pengajuan) {
                return [
                    'ID Pengajuan' => $pengajuan->id_pengajuan,
                    'Nama Peserta' => $pengajuan->peserta?->nama ?? '-',
                    'Email' => $pengajuan->peserta?->email ?? '-',
                    'Nomor Telepon' => $pengajuan->peserta?->no_telepon ?? '-',
                    'Jenjang Pendidikan' => $pengajuan->peserta?->jenjang_pendidikan ?? '-',
                    'Asal Instansi' => $pengajuan->peserta?->nama_instansi ?? '-',
                    'Jurusan' => $pengajuan->peserta?->jurusan ?? '-',
                    'Nomor Induk' => $pengajuan->peserta?->nomor_induk ?? '-',
                    'Periode' => $pengajuan->periode?->nama_periode ?? '-',
                    'Tujuan Magang' => $pengajuan->tujuan_magang,
                    'Sub Unit Penempatan' => $pengajuan->sub_unit_penempatan ?? '-',
                    'Tanggal Pengajuan' => $pengajuan->tanggal_pengajuan?->format('d-m-Y H:i'),
                    'Tanggal Mulai' => $pengajuan->tanggal_mulai?->format('d-m-Y'),
                    'Tanggal Selesai' => $pengajuan->tanggal_selesai?->format('d-m-Y'),
                    'Status Pengajuan' => $pengajuan->status_pengajuan,
                ];
            });
    }

    public function headings(): array
    {
        return [
            'ID Pengajuan',
            'Nama Peserta',
            'Email',
            'Nomor Telepon',
            'Jenjang Pendidikan',
            'Asal Instansi',
            'Jurusan',
            'Nomor Induk',
            'Periode',
            'Tujuan Magang',
            'Sub Unit Penempatan',
            'Tanggal Pengajuan',
            'Tanggal Mulai',
            'Tanggal Selesai',
            'Status Pengajuan',
        ];
    }

    public function title(): string
    {
        return 'Data Pengajuan';
    }
}
