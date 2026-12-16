<?php
require '../koneksi.php';

$cari = $_GET['cari'] ?? '';

if ($cari !== '') {
    $stmt = $conn->prepare(
        "SELECT * FROM anggota
         WHERE no_hp LIKE ? OR nama_lengkap LIKE ? OR jabatan LIKE ? OR email LIKE ?
         ORDER BY id_anggota DESC"
    );
    $param = "%$cari%";
    $stmt->bind_param("ssss", $param, $param, $param, $param);
    $stmt->execute();
    $result = $stmt->get_result();
} else {
    $result = $conn->query("SELECT * FROM anggota ORDER BY id_anggota DESC");
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Anggota</title>
    <style>
        table {
            border-collapse: collapse;
            width: 100%;
        }
        th, td {
            border: 1px solid #ccc;
            padding: 8px;
        }
        th {
            background: #1e3a8a;
            color: #fff;
        }
    </style>
</head>
<body>
    <h2>Data Anggota ExceedOG</h2>
    <a href="tambah.php">+ Tambah Data</a>

    <form method="get" style="margin: 10px 0">
        <input type="text" name="cari"
            value="<?= htmlspecialchars($cari, ENT_QUOTES, 'UTF-8') ?>"
            placeholder="Cari nomor HP/nama/jabatan/email">
        <button type="submit">Cari</button>
        <?php if ($cari !== ''): ?>
            <a href="index.php">Reset</a>
        <?php endif; ?>
    </form>

    <table>
        <tr>
            <th>No</th>
            <th>Nomor HP</th>
            <th>Nama Lengkap</th>
            <th>Jabatan</th>
            <th>Email</th>
            <th>Tanggal Bergabung</th>
            <th>Status</th>
            <th>Aksi</th>
        </tr>
        <?php $no = 1; ?>
        <?php if ($result->num_rows === 0): ?>
            <tr>
                <td colspan="8">Belum ada data anggota.</td>
            </tr>
        <?php endif; ?>
        <?php while ($row = $result->fetch_assoc()): ?>
        <tr>
            <td><?= $no++ ?></td>
            <td><?= htmlspecialchars($row['no_hp'], ENT_QUOTES, 'UTF-8') ?></td>
            <td><?= htmlspecialchars($row['nama_lengkap'], ENT_QUOTES, 'UTF-8') ?></td>
            <td><?= htmlspecialchars($row['jabatan'], ENT_QUOTES, 'UTF-8') ?></td>
            <td><?= htmlspecialchars($row['email'], ENT_QUOTES, 'UTF-8') ?></td>
            <td><?= htmlspecialchars($row['tanggal_bergabung'], ENT_QUOTES, 'UTF-8') ?></td>
            <td>
                <?= htmlspecialchars($row['status'], ENT_QUOTES, 'UTF-8') ?>
            </td>
            <td>
                <a href="edit.php?id=<?= (int) $row['id_anggota'] ?>">Edit</a> |
                <a href="hapus.php?id=<?= (int) $row['id_anggota'] ?>"
                   onclick="return confirm('Yakin hapus data ini?')">Hapus</a>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>
</body>
</html>
