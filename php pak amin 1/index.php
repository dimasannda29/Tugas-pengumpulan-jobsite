<?php
include 'config.php';
$result = mysqli_query($conn, "SELECT * FROM warungmkn");
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Data Menu Warung Makan</title>
<link rel="stylesheet" href="style.css">
<script src="script.js"></script>
</head>
<body>
<h2>Daftar Menu Warung Makan</h2>
<a href="tambah.php" class="btn">+ Tambah Menu</a>
<table>
    <tr>
        <th>No</th>
        <th>Nama Menu</th>
        <th>Jenis</th>
        <th>Harga</th>
        <th>Stok</th>
        <th>Aksi</th>
    </tr>
    <?php
    $no = 1;
    while ($row = mysqli_fetch_assoc($result)) {
        echo "<tr>
            <td>$no</td>
            <td>{$row['nama_menu']}</td>
            <td>{$row['jenis_menu']}</td>
            <td>Rp " . number_format($row['harga_menu'], 0, ',', '.') . "</td>
            <td>{$row['stok_menu']}</td>
            <td>
                <a href='edit.php?id={$row['id']}' class='btn-edit'>Edit</a> 
                <a href='hapus.php?id={$row['id']}' onclick='return confirmDelete()' class='btn-delete'>Hapus</a>
            </td>
        </tr>";
        $no++;
    }
    ?>
</table>
</body>
</html>
