<?php
require_once __DIR__ . '/config/Database.php';
require_once __DIR__ . '/classes/MenuRepository.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: index.php");
    exit;
}

$id = isset($_POST['id']) && $_POST['id'] !== '' ? (int) $_POST['id'] : null;

$data = [
    'kode_menu' => trim($_POST['kode_menu'] ?? 'MN' . rand(100, 999)),
    'nama_menu' => trim($_POST['nama_menu'] ?? ''),
    'kategori'  => trim($_POST['kategori'] ?? 'Minuman'),
    'harga'     => (int) ($_POST['harga'] ?? 0),
    'tersedia'  => isset($_POST['tersedia']) ? 1 : null
];

if ($data['nama_menu'] === '') {
    die("Nama menu wajib diisi.");
}

try {
    $db = new Database();
    $repo = new MenuRepository($db->getKoneksi());

    if ($id !== null) {
        $repo->ubah($id, $data);
    } else {
        $repo->tambah($data);
    }

    header("Location: index.php");
    exit;
} catch (PDOException $e) {
    die("Gagal menyimpan data menu.");
}
