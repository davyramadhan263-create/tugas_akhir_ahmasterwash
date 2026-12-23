<?php
require_once __DIR__ . '/config/Database.php';
require_once __DIR__ . '/classes/MenuRepository.php';

function aman($nilai): string {
    return htmlspecialchars((string) $nilai, ENT_QUOTES, "UTF-8");
}

$isEdit = false;
$menu = [
    'id' => '',
    'kode_menu' => 'MN' . rand(100, 999),
    'nama_menu' => '',
    'kategori' => 'Minuman',
    'harga' => '',
    'tersedia' => 1
];

if (isset($_GET['id'])) {
    try {
        $db = new Database();
        $repo = new MenuRepository($db->getKoneksi());
        $found = $repo->cariById((int) $_GET['id']);
        if ($found !== null) {
            $menu = $found;
            $isEdit = true;
        }
    } catch (PDOException $e) {
        die("Gagal memuat data menu.");
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title><?= $isEdit ? 'Edit Menu' : 'Tambah Menu' ?> - AH Cafe</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
    <div class="layout">
        <aside class="sidebar">
            <div>
                <div class="brand-logo">AH<br>Cafe</div>
                <nav class="nav-links">
                    <a class="nav-icon" href="index.php">🏠</a>
                    <a class="nav-icon active" href="index.php">🍴</a>
                    <a class="nav-icon" href="pesanan.php">📒</a>
                    <a class="nav-icon" href="detail_pesanan.php?id=1">🧾</a>
                </nav>
            </div>
            <a class="logout-link" href="uji_pbo.php">Uji PBO</a>
        </aside>

        <main class="main-content">
            <header class="topbar">
                <h1><?= $isEdit ? 'Edit Menu' : 'Tambah Menu' ?></h1>
                <div class="admin-badge">👤 Admin</div>
            </header>

            <form action="simpan.php" method="POST">
                <input type="hidden" name="id" value="<?= aman($menu['id']) ?>">
                <input type="hidden" name="kode_menu" value="<?= aman($menu['kode_menu']) ?>">

                <section class="card">
                    <div class="form-row">
                        <label for="nama_menu">Nama Menu</label>
                        <input id="nama_menu" name="nama_menu" type="text" class="pill-input"
                               value="<?= aman($menu['nama_menu']) ?>" placeholder="Matcha Latte" required>
                    </div>

                    <div class="form-row">
                        <label for="kategori">Kategori</label>
                        <select id="kategori" name="kategori" class="pill-select">
                            <?php foreach (['Kopi', 'Non-Kopi', 'Makanan', 'Minuman'] as $kat): ?>
                                <option value="<?= $kat ?>" <?= ($menu['kategori'] === $kat) ? 'selected' : '' ?>>
                                    <?= $kat ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="form-row">
                        <label for="harga">Harga</label>
                        <input id="harga" name="harga" type="number" class="pill-input"
                               value="<?= aman($menu['harga']) ?>" placeholder="25000" min="0" required>
                    </div>

                    <div class="form-row">
                        <label for="tersedia">Status</label>
                        <label style="font-weight:600; display:flex; align-items:center; gap:8px;">
                            <input id="tersedia" name="tersedia" type="checkbox" value="1"
                                   <?= ((int)$menu['tersedia'] === 1) ? 'checked' : '' ?>>
                            Tersedia untuk dipesan
                        </label>
                    </div>
                </section>

                <div style="margin-top: 18px; display: flex; gap: 16px;">
                    <button type="submit" class="btn btn-save">Simpan</button>
                    <a href="index.php" class="btn btn-secondary">Kembali</a>
                </div>
            </form>
        </main>
    </div>
    <footer class="footer">© 2026 AH Master Wash Cafe. All rights reserved.</footer>
</body>
</html>
