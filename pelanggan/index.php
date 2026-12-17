<?php
require_once '../config/database.php';
require_once '../config/auth.php';
wajib_peran(['pelanggan']);

$sukses = $_GET['sukses'] ?? '';
$error  = $_GET['error'] ?? '';

// Ambil katalog produk aktif
$produkList = $pdo->query("SELECT * FROM produk WHERE status_aktif = 1 ORDER BY nama_produk ASC")->fetchAll();

// Ambil riwayat pesanan milik pelanggan yang sedang login
$qPesanan = $pdo->prepare("
    SELECT p.*, d.jumlah, pr.nama_produk
    FROM pesanan p
    JOIN detail_pesanan d ON d.id_pesanan = p.id_pesanan
    JOIN produk pr ON pr.id_produk = d.id_produk
    WHERE p.id_user = ?
    ORDER BY p.id_pesanan DESC
");
$qPesanan->execute([$_SESSION['id_user']]);
$pesananList = $qPesanan->fetchAll();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pelanggan - Kue Lokal Borneo</title>
    <link rel="stylesheet" href="../assets/css/style.css?v=20261218-1">
</head>
<body>
    <div class="topbar">
        <div class="topbar-brand">
            <span class="topbar-badge">KLB</span>
            <span>Kue Lokal Borneo &mdash; Halo, <?= htmlspecialchars($_SESSION['nama']) ?> (Pelanggan)</span>
        </div>
        <div class="topbar-nav">
            <a href="../actions/auth_logout.php" class="logout-link">Logout</a>
        </div>
    </div>

    <div class="container">
        <?php if ($sukses): ?><div class="alert alert-success"><?= htmlspecialchars($sukses) ?></div><?php endif; ?>
        <?php if ($error): ?><div class="alert alert-error"><?= htmlspecialchars($error) ?></div><?php endif; ?>

        <div class="grid">
            <div class="card">
                <h2>Buat Pesanan Baru</h2>
                <form action="../actions/pesanan_buat.php" method="POST">
                    <label>Pilih Produk Kue</label>
                    <select name="id_produk" required>
                        <option value="">-- Pilih Kue --</option>
                        <?php foreach ($produkList as $pr): ?>
                            <option value="<?= $pr['id_produk'] ?>">
                                <?= htmlspecialchars($pr['nama_produk']) ?> — Rp <?= number_format($pr['harga'], 0, ',', '.') ?>
                            </option>
                        <?php endforeach; ?>
                    </select>

                    <label>Jumlah (Loyang)</label>
                    <input type="number" name="jumlah" min="1" value="1" required>

                    <label>Tanggal Pengambilan</label>
                    <input type="date" name="tgl_ambil" min="<?= date('Y-m-d') ?>" value="<?= date('Y-m-d', strtotime('+2 days')) ?>" required>

                    <button type="submit" class="btn btn-primary">Kirim Pesanan</button>
                </form>
            </div>

            <div class="card">
                <h2>Katalog Produk</h2>
                <table>
                    <thead>
                        <tr><th>Nama Kue</th><th>Harga</th><th>Keterangan</th></tr>
                    </thead>
                    <tbody>
                        <?php foreach ($produkList as $pr): ?>
                        <tr>
                            <td><strong><?= htmlspecialchars($pr['nama_produk']) ?></strong></td>
                            <td>Rp <?= number_format($pr['harga'], 0, ',', '.') ?></td>
                            <td><?= htmlspecialchars($pr['deskripsi']) ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <div class="card" style="margin-top: 20px;">
            <h2>Riwayat & Status Pesanan Saya</h2>
            <table>
                <thead>
                    <tr>
                        <th>Kode</th>
                        <th>Produk</th>
                        <th>Jumlah</th>
                        <th>Total</th>
                        <th>Tgl Ambil</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($pesananList)): ?>
                        <tr><td colspan="6" style="text-align:center;">Belum ada pesanan.</td></tr>
                    <?php endif; ?>
                    <?php foreach ($pesananList as $ps): ?>
                        <?php $cls = 'badge-' . strtolower($ps['status']); ?>
                        <tr>
                            <td><strong><?= htmlspecialchars($ps['kode_pesanan']) ?></strong></td>
                            <td><?= htmlspecialchars($ps['nama_produk']) ?></td>
                            <td><?= (int) $ps['jumlah'] ?></td>
                            <td>Rp <?= number_format($ps['total_harga'], 0, ',', '.') ?></td>
                            <td><?= htmlspecialchars($ps['tgl_ambil']) ?></td>
                            <td><span class="badge <?= $cls ?>"><?= htmlspecialchars($ps['status']) ?></span></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>