<?php
require_once __DIR__ . '/../Models/BaseModel.php';

/**
 * ViewModels/BaseViewModel.php
 * Kelas induk semua ViewModel.
 *
 * Tugas ViewModel:
 *  1. Mengambil / mengirim data ke Model.
 *  2. Memformat & mengamankan data (htmlspecialchars).
 *  3. Meng-BIND data ke template HTML murni (Views/*.html) dengan
 *     file_get_contents() + str_replace() pada placeholder {{...}}.
 */
abstract class BaseViewModel
{
    protected BaseModel $model;
    protected string $entity;      // kunci entity pada URL, mis. "hewan"
    protected string $label;       // nama tampil, mis. "Hewan"
    protected array $required = []; // kolom wajib diisi
    protected array $defaults = []; // nilai awal form tambah data

    public function __construct(BaseModel $model)
    {
        $this->model = $model;
    }

    /* ---------------------------- Helper template ---------------------------- */

    /** Membaca file template dari folder Views/. */
    protected function template(string $name): string
    {
        return file_get_contents(__DIR__ . '/../Views/' . $name . '.html');
    }

    /**
     * Sanitasi nilai sebelum masuk ke HTML.
     * Kurung kurawal ikut di-escape agar input user tidak bisa menyisipkan
     * placeholder {{...}} palsu pada proses str_replace berikutnya.
     */
    protected function e($value): string
    {
        $safe = htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
        return str_replace(['{', '}'], ['&#123;', '&#125;'], $safe);
    }

    /**
     * Data binding: mengganti {{kunci}} pada template.
     * @param array $escaped nilai yang akan di-escape dulu (data dari user/database)
     * @param array $raw     potongan HTML yang sudah dibuat ViewModel sendiri (aman)
     */
    protected function bind(string $tpl, array $escaped = [], array $raw = []): string
    {
        $search  = [];
        $replace = [];
        foreach ($escaped as $key => $value) {
            $search[]  = '{{' . $key . '}}';
            $replace[] = $this->e($value);
        }
        foreach ($raw as $key => $value) {
            $search[]  = '{{' . $key . '}}';
            $replace[] = $value;
        }
        return str_replace($search, $replace, $tpl);
    }

    /** Membuat <option> untuk elemen <select>. */
    protected function options(array $items, string $valueKey, callable $label, $selected, string $placeholder): string
    {
        $html = '<option value="">' . $this->e($placeholder) . '</option>';
        foreach ($items as $item) {
            $isSelected = ((string) $item[$valueKey] === (string) $selected) ? ' selected' : '';
            $html .= '<option value="' . $this->e($item[$valueKey]) . '"' . $isSelected . '>'
                   . $this->e($label($item)) . '</option>';
        }
        return $html;
    }

    /* ------------------------------ Tampilan LIST ----------------------------- */

    /** Data (sudah akan di-escape) untuk satu baris tabel. Diisi oleh subclass. */
    abstract protected function rowData(array $row): array;

    /** HTML mentah tambahan untuk satu baris (mis. ikon). Opsional. */
    protected function rowRaw(array $row): array
    {
        return [];
    }

    /** Merender halaman daftar data: {{rows}} diisi dari blok ROW_START..ROW_END. */
    public function index(): string
    {
        $tpl   = $this->template($this->entity . '_list');
        $start = '<!--ROW_START-->';
        $end   = '<!--ROW_END-->';

        // 1) ambil potongan template untuk satu baris
        $a = strpos($tpl, $start);
        $b = strpos($tpl, $end);
        $rowTpl = substr($tpl, $a + strlen($start), $b - $a - strlen($start));

        // 2) ganti blok baris dengan placeholder {{rows}}
        $tpl = substr($tpl, 0, $a) . '{{rows}}' . substr($tpl, $b + strlen($end));

        // 3) bind setiap baris data
        $items = $this->model->all();
        $rows  = '';
        foreach ($items as $row) {
            $rows .= $this->bind($rowTpl, $this->rowData($row), $this->rowRaw($row));
        }
        if (!$items) {
            $rows = '<tr><td colspan="99" class="empty">Belum ada data. Yuk tambahkan yang pertama!</td></tr>';
        }

        return $this->bind($tpl, ['total' => count($items)], ['rows' => $rows]);
    }

    /* ------------------------------ Tampilan FORM ----------------------------- */

    /** HTML mentah tambahan untuk form (mis. <option> select). Diisi subclass. */
    protected function formRaw(array $values): array
    {
        return [];
    }

    /** Merender form tambah (id = null) atau edit (id terisi). */
    public function form(?int $id = null, array $old = [], ?string $error = null): string
    {
        $values = $this->defaults;
        if ($id !== null) {
            $values = array_merge($values, $this->model->find($id) ?? []);
        }
        $values = array_merge($values, $old); // input terakhir user (jika validasi gagal)

        $escaped = [];
        foreach ($this->model->columns() as $col) {
            $escaped[$col] = $values[$col] ?? '';
        }

        $action = 'index.php?entity=' . $this->entity . '&amp;action=' . ($id === null ? 'store' : 'update&amp;id=' . $id);
        $raw = $this->formRaw($values) + [
            'heading' => ($id === null ? 'Tambah ' : 'Edit ') . $this->e($this->label),
            'action'  => $action,
            'error'   => $error ? '<div class="alert alert-error">' . $this->e($error) . '</div>' : '',
        ];

        return $this->bind($this->template($this->entity . '_form'), $escaped, $raw);
    }

    /** Apakah data dengan id tersebut ada? */
    public function exists(int $id): bool
    {
        return $this->model->find($id) !== null;
    }

    /* ----------------------------- Aksi simpan/hapus --------------------------- */

    /** Validasi tambahan khusus entity. Kembalikan pesan error atau null. */
    protected function validate(array $data): ?string
    {
        return null;
    }

    /**
     * Simpan data (create jika $id null, update jika terisi).
     * @return array [bool sukses, string pesan, array data input]
     */
    public function save(?int $id, array $post): array
    {
        $data = [];
        foreach ($this->model->columns() as $col) {
            $data[$col] = trim((string) ($post[$col] ?? ''));
        }

        foreach ($this->required as $col) {
            if ($data[$col] === '') {
                return [false, ucfirst(str_replace('_', ' ', $col)) . ' wajib diisi.', $data];
            }
        }
        if ($error = $this->validate($data)) {
            return [false, $error, $data];
        }

        try {
            $id === null ? $this->model->create($data) : $this->model->update($id, $data);
        } catch (PDOException $e) {
            return [false, 'Gagal menyimpan data ke database.', $data];
        }

        return [true, $this->label . ($id === null ? ' berhasil ditambahkan.' : ' berhasil diperbarui.'), $data];
    }

    /** Hapus data. Gagal dengan pesan ramah jika masih dipakai tabel lain (FK). */
    public function delete(int $id): array
    {
        try {
            $this->model->delete($id);
            return [true, $this->label . ' berhasil dihapus.'];
        } catch (PDOException $e) {
            if ($e->getCode() === '23000') { // pelanggaran foreign key
                return [false, $this->label . ' tidak bisa dihapus karena masih dipakai data lain.'];
            }
            throw $e;
        }
    }
}
