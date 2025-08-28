<?php
$conn = new mysqli("localhost", "root", "", "ujian");
if ($conn->connect_error) die("Koneksi gagal: " . $conn->connect_error);

$editMode = false;
$editData = ["id_kategori" => "", "nama_kategori" => ""];
if (isset($_GET['edit'])) {
    $editMode = true;
    $id = $_GET['edit'];
    $result = $conn->query("SELECT * FROM kategori_produk WHERE id_kategori = $id");
    if ($result->num_rows > 0) {
        $editData = $result->fetch_assoc();
    }
}

$kategori_produk = $conn->query("SELECT * FROM kategori_produk");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Manajemen Kategori</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <h1><?= $editMode ? "Edit Kategori" : "Tambah Kategori" ?></h1>
    <form method="POST" action="proseskategori.php">
        <input type="hidden" name="id_kategori" value="<?= $editData['id_kategori'] ?>">
        <input type="text" name="nama_kategori" placeholder="Nama Kategori" required value="<?= $editData['nama_kategori'] ?>">
        <center>
            <input type="submit" name="<?= $editMode ? 'update' : 'simpan' ?>" value="<?= $editMode ? 'Update' : 'Simpan' ?>">
        </center>
    </form>

    <h2>Daftar Kategori</h2>
    <table border="1" cellpadding="5" cellspacing="0">
        <tr>
            <th>ID</th><th>Nama Kategori</th><th>Aksi</th>
        </tr>
        <?php while ($row = $kategori_produk->fetch_assoc()): ?>
            <tr>
                <td><?= $row['id_kategori'] ?></td>
                <td><?= $row['nama_kategori'] ?></td>
                <td>
                    <a href="?edit=<?= $row['id_kategori'] ?>">Edit</a> |
                    <a href="proseskategori.php?hapus=<?= $row['id_kategori'] ?>" onclick="return confirm('Yakin hapus?')">Hapus</a>
                </td>
            </tr>
        <?php endwhile; ?>
    </table>
</div>
<center><a href="index.php" style="background-color:rgb(226, 6, 6); color: white; padding: 10px 20px; border-radius: 10px; text-decoration: none; font-size: 16px; display: inline-block;">Kembali</a></center>
</body>
</html>
