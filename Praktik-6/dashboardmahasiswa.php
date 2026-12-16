<?php
require 'cek_login.php';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Mahasiswa</title>
</head>
<body>
    <h2>Selamat Datang, <?= htmlspecialchars($_SESSION['username'], ENT_QUOTES, 'UTF-8') ?>!</h2>
    <p>Login sejak: <?= htmlspecialchars($_SESSION['waktu_login'] ?? '', ENT_QUOTES, 'UTF-8') ?></p>

    <?php if ($_SESSION['role'] === 'mahasiswa'): ?>
        <h3>Menu Mahasiswa Politeknik negeri Medan</h3>>
        <ul>
            <li>Lihat materi Hari ini</li>
            <li>Lihat jadwal Semester</li>
        </ul>
    <?php else: ?>
        <p>Anda tidak memiliki akses ke halaman ini.</p>
    <?php endif; ?>

    <a href="logout.php">Logout</a>