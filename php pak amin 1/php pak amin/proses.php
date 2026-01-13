<?php
// Koneksi ke database
$host = 'localhost';
$username = 'root';
$password = '';
$database = 'warung_makan';

$conn = mysqli_connect($host, $username, $password, $database);

if (!$conn) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}

// Handle Create (Insert)
if(isset($_POST['create'])) {
    $nama_menu = mysqli_real_escape_string($conn, $_POST['nama_menu']);
    $jenis_menu = mysqli_real_escape_string($conn, $_POST['jenis_menu']);
    $harga_menu = mysqli_real_escape_string($conn, $_POST['harga_menu']);
    
    $query = "INSERT INTO menu (nama_menu, jenis_menu, harga_menu) 
              VALUES ('$nama_menu', '$jenis_menu', '$harga_menu')";
    
    if(mysqli_query($conn, $query)) {
        header("Location: index.php?success=create");
        exit();
    } else {
        echo "Error: " . $query . "<br>" . mysqli_error($conn);
    }
}

// Handle Update
if(isset($_POST['update'])) {
    $id = mysqli_real_escape_string($conn, $_POST['id']);
    $nama_menu = mysqli_real_escape_string($conn, $_POST['nama_menu']);
    $jenis_menu = mysqli_real_escape_string($conn, $_POST['jenis_menu']);
    $harga_menu = mysqli_real_escape_string($conn, $_POST['harga_menu']);
    
    $query = "UPDATE menu SET 
              nama_menu = '$nama_menu', 
              jenis_menu = '$jenis_menu', 
              harga_menu = '$harga_menu' 
              WHERE id = $id";
    
    if(mysqli_query($conn, $query)) {
        header("Location: index.php?success=update");
        exit();
    } else {
        echo "Error: " . $query . "<br>" . mysqli_error($conn);
    }
}

// Close connection
mysqli_close($conn);
?>