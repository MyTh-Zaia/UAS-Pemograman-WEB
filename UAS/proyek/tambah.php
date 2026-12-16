<?php
require '../koneksi.php';

$error = '';
$nama = '';
$engine = '';
$platform = '';
$id_pic = '';
$status = 'ide';
$deadline = '';

$platformList = ['PC', 'Android', 'Web', 'Desktop'];
$statusList = ['ide', 'pengembangan', 'testing', 'rilis'];
$anggotaResult = $conn->query(
    "SELECT id_anggota, no_hp, nama_lengkap
     FROM anggota
     WHERE status = 'aktif'
     ORDER BY nama_lengkap ASC"
);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = trim($_POST['nama_proyek'] ?? '');
    $engine = trim($_POST['engine_stack'] ?? '');
    $platform = trim($_POST['platform'] ?? '');
    $id_pic = (int) ($_POST['id_pic'] ?? 0);
    $status = trim($_POST['status'] ?? '');
    $deadline = trim($_POST['deadline'] ?? '');

    if ($nama === '' || $engine === '' || $platform === '' || $id_pic <= 0 || $deadline === '' || $status === '') {
        $error = 'Semua data wajib diisi.';
    } elseif (!in_array($platform, $platformList, true)) {
        $error = 'Platform tidak valid.';
    } elseif (!in_array($status, $statusList, true)) {
        $error = 'Status proyek tidak valid.';
    } else {
        $cekPic = $conn->prepare(
            "SELECT id_anggota FROM anggota WHERE id_anggota = ? AND status = 'aktif'"
        );
        $cekPic->bind_param('i', $id_pic);
        $cekPic->execute();

        if (!$cekPic->get_result()->fetch_assoc()) {
            $error = 'PIC harus berupa anggota aktif.';
        } else {
            try {
                $stmt = $conn->prepare(
                    'INSERT INTO proyek
                    (nama_proyek, engine_stack, platform, id_pic, status, deadline)
                    VALUES (?, ?, ?, ?, ?, ?)'
                );
                $stmt->bind_param('sssiss', $nama, $engine, $platform, $id_pic, $status, $deadline);
                $stmt->execute();

                header('Location: index.php');
                exit;
            } catch (mysqli_sql_exception $e) {
                $error = $e->getMessage();
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Proyek</title>
</head>
<body>
    <h2>Tambah Proyek</h2>

    <?php if ($error): ?>
        <p style="color: red"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></p>
    <?php endif; ?>

    <form method="post">
        <p>
            Nama Proyek<br>
            <input type="text" name="nama_proyek" maxlength="150"
                value="<?= htmlspecialchars($nama, ENT_QUOTES, 'UTF-8') ?>" required>
        </p>
        <p>
            Engine Stack<br>
            <input type="text" name="engine_stack" maxlength="100"
                value="<?= htmlspecialchars($engine, ENT_QUOTES, 'UTF-8') ?>" required>
        </p>
        <p>
            Platform<br>
            <select name="platform" required>
                <option value="">-- Pilih Platform --</option>
                <?php foreach ($platformList as $pilihan): ?>
                    <option value="<?= $pilihan ?>" <?= $platform === $pilihan ? 'selected' : '' ?>>
                        <?= $pilihan ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </p>
        <p>
            PIC<br>
            <select name="id_pic" required>
                <option value="">-- Pilih Anggota --</option>
                <?php while ($anggota = $anggotaResult->fetch_assoc()):
                    $label = $anggota['no_hp'] . ' - ' . $anggota['nama_lengkap'];
                ?>
                    <option value="<?= (int) $anggota['id_anggota'] ?>" <?= $id_pic === (int) $anggota['id_anggota'] ? 'selected' : '' ?>>
                        <?= htmlspecialchars($label, ENT_QUOTES, 'UTF-8') ?>
                    </option>
                <?php endwhile; ?>
            </select>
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
        <p>
            Deadline<br>
            <input type="date" name="deadline"
                value="<?= htmlspecialchars($deadline, ENT_QUOTES, 'UTF-8') ?>" required>
        </p>
        <button type="submit">Simpan</button>
        <a href="index.php">Batal</a>
    </form>
</body>
</html>
