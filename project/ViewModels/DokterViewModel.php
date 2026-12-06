<?php
require_once __DIR__ . '/BaseViewModel.php';

/** ViewModel untuk entity Dokter. */
class DokterViewModel extends BaseViewModel
{
    protected string $entity = 'dokter';
    protected string $label  = 'Dokter';
    protected array $required = ['nama_dokter', 'spesialisasi', 'telepon'];

    protected function rowData(array $row): array
    {
        return [
            'id'               => $row['id'],
            'nama_dokter'      => $row['nama_dokter'],
            'spesialisasi'     => $row['spesialisasi'],
            'telepon'          => $row['telepon'],
            'jumlah_kunjungan' => $row['jumlah_kunjungan'],
        ];
    }

    protected function validate(array $data): ?string
    {
        if (!preg_match('/^[0-9+\-\s]{6,20}$/', $data['telepon'])) {
            return 'Telepon hanya boleh berisi angka (6-20 karakter).';
        }
        return null;
    }
}
