<?php
require_once __DIR__ . '/config/Database.php';
require_once __DIR__ . '/classes/MenuRepository.php';

function aman($nilai): string {
    return htmlspecialchars((string) $nilai, ENT_QUOTES, "UTF-8");
}

$data = [];
$pesan = "";

try {
    $db = new Database();
    $repo = new MenuRepository($db->getKoneksi());

    if (isset($_GET['toggle'])) {
        $repo->toggleTersedia((int) $_GET['toggle']);
        header("Location: index.php");
        exit;
    }

    $data = $repo->semua();
} catch (PDOException $e) {
    $pesan = "Data gagal dibaca. Periksa konfigurasi database db_ah_cafe.";
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Daftar Menu - AH Cafe</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
    <div class="layout">
        <aside class="sidebar">
            <div>
                <div class="brand-logo">AH<br>Cafe</div>
                <nav class="nav-links">
                    <a class="nav-icon" href="index.php" title="Beranda">🏠</a>
                    <a class="nav-icon active" href="index.php" title="Daftar Menu">🍴</a>
                    <a class="nav-icon" href="pesanan.php" title="Daftar Pesanan">📒</a>
                    <a class="nav-icon" href="detail_pesanan.php?id=1" title="Transaksi">🧾</a>
                </nav>
            </div>
            <a class="logout-link" href="uji_pbo.php">Uji PBO</a>
        </aside>

        <main class="main-content">
            <header class="topbar">
                <div>
                    <h1>Daftar Menu</h1>
                    <p>Kelola menu cafe dengan mudah</p>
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
                    <div class="table-header menu-grid">
                        <div>Menu</div>
                        <div>Kategori</div>
                        <div>Harga</div>
                        <div>Tersedia</div>
                        <div>Aksi</div>
                    </div>

                    <?php foreach ($data as $row): ?>
                        <div class="table-row menu-grid">
                            <div><?= aman($row['nama_menu']) ?></div>
                            <div><?= aman($row['kategori']) ?></div>
                            <div>Rp <?= number_format((int)$row['harga'], 0, ',', '.') ?></div>
                            <div>
                                <a href="index.php?toggle=<?= (int)$row['id'] ?>"
                                   class="toggle-btn <?= ((int)$row['tersedia'] === 1) ? 'toggle-on' : 'toggle-off' ?>"
                                   title="Ubah ketersediaan">
                                    <span class="toggle-knob"></span>
                                </a>
                            </div>
                            <div class="row-actions">
                                <a href="form.php?id=<?= (int)$row['id'] ?>" class="btn btn-edit">Edit</a>
                                <a href="hapus.php?id=<?= (int)$row['id'] ?>"
                                   class="btn btn-delete"
                                   onclick="return confirm('Hapus menu ini?')">Hapus</a>
                            </div>
                        </div>
                    <?php endforeach; ?>

                    <?php if (count($data) === 0): ?>
                        <p>Belum ada data menu.</p>
                    <?php endif; ?>
                <?php endif; ?>
            </section>
        </main>
    </div>
    <footer class="footer">© 2026 AH Master Wash Cafe. All rights reserved.</footer>
</body>
</html>
