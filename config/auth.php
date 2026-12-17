<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function wajib_login(): void {
    if (!isset($_SESSION['id_user'])) {
        header('Location: ../index.php');
        exit;
    }
}

function wajib_peran(array $peran_diizinkan): void {
    wajib_login();
    if (!in_array($_SESSION['role'], $peran_diizinkan, true)) {
        http_response_code(403);
        die("403 Akses Ditolak: Anda tidak memiliki hak akses ke halaman ini.");
    }
}