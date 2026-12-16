<?php
declare(strict_types=1);
if (PHP_SAPI !== 'cli') exit('Jalankan lewat terminal.');
foreach (['Meja', 'Menu', 'Pesanan', 'DetailPesanan', 'Transaksi', 'Pengguna'] as $k) {
    require_once __DIR__ . "/models/$k.php";
}

function uji(string $judul, callable $aksi): void
{
    try {
        echo "[$judul] ";
        $aksi();
        echo "BERHASIL\n";
    } catch (Throwable $e) {
        echo 'GAGAL TERKENDALI: ' . $e->getMessage() . "\n";
    }
}

$db = Database::getKoneksi();
if ($db !== Database::getConnection()) throw new RuntimeException('Singleton PDO tidak konsisten.');
echo "[Koneksi] BERHASIL\n";
$db->beginTransaction(); // semua data uji dibatalkan di akhir
$x = bin2hex(random_bytes(3));

$idMeja = (new Meja("T$x", "QR-$x"))->tambah();
$idMenu = (new Menu("Kopi $x", 'Minuman', 18000))->tambah();
$idMenu2 = (new Menu("Roti $x", 'Makanan', 12000))->tambah();
$idPesanan = (new Pesanan($idMeja))->tambah();
$idDetail = (new DetailPesanan($idPesanan, $idMenu, 2))->tambah();
$idDetail2 = (new DetailPesanan($idPesanan, $idMenu2, 1))->tambah();
echo "[Tambah] BERHASIL\n";

uji('Baca', function () { echo count((new Menu())->semua()) . ' menu '; });
uji('Cari', function () use ($idMenu) { echo (new Menu())->cari($idMenu)['nama_menu'] . ' '; });
uji('__call', function () use ($x) { echo count((new Menu())->cariBerdasarkanNama($x)) . ' hasil '; });
uji('Ubah menu', function () use ($idMenu, $x) {
    $m = new Menu("Kopi $x", 'Minuman', 20000);
    if (!$m->ubah($idMenu)) throw new RuntimeException('Gagal mengubah menu.');
    echo 'harga=' . $m->cari($idMenu)['harga'] . ' ';
});
uji('Ubah detail & total', function () use ($idPesanan, $idMenu, $idDetail) {
    if (!(new DetailPesanan($idPesanan, $idMenu, 3))->ubah($idDetail)) throw new RuntimeException('Gagal ubah detail.');
    echo 'total=' . (new Pesanan())->cari($idPesanan)['total'] . ' ';
});
uji('Hapus detail & total', function () use ($idPesanan, $idDetail2) {
    if (!(new DetailPesanan())->hapus($idDetail2)) throw new RuntimeException('Gagal hapus detail.');
    echo 'total=' . (new Pesanan())->cari($idPesanan)['total'] . ' ';
});
uji('Ubah status pesanan', function () use ($idMeja, $idPesanan) {
    if (!(new Pesanan($idMeja, 'diproses'))->ubah($idPesanan)) throw new RuntimeException('Gagal ubah status.');
    echo 'status=' . (new Pesanan())->cari($idPesanan)['status_pesanan'] . ' ';
});
uji('Transaksi & status selesai', function () use ($idPesanan) {
    (new Transaksi($idPesanan, 'qris', 60000))->tambah();
    echo 'status=' . (new Pesanan())->cari($idPesanan)['status_pesanan'] . ' ';
});
uji('Friend', function () { echo (new LaporanMenu())->ringkas(new Menu('Teh', 'Minuman', 10000)) . ' '; });
uji('Polimorfisme', function () {
    foreach ([new Kasir('Ani'), new Owner('Budi')] as $p) echo $p->tampilkanInfo() . '; ';
});
uji('Hapus menu', function () {
    $m = new Menu('Hapus', 'Uji', 1000);
    if (!$m->hapus($m->tambah())) throw new RuntimeException('Tidak terhapus.');
});

uji('Nomor meja terlalu panjang (harus gagal)', function () { new Meja('MEJA-TERLALU-PANJANG', 'QR-X'); });
uji('Harga negatif (harus gagal)', function () { new Menu('Error', 'Minuman', -5000); });
uji('Jumlah nol (harus gagal)', function () use ($idPesanan, $idMenu) { new DetailPesanan($idPesanan, $idMenu, 0); });
uji('Pembayaran kurang (harus gagal)', function () use ($idMeja, $idMenu) {
    $idP = (new Pesanan($idMeja))->tambah();
    (new DetailPesanan($idP, $idMenu, 1))->tambah();
    (new Transaksi($idP, 'tunai', 1000))->tambah();
});
uji('Bayar ganda (harus gagal)', function () use ($idPesanan) { (new Transaksi($idPesanan, 'tunai', 60000))->tambah(); });
uji('Ubah detail pesanan lunas (harus gagal)', function () use ($idPesanan, $idMenu, $idDetail) {
    (new DetailPesanan($idPesanan, $idMenu, 1))->ubah($idDetail);
});
uji('Bayar pesanan dibatalkan (harus gagal)', function () use ($idMeja, $idMenu) {
    $idBatal = (new Pesanan($idMeja))->tambah();
    (new DetailPesanan($idBatal, $idMenu, 1))->tambah();
    (new Pesanan($idMeja, 'dibatalkan'))->ubah($idBatal);
    (new Transaksi($idBatal, 'tunai', 50000))->tambah();
});
uji('Meja tidak ada (harus gagal)', function () { (new Pesanan(999999))->tambah(); });
uji('Menu tidak ada (harus gagal)', function () use ($idMeja) {
    $idP = (new Pesanan($idMeja))->tambah();
    (new DetailPesanan($idP, 999999))->tambah();
});

$db->rollBack();
echo "Data uji dibersihkan.\n";
