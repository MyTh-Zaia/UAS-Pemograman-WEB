<?php
require 'koneksi.php';
$id = (int) ($_GET['id'] ?? 0);
$error = '';

$stmt = $conn->prepare("SELECT * FROM jabatan WHERE IDJabatan = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$jabatanData = $stmt->get_result()->fetch_assoc();
if (!$jabatanData) {
    die("Data jabatan tidak ditemukan.");
}

$kode = $jabatanData['KodeJabatan'];
$nama = $jabatanData['jabatan'];
$tunjab = $jabatanData['tunjab'];

if (isset($_SERVER["REQUEST_METHOD"]) && $_SERVER["REQUEST_METHOD"] == "POST") {
    $kode = trim($_POST['KodeJabatan']);
    $nama = trim($_POST['jabatan']);
    $tunjab = trim($_POST['tunjab']);

    if ($kode === '' || $nama === '' || $tunjab === '') {
        $error = "Semua data wajib diisi.";
    } elseif (!is_numeric($tunjab) || $tunjab < 0 || $tunjab > 100) {
        $error = "Tunjangan jabatan harus antara 0 sampai 100.";
    } else {
        $cek = $conn->prepare("SELECT IDJabatan FROM jabatan WHERE KodeJabatan = ? AND IDJabatan <> ?");
        $cek->bind_param("si", $kode, $id);
        $cek->execute();

        if ($cek->get_result()->fetch_assoc()) {
            $error = "Kode jabatan sudah digunakan.";
        } else {
            try {
                $update = $conn->prepare(
                    "UPDATE jabatan SET KodeJabatan = ?, jabatan = ?, tunjab = ? WHERE IDJabatan = ?"
                );
                $update->bind_param("ssdi", $kode, $nama, $tunjab, $id);
                $update->execute();
                header("Location: index.php");
                exit;
            } catch (mysqli_sql_exception $e) {
                $error = $e->getMessage();
            }
        }
    }
}
?>
<h2>Edit Jabatan</h2>

<?php if ($error): ?>
    <p style="color: red"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></p>
<?php endif; ?>

<form method="post">
    <p>
        Kode Jabatan<br>
        <input type="text" name="KodeJabatan" maxlength="50"
            value="<?= htmlspecialchars($kode, ENT_QUOTES, 'UTF-8') ?>" required>
    </p>
    <p>
        Nama Jabatan<br>
        <input type="text" name="jabatan" maxlength="50"
            value="<?= htmlspecialchars($nama, ENT_QUOTES, 'UTF-8') ?>" required>
    </p>
    <p>
        Tunjangan Jabatan (%)<br>
        <input type="number" name="tunjab" min="0" max="100" step="0.01"
            value="<?= htmlspecialchars((string) $tunjab, ENT_QUOTES, 'UTF-8') ?>" required>
    </p>
    <button type="submit">Update</button>
    <a href="index.php">Batal</a>
</form>
