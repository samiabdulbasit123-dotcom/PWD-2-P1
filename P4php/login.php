<?php
require_once "koneksi.php";
require_once "auth.php";

if (!empty($_SESSION["user_id"])) {
    header("Location: index.php");
    exit;
}

$pesan = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email    = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";

    if ($email === "" || $password === "") {
        $pesan = "Email dan password wajib diisi.";
    } else {
        $stmt = mysqli_prepare($conn, "SELECT id, nama, email, password FROM users WHERE email = ? LIMIT 1");
        mysqli_stmt_bind_param($stmt, "s", $email);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        $user = mysqli_fetch_assoc($result);
        mysqli_stmt_close($stmt);

        if ($user && password_verify($password, $user["password"])) {
            session_regenerate_id(true);
            $_SESSION["user_id"]   = (int) $user["id"];
            $_SESSION["user_nama"] = $user["nama"];
            $_SESSION["user_email"]= $user["email"];

            header("Location: index.php");
            exit;
        } else {
            $pesan = "Email atau password salah.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 420px; margin: 40px auto; padding: 0 15px; }
        .form-group { margin-bottom: 12px; }
        label { display: block; font-weight: bold; margin-bottom: 4px; }
        input { width: 100%; padding: 8px; box-sizing: border-box; }
        button { width: 100%; padding: 10px; background: #1d63b8; color: #fff; border: none; border-radius: 4px; cursor: pointer; }
        .alert { padding: 10px; background: #e6f4ea; color: #137333; border-radius: 4px; margin-bottom: 15px; }
        .error { padding: 10px; background: #fce8e6; color: #c5221f; border-radius: 4px; margin-bottom: 15px; }
        .link { margin-top: 12px; text-align: center; }
    </style>
</head>
<body>
    <h1>Login</h1>

    <?php if (isset($_GET["status"]) && $_GET["status"] === "terdaftar"): ?>
        <div class="alert">Registrasi berhasil! Silakan login.</div>
    <?php elseif (isset($_GET["status"]) && $_GET["status"] === "logout"): ?>
        <div class="alert">Anda telah logout.</div>
    <?php endif; ?>

    <?php if ($pesan !== ""): ?>
        <div class="error"><?= htmlspecialchars($pesan) ?></div>
    <?php endif; ?>

    <form method="POST" action="">
        <div class="form-group">
            <label for="email">Email</label>
            <input type="email" id="email" name="email" required value="<?= htmlspecialchars($_POST["email"] ?? "") ?>">
        </div>
        <div class="form-group">
            <label for="password">Password</label>
            <input type="password" id="password" name="password" required>
        </div>
        <button type="submit">Login</button>
    </form>

    <div class="link">
        Belum punya akun? <a href="register.php">Daftar di sini</a>
    </div>
</body>
</html>