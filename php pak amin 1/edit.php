<?php
include 'config.php';
$id = $_GET['id'];
$data = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM warungmkn WHERE id=$id"));

if (isset($_POST['update'])) {
    $nama = $_POST['nama_menu'];
    $jenis = $_POST['jenis_menu'];
    $harga = $_POST['harga_menu'];
    $stok = $_POST['stok_menu'];

    mysqli_query($conn, "UPDATE warungmkn SET 
        nama_menu='$nama', jenis_menu='$jenis', harga_menu='$harga', stok_menu='$stok' 
        WHERE id=$id");
    header("Location: index.php");
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Edit Menu</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
<h2>Edit Data Menu</h2>
<form method="post">
    <label>Nama Menu:</label>
    <input type="text" name="nama_menu" value="<?= $data['nama_menu']; ?>" required>
    <label>Jenis Menu:</label>
    <input type="text" name="jenis_menu" value="<?= $data['jenis_menu']; ?>" required>
    <label>Harga Menu:</label>
    <input type="number" name="harga_menu" value="<?= $data['harga_menu']; ?>" required>
    <label>Stok Menu:</label>
    <input type="number" name="stok_menu" value="<?= $data['stok_menu']; ?>" required>
    <button type="submit" name="update" class="btn">Update</button>
</form>
<a href="index.php" class="btn-back">Kembali</a>
</body>
</html>
