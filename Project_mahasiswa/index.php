<?php // Mulai php
require 'koneksi.php'; // Memanggil file koneksi.php untuk koneksi ke database
$cari = $_GET['cari'] ?? ''; // Mengambil nilai 'cari' dari URL, kalau ga ada maka diisi dengan string kosong

if ($cari !== '') { // Jika nilai 'cari' tidak kosong
    $stmt = $conn->prepare("SELECT * FROM mahasiswa WHERE nama LIKE ? or nim LIKE ? ORDER BY id DESC"); // Menyiapkan query
    $param = "%$cari%"; // Menambahkan wildcard '%' di depan dan belakang nilai 'cari' untuk pencarian
    $stmt->bind_param("ss", $param, $param); // Mengikat parameter ke query
    $stmt->execute(); // Menjalankan query
    $result = $stmt->get_result(); // Mengambil hasil query
} else { // Jika nilai 'cari' kosong
    $result = $conn->query("SELECT * FROM mahasiswa ORDER BY id DESC"); // Menjalankan query untuk mengambil semua data mahasiswa
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Data Mahasiswa</title>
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
    <h2>Data Mahasiswa</h2>
    <a href="tambah.php">+ Tambah Data</a>

    <!-- Form pencarian -->
    <form method="get" style="margin: 10px 0">
        <input type="text" name="cari"
            value="<?= htmlspecialchars($cari) ?>"
            placeholder="Cari nama/NIM">
        <button>Cari</button>
    </form>

    <!-- Tabel data mahasiswa -->
    <table>
        <tr>
            <th>No</th>
            <th>NIM</th>
            <th>Nama</th>
            <th>Prodi</th>
            <th>Email</th>
            <th>Aksi</th>
        </tr>

        <!-- Menampilkan data -->
        <?php $no = 1; while ($row = $result->fetch_assoc()): ?>
        <tr>
            <td><?= $no++ ?></td>
            <td><?= htmlspecialchars($row['nim']) ?></td>
            <td><?= htmlspecialchars($row['nama']) ?></td>
            <td><?= htmlspecialchars($row['prodi']) ?></td>
            <td><?= htmlspecialchars($row['email']) ?></td>
            <td>
                <a href="edit.php?id=<?= $row['id'] ?>">Edit</a> |
                <a href="hapus.php?id=<?= $row['id'] ?>"
                   onclick="return confirm('Yakin hapus data ini?')">Hapus</a>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>
</body>
</html>