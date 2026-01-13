<?php
include 'config.php';
if (isset($_POST['simpan'])) {
    $nama = $_POST['nama_menu'];
    $jenis = $_POST['jenis_menu'];
    $harga = $_POST['harga_menu'];
    $stok = $_POST['stok_menu'];

    $query = "INSERT INTO warungmkn (nama_menu, jenis_menu, harga_menu, stok_menu)
              VALUES ('$nama', '$jenis', '$harga', '$stok')";
    mysqli_query($conn, $query);
    header("Location: index.php");
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Tambah Menu</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
<h2>Tambah Menu Baru</h2>
<form method="post">
    <label>Nama Menu:</label>
    <input type="text" name="nama_menu" required>
    <label>Jenis Menu:</label>
    <input type="text" name="jenis_menu" required>
    <label>Harga Menu:</label>
    <input type="number" name="harga_menu" required>
    <label>Stok Menu:</label>
    <input type="number" name="stok_menu" required>
    <button type="submit" name="simpan" class="btn">Simpan</button>
</form>
<a href="index.php" class="btn-back">Kembali</a>
</body>
</html>
