<?php
require_once __DIR__ . '/../core/BaseModel.php';
require_once __DIR__ . '/LaporanMenu.php';

class Menu extends BaseModel
{
    protected const TABEL = 'menu';
    protected const KUNCI = 'id_menu';
    private string $nama;
    private string $kategori;
    private float $harga;

    public function __construct(string $nama = '', string $kategori = '', float $harga = 0)
    {
        parent::__construct();
        $this->setNama($nama);
        $this->setKategori($kategori);
        $this->setHarga($harga);
    }

    public function getNama(): string { return $this->nama; }
    public function getKategori(): string { return $this->kategori; }
    public function getHarga(): float { return $this->harga; }
    public function setNama(string $nama): void { $this->nama = trim($nama); }
    public function setKategori(string $kategori): void { $this->kategori = trim($kategori); }

    public function setHarga(float $harga): void
    {
        if ($harga < 0) throw new InvalidArgumentException('Harga tidak boleh negatif.');
        $this->harga = $harga;
    }

    protected function data(): array
    {
        if ($this->nama === '' || $this->kategori === '') {
            throw new InvalidArgumentException('Nama dan kategori wajib diisi.');
        }
        return ['nama_menu' => $this->nama, 'kategori' => $this->kategori, 'harga' => $this->harga];
    }

    // Analogi friend: hanya LaporanMenu yang bisa meminta data ini
    public function dataUntukLaporan(LaporanMenu $peminta): string
    {
        return $this->nama . ' - Rp' . number_format($this->harga, 0, ',', '.');
    }

    // Overloading dinamis
    public function __call(string $method, array $arg): mixed
    {
        if ($method === 'cariBerdasarkanNama' && count($arg) === 1 && is_string($arg[0])) {
            return $this->query('SELECT * FROM menu WHERE nama_menu LIKE ?', ['%' . $arg[0] . '%'])->fetchAll();
        }
        throw new BadMethodCallException("Method $method atau argumennya tidak valid.");
    }
}
