<?php
require 'cek_login.php';

if ($_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin</title>
</head>
<body>
    <header>
        <h1>Dashboard Admin</h1>
    </header>

    <table width="100%">
        <tr>
            <td width="220" valign="top">
                <nav>
                    <h2>Menu</h2>
                    <ul>
                        <li><a href="dashboard_admin.php">Beranda</a></li>
                        <li><a href="#">Kelola pengguna</a></li>
                        <li><a href="#">Kelola data praktikum</a></li>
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
                                <td>Admin</td>
                            </tr>
                        </table>
                    </section>

                    <section>
                        <h2>Menu Admin</h2>
                        <ul>
                            <li>Kelola pengguna</li>
                            <li>Kelola data praktikum</li>
                        </ul>
                    </section>
                </main>
            </td>
        </tr>
    </table>
</body>
</html>
