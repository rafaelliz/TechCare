<?php
/**
 * Konfigurasi aplikasi & koneksi database (PDO).
 * Laragon: letakkan folder "techcare" di C:\laragon\www\ lalu buka http://localhost/techcare
 * Jika memakai virtual host (techcare.test), ubah BASE_URL menjadi ''.
 */
define('BASE_URL', '/techcare');
define('DB_HOST', '127.0.0.1');
define('DB_NAME', 'techcare_db');
define('DB_USER', 'root');
define('DB_PASS', '');

date_default_timezone_set('Asia/Makassar');

function db(): PDO
{
    static $pdo = null;
    if ($pdo === null) {
        try {
            $pdo = new PDO(
                'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4',
                DB_USER,
                DB_PASS,
                [
                    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    PDO::ATTR_EMULATE_PREPARES   => false,
                ]
            );
        } catch (PDOException $e) {
            http_response_code(500);
            exit('Koneksi database gagal. Pastikan MySQL aktif dan database <b>techcare_db</b> sudah diimpor (database/techcare_db.sql).');
        }
    }
    return $pdo;
}

/** Prepared statement singkat. */
function q(string $sql, array $params = []): PDOStatement
{
    $st = db()->prepare($sql);
    $st->execute($params);
    return $st;
}
