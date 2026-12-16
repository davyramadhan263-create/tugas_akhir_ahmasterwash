<?php
require_once __DIR__ . '/../config/config.php';

final class Database
{
    private static ?Database $instance = null;
    private ?PDO $koneksi;

    private function __construct()
    {
        $dsn = 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4';
        $this->koneksi = new PDO($dsn, DB_USER, DB_PASS, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]);
    }

    public static function getConnection(): PDO
    {
        self::$instance ??= new self();
        return self::$instance->koneksi;
    }

    public static function getKoneksi(): PDO
    {
        return self::getConnection();
    }

    public function __destruct()
    {
        $this->koneksi = null;
    }
}
