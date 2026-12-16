<?php
require 'koneksi.php';
$id = (int) ($_GET['id'] ?? 0);

if ($id > 0) {
    $stmt = $conn->prepare("DELETE FROM thr WHERE id_thr = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
}

header("Location: index.php#data-thr");
exit;
