<?php
session_start();
require_once 'koneksi.php';
require_once 'log_helper.php';

// Jika sudah login, arahkan langsung
if (isset($_SESSION['role'])) {
    header("Location: dashboard.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    $stmt = $conn->prepare("SELECT * FROM users WHERE username = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {

        $row = $result->fetch_assoc();

        if (password_verify($password, $row['password'])) {

            // Session utama
            $_SESSION['username']     = $row['username'];
            $_SESSION['role']         = $row['role'];
            $_SESSION['nama_lengkap'] = $row['nama_lengkap'] ?? $row['username'];
            $_SESSION['photo']        = $row['photo'] ?? 'default.png';

            catatLog($conn, "Login sebagai {$row['role']}", "auth_check.php");

        } else {
            $error = "Password salah!";
        }

    } else {
        $error = "Username tidak ditemukan!";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Login Monitoring Teknisi</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
.toggle-password {
    position: absolute;
    right: 15px;
    top: 30px;
    cursor: pointer;
}
</style>
</head>

<body class="bg-light d-flex justify-content-center align-items-center vh-100">

<div class="card p-4 shadow" style="width: 350px;">
    <h4 class="text-center mb-3">🔐 Login</h4>

    <?php if (isset($error)) : ?>
        <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form method="POST">
        <div class="mb-3">
            <label>Username</label>
            <input type="text" name="username" class="form-control" required autofocus>
        </div>

        <div class="mb-3 position-relative">
            <label>Password</label>
            <input type="password" id="password" name="password" class="form-control" required>
            <span class="toggle-password" onclick="togglePassword()">👁️</span>
        </div>

        <button class="btn btn-primary w-100" type="submit">Masuk</button>

        <!-- LINK REGISTER HANYA UNTUK SUPER ADMIN -->
        <?php if (!isset($_SESSION['role']) || $_SESSION['role'] === 'super_admin'): ?>
        <div class="text-center mt-3">
            <a href="register.php">Belum punya akun? Daftar</a>
        </div>
        <?php endif; ?>
    </form>
</div>

<script>
function togglePassword() {
    const input = document.getElementById('password');
    input.type = input.type === 'password' ? 'text' : 'password';
}
</script>

</body>
</html>
