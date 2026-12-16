<?php
require_once __DIR__ . '/../core/BaseModel.php';

class Transaksi extends BaseModel
{
    protected const TABEL = 'transaksi';
    protected const KUNCI = 'id_transaksi';
    private int $idPesanan;
    private string $metode;
    private float $bayar;

    public function __construct(int $idPesanan = 0, string $metode = 'tunai', float $bayar = 0)
    {
        parent::__construct();
        $this->setIdPesanan($idPesanan);
        $this->setMetode($metode);
        $this->setBayar($bayar);
    }

    public function getIdPesanan(): int { return $this->idPesanan; }
    public function getMetode(): string { return $this->metode; }
    public function getBayar(): float { return $this->bayar; }

    public function setIdPesanan(int $idPesanan): void
    {
        if ($idPesanan < 0) throw new InvalidArgumentException('ID pesanan tidak boleh negatif.');
        $this->idPesanan = $idPesanan;
    }

    public function setMetode(string $metode): void
    {
        if (!in_array($metode, ['tunai', 'qris', 'transfer'], true)) {
            throw new InvalidArgumentException('Metode tidak valid.');
        }
        $this->metode = $metode;
    }

    public function setBayar(float $bayar): void
    {
        if ($bayar < 0) throw new InvalidArgumentException('Jumlah bayar tidak boleh negatif.');
        $this->bayar = $bayar;
    }

    protected function data(): array
    {
        $p = $this->query('SELECT total, status_pesanan FROM pesanan WHERE id_pesanan = ?', [$this->idPesanan])->fetch();
        if (!$p || (float) $p['total'] <= 0) throw new DomainException('Pesanan tidak ada atau masih kosong.');
        if ($p['status_pesanan'] === 'dibatalkan') throw new DomainException('Pesanan yang dibatalkan tidak dapat dibayar.');
        if ($this->bayar < (float) $p['total']) throw new DomainException('Pembayaran kurang.');
        return ['id_pesanan' => $this->idPesanan, 'metode_pembayaran' => $this->metode, 'jumlah_bayar' => $this->bayar];
    }

    public function tambah(): int
    {
        if ($this->query('SELECT id_transaksi FROM transaksi WHERE id_pesanan = ?', [$this->idPesanan])->fetch()) {
            throw new DomainException('Pesanan sudah dibayar.');
        }
        return $this->dalamTransaksi(function (): int {
            $id = parent::tambah();
            $this->query("UPDATE pesanan SET status_pesanan = 'selesai' WHERE id_pesanan = ?", [$this->idPesanan]);
            return $id;
        });
    }
}
