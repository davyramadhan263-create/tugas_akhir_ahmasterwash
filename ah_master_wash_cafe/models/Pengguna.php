<?php
abstract class Pengguna
{
    public function __construct(private string $nama) {}
    public function getNama(): string { return $this->nama; }
    abstract public function tampilkanInfo(): string;
}

class Kasir extends Pengguna
{
    public function tampilkanInfo(): string { return 'Kasir: ' . $this->getNama(); }
}

class Owner extends Pengguna
{
    public function tampilkanInfo(): string { return 'Owner: ' . $this->getNama(); }
}
