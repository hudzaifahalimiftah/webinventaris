<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class AsetExport implements FromCollection, WithHeadings, WithMapping, WithTitle, WithStyles
{
    protected $aset;
    protected $departemen;

    public function __construct($aset, $departemen)
    {
        $this->aset       = $aset;
        $this->departemen = $departemen;
    }

    public function collection()
    {
        return $this->aset;
    }

    public function title(): string
    {
        return 'Inventaris ' . ($this->departemen->kode_departemen ?? 'Dept');
    }

    public function headings(): array
    {
        return [
            'No', 'Kode Aset', 'Nama Aset', 'Kategori', 'Merk',
            'Nomor Seri', 'Ruangan', 'Kondisi', 'Status', 'Sumber Dana',
            'Tanggal Perolehan', 'Harga Perolehan (Rp)', 'Masa Manfaat (Thn)',
            'Nilai Residu (Rp)', 'Nilai Buku (Rp)', 'Keterangan',
        ];
    }

    public function map($row): array
    {
        static $no = 0;
        $no++;

        $kondisiLabel = ['baik' => 'Baik', 'rusak_ringan' => 'Rusak Ringan', 'rusak_berat' => 'Rusak Berat'];
        $statusLabel  = ['tersedia' => 'Tersedia', 'dipinjam' => 'Dipinjam', 'dalam_perbaikan' => 'Dalam Perbaikan', 'dihapuskan' => 'Dihapuskan'];

        return [
            $no,
            $row->kode_aset,
            $row->nama_aset,
            $row->kategori->nama_kategori ?? '-',
            $row->merk ?? '-',
            $row->nomor_seri ?? '-',
            $row->ruangan->nama_ruangan ?? '-',
            $kondisiLabel[$row->kondisi] ?? $row->kondisi,
            $statusLabel[$row->status] ?? $row->status,
            $row->sumberAset->nama_sumber_aset ?? '-',
            $row->tanggal_perolehan ? $row->tanggal_perolehan->format('d/m/Y') : '-',
            $row->harga_perolehan ?? 0,
            $row->masa_manfaat_tahun ?? '-',
            $row->nilai_residu ?? 0,
            $row->nilai_buku ?? 0,
            $row->keterangan ?? '-',
        ];
    }

    public function styles(Worksheet $sheet): array
    {
        return [
            1 => [
                'font'      => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
                'fill'      => ['fillType' => 'solid', 'color' => ['rgb' => '1E1B4B']],
                'alignment' => ['horizontal' => 'center'],
            ],
        ];
    }
}
