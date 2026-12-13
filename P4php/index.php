<?php
require_once "koneksi.php";
require_once "auth.php";
wajib_login();

$pesan = "";

// CREATE: Tambah buku baru
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["tambah_buku"])) {
    $judul = trim($_POST["judul"]);
    $penulis = trim($_POST["penulis"]);
    $edisi = trim($_POST["edisi"]);
    $stok = (int) $_POST["stok"];

    if ($judul !== "" && $penulis !== "" && $edisi !== "" && $stok >= 0) {
        $stmt = mysqli_prepare($conn, "INSERT INTO buku (judul, penulis, edisi, stok) VALUES (?, ?, ?, ?)");
        mysqli_stmt_bind_param($stmt, "sssi", $judul, $penulis, $edisi, $stok);

        if (mysqli_stmt_execute($stmt)) {
            header("Location: index.php?status=ditambah");
            exit;
        } else {
            $pesan = "Gagal menambahkan buku.";
        }
        mysqli_stmt_close($stmt);
    } else {
        $pesan = "Mohon isi semua field dengan benar (stok minimal 0).";
    }
}

// READ: Ambil semua data buku
$result = mysqli_query($conn, "SELECT * FROM buku ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Perpustakaan - CRUD Buku</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 900px;
            margin: 30px auto;
            padding: 0 15px;
        }

        h1,
        h2 {
            color: #222;
        }

        form {
            background: #f7f7f7;
            padding: 15px;
            border-radius: 6px;
            margin-bottom: 25px;
        }

        .form-group {
            margin-bottom: 10px;
        }

        label {
            display: block;
            font-weight: bold;
            margin-bottom: 4px;
        }

        input[type="text"],
        input[type="number"] {
            width: 100%;
            padding: 8px;
            box-sizing: border-box;
        }

        button {
            padding: 8px 14px;
            cursor: pointer;
            background: #1d63b8;
            color: #fff;
            border: none;
            border-radius: 4px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }

        th,
        td {
            border: 1px solid #ddd;
            padding: 10px;
            text-align: left;
        }

        th {
            background: #efefef;
        }

        .aksi a {
            margin-right: 8px;
            text-decoration: none;
        }

        .alert {
            padding: 10px;
            background: #e6f4ea;
            color: #137333;
            border-radius: 4px;
            margin-bottom: 15px;
        }

        .error {
            padding: 10px;
            background: #fce8e6;
            color: #c5221f;
            border-radius: 4px;
            margin-bottom: 15px;
        }
    </style>
</head>

<body>

    <h1>Sistem Manajemen Buku Perpustakaan</h1>
    <p>
        Halo, <strong><?= htmlspecialchars($_SESSION["user_nama"]) ?></strong> |
        <a href="logout.php">Logout</a>
    </p>
   

    <?php if (isset($_GET["status"])): ?>
        <div class="alert">
            <?php
            if ($_GET["status"] === "ditambah")
                echo "Buku baru berhasil ditambahkan.";
            elseif ($_GET["status"] === "diupdate")
                echo "Data stok / edisi buku berhasil diperbarui.";
            elseif ($_GET["status"] === "dihapus")
                echo "Buku berhasil dihapus.";
            ?>
        </div>
    <?php endif; ?>

    <?php if ($pesan !== ""): ?>
        <div class="error"><?= htmlspecialchars($pesan) ?></div>
    <?php endif; ?>

    <h2>Tambah Buku Baru</h2>
    <form method="POST" action="">
        <div class="form-group">
            <label for="judul">Judul Buku</label>
            <input type="text" id="judul" name="judul" required placeholder="Contoh: Pemrograman Web PHP">
        </div>
        <div class="form-group">
            <label for="penulis">Penulis</label>
            <input type="text" id="penulis" name="penulis" required placeholder="Contoh: Budi Santoso">
        </div>
        <div class="form-group">
            <label for="edisi">Edisi</label>
            <input type="text" id="edisi" name="edisi" required placeholder="Contoh: Edisi Revisi 2">
        </div>
        <div class="form-group">
            <label for="stok">Jumlah Stok</label>
            <input type="number" id="stok" name="stok" min="0" required value="1">
        </div>
        <button type="submit" name="tambah_buku">Simpan Buku</button>
    </form>

    <h2>Daftar Buku</h2>
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Judul</th>
                <th>Penulis</th>
                <th>Edisi</th>
                <th>Stok</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php if (mysqli_num_rows($result) > 0): ?>
                <?php $no = 1; ?>
                <?php while ($row = mysqli_fetch_assoc($result)): ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td><?= htmlspecialchars($row["judul"]) ?></td>
                        <td><?= htmlspecialchars($row["penulis"]) ?></td>
                        <td><?= htmlspecialchars($row["edisi"]) ?></td>
                        <td><?= (int) $row["stok"] ?></td>
                        <td class="aksi">
                            <a href="edit.php?id=<?= (int) $row["id"] ?>">Edit Stok/Edisi</a>
                            <a href="hapus.php?id=<?= (int) $row["id"] ?>"
                                onclick="return confirm('Yakin ingin menghapus buku ini?')">Hapus</a>
                        </td>
                    </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr>
                    <td colspan="6" style="text-align: center;">Belum ada data buku.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>

</body>

</html>