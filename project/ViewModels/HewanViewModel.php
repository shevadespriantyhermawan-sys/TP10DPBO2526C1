<?php
require_once __DIR__ . '/BaseViewModel.php';
require_once __DIR__ . '/../Models/PemilikModel.php';
require_once __DIR__ . '/../Models/HewanModel.php';

/** ViewModel untuk entity Hewan (butuh data Pemilik untuk dropdown). */
class HewanViewModel extends BaseViewModel
{
    protected string $entity = 'hewan';
    protected string $label  = 'Hewan';
    protected array $required = ['nama_hewan', 'jenis', 'umur', 'id_pemilik'];

    /** Pilihan jenis => ikon emoji. */
    private const JENIS = [
        'Kucing' => '🐱', 'Anjing' => '🐶', 'Kelinci' => '🐰', 'Burung' => '🐦', 'Lainnya' => '🐾',
    ];

    private PemilikModel $pemilik;

    public function __construct(HewanModel $model, PemilikModel $pemilik)
    {
        parent::__construct($model);
        $this->pemilik = $pemilik;
    }

    protected function rowData(array $row): array
    {
        return [
            'id'           => $row['id'],
            'nama_hewan'   => $row['nama_hewan'],
            'jenis'        => $row['jenis'],
            'umur'         => $row['umur'],
            'nama_pemilik' => $row['nama_pemilik'],
        ];
    }

    protected function rowRaw(array $row): array
    {
        return ['icon' => self::JENIS[$row['jenis']] ?? '🐾'];
    }

    protected function formRaw(array $values): array
    {
        // <option> jenis
        $jenis = '<option value="">-- Pilih jenis --</option>';
        foreach (self::JENIS as $name => $icon) {
            $sel = (($values['jenis'] ?? '') === $name) ? ' selected' : '';
            $jenis .= '<option value="' . $this->e($name) . '"' . $sel . '>' . $icon . ' ' . $this->e($name) . '</option>';
        }

        return [
            'options_jenis'   => $jenis,
            'options_pemilik' => $this->options(
                $this->pemilik->all(), 'id',
                fn($p) => $p['nama_pemilik'],
                $values['id_pemilik'] ?? '', '-- Pilih pemilik --'
            ),
        ];
    }

    protected function validate(array $data): ?string
    {
        if (!array_key_exists($data['jenis'], self::JENIS)) {
            return 'Jenis hewan tidak valid.';
        }
        if (!ctype_digit($data['umur']) || (int) $data['umur'] > 50) {
            return 'Umur harus berupa angka 0-50 tahun.';
        }
        if (!ctype_digit($data['id_pemilik']) || !$this->pemilik->find((int) $data['id_pemilik'])) {
            return 'Pemilik tidak ditemukan.';
        }
        return null;
    }
}
