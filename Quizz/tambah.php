<?php
require 'koneksi.php';
$error = '';

if (isset($_SERVER["REQUEST_METHOD"]) && $_SERVER["REQUEST_METHOD"] == "POST") {
    $kode = trim($_POST['KodeJabatan']);
    $nama = trim($_POST['jabatan']);
    $tunjab = trim($_POST['tunjab']);

    if ($kode === '' || $nama === '' || $tunjab === '') {
        $error = "Semua data wajib diisi.";
    } elseif (!is_numeric($tunjab) || $tunjab < 0 || $tunjab > 100) {
        $error = "Tunjangan jabatan harus antara 0 sampai 100.";
    } else {
        $cek = $conn->prepare("SELECT IDJabatan FROM jabatan WHERE KodeJabatan = ?");
        $cek->bind_param("s", $kode);
        $cek->execute();

        if ($cek->get_result()->fetch_assoc()) {
            $error = "Kode jabatan sudah digunakan.";
        } else {
            try {
                $stmt = $conn->prepare("INSERT INTO jabatan (KodeJabatan, jabatan, tunjab) VALUES (?, ?, ?)");
                $stmt->bind_param("ssd", $kode, $nama, $tunjab);
                $stmt->execute();
                header("Location: index.php");
                exit;
            } catch (mysqli_sql_exception $e) {
                $error = $e->getMessage();
            }
        }
    }
}
?>
<h2>Tambah Jabatan</h2>

<?php if ($error): ?>
    <p style="color: red"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></p>
<?php endif; ?>

<form method="post">
    <p>
        Kode Jabatan<br>
        <input type="text" name="KodeJabatan" maxlength="50" required>
    </p>
    <p>
        Nama Jabatan<br>
        <input type="text" name="jabatan" maxlength="50" required>
    </p>
    <p>
        Tunjangan Jabatan (%)<br>
        <input type="number" name="tunjab" min="0" max="100" step="0.01" required>
    </p>
    <button type="submit">Simpan</button>
    <a href="index.php">Batal</a>
</form>
