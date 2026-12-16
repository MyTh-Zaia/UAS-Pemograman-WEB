<?php
require 'koneksi.php';
$result = $conn->query("SELECT nama_pegawai, nip, tgl_masuk_kerja, golongan, status_pernikahan, jumlah_anak FROM thr ORDER BY id_thr DESC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Daftar Nama Pegawai</title>
</head>
<body>
    <h2>Daftar Tabel THR</h2>

    <table border="1" cellpadding="8" cellspacing="0">
        <tr>
            <th>Nama</th>
            <th>NIP</th>
            <th>Tanggal Masuk Kerja</th>
            <th>GOL</th>
            <th>Status Pernikahan</th>
            <th>Jumlah Anak</th>
        </tr>
        <?php if ($result->num_rows === 0): ?>
            <tr>
                <td colspan="6">Belum ada data THR.</td>
            </tr>
        <?php endif; ?>
        <?php while ($row = $result->fetch_assoc()): ?>
            <tr>
                <td><?= htmlspecialchars($row['nama_pegawai'], ENT_QUOTES, 'UTF-8') ?></td>
                <td><?= htmlspecialchars($row['nip'], ENT_QUOTES, 'UTF-8') ?></td>
                <td><?= htmlspecialchars($row['tgl_masuk_kerja'], ENT_QUOTES, 'UTF-8') ?></td>
                <td><?= htmlspecialchars((string) $row['golongan'], ENT_QUOTES, 'UTF-8') ?></td>
                <td><?= htmlspecialchars($row['status_pernikahan'], ENT_QUOTES, 'UTF-8') ?></td>
                <td><?= htmlspecialchars((string) $row['jumlah_anak'], ENT_QUOTES, 'UTF-8') ?></td>
            </tr>
        <?php endwhile; ?>
    </table>
</body>
</html>