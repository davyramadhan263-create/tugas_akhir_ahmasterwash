<?php
require_once __DIR__ . '/Database.php';

abstract class BaseModel
{
    protected const TABEL = '';
    protected const KUNCI = '';
    protected PDO $db;

    public function __construct()
    {
        $this->db = Database::getConnection();
    }

    // Wajib dioverride: nama kolom => nilai
    abstract protected function data(): array;

    protected function query(string $sql, array $nilai = []): PDOStatement
    {
        $s = $this->db->prepare($sql);
        $s->execute($nilai);
        return $s;
    }

    protected function dalamTransaksi(callable $aksi): mixed
    {
        $pemilikTransaksi = !$this->db->inTransaction();
        if ($pemilikTransaksi) $this->db->beginTransaction();
        try {
            $hasil = $aksi();
            if ($pemilikTransaksi) $this->db->commit();
            return $hasil;
        } catch (Throwable $e) {
            if ($pemilikTransaksi && $this->db->inTransaction()) $this->db->rollBack();
            throw $e;
        }
    }

    public function tambah(): int
    {
        $d = $this->data();
        $kolom = implode(',', array_keys($d));
        $tanda = implode(',', array_fill(0, count($d), '?'));
        $this->query("INSERT INTO " . static::TABEL . " ($kolom) VALUES ($tanda)", array_values($d));
        return (int) $this->db->lastInsertId();
    }

    public function semua(): array
    {
        return $this->query('SELECT * FROM ' . static::TABEL)->fetchAll();
    }

    public function cari(int $id): ?array
    {
        $sql = 'SELECT * FROM ' . static::TABEL . ' WHERE ' . static::KUNCI . ' = ?';
        return $this->query($sql, [$id])->fetch() ?: null;
    }

    public function ubah(int $id): bool
    {
        if ($this->cari($id) === null) return false;
        $d = $this->data();
        $set = implode('=?,', array_keys($d)) . '=?';
        $sql = 'UPDATE ' . static::TABEL . " SET $set WHERE " . static::KUNCI . ' = ?';
        $this->query($sql, [...array_values($d), $id]);
        return true;
    }

    public function hapus(int $id): bool
    {
        $sql = 'DELETE FROM ' . static::TABEL . ' WHERE ' . static::KUNCI . ' = ?';
        return $this->query($sql, [$id])->rowCount() > 0;
    }
}
