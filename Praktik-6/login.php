<?php
session_start();


$_SESSION['kunjungan_login'] = ($_SESSION['kunjungan_login'] ?? 0) + 1;

$users = [
    'admin' => [
        'password' => password_hash('admin123', PASSWORD_DEFAULT),
        'role' => 'admin'
    ],
    'Matius remon' => [
        'password' => password_hash('mahasiswa123', PASSWORD_DEFAULT),
        'role' => 'mahasiswa'
    ],
    'Dosen' => [
        'password' => password_hash('dosen123', PASSWORD_DEFAULT),
        'role' => 'dosen'
    ]
];

$error = "";


if(isset($_SESSION['username'])) {
    if ($_SESSION['role'] === 'admin') {
        header("Location: dashboard_admin.php");
    } elseif ($_SESSION['role'] === 'mahasiswa') {
        header("Location: dashboard_mahasiswa.php");
    } elseif ($_SESSION['role'] === 'dosen') {
        header("Location: dashboarddosen.php");
    }
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if (isset($users[$username]) && password_verify($password, $users[$username]['password'])) {
        session_regenerate_id(true);
        $_SESSION['username'] = $username;
        $_SESSION['role'] = $users[$username]['role'];
        $_SESSION['waktu_login'] = date("d-m-Y H:i:s");

        if (!empty($_POST['ingat'])) {
            setcookie('last_user', $username, time() + (7 * 24 * 60 * 60));
        }

        if ($_SESSION['role'] === 'admin') {
            header("Location: dashboard_admin.php");
        } elseif ($_SESSION['role'] === 'mahasiswa') {
            header("Location: dashboard_mahasiswa.php");
        } elseif ($_SESSION['role'] === 'dosen') {
            header("Location: dashboarddosen.php");
        }
        exit();
    } else {
        $error = "Username atau password salah.";
    }
}

$last_user = htmlspecialchars($_COOKIE['last_user'] ?? '', ENT_QUOTES, 'UTF-8');
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Sistem</title>
</head>
<body>
    <header>
        <h1>Sistem Login Praktikum PHP</h1>
    </header>

    <main>
        <section>
            <h2>Login</h2>

            <p>Halaman ini sudah dikunjungi <?= $_SESSION['kunjungan_login'] ?> kali pada sesi ini.</p>

            <?php if ($error): ?>
                <p><strong><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></strong></p>
            <?php endif; ?>

            <form method="POST" action="login.php">
                <p>
                    <label for="username">Username</label><br>
                    <input type="text" id="username" name="username"
                           value="<?= $last_user ?>" required>
                </p>

                <p>
                    <label for="password">Password</label><br>
                    <input type="password" id="password" name="password" required>
                </p>

                <p>
                    <input type="checkbox" id="ingat" name="ingat" value="1">
                    <label for="ingat">Ingat username saya</label>
                </p>

                <p>
                    <input type="submit" value="Login">
                </p>
            </form>
        </section>
    </main>
</body>
</html>