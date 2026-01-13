<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Warung Makan Sederhana Rasa - CRUD System</title>
    <link rel="stylesheet" href="style.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
    <div class="container-fluid">
        <!-- Header -->
        <header class="bg-success text-white py-3 mb-4">
            <div class="container">
                <div class="row align-items-center">
                    <div class="col-md-6">
                        <h1 class="h3 mb-0">
                            <i class="fas fa-utensils me-2"></i>
                            Warung Makan Sederhana Rasa
                        </h1>
                        <p class="mb-0">Menyajikan Masakan Khas Papua dengan Cita Rasa Autentik</p>
                    </div>
                    <div class="col-md-6 text-md-end">
                        <p class="mb-0">
                            <i class="fas fa-user me-1"></i>
                            Pemilik: Andi Wijaya
                        </p>
                        <p class="mb-0">
                            <i class="fas fa-map-marker-alt me-1"></i>
                            Jl. Cendrawasih No. 123, Jayapura
                        </p>
                    </div>
                </div>
            </div>
        </header>

        <div class="container">
            <!-- Profil Usaha Section -->
            <section class="profil-section mb-5">
                <div class="row">
                    <div class="col-md-4">
                        <div class="card">
                            <div class="card-body text-center">
                                <img src="https://images.unsplash.com/photo-1556740758-90de374c12ad?ixlib=rb-1.2.1&auto=format&fit=crop&w=500&q=80" 
                                     alt="Profil Pemilik" class="rounded-circle mb-3" width="150" height="150">
                                <h5 class="card-title">Andi Wijaya</h5>
                                <p class="card-text text-muted">Pemilik & Chef</p>
                                <p class="card-text">
                                    <small>
                                        "Dengan pengalaman 10 tahun dalam dunia kuliner, saya berkomitmen 
                                        menghadirkan cita rasa autentik Papua kepada semua pelanggan."
                                    </small>
                                </p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-8">
                        <div class="card">
                            <div class="card-body">
                                <h4 class="card-title mb-4">
                                    <i class="fas fa-store me-2"></i>Tentang Warung Kami
                                </h4>
                                <p>Warung Makan Sederhana Rasa didirikan pada tahun 2015 dengan misi melestarikan dan mempopulerkan masakan khas Papua. Kami menggunakan bahan-bahan segar dan resep turun-temurun untuk menjaga keautentikan cita rasa.</p>
                                
                                <h5 class="mt-4">Visi & Misi:</h5>
                                <ul>
                                    <li>Menjadi warung makan terdepan dalam melestarikan kuliner khas Papua</li>
                                    <li>Menyajikan makanan dengan kualitas terbaik dan harga terjangkau</li>
                                    <li>Menggunakan bahan-bahan lokal yang segar dan berkualitas</li>
                                </ul>

                                <div class="row mt-4">
                                    <div class="col-md-6">
                                        <h6><i class="fas fa-clock me-2"></i>Jam Operasional:</h6>
                                        <p>Senin - Minggu: 08.00 - 22.00 WIT</p>
                                    </div>
                                    <div class="col-md-6">
                                        <h6><i class="fas fa-phone me-2"></i>Kontak:</h6>
                                        <p>Telp: (0967) 123456<br>WhatsApp: 0812-3456-7890</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <!-- CRUD Section -->
            <section class="crud-section">
                <div class="row">
                    <div class="col-md-4">
                        <!-- Form Input Menu -->
                        <div class="card mb-4">
                            <div class="card-header bg-primary text-white">
                                <h5 class="mb-0">
                                    <i class="fas fa-plus-circle me-2"></i>
                                    <?php echo isset($_GET['edit']) ? 'Edit Menu' : 'Tambah Menu Baru'; ?>
                                </h5>
                            </div>
                            <div class="card-body">
                                <form action="proses.php" method="POST" id="menuForm">
                                    <?php if(isset($_GET['edit'])): ?>
                                        <input type="hidden" name="id" value="<?php echo $_GET['edit']; ?>">
                                    <?php endif; ?>
                                    
                                    <div class="mb-3">
                                        <label for="nama_menu" class="form-label">Nama Menu</label>
                                        <input type="text" class="form-control" id="nama_menu" name="nama_menu" 
                                               value="<?php echo isset($edit_data) ? $edit_data['nama_menu'] : ''; ?>" required>
                                    </div>
                                    
                                    <div class="mb-3">
                                        <label for="jenis_menu" class="form-label">Jenis Menu</label>
                                        <select class="form-select" id="jenis_menu" name="jenis_menu" required>
                                            <option value="">Pilih Jenis Menu</option>
                                            <option value="Makanan Utama" <?php echo (isset($edit_data) && $edit_data['jenis_menu'] == 'Makanan Utama') ? 'selected' : ''; ?>>Makanan Utama</option>
                                            <option value="Lauk Pauk" <?php echo (isset($edit_data) && $edit_data['jenis_menu'] == 'Lauk Pauk') ? 'selected' : ''; ?>>Lauk Pauk</option>
                                            <option value="Minuman" <?php echo (isset($edit_data) && $edit_data['jenis_menu'] == 'Minuman') ? 'selected' : ''; ?>>Minuman</option>
                                            <option value="Snack" <?php echo (isset($edit_data) && $edit_data['jenis_menu'] == 'Snack') ? 'selected' : ''; ?>>Snack</option>
                                        </select>
                                    </div>
                                    
                                    <div class="mb-3">
                                        <label for="harga_menu" class="form-label">Harga Menu (Rp)</label>
                                        <input type="number" class="form-control" id="harga_menu" name="harga_menu" 
                                               value="<?php echo isset($edit_data) ? $edit_data['harga_menu'] : ''; ?>" required min="0">
                                    </div>
                                    
                                    <div class="d-grid gap-2">
                                        <button type="submit" name="<?php echo isset($_GET['edit']) ? 'update' : 'create'; ?>" 
                                                class="btn btn-success">
                                            <i class="fas fa-save me-2"></i>
                                            <?php echo isset($_GET['edit']) ? 'Update Menu' : 'Simpan Menu'; ?>
                                        </button>
                                        
                                        <?php if(isset($_GET['edit'])): ?>
                                            <a href="index.php" class="btn btn-secondary">
                                                <i class="fas fa-times me-2"></i>Batal Edit
                                            </a>
                                        <?php endif; ?>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-8">
                        <!-- Tabel Data Menu -->
                        <div class="card">
                            <div class="card-header bg-info text-white">
                                <h5 class="mb-0">
                                    <i class="fas fa-list me-2"></i>Daftar Menu Warung
                                </h5>
                            </div>
                            <div class="card-body">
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
                                
                                // Handle delete
                                if(isset($_GET['delete'])) {
                                    $id = $_GET['delete'];
                                    $delete_query = "DELETE FROM menu WHERE id = $id";
                                    if(mysqli_query($conn, $delete_query)) {
                                        echo '<div class="alert alert-success alert-dismissible fade show" role="alert">
                                                Menu berhasil dihapus!
                                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                                              </div>';
                                    }
                                }
                                
                                // Handle edit - get data for editing
                                if(isset($_GET['edit'])) {
                                    $id = $_GET['edit'];
                                    $edit_query = "SELECT * FROM menu WHERE id = $id";
                                    $edit_result = mysqli_query($conn, $edit_query);
                                    $edit_data = mysqli_fetch_assoc($edit_result);
                                }
                                
                                // Read data
                                $query = "SELECT * FROM menu ORDER BY id DESC";
                                $result = mysqli_query($conn, $query);
                                ?>
                                
                                <div class="table-responsive">
                                    <table class="table table-striped table-hover">
                                        <thead class="table-dark">
                                            <tr>
                                                <th>#</th>
                                                <th>Nama Menu</th>
                                                <th>Jenis</th>
                                                <th>Harga</th>
                                                <th>Aksi</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                            $no = 1;
                                            while($row = mysqli_fetch_assoc($result)):
                                            ?>
                                            <tr>
                                                <td><?php echo $no++; ?></td>
                                                <td><?php echo htmlspecialchars($row['nama_menu']); ?></td>
                                                <td>
                                                    <span class="badge 
                                                        <?php 
                                                        switch($row['jenis_menu']) {
                                                            case 'Makanan Utama': echo 'bg-primary'; break;
                                                            case 'Lauk Pauk': echo 'bg-success'; break;
                                                            case 'Minuman': echo 'bg-info'; break;
                                                            case 'Snack': echo 'bg-warning'; break;
                                                            default: echo 'bg-secondary';
                                                        }
                                                        ?>
                                                    ">
                                                        <?php echo $row['jenis_menu']; ?>
                                                    </span>
                                                </td>
                                                <td>Rp <?php echo number_format($row['harga_menu'], 0, ',', '.'); ?></td>
                                                <td>
                                                    <a href="index.php?edit=<?php echo $row['id']; ?>" 
                                                       class="btn btn-sm btn-warning" title="Edit">
                                                        <i class="fas fa-edit"></i>
                                                    </a>
                                                    <a href="index.php?delete=<?php echo $row['id']; ?>" 
                                                       class="btn btn-sm btn-danger" 
                                                       onclick="return confirm('Yakin ingin menghapus menu ini?')" title="Hapus">
                                                        <i class="fas fa-trash"></i>
                                                    </a>
                                                </td>
                                            </tr>
                                            <?php endwhile; ?>
                                            
                                            <?php if(mysqli_num_rows($result) == 0): ?>
                                            <tr>
                                                <td colspan="5" class="text-center text-muted py-4">
                                                    <i class="fas fa-utensils fa-2x mb-3 d-block"></i>
                                                    Belum ada menu yang ditambahkan
                                                </td>
                                            </tr>
                                            <?php endif; ?>
                                        </tbody>
                                    </table>
                                </div>
                                
                                <?php
                                // Close connection
                                mysqli_close($conn);
                                ?>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        </div>

        <!-- Footer -->
        <footer class="bg-dark text-white mt-5 py-4">
            <div class="container">
                <div class="row">
                    <div class="col-md-6">
                        <h6>Warung Makan Sederhana Rasa</h6>
                        <p class="mb-0">Menyajikan Keautentikan Rasa Papua dalam Setiap Hidangan</p>
                    </div>
                    <div class="col-md-6 text-md-end">
                        <p class="mb-0">&copy; 2025 Warung Makan Sederhana Rasa. All rights reserved.</p>
                    </div>
                </div>
            </div>
        </footer>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="script.js"></script>
</body>
</html>