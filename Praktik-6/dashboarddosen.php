<?php
require 'cek_login.php';

if ($_SESSION['role'] !== 'dosen') {
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Dosen</title>
</head>
<body>
    <header>
        <h1>Dashboard Dosen</h1>
    </header>

    <table width="100%">
        <tr>
            <td width="220" valign="top">
                <nav>
                    <h2>Menu</h2>
                    <ul>
                        <li><a href="dashboarddosen.php">Beranda</a></li>
                        <li><a href="#">Kelola nilai mahasiswa</a></li>
                        <li><a href="#">Kelola jadwal mahasiswa</a></li>
                        <li><a href="#">Absensi mahasiswa</a></li>
                        <li><a href="logout.php">Logout</a></li>
                    </ul>
                </nav>
            </td>

            <td valign="top">
                <main>
                    <section>
                        <h2>Informasi Akun</h2>
                        <table border="1" cellpadding="8" cellspacing="0">
                            <tr>
                                <th align="left">Nama pengguna</th>
                                <td><?= htmlspecialchars($_SESSION['username'], ENT_QUOTES, 'UTF-8') ?></td>
                            </tr>
                            <tr>
                                <th align="left">Login sejak</th>
                                <td><?= htmlspecialchars($_SESSION['waktu_login'] ?? '-', ENT_QUOTES, 'UTF-8') ?></td>
                            </tr>
                            <tr>
                                <th align="left">Role</th>
                                <td>Dosen</td>
                            </tr>
                        </table>
                    </section>

                    <section>
                        <h2>Menu Dosen Politeknik Negeri Medan</h2>
                        <ul>
                            <li>Kelola nilai mahasiswa</li>
                            <li>Kelola jadwal mahasiswa</li>
                            <li>Absensi mahasiswa</li>
                        </ul>
                    </section>
                </main>
            </td>
        </tr>
    </table>
</body>
</html>
