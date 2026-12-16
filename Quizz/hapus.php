<?php
require 'koneksi.php';
$id = (int) ($_GET['id'] ?? 0);

if ($id > 0) {
    $cek = $conn->prepare("SELECT COUNT(*) FROM thr WHERE id_jabatan = ?");
    $cek->bind_param("i", $id);
    $cek->execute();

    if ((int) $cek->get_result()->fetch_row()[0] > 0) {
        die("Jabatan tidak dapat dihapus karena masih digunakan data THR.");
    }

    $stmt = $conn->prepare("DELETE FROM jabatan WHERE IDJabatan = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
}

header("Location: index.php");
exit;
