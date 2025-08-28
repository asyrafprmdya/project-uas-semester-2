<?php
$conn = new mysqli("localhost", "root", "", "ujian");
if ($conn->connect_error) die("Koneksi gagal: " . $conn->connect_error);

// Simpan data baru
if (isset($_POST['simpan'])) {
    $nama = $_POST['nama_pemasok'];
    $alamat = $_POST['alamat'];
    $telepon = $_POST['telepon'];

    $stmt = $conn->prepare("INSERT INTO pemasok (nama_pemasok, alamat, telepon) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $nama, $alamat, $telepon);
    $stmt->execute();
    $stmt->close();

    header("Location: pemasok.php?success=1");
exit();
}

// Update data
if (isset($_POST['update'])) {
    $id = $_POST['id_pemasok'];
    $nama = $_POST['nama_pemasok'];
    $alamat = $_POST['alamat'];
    $telepon = $_POST['telepon'];

    $stmt = $conn->prepare("UPDATE pemasok SET nama_pemasok=?, alamat=?, telepon=? WHERE id_pemasok=?");
    $stmt->bind_param("sssi", $nama, $alamat, $telepon, $id);
    $stmt->execute();
    $stmt->close();

     header("Location: pemasok.php?success=1");
exit();
}

// Hapus data
if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    $stmt = $conn->prepare("DELETE FROM pemasok WHERE id_pemasok=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();

      header("Location: pemasok.php?success=1");
exit();
}
