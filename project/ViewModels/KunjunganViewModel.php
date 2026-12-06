<?php
require_once __DIR__ . '/BaseViewModel.php';
require_once __DIR__ . '/../Models/HewanModel.php';
require_once __DIR__ . '/../Models/KunjunganModel.php';
require_once __DIR__ . '/../Models/DokterModel.php';

/** ViewModel untuk entity Kunjungan (butuh data Hewan & Dokter untuk dropdown). */
class KunjunganViewModel extends BaseViewModel
{
    protected string $entity = 'kunjungan';
    protected string $label  = 'Kunjungan';
    protected array $required = ['id_hewan', 'id_dokter', 'tanggal', 'keluhan', 'biaya'];

    private HewanModel $hewan;
    private DokterModel $dokter;

    public function __construct(KunjunganModel $model, HewanModel $hewan, DokterModel $dokter)
    {
        parent::__construct($model);
        $this->hewan  = $hewan;
        $this->dokter = $dokter;
        $this->defaults = ['tanggal' => date('Y-m-d'), 'biaya' => '0'];
    }

    /** Format angka ke Rupiah, mis. 150000 -> "Rp 150.000". */
    private function rupiah($angka): string
    {
        return 'Rp ' . number_format((int) $angka, 0, ',', '.');
    }

    protected function rowData(array $row): array
    {
        return [
            'id'           => $row['id'],
            'tanggal'      => date('d M Y', strtotime($row['tanggal'])),
            'nama_hewan'   => $row['nama_hewan'],
            'jenis'        => $row['jenis'],
            'nama_pemilik' => $row['nama_pemilik'],
            'nama_dokter'  => $row['nama_dokter'],
            'keluhan'      => $row['keluhan'],
            'diagnosa'     => $row['diagnosa'] ?? '-',
            'biaya'        => $this->rupiah($row['biaya']),
        ];
    }

    protected function formRaw(array $values): array
    {
        return [
            'options_hewan' => $this->options(
                $this->hewan->all(), 'id',
                fn($h) => $h['nama_hewan'] . ' (' . $h['jenis'] . ') - ' . $h['nama_pemilik'],
                $values['id_hewan'] ?? '', '-- Pilih hewan --'
            ),
            'options_dokter' => $this->options(
                $this->dokter->all(), 'id',
                fn($d) => $d['nama_dokter'],
                $values['id_dokter'] ?? '', '-- Pilih dokter --'
            ),
        ];
    }

    protected function validate(array $data): ?string
    {
        if (!ctype_digit($data['id_hewan']) || !$this->hewan->find((int) $data['id_hewan'])) {
            return 'Hewan tidak ditemukan.';
        }
        if (!ctype_digit($data['id_dokter']) || !$this->dokter->find((int) $data['id_dokter'])) {
            return 'Dokter tidak ditemukan.';
        }
        $d = DateTime::createFromFormat('Y-m-d', $data['tanggal']);
        if (!$d || $d->format('Y-m-d') !== $data['tanggal']) {
            return 'Format tanggal tidak valid.';
        }
        if (!ctype_digit($data['biaya'])) {
            return 'Biaya harus berupa angka bulat (tanpa titik).';
        }
        return null;
    }
}
