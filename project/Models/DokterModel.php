<?php
require_once __DIR__ . '/BaseModel.php';

/** Model tabel `dokter`. */
class DokterModel extends BaseModel
{
    protected string $table  = 'dokter';
    protected array $columns = ['nama_dokter', 'spesialisasi', 'telepon'];

    /** Daftar dokter + jumlah kunjungan yang ditangani. */
    public function all(): array
    {
        $sql = "SELECT d.*, COUNT(k.id) AS jumlah_kunjungan
                FROM dokter d
                LEFT JOIN kunjungan k ON k.id_dokter = d.id
                GROUP BY d.id, d.nama_dokter, d.spesialisasi, d.telepon
                ORDER BY d.id DESC";
        return $this->db->query($sql)->fetchAll();
    }
}
