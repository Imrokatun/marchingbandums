<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithTitle;

class HasilDivisiSheet implements FromCollection, WithHeadings, WithTitle
{
    protected $pesertas;
    protected $title;

    public function __construct(string $title, array $pesertas)
    {
        $this->title = $title;
        $this->pesertas = collect($pesertas)->map(function ($peserta, $index) {
            // Menata ulang data agar sesuai dengan heading
            return [
                'no' => $index + 1,
                'nama' => $peserta['nama'],
                'nim' => $peserta['nim'],
                'skor' => $peserta['skor'],
            ];
        });
    }

    /**
     * @return \Illuminate\Support\Collection
     */
    public function collection()
    {
        return $this->pesertas;
    }

    /**
     * @return array
     */
    public function headings(): array
    {
        // Ini akan menjadi baris header di file Excel
        return [
            'No',
            'Nama Peserta',
            'NIM',
            'Skor Akhir',
        ];
    }

    /**
     * @return string
     */
    public function title(): string
    {
        // Ini akan menjadi nama sheet di file Excel
        return $this->title;
    }
}
