<?php
require '../koneksi.php';

$id = (int) ($_GET['id'] ?? 0);

if ($id > 0) {
    $cek = $conn->prepare('SELECT COUNT(*) FROM proyek WHERE id_pic = ?');
    $cek->bind_param('i', $id);
    $cek->execute();

    if ((int) $cek->get_result()->fetch_row()[0] > 0) {
        die('Anggota tidak dapat dihapus karena masih digunakan sebagai PIC proyek.');
    }

    $stmt = $conn->prepare('DELETE FROM anggota WHERE id_anggota = ?');
    $stmt->bind_param('i', $id);
    $stmt->execute();
}

header('Location: index.php');
exit;
