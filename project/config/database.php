<?php
/**
 * config/database.php
 * Konfigurasi koneksi database menggunakan PDO.
 * Ubah konstanta di bawah sesuai pengaturan MySQL/XAMPP kamu.
 */
class Database
{
    private const HOST    = 'localhost';
    private const DB_NAME = 'klinik_hewan';
    private const USER    = 'root';
    private const PASS    = '';

    /** Membuat dan mengembalikan objek PDO. */
    public static function connect(): PDO
    {
        $dsn = 'mysql:host=' . self::HOST . ';dbname=' . self::DB_NAME . ';charset=utf8mb4';

        return new PDO($dsn, self::USER, self::PASS, [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION, // error -> exception
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,       // hasil berupa array asosiatif
            PDO::ATTR_EMULATE_PREPARES   => false,                  // pakai prepared statement asli
        ]);
    }
}
