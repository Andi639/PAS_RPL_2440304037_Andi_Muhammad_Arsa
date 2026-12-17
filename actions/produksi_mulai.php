<?php
require_once '../config/database.php';
require_once '../config/auth.php';
wajib_peran(['produksi']);

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../produksi/index.php');
    exit;
}

$id_pesanan = (int) ($_POST['id_pesanan'] ?? 0);
$aksi       = $_POST['aksi'] ?? '';

if ($id_pesanan <= 0) {
    header('Location: ../produksi/index.php?error=ID+pesanan+tidak+valid');
    exit;
}

// Jika hanya menandai selesai
if ($aksi === 'selesai') {
    $upd = $pdo->prepare("UPDATE pesanan SET status = 'Selesai' WHERE id_pesanan = ? AND status = 'Diproses'");
    $upd->execute([$id_pesanan]);
    header('Location: ../produksi/index.php?sukses=Pesanan+ditandai+Selesai');
    exit;
}

// Jika mulai produksi: validasi & kurangi stok secara atomik
try {
    $pdo->beginTransaction();

    $cek = $pdo->prepare("SELECT status, kode_pesanan FROM pesanan WHERE id_pesanan = ? FOR UPDATE");
    $cek->execute([$id_pesanan]);
    $pesanan = $cek->fetch();

    if (!$pesanan || $pesanan['status'] !== 'Menunggu') {
        throw new Exception('Pesanan tidak ditemukan atau sudah diproses.');
    }

    // Hitung total kebutuhan bahan baku berdasarkan resep_produk x jumlah pesanan
    $qBahan = $pdo->prepare("
        SELECT
            b.id_bahan,
            b.nama_bahan,
            b.satuan,
            b.stok_saat_ini,
            SUM(r.jumlah_takaran * dp.jumlah) AS total_butuh
        FROM detail_pesanan dp
        JOIN resep_produk r ON r.id_produk = dp.id_produk
        JOIN bahan_baku b   ON b.id_bahan = r.id_bahan
        WHERE dp.id_pesanan = ?
        GROUP BY b.id_bahan, b.nama_bahan, b.satuan, b.stok_saat_ini
        FOR UPDATE
    ");
    $qBahan->execute([$id_pesanan]);
    $kebutuhan = $qBahan->fetchAll();

    if (empty($kebutuhan)) {
        throw new Exception('Resep bahan baku untuk produk pada pesanan ini belum diatur.');
    }

    // Validasi kecukupan seluruh bahan terlebih dahulu
    foreach ($kebutuhan as $b) {
        if ($b['stok_saat_ini'] < $b['total_butuh']) {
            $butuh_fmt = number_format($b['total_butuh'], 0, ',', '.');
            $stok_fmt  = number_format($b['stok_saat_ini'], 0, ',', '.');
            throw new Exception(
                "Produksi dibatalkan: Stok {$b['nama_bahan']} tidak mencukupi " .
                "(dibutuhkan {$butuh_fmt} {$b['satuan']}, tersedia {$stok_fmt} {$b['satuan']})."
            );
        }
    }

    // Kurangi stok dan catat ke log_produksi
    $updStok = $pdo->prepare("UPDATE bahan_baku SET stok_saat_ini = stok_saat_ini - ? WHERE id_bahan = ?");
    $insLog  = $pdo->prepare("INSERT INTO log_produksi (id_pesanan, id_bahan, jumlah_terpakai) VALUES (?, ?, ?)");

    foreach ($kebutuhan as $b) {
        $updStok->execute([$b['total_butuh'], $b['id_bahan']]);
        $insLog->execute([$id_pesanan, $b['id_bahan'], $b['total_butuh']]);
    }

    // Ubah status pesanan menjadi Diproses
    $updPesanan = $pdo->prepare("UPDATE pesanan SET status = 'Diproses' WHERE id_pesanan = ?");
    $updPesanan->execute([$id_pesanan]);

    $pdo->commit();
    header("Location: ../produksi/index.php?sukses=Produksi+{$pesanan['kode_pesanan']}+dimulai+dan+stok+bahan+berkurang+otomatis");
} catch (Exception $e) {
    $pdo->rollBack();
    $msg = urlencode($e->getMessage());
    header("Location: ../produksi/index.php?error={$msg}");
}
exit;