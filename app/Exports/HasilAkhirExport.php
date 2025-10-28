<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\WithMultipleSheets;

class HasilAkhirExport implements WithMultipleSheets
{
    protected $hasil;

    // Kita akan mengirim data hasil ranking ke class ini
    public function __construct(array $hasil)
    {
        $this->hasil = $hasil;
    }

    /**
     * @return array
     */
    public function sheets(): array
    {
        $sheets = [];

        // Membuat satu sheet untuk setiap divisi
        foreach ($this->hasil as $namaDivisi => $pesertas) {
            $sheets[] = new HasilDivisiSheet($namaDivisi, $pesertas);
        }

        return $sheets;
    }
}
