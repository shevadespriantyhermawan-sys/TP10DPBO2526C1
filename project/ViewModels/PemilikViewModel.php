<?php
require_once __DIR__ . '/BaseViewModel.php';

/** ViewModel untuk entity Pemilik. */
class PemilikViewModel extends BaseViewModel
{
    protected string $entity = 'pemilik';
    protected string $label  = 'Pemilik';
    protected array $required = ['nama_pemilik', 'telepon', 'alamat'];

    protected function rowData(array $row): array
    {
        return [
            'id'           => $row['id'],
            'nama_pemilik' => $row['nama_pemilik'],
            'telepon'      => $row['telepon'],
            'alamat'       => $row['alamat'],
            'jumlah_hewan' => $row['jumlah_hewan'],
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
