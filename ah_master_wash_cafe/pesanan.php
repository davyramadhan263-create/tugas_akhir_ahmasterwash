<?php
require_once __DIR__ . '/config/Database.php';
require_once __DIR__ . '/classes/TransaksiPesanan.php';

function aman($nilai): string {
    return htmlspecialchars((string) $nilai, ENT_QUOTES, "UTF-8");
}

function classStatus(string $status): string {
    if ($status === 'Menunggu') return 'status-menunggu';
    if ($status === 'Di Proses') return 'status-proses';
    return 'status-selesai';
}

$data = [];
$pesan = "";

try {
    $db = new Database();
    $trx = new TransaksiPesanan($db->getKoneksi());
    $data = $trx->semuaPesanan();
} catch (PDOException $e) {
    $pesan = "Data pesanan gagal dibaca.";
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Daftar Pesanan - AH Cafe</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
    <div class="layout">
        <aside class="sidebar">
            <div>
                <div class="brand-logo">AH<br>Cafe</div>
                <nav class="nav-links">
                    <a class="nav-icon" href="index.php">🏠</a>
                    <a class="nav-icon" href="index.php">🍴</a>
                    <a class="nav-icon active" href="pesanan.php">📒</a>
                    <a class="nav-icon" href="detail_pesanan.php?id=1">🧾</a>
                </nav>
            </div>
            <a class="logout-link" href="uji_pbo.php">Uji PBO</a>
        </aside>

        <main class="main-content">
            <header class="topbar">
                <div>
                    <h1>Daftar Pesanan</h1>
                    <p>Pesanan yang masuk di Cafe</p>
                </div>
                <div class="admin-badge">👤 Admin</div>
            </header>

            <div class="action-bar">
                <a href="form.php" class="btn btn-primary">+ Tambah menu</a>
            </div>

            <section class="card">
                <?php if ($pesan !== ""): ?>
                    <p><?= aman($pesan) ?></p>
                <?php else: ?>
                    <div class="table-header pesanan-grid">
                        <div>No. Meja</div>
                        <div>Waktu Pemesanan</div>
                        <div>Total Harga</div>
                        <div>Status</div>
                        <div>Aksi</div>
                    </div>

                    <?php foreach ($data as $row): ?>
                        <div class="table-row pesanan-grid">
                            <div><?= aman($row['no_meja']) ?></div>
                            <div><?= aman($row['waktu_pemesanan']) ?></div>
                            <div>Rp <?= number_format((int)$row['total_harga'], 0, ',', '.') ?></div>
                            <div>
                                <span class="status-badge <?= classStatus($row['status']) ?>">
                                    <?= aman($row['status']) ?>
                                </span>
                            </div>
                            <div>
                                <a href="detail_pesanan.php?id=<?= (int)$row['id'] ?>" class="btn btn-delete">Detail</a>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </section>
        </main>
    </div>
    <footer class="footer">© 2026 AH Master Wash Cafe. All rights reserved.</footer>
</body>
</html>
