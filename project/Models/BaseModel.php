<?php
/**
 * Models/BaseModel.php
 * Kelas induk semua Model. Berisi operasi CRUD generik berbasis PDO.
 * Model HANYA berurusan dengan database (tidak tahu apa-apa soal tampilan/HTML).
 */
abstract class BaseModel
{
    protected PDO $db;
    protected string $table;       // nama tabel
    protected array $columns = []; // kolom yang boleh diisi (selain id)

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    /** Daftar kolom yang dikelola (dipakai ViewModel untuk membaca input form). */
    public function columns(): array
    {
        return $this->columns;
    }

    /** READ (semua data). Boleh di-override untuk JOIN. */
    public function all(): array
    {
        return $this->db->query("SELECT * FROM {$this->table} ORDER BY id DESC")->fetchAll();
    }

    /** READ (satu data berdasarkan id). Mengembalikan null jika tidak ada. */
    public function find(int $id): ?array
    {
        $stmt = $this->db->prepare("SELECT * FROM {$this->table} WHERE id = :id");
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch();
        return $row === false ? null : $row;
    }

    /** CREATE */
    public function create(array $data): bool
    {
        $cols         = implode(', ', $this->columns);
        $placeholders = implode(', ', array_map(fn($c) => ':' . $c, $this->columns));
        $stmt = $this->db->prepare("INSERT INTO {$this->table} ($cols) VALUES ($placeholders)");
        return $stmt->execute($this->pick($data));
    }

    /** UPDATE */
    public function update(int $id, array $data): bool
    {
        $set = implode(', ', array_map(fn($c) => "$c = :$c", $this->columns));
        $stmt = $this->db->prepare("UPDATE {$this->table} SET $set WHERE id = :id");
        return $stmt->execute($this->pick($data) + [':id' => $id]);
    }

    /** DELETE */
    public function delete(int $id): bool
    {
        $stmt = $this->db->prepare("DELETE FROM {$this->table} WHERE id = :id");
        return $stmt->execute([':id' => $id]);
    }

    /** Ambil hanya kolom yang valid dan ubah kuncinya menjadi ":kolom". */
    private function pick(array $data): array
    {
        $params = [];
        foreach ($this->columns as $col) {
            $value = $data[$col] ?? null;
            // nilai kosong (mis. diagnosa) disimpan sebagai NULL
            $params[':' . $col] = ($value === '') ? null : $value;
        }
        return $params;
    }
}
