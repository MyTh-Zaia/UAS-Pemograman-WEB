<?php
require '../koneksi.php';

$error = '';
$no_hp = '';
$nama = '';
$jabatan = '';
$email = '';
$tanggal_bergabung = date('Y-m-d');
$status = 'aktif';

$jabatanList = ['CEO', 'Programmer', 'Artist', 'Writer', 'Composer', 'Tester'];
$statusList = ['aktif', 'nonaktif'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $no_hp = trim($_POST['no_hp'] ?? '');
    $nama = trim($_POST['nama_lengkap'] ?? '');
    $jabatan = trim($_POST['jabatan'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $tanggal_bergabung = trim($_POST['tanggal_bergabung'] ?? '');
    $status = trim($_POST['status'] ?? '');

    if ($no_hp === '' || $nama === '' || $jabatan === '' || $email === '' || $tanggal_bergabung === '' || $status === '') {
        $error = 'Semua data wajib diisi.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Format email gak valid.';
    } elseif (!in_array($jabatan, $jabatanList, true) || !in_array($status, $statusList, true)) {
        $error = 'Jabatan atau status gak valid.';
    } else {
        try {
            $cek = $conn->prepare('SELECT id_anggota FROM anggota WHERE no_hp = ?');
            $cek->bind_param('s', $no_hp);
            $cek->execute();

            if ($cek->get_result()->fetch_assoc()) {
                $error = 'Nomor hp sudah digunakan.';
            } else {
                $stmt = $conn->prepare(
                    'INSERT INTO anggota
                    (no_hp, nama_lengkap, jabatan, email, tanggal_bergabung, status)
                    VALUES (?, ?, ?, ?, ?, ?)'
                );
                $stmt->bind_param('ssssss', $no_hp, $nama, $jabatan, $email, $tanggal_bergabung, $status);
                $stmt->execute();

                header('Location: index.php');
                exit;
            }
        } catch (mysqli_sql_exception $e) {
            $error = $e->getCode() === 1062
                ? 'Nomor hp atau email sudah terdaftar.'
                : $e->getMessage();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Anggota</title>
</head>
<body>
    <h2>Tambah Anggota</h2>

    <?php if ($error): ?>
        <p style="color: red"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></p>
    <?php endif; ?>

    <form method="post">
        <p>
            Nama Lengkap<br>
            <input type="text" name="nama_lengkap" maxlength="100"
                value="<?= htmlspecialchars($nama, ENT_QUOTES, 'UTF-8') ?>" required>
        </p>
        <p>
            Nomor HP<br>
            <input type="text" name="no_hp" maxlength="20"
                value="<?= htmlspecialchars($no_hp, ENT_QUOTES, 'UTF-8') ?>" required>
        </p>
        <p>
            Jabatan<br>
            <select name="jabatan" required>
                <option value="">-- Pilih Jabatan --</option>
                <?php foreach ($jabatanList as $pilihan): ?>
                    <option value="<?= $pilihan ?>" <?= $jabatan === $pilihan ? 'selected' : '' ?>>
                        <?= $pilihan ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </p>
        <p>
            Email<br>
            <input type="email" name="email" maxlength="100"
                value="<?= htmlspecialchars($email, ENT_QUOTES, 'UTF-8') ?>" required>
        </p>
        <p>
            Tanggal Bergabung<br>
            <input type="date" name="tanggal_bergabung"
                value="<?= htmlspecialchars($tanggal_bergabung, ENT_QUOTES, 'UTF-8') ?>" required>
        </p>
        <p>
            Status<br>
            <select name="status" required>
                <?php foreach ($statusList as $pilihan): ?>
                    <option value="<?= $pilihan ?>" <?= $status === $pilihan ? 'selected' : '' ?>>
                        <?= ucfirst($pilihan) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </p>
        <button type="submit">Simpan</button>
        <a href="index.php">Batal</a>
    </form>
</body>
</html>
