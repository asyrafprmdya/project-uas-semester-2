<?php
$conn = new mysqli("localhost", "root", "", "ujian");
if ($conn->connect_error) die("Koneksi gagal: " . $conn->connect_error);

// Simpan produk baru menggunakan stored procedure
if (isset($_POST['simpan'])) {
    $nama = $_POST['nama_produk'];
    $harga = $_POST['harga'];
    $stok = $_POST['stok'];
    $id_kategori = $_POST['id_kategori'];
    $id_pemasok = $_POST['id_pemasok'];

    // Cek apakah produk dengan nama, kategori, dan pemasok yang sama sudah ada
    $cek = $conn->prepare("SELECT id_produk FROM produk WHERE nama_produk = ? AND id_kategori = ? AND id_pemasok = ?");
    $cek->bind_param("sii", $nama, $id_kategori, $id_pemasok);
    $cek->execute();
    $result = $cek->get_result();

    if ($result->num_rows > 0) {
        // Data duplikat ditemukan
        $existing = $result->fetch_assoc();
        $id_existing = $existing['id_produk'];
        header("Location: produk.php?edit=$id_existing&message=Produk sudah ada. Silakan update stok atau harga.");
        exit();
    }

    // Lanjut simpan jika tidak duplikat
    $stmt = $conn->prepare("CALL sp_tambah_produk(?, ?, ?, ?, ?)");
    $stmt->bind_param("sdiii", $nama, $harga, $stok, $id_kategori, $id_pemasok);
    $stmt->execute();
    $stmt->close();

   header("Location: produk.php?success=1");
exit();
}

// Update produk menggunakan stored procedure
if (isset($_POST['update'])) {
    $id = $_POST['id_produk'];
    $nama = $_POST['nama_produk'];
    $harga = $_POST['harga'];
    $stok = $_POST['stok'];
    $id_kategori = $_POST['id_kategori'];
    $id_pemasok = $_POST['id_pemasok'];

    $stmt = $conn->prepare("CALL sp_update_produk(?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("isdiii", $id, $nama, $harga, $stok, $id_kategori, $id_pemasok);
    $stmt->execute();
    $stmt->close();

   header("Location: produk.php?success=1");
exit();
}

// Hapus produk menggunakan stored procedure
if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];

    $stmt = $conn->prepare("CALL sp_hapus_produk(?)");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();

    header("Location: produk.php?success=1");
exit();
}
?>
