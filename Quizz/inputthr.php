<?php
require 'koneksi.php';
$error = '';
$jabatanList = $conn->query("SELECT IDJabatan, KodeJabatan, jabatan FROM jabatan ORDER BY jabatan");

if (isset($_SERVER["REQUEST_METHOD"]) && $_SERVER["REQUEST_METHOD"] == "POST") {
    $tahun = trim($_POST['tahun']);
    $nama = trim($_POST['nama_pegawai']);
    $nip = trim($_POST['nip']);
    $tglMasukKerja = trim($_POST['tgl_masuk_kerja']);
    $golongan = trim($_POST['golongan']);
    $status = trim($_POST['status_pernikahan']);
    $jumlahAnak = trim($_POST['jumlah_anak']);
    $idJabatan = trim($_POST['id_jabatan']);

    if ($tahun === '' || $nama === '' || $nip === '' || $tglMasukKerja === '' || $golongan === '' || $status === '' || $idJabatan === '') {
        $error = "Semua data wajib diisi.";
    } elseif ($tglMasukKerja > date('Y-m-d')) {
        $error = "Tanggal masuk kerja tidak boleh di masa depan.";
    } elseif (!in_array($golongan, ['1', '2', '3', '4'], true)) {
        $error = "GOL harus dipilih antara 1 sampai 4.";
    } elseif (!in_array($status, ['Menikah', 'Tidak'], true)) {
        $error = "Status harus Menikah atau Tidak.";
    } elseif (!ctype_digit($tahun) || (int) $tahun < 1901 || (int) $tahun > 2155) {
        $error = "Tahun tidak valid.";
    } elseif (!ctype_digit($jumlahAnak) || (int) $jumlahAnak > 255) {
        $error = "Jumlah anak tidak valid.";
    } elseif (!ctype_digit($idJabatan)) {
        $error = "Jabatan harus dipilih.";
    } else {
        try {
            $stmt = $conn->prepare(
                "INSERT INTO thr (tahun, nama_pegawai, nip, tgl_masuk_kerja, golongan, status_pernikahan, jumlah_anak, id_jabatan)
                 VALUES (?, ?, ?, ?, ?, ?, ?, ?)"
            );
            $stmt->bind_param(
                "isssisii",
                $tahun,
                $nama,
                $nip,
                $tglMasukKerja,
                $golongan,
                $status,
                $jumlahAnak,
                $idJabatan
            );
            $stmt->execute();
            header("Location: index.php#data-thr");
            exit;
        } catch (mysqli_sql_exception $e) {
            $error = ($e->getCode() === 1062) ? "NIP sudah terdaftar untuk tahun ini." : $e->getMessage();
        }
    }
}
?>
<h2>Tambah Data THR</h2>

<?php if ($error): ?>
    <p style="color: red"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></p>
<?php endif; ?>

<form method="post">
    <p>
        Tahun<br>
        <input type="number" name="tahun" min="1901" max="2155" required>
    </p>

    <p>
        Nama Pegawai<br>
        <input type="text" name="nama_pegawai" maxlength="100" required>
    </p>

    <p>
        NIP<br>
        <input type="text" name="nip" maxlength="30" required>
    </p>

    <p>
        Tanggal Masuk Kerja<br>
        <input type="date" name="tgl_masuk_kerja" max="<?= date('Y-m-d') ?>" required>
    </p>

    <p>
        GOL<br>
        <select name="golongan" required>
            <option value="">-- Pilih --</option>
            <option value="1">1</option>
            <option value="2">2</option>
            <option value="3">3</option>
            <option value="4">4</option>
        </select>
    </p>

    <p>
        Status Pernikahan<br>
        <select name="status_pernikahan" required>
            <option value="">-- Pilih --</option>
            <option value="Menikah">Menikah</option>
            <option value="Tidak">Tidak</option>
        </select>
    </p>

    <p>
        Jumlah Anak<br>
        <input type="number" name="jumlah_anak" min="0" max="255" value="0" required>
    </p>

    <p>
        Jabatan<br>
        <select name="id_jabatan" required>
            <option value="">-- Pilih --</option>
            <?php while ($jabatan = $jabatanList->fetch_assoc()): ?>
                <option value="<?= htmlspecialchars($jabatan['IDJabatan'], ENT_QUOTES, 'UTF-8') ?>">
                    <?= htmlspecialchars($jabatan['KodeJabatan'] . ' - ' . $jabatan['jabatan'], ENT_QUOTES, 'UTF-8') ?>
                </option>
            <?php endwhile; ?>
        </select>
    </p>

    <button type="submit">Simpan</button>
    <a href="index.php">Batal</a>
</form>
