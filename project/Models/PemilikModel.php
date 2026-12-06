<?php
require_once __DIR__ . '/BaseModel.php';

/** Model tabel `pemilik`. */
class PemilikModel extends BaseModel
{
    protected string $table  = 'pemilik';
    protected array $columns = ['nama_pemilik', 'telepon', 'alamat'];

    /** Daftar pemilik + jumlah hewan yang dimiliki (LEFT JOIN ke tabel hewan). */
    public function all(): array
    {
        $sql = "SELECT p.*, COUNT(h.id) AS jumlah_hewan
                FROM pemilik p
                LEFT JOIN hewan h ON h.id_pemilik = p.id
                GROUP BY p.id, p.nama_pemilik, p.telepon, p.alamat
                ORDER BY p.id DESC";
        return $this->db->query($sql)->fetchAll();
    }
}
