<?php
require_once __DIR__ . '/../core/BaseModel.php';

class Pesanan extends BaseModel
{
    protected const TABEL = 'pesanan';
    protected const KUNCI = 'id_pesanan';
    private int $idMeja;
    private string $status;

    public function __construct(int $idMeja = 0, string $status = 'menunggu')
    {
        parent::__construct();
        $this->setIdMeja($idMeja);
        $this->setStatus($status);
    }

    public function getIdMeja(): int { return $this->idMeja; }
    public function getStatus(): string { return $this->status; }

    public function setIdMeja(int $idMeja): void
    {
        if ($idMeja < 0) {
            throw new InvalidArgumentException('ID meja tidak boleh negatif.');
        }
        $this->idMeja = $idMeja;
    }

    public function setStatus(string $status): void
    {
        if (!in_array($status, ['menunggu', 'diproses', 'siap', 'selesai', 'dibatalkan'], true)) {
            throw new InvalidArgumentException('Status tidak valid.');
        }
        $this->status = $status;
    }

    protected function data(): array
    {
        if (!$this->query('SELECT id_meja FROM meja WHERE id_meja = ?', [$this->idMeja])->fetch()) {
            throw new DomainException('Meja tidak tersedia.');
        }
        return ['id_meja' => $this->idMeja, 'status_pesanan' => $this->status];
    }
}
