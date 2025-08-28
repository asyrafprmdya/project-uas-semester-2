<?php
$conn = new mysqli("localhost", "root", "", "ujian");
if ($conn->connect_error) die("Koneksi gagal: " . $conn->connect_error);

$editMode = false;
$editData = ["id_produk" => "", "nama_produk" => "", "harga" => "", "stok" => "", "id_kategori" => "", "id_pemasok" => ""];

if (isset($_GET['edit'])) {
    $editMode = true;
    $id = $_GET['edit'];
    $result = $conn->query("SELECT * FROM produk WHERE id_produk = $id");
    if ($result->num_rows > 0) {
        $editData = $result->fetch_assoc();
    }
}

$produk = $conn->query("CALL sp_get_all_produk()");
$conn->next_result(); 

$dataProduk = [];
if ($produk) {
    while ($row = $produk->fetch_assoc()) {
        $dataProduk[] = $row;
    }
    $produk->free();
}
$conn->next_result();

$kategori = $conn->query("SELECT * FROM kategori_produk");
$pemasok = $conn->query("SELECT * FROM pemasok");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Manajemen Produk</title>
    <link rel="stylesheet" href="style.css">
    <link rel="shortcut icon" href="assets/images/logo.png" type="image/x-icon">
</head>
<body>
<div class="container">
    <?php if (isset($_GET['success'])): ?>
    <div id="successPopup" style="background-color: #d4edda; color: #155724; padding: 15px; margin-bottom: 15px; border: 1px solid #c3e6cb; border-radius: 5px; text-align: center;">
        Data berhasil disimpan!
    </div>
    <script>
        setTimeout(function() {
            var popup = document.getElementById('successPopup');
            if (popup) {
                popup.style.display = 'none';
            }
        }, 3000);
    </script>
    <?php endif; ?>

    <?php if (isset($_GET['message'])): ?>
    <div style="background: #ffeeba; padding: 10px; margin-bottom: 15px; border: 1px solid #f5c6cb; color: #856404;">
        <?= htmlspecialchars($_GET['message']) ?>
    </div>
    <?php endif; ?>

    <h1 class="text-center mb-4"><?= $editMode ? "Edit Produk" : "Tambah Produk" ?></h1>
    
    <form method="POST" action="prosesproduk.php" class="mb-5">
        <input type="hidden" name="id_produk" value="<?= $editData['id_produk'] ?>">
        
        <div class="form-group">
            <label>Nama Produk</label>
            <input type="text" name="nama_produk" class="form-control" placeholder="Nama Produk" required 
                   value="<?= htmlspecialchars($editData['nama_produk']) ?>">
        </div>
        
        <div class="form-group">
            <label>Harga</label>
            <input type="number" name="harga" class="form-control" placeholder="Harga" required 
                   value="<?= htmlspecialchars($editData['harga']) ?>">
        </div>
        
        <div class="form-group">
            <label>Stok</label>
            <input type="number" name="stok" class="form-control" placeholder="Stok" required 
                   value="<?= htmlspecialchars($editData['stok']) ?>">
        </div>
        
        <div class="form-group">
            <label>Kategori</label>
            <select name="id_kategori" class="form-control" required>
                <option value="">Pilih Kategori</option>
                <?php while ($row = $kategori->fetch_assoc()): ?>
                    <option value="<?= $row['id_kategori'] ?>" <?= $row['id_kategori'] == $editData['id_kategori'] ? 'selected' : '' ?>>
                        <?= htmlspecialchars($row['nama_kategori']) ?>
                    </option>
                <?php endwhile; ?>
            </select>
        </div>
        
        <div class="form-group">
            <label>Pemasok</label>
            <select name="id_pemasok" class="form-control" required>
                <option value="">Pilih Pemasok</option>
                <?php while ($row = $pemasok->fetch_assoc()): ?>
                    <option value="<?= $row['id_pemasok'] ?>" <?= $row['id_pemasok'] == $editData['id_pemasok'] ? 'selected' : '' ?>>
                        <?= htmlspecialchars($row['nama_pemasok']) ?>
                    </option>
                <?php endwhile; ?>
            </select>
        </div>
        
        <div class="text-center mt-4">
            <center>
                <button type="submit" name="<?= $editMode ? 'update' : 'simpan' ?>" class="btn btn-primary">
                    <?= $editMode ? 'Update' : 'Simpan' ?>
                </button>
            </center>
        </div>
    </form>

    <h2 class="mb-3">Daftar Produk</h2>
    <div class="table-responsive">
        <table class="table table-striped table-bordered">
            <thead class="table-dark">
                <tr>
                    <th>No</th>
                    <th>Nama</th>
                    <th>Harga</th>
                    <th>Stok</th>
                    <th>Kategori</th>
                    <th>Pemasok</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                $no = 1;
                foreach ($dataProduk as $row): ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td><?= htmlspecialchars($row['nama_produk']) ?></td>
                        <td>Rp <?= number_format($row['harga'], 0, ',', '.') ?></td>
                        <td><?= htmlspecialchars($row['stok']) ?></td>
                        <td><?= htmlspecialchars($row['id_kategori']) ?></td>
                        <td><?= htmlspecialchars($row['id_pemasok']) ?></td>
                        <td class="action-buttons">
                            <a href="?edit=<?= $row['id_produk'] ?>" class="btn btn-sm btn-warning">Edit</a>
                            <a href="prosesproduk.php?hapus=<?= $row['id_produk'] ?>" 
                               class="btn btn-sm btn-danger" 
                               onclick="return confirm('Yakin ingin menghapus produk ini?')">Hapus</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<center><a href="index.php" style="background-color:rgb(226, 6, 6); color: white; padding: 10px 20px; border-radius: 10px; text-decoration: none; font-size: 16px; display: inline-block;">Kembali</a></center>

</body>
</html>
