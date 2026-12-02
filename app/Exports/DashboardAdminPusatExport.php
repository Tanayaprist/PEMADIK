<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\Export;
use Maatwebsite\Excel\Concerns\WithMultipleSheets;

class DashboardAdminPusatExport implements Export, WithMultipleSheets
{
    protected $periode;
    protected $jenjang;

    public function __construct($periode = null, $jenjang = 'semua')
    {
        $this->periode = $periode;
        $this->jenjang = $jenjang;
    }

    public function sheets(): array
    {
        return [
            new RingkasanStatistikSheet(
                $this->periode,
                $this->jenjang
            ),

            new DataPengajuanSheet(
                $this->periode,
                $this->jenjang
            ),

            new KomposisiJenjangSheet(
                $this->periode,
                $this->jenjang
            ),

            new StatusVerifikasiSheet(
                $this->periode,
                $this->jenjang
            ),
        ];
    }
}
