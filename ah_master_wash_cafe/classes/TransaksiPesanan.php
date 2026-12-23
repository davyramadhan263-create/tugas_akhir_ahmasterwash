<?php
class TransaksiPesanan {
    private PDO $pdo;

    public function __construct(PDO $pdo) {
        $this->pdo = $pdo;
    }

    public function semuaPesanan(): array {
        $stmt = $this->pdo->query("SELECT * FROM pesanan ORDER BY id ASC");
        return $stmt->fetchAll();
    }

    public function cariPesananById(int $id): ?array {
        $stmt = $this->pdo->prepare("SELECT * FROM pesanan WHERE id = :id");
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch();
        return $row === false ? null : $row;
    }

    public function getDetailPesanan(int $pesananId): array {
        $stmt = $this->pdo->prepare(
            "SELECT * FROM detail_pesanan WHERE pesanan_id = :pesanan_id ORDER BY id ASC"
        );
        $stmt->execute(['pesanan_id' => $pesananId]);
        return $stmt->fetchAll();
    }
}
