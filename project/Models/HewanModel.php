<?php
require_once __DIR__ . '/BaseModel.php';

/** Model tabel `hewan` (FK: id_pemilik -> pemilik.id). */
class HewanModel extends BaseModel
{
    protected string $table  = 'hewan';
    protected array $columns = ['nama_hewan', 'jenis', 'umur', 'id_pemilik'];

    /** Daftar hewan + nama pemilik (INNER JOIN). */
    public function all(): array
    {
        $sql = "SELECT h.*, p.nama_pemilik
                FROM hewan h
                JOIN pemilik p ON p.id = h.id_pemilik
                ORDER BY h.id DESC";
        return $this->db->query($sql)->fetchAll();
    }
}
