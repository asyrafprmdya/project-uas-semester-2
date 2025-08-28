<?php
$conn = new mysqli("localhost", "root", "", "ujian");
if ($conn->connect_error) die("Koneksi gagal: " . $conn->connect_error);

// Simpan data baru
if (isset($_POST['simpan'])) {
    $nama = $_POST['nama_kategori'];

    $stmt = $conn->prepare("INSERT INTO kategori (nama_kategori) VALUES (?)");
    $stmt->bind_param("s", $nama);
    $stmt->execute();
    $stmt->close();

    header("Location: kategori.php");
    exit();
}

// Update data
if (isset($_POST['update'])) {
    $id = $_POST['id_kategori'];
    $nama = $_POST['nama_kategori'];

    $stmt = $conn->prepare("UPDATE kategori SET nama_kategori=? WHERE id_kategori=?");
    $stmt->bind_param("si", $nama, $id);
    $stmt->execute();
    $stmt->close();

    header("Location: kategori.php");
    exit();
}

// Hapus data
if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    $stmt = $conn->prepare("DELETE FROM kategori WHERE id_kategori=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();

    header("Location: kategori.php");
    exit();
}
