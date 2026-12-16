<?php
require_once __DIR__ . '/../core/BaseModel.php';

class DetailPesanan extends BaseModel
{
    protected const TABEL = 'detail_pesanan';
    protected const KUNCI = 'id_detail';
    private int $idPesanan;
    private int $idMenu;
    private int $jumlah;

    public function __construct(int $idPesanan = 0, int $idMenu = 0, int $jumlah = 1)
    {
        parent::__construct();
        $this->setIdPesanan($idPesanan);
        $this->setIdMenu($idMenu);
        $this->setJumlah($jumlah);
    }

    public function getIdPesanan(): int { return $this->idPesanan; }
    public function getIdMenu(): int { return $this->idMenu; }
    public function getJumlah(): int { return $this->jumlah; }

    public function setIdPesanan(int $idPesanan): void
    {
        if ($idPesanan < 0) throw new InvalidArgumentException('ID pesanan tidak boleh negatif.');
        $this->idPesanan = $idPesanan;
    }

    public function setIdMenu(int $idMenu): void
    {
        if ($idMenu < 0) throw new InvalidArgumentException('ID menu tidak boleh negatif.');
        $this->idMenu = $idMenu;
    }

    public function setJumlah(int $jumlah): void
    {
        if ($jumlah < 1) throw new InvalidArgumentException('Jumlah minimal 1.');
        $this->jumlah = $jumlah;
    }

    private function pastikanPesananBisaDiubah(int $idPesanan): void
    {
        $p = $this->query('SELECT status_pesanan FROM pesanan WHERE id_pesanan = ?', [$idPesanan])->fetch();
        if (!$p) {
            throw new DomainException('Pesanan tidak tersedia.');
        }
        if (in_array($p['status_pesanan'], ['selesai', 'dibatalkan'], true)) {
            throw new DomainException('Pesanan yang sudah selesai atau dibatalkan tidak dapat diubah.');
        }
        if ($this->query('SELECT id_transaksi FROM transaksi WHERE id_pesanan = ?', [$idPesanan])->fetch()) {
            throw new DomainException('Pesanan yang sudah dibayar tidak dapat diubah.');
        }
    }

    protected function data(): array
    {
        $this->pastikanPesananBisaDiubah($this->idPesanan);
        $menu = $this->query('SELECT harga FROM menu WHERE id_menu = ?', [$this->idMenu])->fetch();
        if (!$menu) throw new DomainException('Menu tidak tersedia.');

        // Harga diambil dari database, bukan dari input pengguna
        $harga = (float) $menu['harga'];
        return [
            'id_pesanan' => $this->idPesanan,
            'id_menu' => $this->idMenu,
            'jumlah' => $this->jumlah,
            'harga_satuan' => $harga,
            'subtotal' => $harga * $this->jumlah,
        ];
    }

    private function hitungTotal(int $id): void
    {
        $this->query('UPDATE pesanan SET total = (SELECT COALESCE(SUM(subtotal), 0)
            FROM detail_pesanan WHERE id_pesanan = ?) WHERE id_pesanan = ?', [$id, $id]);
    }

    public function tambah(): int
    {
        return $this->dalamTransaksi(function (): int {
            $id = parent::tambah();
            $this->hitungTotal($this->idPesanan);
            return $id;
        });
    }

    public function ubah(int $id): bool
    {
        return $this->dalamTransaksi(function () use ($id): bool {
            $lama = $this->cari($id);
            if (!$lama) return false;
            $this->pastikanPesananBisaDiubah((int) $lama['id_pesanan']);
            if (!parent::ubah($id)) return false;
            $this->hitungTotal((int) $lama['id_pesanan']);
            $this->hitungTotal($this->idPesanan);
            return true;
        });
    }

    public function hapus(int $id): bool
    {
        return $this->dalamTransaksi(function () use ($id): bool {
            $lama = $this->cari($id);
            if (!$lama) return false;
            $this->pastikanPesananBisaDiubah((int) $lama['id_pesanan']);
            if (!parent::hapus($id)) return false;
            $this->hitungTotal((int) $lama['id_pesanan']);
            return true;
        });
    }
}
