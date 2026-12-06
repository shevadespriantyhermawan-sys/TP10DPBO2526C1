# 🐾 PawCare – Sistem Klinik Hewan (MVVM PHP Native)

Tugas Praktikum 10 – **Desain dan Pemrograman Berbasis Objek (DPBO)**, Modul 11: *Model-View-ViewModel (MVVM)*.

> **Janji/Pernyataan:** Saya mengerjakan Tugas Praktikum 10 dalam mata kuliah DPBO untuk keberkahanNya maka saya tidak melakukan kecurangan seperti yang telah dispesifikasikan. Aamiin.
>
> *(Silakan sesuaikan nama, NIM, dan kelas di bawah ini sebelum di-upload.)*
>
> - Nama : `<isi nama>`
> - NIM  : `<isi NIM>`
> - Kelas: `<isi kelas>`

---

## 1. Deskripsi Singkat

**PawCare** adalah aplikasi web sederhana untuk mengelola data sebuah klinik hewan: data **pemilik**, **hewan peliharaan**, **dokter**, dan **kunjungan** (catatan pemeriksaan). Aplikasi dibuat dengan **PHP Native** (tanpa framework) menggunakan arsitektur **MVVM** dengan **View berupa HTML murni** (tanpa tag `<?php ... ?>`) yang diisi data melalui *data binding* placeholder `{{...}}`.

Fitur:

- CRUD (Create, Read, Update, Delete) untuk **semua 4 tabel**.
- Daftar kunjungan menampilkan hasil **JOIN** (nama hewan, pemilik, dokter, biaya dalam format Rupiah).
- Dropdown relasi (pemilik, hewan, dokter) terisi otomatis dari database.
- Validasi input di sisi ViewModel (kolom wajib, format telepon, tanggal, angka, FK harus valid).
- Perlindungan **XSS** dengan `htmlspecialchars()` pada semua data yang di-bind ke template.
- Penghapusan data yang masih dipakai tabel lain (relasi FK) ditolak dengan pesan yang ramah.
- Pesan sukses/error (flash message) dengan pola *Post/Redirect/Get*.
- Tampilan responsif dengan tema teal & krem.

## 2. Kebutuhan Sistem

| Kebutuhan | Versi |
|-----------|-------|
| PHP       | 8.1 atau lebih baru (XAMPP terbaru sudah memenuhi) |
| MySQL / MariaDB | 5.7+ / 10.3+ |
| Ekstensi PHP | `pdo_mysql` |

## 3. Cara Menjalankan

1. Salin folder `project/` ke `XAMPP/htdocs/` (misal menjadi `htdocs/pawcare`), **atau** jalankan PHP built-in server dari dalam folder `project/`:
   ```bash
   cd project
   php -S localhost:8000
   ```
2. Nyalakan **Apache** dan **MySQL** di XAMPP.
3. Buka **phpMyAdmin** → *Import* → pilih `project/database/klinik_hewan.sql` → *Go*.  
   (File ini otomatis membuat database `klinik_hewan`, semua tabel, relasi, dan data contoh.)
4. Jika user/password MySQL berbeda, ubah di `project/config/database.php`.
5. Buka `http://localhost/pawcare/` (XAMPP) atau `http://localhost:8000/` (PHP server).

## 4. Struktur Proyek

```
TP10DPBO2526C.../
├── project/
│   ├── config/
│   │   └── database.php            # koneksi PDO
│   ├── database/
│   │   └── klinik_hewan.sql        # struktur tabel + data awal
│   ├── Models/
│   │   ├── BaseModel.php           # CRUD generik (PDO)
│   │   ├── PemilikModel.php
│   │   ├── DokterModel.php
│   │   ├── HewanModel.php
│   │   └── KunjunganModel.php
│   ├── ViewModels/
│   │   ├── BaseViewModel.php       # engine data binding + validasi + simpan/hapus
│   │   ├── LayoutViewModel.php     # membungkus halaman ke layout.html
│   │   ├── PemilikViewModel.php
│   │   ├── DokterViewModel.php
│   │   ├── HewanViewModel.php
│   │   └── KunjunganViewModel.php
│   ├── Views/                      # HTML murni, tanpa <?php ?>
│   │   ├── layout.html
│   │   ├── pemilik_list.html   / pemilik_form.html
│   │   ├── dokter_list.html    / dokter_form.html
│   │   ├── hewan_list.html     / hewan_form.html
│   │   └── kunjungan_list.html / kunjungan_form.html
│   ├── assets/style.css
│   └── index.php                   # entry point + router
├── dokumentasi/                    # screenrecord
└── README.md
```

