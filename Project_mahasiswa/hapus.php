<?php // Memulai PHP
require 'koneksi.php'; // Menghubungkan ke database
$id = (int) ($_GET['id'] ?? 0); // Mengambil ID dari URL

$stmt = $conn->prepare("DELETE FROM mahasiswa WHERE id = ?"); // Menyiapkan query hapus data
$stmt->bind_param("i", $id); // Memasukkan ID ke query
$stmt->execute(); // Menjalankan query hapus
header("Location: index.php"); // Kembali ke halaman utama