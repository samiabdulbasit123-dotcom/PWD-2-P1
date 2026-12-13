<?php
require_once "koneksi.php";
require_once "auth.php";

if (!empty($_SESSION["user_id"])) {
    header("Location: index.php");
    exit;
}

$pesan = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nama     = trim($_POST["nama"] ?? "");
    $email    = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";

    if ($nama === "" || $email === "" || $password === "") {
        $pesan = "Semua field wajib diisi.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $pesan = "Format email tidak valid.";
    } elseif (strlen($password) < 6) {
        $pesan = "Password minimal 6 karakter.";
    } else {
        // Cek email sudah terdaftar atau belum
        $stmtCek = mysqli_prepare($conn, "SELECT id FROM users WHERE email = ? LIMIT 1");
        mysqli_stmt_bind_param($stmtCek, "s", $email);
        mysqli_stmt_execute($stmtCek);
        $resCek = mysqli_stmt_get_result($stmtCek);

        if (mysqli_num_rows($resCek) > 0) {
            $pesan = "Email sudah terdaftar. Silakan login.";
        } else {
            $passwordHash = password_hash($password, PASSWORD_DEFAULT);
            $stmtInsert = mysqli_prepare($conn, "INSERT INTO users (nama, email, password) VALUES (?, ?, ?)");
            mysqli_stmt_bind_param($stmtInsert, "sss", $nama, $email, $passwordHash);

            if (mysqli_stmt_execute($stmtInsert)) {
                header("Location: login.php?status=terdaftar");
                exit;
            } else {
                $pesan = "Registrasi gagal. Coba lagi.";
            }
            mysqli_stmt_close($stmtInsert);
        }
        mysqli_stmt_close($stmtCek);
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register Akun</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 420px; margin: 40px auto; padding: 0 15px; }
        .form-group { margin-bottom: 12px; }
        label { display: block; font-weight: bold; margin-bottom: 4px; }
        input { width: 100%; padding: 8px; box-sizing: border-box; }
        button { width: 100%; padding: 10px; background: #1d63b8; color: #fff; border: none; border-radius: 4px; cursor: pointer; }
        .error { padding: 10px; background: #fce8e6; color: #c5221f; border-radius: 4px; margin-bottom: 15px; }
        .link { margin-top: 12px; text-align: center; }
    </style>
</head>
<body>
    <h1>Daftar Akun</h1>

    <?php if ($pesan !== ""): ?>
        <div class="error"><?= htmlspecialchars($pesan) ?></div>
    <?php endif; ?>

    <form method="POST" action="">
        <div class="form-group">
            <label for="nama">Nama Lengkap</label>
            <input type="text" id="nama" name="nama" required value="<?= htmlspecialchars($_POST["nama"] ?? "") ?>">
        </div>
        <div class="form-group">
            <label for="email">Email</label>
            <input type="email" id="email" name="email" required value="<?= htmlspecialchars($_POST["email"] ?? "") ?>">
        </div>
        <div class="form-group">
            <label for="password">Password (min. 6 karakter)</label>
            <input type="password" id="password" name="password" required>
        </div>
        <button type="submit">Register</button>
    </form>

    <div class="link">
        Sudah punya akun? <a href="login.php">Login di sini</a>
    </div>
</body>
</html>