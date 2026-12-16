<?php //Memulai php
require 'koneksi.php'; // Memanggil file koneksi.php untuk koneksi ke database
$error = ''; //untuk pesan error

if ($_SERVER["REQUEST_METHOD"] == "POST") { // kalau form dikirim dengan metode POST
    $nim = trim($_POST['nim']); // Mengambil nilai NIM dari form dan menghapus spasi di depan dan belakang
    $nama = trim($_POST['nama']); // Mengambil nilai nama dari form dan menghapus spasi di depan dan belakang
    $prodi = trim($_POST['prodi']); // Mengambil nilai prodi dari form dan menghapus spasi di depan dan belakang
    $email = trim($_POST['email']);// Mengambil nilai email dari form dan menghapus spasi di depan dan belakang

    if ($nim === '' || $nama === '' || $prodi === '' ) { //kalau NIM, nama, atau prodi kosong
        $error = "NIM, nama, dan prodi wajib diisi."; // menampilkan pesan error wajib di isi
    } else { // kalok semua field sudah diisi
        try { // mencoba untuk menambahkan data ke database
            $stmt = $conn->prepare("INSERT INTO mahasiswa (nim, nama, prodi, email) VALUES (?, ?, ?, ?)"); // menyiapkan query untuk menambahkan data mahasiswa
            $stmt->bind_param("ssss", $nim, $nama, $prodi, $email); // mengikat parameter ke query
            $stmt->execute(); // menjalankan query
            header("Location: index.php"); // mengarahkan ke halaman index.php setelah berhasil menambahkan data
            exit; // keluar dari script
        } catch (mysqli_sql_exception $e) { //kalok ada error saat menambahkan data ke database
            $error = ($e->getCode() === 1062) ? "NIM sudah terdaftar." : $e->getMessage(); // menampilkan pesan error kalok NIM sudah terdaftar
        }
    }
}
?>
<!-- Judul halaman -->
<h2>Tambah Mahasiswa</h2>

<!-- Pesan error -->
<?php if ($error): ?>
    <p style="color: red"><?= $error ?></p>
<?php endif; ?>

<!-- Form tambah mahasiswa -->
<form method="post">
    <p>
        NIM<br>
        <input type="text" name="nim" required>
    </p>

    <p>
        Nama<br>
        <input type="text" name="nama" required>
    </p>

    <p>
        Prodi<br>
        <select name="prodi" required>
            <option value="">-- Pilih --</option>
            <option>Teknik Komputer</option>
            <option>Manajemen Informatika</option>
            <option>Teknik Informatika</option>
        </select>
    </p>

    <p>
        Email<br>
        <input type="email" name="email">
    </p>

    <!-- Tombol simpan dan batal -->
    <button type="submit">Simpan</button>
    <a href="index.php">Batal</a>
</form>