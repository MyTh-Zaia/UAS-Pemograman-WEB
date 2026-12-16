<?php
require '../koneksi.php';

$id = (int) ($_GET['id'] ?? 0);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $conn->prepare(
        'UPDATE proyek
         SET nama_proyek = ?, engine_stack = ?, platform = ?, id_pic = ?, status = ?, deadline = ?
         WHERE id_proyek = ?'
    );
    $stmt->bind_param(
        'sssissi',
        $_POST['nama_proyek'],
        $_POST['engine_stack'],
        $_POST['platform'],
        $_POST['id_pic'],
        $_POST['status'],
        $_POST['deadline'],
        $id
    );
    $stmt->execute();

    header('Location: index.php');
    exit;
}

$stmt = $conn->prepare('SELECT * FROM proyek WHERE id_proyek = ?');
$stmt->bind_param('i', $id);
$stmt->execute();
$proyek = $stmt->get_result()->fetch_assoc();

if (!$proyek) {
    die('Data proyek tidak ditemukan.');
}

$platformList = ['PC', 'Android', 'Web', 'Desktop'];
$statusList = ['ide', 'pengembangan', 'testing', 'rilis'];
$anggotaResult = $conn->query(
    "SELECT id_anggota, no_hp, nama_lengkap
     FROM anggota
     WHERE status = 'aktif'
     ORDER BY nama_lengkap ASC"
);
?>

<h2>Edit Proyek</h2>

<form method="post">
    <p>
        Nama Proyek<br>
        <input type="text" name="nama_proyek" maxlength="150"
            value="<?= htmlspecialchars($proyek['nama_proyek'], ENT_QUOTES, 'UTF-8') ?>" required>
    </p>
    <p>
        Engine Stack<br>
        <input type="text" name="engine_stack" maxlength="100"
            value="<?= htmlspecialchars($proyek['engine_stack'], ENT_QUOTES, 'UTF-8') ?>" required>
    </p>
    <p>
        Platform<br>
        <select name="platform" required>
            <?php foreach ($platformList as $pilihan): ?>
                <option value="<?= $pilihan ?>"
                    <?= $proyek['platform'] === $pilihan ? 'selected' : '' ?>>
                    <?= $pilihan ?>
                </option>
            <?php endforeach; ?>
        </select>
    </p>
    <p>
        PIC<br>
        <select name="id_pic" required>
            <?php while ($anggota = $anggotaResult->fetch_assoc()):
                $label = $anggota['no_hp'] . ' - ' . $anggota['nama_lengkap'];
            ?>
                <option value="<?= (int) $anggota['id_anggota'] ?>"
                    <?= (int) $proyek['id_pic'] === (int) $anggota['id_anggota'] ? 'selected' : '' ?>>
                    <?= htmlspecialchars($label, ENT_QUOTES, 'UTF-8') ?>
                </option>
            <?php endwhile; ?>
        </select>
    </p>
    <p>
        Status<br>
        <select name="status" required>
            <?php foreach ($statusList as $pilihan): ?>
                <option value="<?= $pilihan ?>"
                    <?= $proyek['status'] === $pilihan ? 'selected' : '' ?>>
                    <?= ucfirst($pilihan) ?>
                </option>
            <?php endforeach; ?>
        </select>
    </p>
    <p>
        Deadline<br>
        <input type="date" name="deadline"
            value="<?= htmlspecialchars($proyek['deadline'], ENT_QUOTES, 'UTF-8') ?>" required>
    </p>
    <button type="submit">Update</button>
    <a href="index.php">Batal</a>
</form>