## 5. Desain Database

### 5.1 ERD

```mermaid
erDiagram
    PEMILIK ||--o{ HEWAN : memiliki
    HEWAN   ||--o{ KUNJUNGAN : diperiksa
    DOKTER  ||--o{ KUNJUNGAN : menangani

    PEMILIK {
        int id PK
        varchar nama_pemilik
        varchar telepon
        varchar alamat
    }
    DOKTER {
        int id PK
        varchar nama_dokter
        varchar spesialisasi
        varchar telepon
    }
    HEWAN {
        int id PK
        varchar nama_hewan
        varchar jenis
        int umur
        int id_pemilik FK
    }
    KUNJUNGAN {
        int id PK
        int id_hewan FK
        int id_dokter FK
        date tanggal
        varchar keluhan
        varchar diagnosa
        int biaya
    }
```

### 5.2 Ringkasan Tabel & Relasi

| Tabel | Kolom | Keterangan |
|-------|-------|-----------|
| `pemilik` | id, nama_pemilik, telepon, alamat | Data pemilik hewan |
| `dokter` | id, nama_dokter, spesialisasi, telepon | Data dokter hewan |
| `hewan` | id, nama_hewan, jenis, umur, **id_pemilik** | FK → `pemilik.id` |
| `kunjungan` | id, **id_hewan**, **id_dokter**, tanggal, keluhan, diagnosa, biaya | FK → `hewan.id` dan `dokter.id` |

Pemenuhan ketentuan tugas:

- ✅ Minimal 4 tabel → **4 tabel**
- ✅ Tiap tabel minimal 2 kolom → semua tabel punya ≥ 4 kolom
- ✅ Minimal 2 relasi PK–FK → **3 relasi** (`hewan→pemilik`, `kunjungan→hewan`, `kunjungan→dokter`)
- ✅ CRUD semua tabel
- ✅ Struktur MVVM PHP Native (`config/`, `Models/`, `ViewModels/`, `Views/`, `index.php`)
- ✅ Data binding dengan template `.html` murni + `file_get_contents()` + `str_replace()` + `htmlspecialchars()`

Semua FK memakai `ON DELETE RESTRICT`, sehingga pemilik yang masih punya hewan, hewan yang masih punya kunjungan, atau dokter yang masih punya kunjungan **tidak bisa dihapus** sebelum data turunannya dihapus.

## 6. Penjelasan Arsitektur MVVM

```
 ┌────────┐  placeholder {{...}}   ┌─────────────┐   query PDO   ┌────────┐
 │  View  │ ◄───────────────────── │  ViewModel  │ ────────────► │ Model  │
 │ (.html)│   hasil binding        │ (state+logic)│ ◄──────────── │ (MySQL)│
 └────────┘                        └─────────────┘   data array   └────────┘
```

| Lapisan | Folder | Tanggung jawab |
|---------|--------|----------------|
| **Model** | `Models/` | Berinteraksi langsung dengan database (query CRUD dan JOIN). Tidak tahu apa pun tentang HTML. |
| **ViewModel** | `ViewModels/` | Mengambil data dari Model, memvalidasi input, mengamankan data (`htmlspecialchars`), lalu mengikatnya ke template View. |
| **View** | `Views/` | Template **HTML murni**: struktur tampilan + placeholder `{{...}}`. Tidak ada logika PHP sama sekali. |
| **Router** | `index.php` | Membaca `entity` & `action`, membuat Model + ViewModel, dan menampilkan hasil render. |

