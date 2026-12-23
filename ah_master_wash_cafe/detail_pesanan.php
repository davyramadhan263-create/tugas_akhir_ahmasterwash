<?php
require_once __DIR__ . '/config/Database.php';
require_once __DIR__ . '/classes/TransaksiPesanan.php';

function aman($nilai): string {
    return htmlspecialchars((string) $nilai, ENT_QUOTES, "UTF-8");
}

$id = isset($_GET['id']) ? (int) $_GET['id'] : 1;
$pesanan = null;
$details = [];

try {
    $db = new Database();
    $trx = new TransaksiPesanan($db->getKoneksi());
    $pesanan = $trx->cariPesananById($id);
    if ($pesanan !== null) {
        $details = $trx->getDetailPesanan($id);
    }
} catch (PDOException $e) {
    die("Gagal membaca detail transaksi.");
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Detail Transaksi - AH Cafe</title>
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
                    <a class="nav-icon" href="pesanan.php">📒</a>
                    <a class="nav-icon active" href="detail_pesanan.php?id=1">🧾</a>
                </nav>
            </div>
            <a class="logout-link" href="uji_pbo.php">Uji PBO</a>
        </aside>

        <main class="main-content">
            <header class="topbar">
                <h1>Detail Transaksi dan Rincian Pesanan</h1>
                <div class="admin-badge">👤 Admin</div>
            </header>

            <?php if ($pesanan === null): ?>
                <section class="card">
                    <p>Data transaksi tidak ditemukan.</p>
                </section>
            <?php else: ?>
                <section class="card">
                    <h2>Detail Transaksi</h2>
                    <div class="form-row">
                        <label>ID Transaksi</label>
                        <div class="pill-input"><?= aman($pesanan['id_transaksi']) ?></div>
                    </div>
                    <div class="form-row">
                        <label>No. Meja</label>
                        <div class="pill-input">#<?= aman($pesanan['no_meja']) ?></div>
                    </div>
                    <div class="form-row">
                        <label>Waktu Bayar</label>
                        <div class="pill-input"><?= aman($pesanan['waktu_pemesanan']) ?></div>
                    </div>
                    <div class="form-row">
                        <label>Metode Pembayaran</label>
                        <div class="pill-input"><?= aman($pesanan['metode_pembayaran']) ?></div>
                    </div>
                    <div class="form-row">
                        <label>Jumlah Bayar</label>
                        <div class="pill-input">Rp <?= number_format((int)$pesanan['total_harga'], 0, ',', '.') ?></div>
                    </div>
                    <div class="form-row">
                        <label>Status</label>
                        <div class="pill-input"><?= aman($pesanan['status_bayar']) ?></div>
                    </div>
                </section>

                <section class="card">
                    <h2>Rincian Pesanan</h2>
                    <div class="table-header detail-grid">
                        <div>Menu</div>
                        <div>Jumlah</div>
                        <div>Harga Satuan</div>
                        <div>Subtotal</div>
                    </div>
                    <?php foreach ($details as $d): ?>
                        <div class="table-row detail-grid">
                            <div><?= aman($d['nama_menu']) ?></div>
                            <div><?= (int)$d['jumlah'] ?></div>
                            <div>Rp <?= number_format((int)$d['harga_satuan'], 0, ',', '.') ?></div>
                            <div>Rp <?= number_format((int)$d['subtotal'], 0, ',', '.') ?></div>
                        </div>
                    <?php endforeach; ?>
                </section>
            <?php endif; ?>

            <div class="action-bar">
                <a href="pesanan.php" class="btn btn-save">Kembali</a>
            </div>
        </main>
    </div>
    <footer class="footer">© 2026 AH Master Wash Cafe. All rights reserved.</footer>
</body>
</html>
