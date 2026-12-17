<?php
// Sesuaikan dengan instalasi MySQL di Laragon Anda (lihat README.md).
const DB_HOST = '127.0.0.1';
const DB_PORT = '3306';
const DB_NAME = 'simantik_fti';
const DB_USER = 'root';   // bawaan Laragon umumnya "root"
const DB_PASS = '';       // bawaan Laragon umumnya kosong

function db(): PDO
{
    static $pdo = null;
    if ($pdo === null) {
        try {
            $pdo = new PDO(
                'mysql:host=' . DB_HOST . ';port=' . DB_PORT . ';dbname=' . DB_NAME . ';charset=utf8mb4',
                DB_USER,
                DB_PASS,
                [
                    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    PDO::ATTR_EMULATE_PREPARES   => false,
                ]
            );
        } catch (PDOException $e) {
            error_log($e->getMessage());
            http_response_code(500);
            exit('Koneksi database gagal. Pastikan MySQL Laragon aktif, database sudah diimpor, dan config/database.php sudah sesuai.');
        }
    }
    return $pdo;
}
