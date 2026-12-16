<?php
require '../koneksi.php';

$id = (int) ($_GET['id'] ?? 0);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $conn->prepare(
        'UPDATE anggota
         SET no_hp = ?, nama_lengkap = ?, jabatan = ?, email = ?, tanggal_bergabung = ?, status = ?
         WHERE id_anggota = ?'
    );
    $stmt->bind_param(
        'ssssssi',
        $_POST['no_hp'],
        $_POST['nama_lengkap'],
        $_POST['jabatan'],
        $_POST['email'],
        $_POST['tanggal_bergabung'],
        $_POST['status'],
        $id
    );
    $stmt->execute();

    header('Location: index.php');
    exit;
}

$stmt = $conn->prepare('SELECT * FROM anggota WHERE id_anggota = ?');
$stmt->bind_param('i', $id);
$stmt->execute();
$anggota = $stmt->get_result()->fetch_assoc();

if (!$anggota) {
    die('Data anggota tidak ditemukan.');
}

$jabatanList = ['CEO', 'Programmer', 'Artist', 'Writer', 'Composer', 'Tester'];
$statusList = ['aktif', 'nonaktif'];
?>

<h2>Edit Anggota</h2>

<form method="post">
    <p>
        No. HP<br>
        <input type="text" name="no_hp" maxlength="20"
            value="<?= htmlspecialchars($anggota['no_hp'], ENT_QUOTES, 'UTF-8') ?>" required>
    </p>
    <p>
        Nama Lengkap<br>
        <input type="text" name="nama_lengkap" maxlength="100"
            value="<?= htmlspecialchars($anggota['nama_lengkap'], ENT_QUOTES, 'UTF-8') ?>" required>
    </p>
    <p>
        Jabatan<br>
        <select name="jabatan" required>
            <?php foreach ($jabatanList as $pilihan): ?>
                <option value="<?= $pilihan ?>"
                    <?= $anggota['jabatan'] === $pilihan ? 'selected' : '' ?>>
                    <?= $pilihan ?>
                </option>
            <?php endforeach; ?>
        </select>
    </p>
    <p>
        Email<br>
        <input type="email" name="email" maxlength="100"
            value="<?= htmlspecialchars($anggota['email'], ENT_QUOTES, 'UTF-8') ?>" required>
    </p>
    <p>
        Tanggal Bergabung<br>
        <input type="date" name="tanggal_bergabung"
            value="<?= htmlspecialchars($anggota['tanggal_bergabung'], ENT_QUOTES, 'UTF-8') ?>" required>
    </p>
    <p>
        Status<br>
        <select name="status" required>
            <?php foreach ($statusList as $pilihan): ?>
                <option value="<?= $pilihan ?>"
                    <?= $anggota['status'] === $pilihan ? 'selected' : '' ?>>
                    <?= ucfirst($pilihan) ?>
                </option>
            <?php endforeach; ?>
        </select>
    </p>
    <button type="submit">Update</button>
    <a href="index.php">Batal</a>
</form>