### Alur data (contoh: menambah hewan)

1. Pengguna membuka `index.php?entity=hewan&action=create` → router memanggil `HewanViewModel::form()`.
2. ViewModel membaca `Views/hewan_form.html`, mengambil daftar pemilik dari `PemilikModel`, membuat `<option>`, lalu mengganti `{{options_pemilik}}` dan placeholder lainnya.
3. Pengguna mengisi form dan menekan **Simpan** → `POST index.php?entity=hewan&action=store`.
4. `HewanViewModel::save()` membersihkan input, memvalidasi (kolom wajib, jenis, umur, pemilik ada), lalu memanggil `HewanModel::create()`.
5. Jika berhasil → redirect ke daftar hewan dengan pesan sukses; jika gagal → form ditampilkan lagi lengkap dengan pesan error dan isian sebelumnya.

## 7. Penjelasan Data Binding

Semua file di `Views/` hanyalah HTML dengan placeholder, contoh `Views/hewan_form.html`:

```html
<input type="text" name="nama_hewan" value="{{nama_hewan}}" maxlength="100" required>
<select name="id_pemilik" required>{{options_pemilik}}</select>
```

Proses binding terjadi di `ViewModels/BaseViewModel.php`:

1. **`template($name)`** – memuat file view dengan `file_get_contents()`.
2. **`e($value)`** – sanitasi dengan `htmlspecialchars()`; tanda `{` dan `}` juga di-escape agar input pengguna tidak bisa menyisipkan placeholder palsu.
3. **`bind($tpl, $escaped, $raw)`** – mengganti `{{kunci}}` dengan nilai menggunakan `str_replace()`. Data dari pengguna/database masuk lewat `$escaped` (otomatis di-escape), sedangkan potongan HTML buatan ViewModel sendiri (baris tabel, `<option>`) masuk lewat `$raw`.
4. **Baris tabel berulang** – pada `*_list.html`, satu baris template dibungkus penanda `<!--ROW_START-->` … `<!--ROW_END-->`. ViewModel mengambil potongan tersebut, mem-bind-nya untuk setiap data, lalu menggabungkan hasilnya ke `{{rows}}`.
5. **Layout** – `LayoutViewModel` mengisi `{{title}}`, `{{content}}`, `{{flash}}`, dan kelas `active` pada menu navigasi di `layout.html`.

## 8. Daftar Route

| URL | Method | Fungsi |
|-----|--------|--------|
| `index.php?entity={e}` | GET | Daftar data (default entity: `kunjungan`) |
| `index.php?entity={e}&action=create` | GET | Form tambah |
| `index.php?entity={e}&action=store` | POST | Simpan data baru |
| `index.php?entity={e}&action=edit&id={id}` | GET | Form edit |
| `index.php?entity={e}&action=update&id={id}` | POST | Simpan perubahan |
| `index.php?entity={e}&action=delete&id={id}` | POST | Hapus data |

`{e}` ∈ `kunjungan`, `hewan`, `pemilik`, `dokter`. Aksi mengubah data (store/update/delete) hanya diterima lewat **POST**.

## 9. Validasi yang Diterapkan

| Entity | Aturan |
|--------|--------|
| Semua | Kolom wajib tidak boleh kosong |
| Pemilik, Dokter | Telepon: angka/`+`/`-`/spasi, 6–20 karakter |
| Hewan | Jenis harus salah satu pilihan; umur 0–50; pemilik harus ada di database |
| Kunjungan | Hewan & dokter harus ada; tanggal format `Y-m-d`; biaya bilangan bulat ≥ 0 |

Seluruh query memakai **prepared statement** (PDO) sehingga aman dari SQL Injection.

## 10. Dokumentasi

Rekaman layar (screenrecord) pemakaian aplikasi ada di folder [`dokumentasi/`](dokumentasi/).
