<?php
require_once __DIR__ . '/../core/BaseModel.php';

class Meja extends BaseModel
{
    protected const TABEL = 'meja';
    protected const KUNCI = 'id_meja';
    private string $nomor;
    private string $kodeQr;

    public function __construct(string $nomor = '', string $kodeQr = '')
    {
        parent::__construct();
        $this->setNomor($nomor);
        $this->setKodeQr($kodeQr);
    }

    public function getNomor(): string { return $this->nomor; }
    public function getKodeQr(): string { return $this->kodeQr; }

    public function setNomor(string $nomor): void
    {
        $nomor = trim($nomor);
        if (strlen($nomor) > 10) {
            throw new InvalidArgumentException('Nomor meja maksimal 10 karakter.');
        }
        $this->nomor = $nomor;
    }

    public function setKodeQr(string $kodeQr): void
    {
        $this->kodeQr = trim($kodeQr);
    }

    protected function data(): array
    {
        if ($this->nomor === '' || $this->kodeQr === '') {
            throw new InvalidArgumentException('Nomor meja (maks 10) dan kode QR wajib diisi.');
        }
        return ['nomor_meja' => $this->nomor, 'kode_qr' => $this->kodeQr];
    }
}
