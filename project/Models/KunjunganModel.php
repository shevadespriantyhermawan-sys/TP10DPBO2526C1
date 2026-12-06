<?php
require_once __DIR__ . '/BaseModel.php';

/** Model tabel `kunjungan` (FK: id_hewan -> hewan.id, id_dokter -> dokter.id). */
class KunjunganModel extends BaseModel
{
    protected string $table  = 'kunjungan';
    protected array $columns = ['id_hewan', 'id_dokter', 'tanggal', 'keluhan', 'diagnosa', 'biaya'];

    /** Daftar kunjungan + nama hewan, pemilik, dan dokter (JOIN 4 tabel). */
    public function all(): array
    {
        $sql = "SELECT k.*, h.nama_hewan, h.jenis, p.nama_pemilik, d.nama_dokter
                FROM kunjungan k
                JOIN hewan   h ON h.id = k.id_hewan
                JOIN pemilik p ON p.id = h.id_pemilik
                JOIN dokter  d ON d.id = k.id_dokter
                ORDER BY k.tanggal DESC, k.id DESC";
        return $this->db->query($sql)->fetchAll();
    }
}
