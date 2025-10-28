<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;

class PesertaExport implements FromCollection, WithHeadings, ShouldAutoSize
{
    protected $pesertas;

    public function __construct(Collection $pesertas)
    {
        $this->pesertas = $pesertas->map(function ($peserta, $index) {
            return [
                'No'            => $index + 1,
                'NIM'           => $peserta->nim ?? '',
                'Nama Peserta'  => $peserta->nama ?? '',
                'Email'         => $peserta->email ?? '',
                'Prodi'         => $peserta->prodi ?? '',
                'Jenis Kelamin' => $peserta->jenis_kelamin ?? '',
                'Tinggi Badan'  => $peserta->tinggi_badan ?? '',
                'Alamat'        => $peserta->alamat ?? '',
                'No HP'         => $peserta->nohp ?? '',
                'Pengalaman'    => ($peserta->pengalaman ?? 0) == 1
                                    ? 'Berpengalaman'
                                    : 'Tidak Memiliki Pengalaman',
                'Alat'          => $peserta->alat ?? '',
                'Tahun'         => $peserta->tahun ?? '',
            ];
        });
    }

    public function collection(): Collection
    {
        return $this->pesertas;
    }

    public function headings(): array
    {
        return [
            'No',
            'NIM',
            'Nama Peserta',
            'Email',
            'Prodi',
            'Jenis Kelamin',
            'Tinggi Badan',
            'Alamat',
            'No HP',
            'Pengalaman',
            'Alat',
            'Tahun',
        ];
    }
}
