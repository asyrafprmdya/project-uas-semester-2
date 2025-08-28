<?php
$conn = new mysqli("localhost", "root", "", "ujian");
if ($conn->connect_error) die("Koneksi gagal: " . $conn->connect_error);

$editMode = false;
$editData = ["id_pemasok" => "", "nama_pemasok" => "", "alamat" => "", "telepon" => ""];
if (isset($_GET['edit'])) {
    $editMode = true;
    $id = $_GET['edit'];
    $result = $conn->query("SELECT * FROM pemasok WHERE id_pemasok = $id");
    if ($result->num_rows > 0) {
        $editData = $result->fetch_assoc();
    }
}

$pemasok = $conn->query("SELECT * FROM pemasok");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Manajemen Pemasok</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
     <?php if (isset($_GET['success'])): ?>
    <div id="successPopup" style="background-color: #d4edda; color: #155724; padding: 15px; margin-bottom: 15px; border: 1px solid #c3e6cb; border-radius: 5px; text-align: center;">
        Data berhasil disimpan!
    </div>
    <script>
        // Hilangkan popup setelah 3 detik
        setTimeout(function() {
            var popup = document.getElementById('successPopup');
            if (popup) {
                popup.style.display = 'none';
            }
        }, 3000);
    </script>
<?php endif; ?>
    <h1><?= $editMode ? "Edit Pemasok" : "Tambah Pemasok" ?></h1>
    <form method="POST" action="prosespemasok.php">
        <input type="hidden" name="id_pemasok" value="<?= $editData['id_pemasok'] ?>">
        <input type="text" name="nama_pemasok" placeholder="Nama Pemasok" required value="<?= $editData['nama_pemasok'] ?>">
        <input type="text" name="alamat" placeholder="Alamat" required value="<?= $editData['alamat'] ?>">
        <input type="text" name="telepon" placeholder="Telepon" required value="<?= $editData['telepon'] ?>">
        <center>
            <input type="submit" name="<?= $editMode ? 'update' : 'simpan' ?>" value="<?= $editMode ? 'Update' : 'Simpan' ?>">
        </center>
    </form>

    <h2>Daftar Pemasok</h2>
    <table border="1" cellpadding="5" cellspacing="0">
        <tr>
            <th>ID</th><th>Nama</th><th>Alamat</th><th>Telepon</th><th>Aksi</th>
        </tr>
        <?php while ($row = $pemasok->fetch_assoc()): ?>
            <tr>
                <td><?= $row['id_pemasok'] ?></td>
                <td><?= $row['nama_pemasok'] ?></td>
                <td><?= $row['alamat'] ?></td>
                <td><?= $row['telepon'] ?></td>
                <td>
                    <a href="?edit=<?= $row['id_pemasok'] ?>">Edit</a> |
                    <a href="prosespemasok.php?hapus=<?= $row['id_pemasok'] ?>" onclick="return confirm('Yakin hapus?')">Hapus</a>
                </td>
            </tr>
        <?php endwhile; ?>
    </table>
</div>
<center><a href="index.php" style="background-color:rgb(226, 6, 6); color: white; padding: 10px 20px; border-radius: 10px; text-decoration: none; font-size: 16px; display: inline-block;">Kembali</a></center>
</body>
</html>
