<?php
require_once '../config/database.php';
require_once '../config/auth.php';
wajib_peran(['produksi']);

$sukses = $_GET['sukses'] ?? '';
$error  = $_GET['error'] ?? '';

$antrean = $pdo->query("
    SELECT p.*, u.nama AS nama_pelanggan, pr.nama_produk, d.jumlah
    FROM pesanan p
    JOIN users u ON u.id_user = p.id_user
    JOIN detail_pesanan d ON d.id_pesanan = p.id_pesanan
    JOIN produk pr ON pr.id_produk = d.id_produk
    ORDER BY FIELD(p.status, 'Menunggu', 'Diproses', 'Selesai'), p.id_pesanan DESC
")->fetchAll();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bagian Produksi - Kue Lokal Borneo</title>
    <link rel="stylesheet" href="../assets/css/style.css?v=20261218-1">
</head>
<body>
    <div class="topbar">
        <div class="topbar-brand">
            <span class="topbar-badge">KLB</span>
            <span>Kue Lokal Borneo &mdash; Bagian Produksi</span>
        </div>
        <div class="topbar-nav">
            <a href="index.php" class="active">Antrean Produksi</a>
            <a href="stok.php">Stok Bahan Baku</a>
            <a href="../actions/auth_logout.php" class="logout-link">Logout</a>
        </div>
    </div>

    <div class="container">
        <?php if ($sukses): ?><div class="alert alert-success"><?= htmlspecialchars($sukses) ?></div><?php endif; ?>
        <?php if ($error): ?><div class="alert alert-error"><?= htmlspecialchars($error) ?></div><?php endif; ?>

        <div class="card">
            <h2>Antrean Produksi & Pembaruan Status</h2>
            <table>
                <thead>
                    <tr>
                        <th>Kode</th>
                        <th>Pelanggan</th>
                        <th>Produk</th>
                        <th>Jumlah</th>
                        <th>Tgl Ambil</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($antrean as $row): ?>
                        <?php $cls = 'badge-' . strtolower($row['status']); ?>
                        <tr>
                            <td><strong><?= htmlspecialchars($row['kode_pesanan']) ?></strong></td>
                            <td><?= htmlspecialchars($row['nama_pelanggan']) ?></td>
                            <td><?= htmlspecialchars($row['nama_produk']) ?></td>
                            <td><?= (int) $row['jumlah'] ?> loyang</td>
                            <td><?= htmlspecialchars($row['tgl_ambil']) ?></td>
                            <td><span class="badge <?= $cls ?>"><?= htmlspecialchars($row['status']) ?></span></td>
                            <td>
                                <?php if ($row['status'] === 'Menunggu'): ?>
                                    <form action="../actions/produksi_mulai.php" method="POST" style="display:inline;">
                                        <input type="hidden" name="id_pesanan" value="<?= $row['id_pesanan'] ?>">
                                        <input type="hidden" name="aksi" value="mulai">
                                        <button type="submit" class="btn btn-sm btn-warn">Mulai Produksi</button>
                                    </form>
                                <?php elseif ($row['status'] === 'Diproses'): ?>
                                    <form action="../actions/produksi_mulai.php" method="POST" style="display:inline;">
                                        <input type="hidden" name="id_pesanan" value="<?= $row['id_pesanan'] ?>">
                                        <input type="hidden" name="aksi" value="selesai">
                                        <button type="submit" class="btn btn-sm btn-ok">Tandai Selesai</button>
                                    </form>
                                <?php else: ?>
                                    <span style="color:#666;">Selesai</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>