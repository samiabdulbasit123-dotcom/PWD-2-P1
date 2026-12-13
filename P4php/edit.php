<?php
require_once "koneksi.php";
require_once "auth.php";
wajib_login();


$id = isset($_GET["id"]) ? (int) $_GET["id"] : 0;
if ($id <= 0) {
    header("Location: index.php");
    exit;
}

$pesan = "";

// Ambil data buku berdasarkan ID
$stmt = mysqli_prepare($conn, "SELECT id, judul, penulis, edisi, stok FROM buku WHERE id = ?");
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$buku = mysqli_fetch_assoc($result);
mysqli_stmt_close($stmt);

if (!$buku) {
    header("Location: index.php");
    exit;
}

// UPDATE: Simpan perubahan edisi dan stok
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["update_buku"])) {
    $edisi = trim($_POST["edisi"]);
    $stok  = (int) $_POST["stok"];

    if ($edisi !== "" && $stok >= 0) {
        $stmtUpdate = mysqli_prepare($conn, "UPDATE buku SET edisi = ?, stok = ? WHERE id = ?");
        mysqli_stmt_bind_param($stmtUpdate, "sii", $edisi, $stok, $id);

        if (mysqli_stmt_execute($stmtUpdate)) {
            header("Location: index.php?status=diupdate");
            exit;
        } else {
            $pesan = "Gagal memperbarui data buku.";
        }
        mysqli_stmt_close($stmtUpdate);
    } else {
        $pesan = "Edisi tidak boleh kosong dan stok minimal 0.";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Stok / Edisi Buku</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 600px; margin: 30px auto; padding: 0 15px; }
        .form-group { margin-bottom: 12px; }
        label { display: block; font-weight: bold; margin-bottom: 4px; }
        input[type="text"], input[type="number"] { width: 100%; padding: 8px; box-sizing: border-box; }
        input[readonly] { background: #eee; }
        button { padding: 8px 14px; cursor: pointer; background: #1d63b8; color: #fff; border: none; border-radius: 4px; }
        .back { margin-left: 10px; text-decoration: none; }
        .error { padding: 10px; background: #fce8e6; color: #c5221f; border-radius: 4px; margin-bottom: 15px; }
    </style>
</head>
<body>

    <h1>Update Stok / Edisi Buku</h1>

    <?php if ($pesan !== ""): ?>
        <div class="error"><?= htmlspecialchars($pesan) ?></div>
    <?php endif; ?>

    <form method="POST" action="">
        <div class="form-group">
            <label>Judul Buku</label>
            <input type="text" value="<?= htmlspecialchars($buku["judul"]) ?>" readonly>
        </div>
        <div class="form-group">
            <label>Penulis</label>
            <input type="text" value="<?= htmlspecialchars($buku["penulis"]) ?>" readonly>
        </div>
        <div class="form-group">
            <label for="edisi">Edisi Buku</label>
            <input type="text" id="edisi" name="edisi" required value="<?= htmlspecialchars($buku["edisi"]) ?>">
        </div>
        <div class="form-group">
            <label for="stok">Jumlah Stok</label>
            <input type="number" id="stok" name="stok" min="0" required value="<?= (int) $buku["stok"] ?>">
        </div>
        <button type="submit" name="update_buku">Simpan Perubahan</button>
        <a href="index.php" class="back">Kembali</a>
    </form>

</body>
</html>