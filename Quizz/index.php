<?php
require 'koneksi.php';
$cari = $_GET['cari'] ?? '';

if ($cari !== '') {
     $stmt = $conn->prepare("SELECT * FROM jabatan WHERE KodeJabatan LIKE ? or Jabatan like ? or tunjab like ? ORDER BY IDJabatan DESC");
     $param = "%$cari%";
     $stmt->bind_param("sss", $param, $param, $param);
     $stmt->execute();
     $result = $stmt->get_result();
} else {
    $result = $conn->query("SELECT * FROM jabatan ORDER BY IDJabatan DESC");
}

$thrResult = $conn->query(
    "SELECT t.id_thr, t.tahun, t.nama_pegawai, t.nip, t.tgl_masuk_kerja,
            CONCAT(
                TIMESTAMPDIFF(YEAR, t.tgl_masuk_kerja, CURDATE()), ' tahun ',
                MOD(TIMESTAMPDIFF(MONTH, t.tgl_masuk_kerja, CURDATE()), 12), ' bulan'
            ) AS lama_kerja,
            t.golongan, t.status_pernikahan, t.jumlah_anak, j.KodeJabatan, j.jabatan
     FROM thr t
     INNER JOIN jabatan j ON j.IDJabatan = t.id_jabatan
     ORDER BY t.tahun DESC, t.id_thr DESC"
);
?>
<!DOCTYPE html>
<html>
<head>
    <title>THR</title>
    <style>
        /* Desain tabel */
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
    <!-- Judul dan tambah data -->
    <h2>Data Jabatan</h2>
    <a href="tambah.php">+ Tambah Data</a>

    <!-- Form pencarian -->
    <form method="get" style="margin: 10px 0">
        <input type="text" name="cari"
            value="<?= htmlspecialchars($cari) ?>"
            placeholder="Cari Jabatan/KodeJabatan/tunjab">
        <button>Cari</button>
    </form>

    <!-- Tabel data mahasiswa -->
    <table>
        <tr>
            <th>IDJabatan</th>
            <th>KodeJabatan</th>
            <th>jabatan</th>
            <th>tunjab</th>
            <th>TES HAPUS</th>
        </tr>

        <!-- Menampilkan data -->
        <?php while ($row = $result->fetch_assoc()): ?>
        <tr>
            <td><?= htmlspecialchars($row['IDJabatan']) ?></td>
            <td><?= htmlspecialchars($row['KodeJabatan']) ?></td>
            <td><?= htmlspecialchars($row['jabatan']) ?></td>
            <td><?= htmlspecialchars((string) ($row['tunjab'] ?? '0')) ?>%</td>
            <td>
                <a href="edit.php?id=<?= $row['IDJabatan'] ?>">Edit</a> |
                <a href="hapus.php?id=<?= $row['IDJabatan'] ?>"
                   onclick="return confirm('Yakin hapus data ini?')">Hapus</a>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>

    <h2 id="data-thr">Data THR</h2>
    <p><a href="inputthr.php">+ Input Data THR</a></p>
    <table>
        <tr>
            <th>ID THR</th>
            <th>Tahun</th>
            <th>Nama Pegawai</th>
            <th>NIP</th>
            <th>Tanggal Masuk</th>
            <th>Lama Kerja</th>
            <th>GOL</th>
            <th>Status</th>
            <th>Jumlah Anak</th>
            <th>Jabatan</th>
            <th>TES EDIT</th>
        </tr>
        <?php if ($thrResult->num_rows === 0): ?>
            <tr>
                <td colspan="11">Belum ada data THR.</td>
            </tr>
        <?php endif; ?>
        <?php while ($thr = $thrResult->fetch_assoc()): ?>
            <tr>
                <td><?= htmlspecialchars((string) $thr['id_thr'], ENT_QUOTES, 'UTF-8') ?></td>
                <td><?= htmlspecialchars((string) $thr['tahun'], ENT_QUOTES, 'UTF-8') ?></td>
                <td><?= htmlspecialchars($thr['nama_pegawai'], ENT_QUOTES, 'UTF-8') ?></td>
                <td><?= htmlspecialchars($thr['nip'], ENT_QUOTES, 'UTF-8') ?></td>
                <td><?= htmlspecialchars($thr['tgl_masuk_kerja'], ENT_QUOTES, 'UTF-8') ?></td>
                <td><?= htmlspecialchars($thr['lama_kerja'], ENT_QUOTES, 'UTF-8') ?></td>
                <td><?= htmlspecialchars((string) $thr['golongan'], ENT_QUOTES, 'UTF-8') ?></td>
                <td><?= htmlspecialchars($thr['status_pernikahan'], ENT_QUOTES, 'UTF-8') ?></td>
                <td><?= htmlspecialchars((string) $thr['jumlah_anak'], ENT_QUOTES, 'UTF-8') ?></td>
                <td><?= htmlspecialchars($thr['KodeJabatan'] . ' - ' . $thr['jabatan'], ENT_QUOTES, 'UTF-8') ?></td>
                <td>
                    <a href="editthr.php?id=<?= $thr['id_thr'] ?>">Edit</a> |
                    <a href="hapusthr.php?id=<?= $thr['id_thr'] ?>"
                       onclick="return confirm('Yakin hapus data THR ini?')">Hapus</a>
                </td>
            </tr>
        <?php endwhile; ?>
    </table>
</body>
</html>