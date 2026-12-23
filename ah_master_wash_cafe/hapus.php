<?php
require_once __DIR__ . '/config/Database.php';
require_once __DIR__ . '/classes/MenuRepository.php';

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

if ($id > 0) {
    try {
        $db = new Database();
        $repo = new MenuRepository($db->getKoneksi());
        $repo->hapus($id);
    } catch (PDOException $e) {
        die("Gagal menghapus menu.");
    }
}

header("Location: index.php");
exit;
