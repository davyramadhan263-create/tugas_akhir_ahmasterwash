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
    <meta name="viewport"
      content="width=device-width, initial-scale=1.0">
    <title><?= $isEdit ? 'Edit Menu' : 'Tambah Menu' ?> - AH Cafe</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
    <div class="layout">
        <aside class="sidebar">
            <div>
                <div class="brand-logo">AH<br>Cafe</div>
                <nav class="nav-links">

    <!-- ICON BERANDA -->
    <a class="nav-icon"
       href="index.php"
       title="Beranda"
       aria-label="Beranda">

        <svg xmlns="http://www.w3.org/2000/svg"
             width="23"
             height="23"
             viewBox="0 0 24 24"
             fill="none"
             stroke="currentColor"
             stroke-width="1.8"
             stroke-linecap="round"
             stroke-linejoin="round">

            <path d="M3 10L12 3L21 10V19
                     A2 2 0 0 1 19 21H15V14
                     H9V21H5A2 2 0 0 1 3 19Z"/>

        </svg>

    </a>

    <!-- ICON DAFTAR MENU -->
    <a class="nav-icon active"
       href="index.php"
       title="Daftar Menu"
       aria-label="Daftar Menu">

        <svg xmlns="http://www.w3.org/2000/svg"
             width="23"
             height="23"
             viewBox="0 0 24 24"
             fill="none"
             stroke="currentColor"
             stroke-width="1.8"
             stroke-linecap="round"
             stroke-linejoin="round">

            <path d="M4 3V8A3 3 0 0 0 10 8V3"/>

            <path d="M7 3V21"/>

            <path d="M19 21V3Q14 6 14 14H19"/>

        </svg>

    </a>

    <!-- ICON DAFTAR PESANAN -->
    <a class="nav-icon"
       href="pesanan.php"
       title="Daftar Pesanan"
       aria-label="Daftar Pesanan">

        <svg xmlns="http://www.w3.org/2000/svg"
             width="23"
             height="23"
             viewBox="0 0 24 24"
             fill="none"
             stroke="currentColor"
             stroke-width="1.8"
             stroke-linecap="round"
             stroke-linejoin="round">

            <path d="M9 5H6Q4 5 4 7V19
                     Q4 21 6 21H18
                     Q20 21 20 19V7
                     Q20 5 18 5H15"/>

            <rect x="9"
                  y="3"
                  width="6"
                  height="4"
                  rx="1"/>

            <path d="M8 12H16"/>

            <path d="M8 16H13"/>

        </svg>

    </a>

    <!-- ICON DETAIL TRANSAKSI -->
    <a class="nav-icon"
       href="detail_pesanan.php?id=1"
       title="Detail Transaksi"
       aria-label="Detail Transaksi">

        <svg xmlns="http://www.w3.org/2000/svg"
             width="23"
             height="23"
             viewBox="0 0 24 24"
             fill="none"
             stroke="currentColor"
             stroke-width="1.8"
             stroke-linecap="round"
             stroke-linejoin="round">

            <path d="M5 3L7.3 4.6L9.7 3
                     L12 4.6L14.3 3L16.7 4.6
                     L19 3V21L16.7 19.4
                     L14.3 21L12 19.4L9.7 21
                     L7.3 19.4L5 21Z"/>

            <path d="M9 9H15"/>

            <path d="M9 13H15"/>

        </svg>

    </a>

</nav>
            </div>
            <a class="logout-link" href="uji_pbo.php">Uji PBO</a>
        </aside>

        <main class="main-content">
            <header class="topbar">
                <h1><?= $isEdit ? 'Edit Menu' : 'Tambah Menu' ?></h1>
                <div class="admin-badge">

    <svg xmlns="http://www.w3.org/2000/svg"
         width="20"
         height="20"
         viewBox="0 0 24 24"
         fill="none"
         stroke="currentColor"
         stroke-width="1.8"
         stroke-linecap="round"
         stroke-linejoin="round">

        <circle cx="12"
                cy="7"
                r="4"/>

        <path d="M4 21A8 6 0 0 1 20 21"/>

    </svg>

    <span>Admin</span>

</div>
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
