<?php
require_once '../config/database.php';
require_once '../config/auth.php';
wajib_peran(['pelanggan']);

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../pelanggan/index.php');
    exit;
}

$id_produk = (int) ($_POST['id_produk'] ?? 0);
$jumlah    = (int) ($_POST['jumlah'] ?? 0);
$tgl_ambil = trim($_POST['tgl_ambil'] ?? '');

if ($id_produk <= 0 || $jumlah <= 0 || empty($tgl_ambil)) {
    header('Location: ../pelanggan/index.php?error=Data+pesanan+tidak+valid');
    exit;
}

$stmt = $pdo->prepare("SELECT harga FROM produk WHERE id_produk = ? AND status_aktif = 1");
$stmt->execute([$id_produk]);
$produk = $stmt->fetch();

if (!$produk) {
    header('Location: ../pelanggan/index.php?error=Produk+tidak+ditemukan');
    exit;
}

$subtotal     = $produk['harga'] * $jumlah;
$kode_pesanan = 'KLB-' . date('Ymd') . '-' . strtoupper(substr(uniqid(), -4));
$tgl_pesan    = date('Y-m-d');

try {
    $pdo->beginTransaction();

    $ins = $pdo->prepare("
        INSERT INTO pesanan (kode_pesanan, id_user, tgl_pesan, tgl_ambil, total_harga, status)
        VALUES (?, ?, ?, ?, ?, 'Menunggu')
    ");
    $ins->execute([$kode_pesanan, $_SESSION['id_user'], $tgl_pesan, $tgl_ambil, $subtotal]);
    $id_pesanan = $pdo->lastInsertId();

    $insDetail = $pdo->prepare("
        INSERT INTO detail_pesanan (id_pesanan, id_produk, jumlah, subtotal)
        VALUES (?, ?, ?, ?)
    ");
    $insDetail->execute([$id_pesanan, $id_produk, $jumlah, $subtotal]);

    $pdo->commit();
    header("Location: ../pelanggan/index.php?sukses=Pesanan+berhasil+dibuat+($kode_pesanan)");
} catch (Exception $e) {
    $pdo->rollBack();
    header('Location: ../pelanggan/index.php?error=Gagal+membuat+pesanan');
}
exit;