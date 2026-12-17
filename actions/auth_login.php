<?php
session_start();
require_once '../config/database.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../index.php');
    exit;
}

$email    = trim($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';

$stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
$stmt->execute([$email]);
$user = $stmt->fetch();

if ($user && password_verify($password, $user['password_hash'])) {
    $_SESSION['id_user'] = $user['id_user'];
    $_SESSION['nama']    = $user['nama'];
    $_SESSION['role']    = $user['role'];

    if ($user['role'] === 'pelanggan') header('Location: ../pelanggan/index.php');
    elseif ($user['role'] === 'produksi') header('Location: ../produksi/index.php');
    else header('Location: ../pemilik/index.php');
    exit;
}

header('Location: ../index.php?error=Email+atau+password+salah');
exit;