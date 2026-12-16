<?php
require '../koneksi.php';

$cari = $_GET['cari'] ?? '';

if ($cari !== '') {
    $stmt = $conn->prepare(
        "SELECT p.*, a.nama_lengkap
         FROM proyek p
         LEFT JOIN anggota a ON a.id_anggota = p.id_pic
         WHERE p.nama_proyek LIKE ? OR p.engine_stack LIKE ? OR p.platform LIKE ? OR p.status LIKE ? OR a.nama_lengkap LIKE ?
         ORDER BY p.id_proyek DESC"
    );
    $param = "%$cari%";
    $stmt->bind_param("sssss", $param, $param, $param, $param, $param);
    $stmt->execute();
    $result = $stmt->get_result();
} else {
    $result = $conn->query(
        "SELECT p.*, a.nama_lengkap
         FROM proyek p
         LEFT JOIN anggota a ON a.id_anggota = p.id_pic
         ORDER BY p.id_proyek DESC"
    );
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Proyek</title>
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
    <h2>Data Proyek</h2>
    <a href="tambah.php">+ Tambah Data</a>

    <form method="get" style="margin: 10px 0">
        <input type="text" name="cari"
            value="<?= htmlspecialchars($cari, ENT_QUOTES, 'UTF-8') ?>"
            placeholder="Cari nama proyek/engine/PIC/status">
        <button type="submit">Cari</button>
        <?php if ($cari !== ''): ?>
            <a href="index.php">Reset</a>
        <?php endif; ?>
    </form>

    <table>
        <tr>
            <th>No</th>
            <th>Nama Proyek</th>
            <th>Engine Stack</th>
            <th>PIC</th>
            <th>Status</th>
            <th>Platform</th>
            <th>Deadline</th>
            <th>Aksi</th>
        </tr>
        <?php $no = 1; ?>
        <?php if ($result->num_rows === 0): ?>
            <tr>
                <td colspan="8">Belum ada data proyek.</td>
            </tr>
        <?php endif; ?>
        <?php while ($row = $result->fetch_assoc()):
            $pic = $row['nama_lengkap'] ?? '-';
        ?>
        <tr>
            <td><?= $no++ ?></td>
            <td><?= htmlspecialchars($row['nama_proyek'], ENT_QUOTES, 'UTF-8') ?></td>
            <td><?= htmlspecialchars($row['engine_stack'], ENT_QUOTES, 'UTF-8') ?></td>
            <td><?= htmlspecialchars($pic, ENT_QUOTES, 'UTF-8') ?></td>
            <td><?= htmlspecialchars($row['status'], ENT_QUOTES, 'UTF-8') ?></td>
            <td><?= htmlspecialchars($row['platform'], ENT_QUOTES, 'UTF-8') ?></td>
            <td><?= htmlspecialchars($row['deadline'], ENT_QUOTES, 'UTF-8') ?></td>
            <td>
                <a href="edit.php?id=<?= (int) $row['id_proyek'] ?>">Edit</a> |
                <a href="hapus.php?id=<?= (int) $row['id_proyek'] ?>"
                   onclick="return confirm('Yakin hapus data ini?')">Hapus</a>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>
</body>
</html>
