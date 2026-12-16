<?php // Memulai PHP
require 'koneksi.php'; // Menghubungkan ke database
$id = (int) ($_GET['id'] ?? 0); // Mengambil ID dari URL

if ($_SERVER["REQUEST_METHOD"] === "POST") { // Mengecek apakah form dikirim
    $stmt = $conn->prepare("UPDATE mahasiswa SET nim = ?, nama = ?, prodi = ?, email = ? WHERE id = ?"); // Menyiapkan query update
    $stmt->bind_param("ssssi", $_POST['nim'], $_POST['nama'], $_POST['prodi'], $_POST['email'], $id); // Mengisi data ke query
    $stmt ->execute(); // Menjalankan query
    header("Location: index.php"); // Kembali ke halaman utama
    exit; // Menghentikan proses
}

$stmt = $conn->prepare("SELECT * FROM mahasiswa WHERE id = ?"); // Mengambil data berdasarkan ID
$stmt->bind_param("i", $id); // Memasukkan ID ke query
$stmt->execute(); // Menjalankan query
$mhs = $stmt->get_result()->fetch_assoc(); // Mengambil data mahasiswa
if (!$mhs) die("Data tidak ditemukan"); // Mengecek apakah data tersedia

$prodiList = ['Teknik Komputer', 'Manajemen Informatika', 'Teknik Informatika']; // Daftar pilihan prodi
?>

<!-- Judul halaman -->
<h2>Edit Mahasiswa</h2>

<!-- Form edit mahasiswa -->
<form method="post">
    <p>
        NIM<br>
        <input
            type="text"
            name="nim"
            value="<?= htmlspecialchars($mhs['nim']) ?>"
            required
        >
    </p>

    <p>
        Nama<br>
        <input
            type="text"
            name="nama"
            value="<?= htmlspecialchars($mhs['nama']) ?>"
            required
        >
    </p>

    <p>
        Prodi<br>
        <select name="prodi">
            <?php foreach ($prodiList as $p): ?>
                <option <?= $mhs['prodi'] === $p ? 'selected' : '' ?>>
                    <?= $p ?>
                </option>
            <?php endforeach; ?>
        </select>
    </p>

    <p>
        Email<br>
        <input
            type="email"
            name="email"
            value="<?= htmlspecialchars($mhs['email']) ?>"
        >
    </p>

    <!-- Tombol update dan batal -->
    <button type="submit">Update</button>
    <a href="index.php">Batal</a>
</form>