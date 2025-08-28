<?php
$koneksi = mysqli_connect("localhost", "root", "", "ujian");
if (!$koneksi) {
    die("Koneksi ke database gagal: " . mysqli_connect_error());
}

if (isset($_POST['simpan'])) {
    // Validasi input
    $nama = mysqli_real_escape_string($koneksi, $_POST['nama_pembeli']);
    $alamat = mysqli_real_escape_string($koneksi, $_POST['alamat']);
    $telepon = mysqli_real_escape_string($koneksi, $_POST['telepon']);
    
    if (empty($nama) || empty($alamat) || empty($telepon)) {
        die("Semua field harus diisi!");
    }
    
    // Simpan data pembeli
    $query = "INSERT INTO pembeli (nama_pembeli, alamat, telepon) VALUES ('$nama', '$alamat', '$telepon')";
    if (!mysqli_query($koneksi, $query)) {
        die("Error menyimpan pembeli: " . mysqli_error($koneksi));
    }
    
    $id_pembeli = mysqli_insert_id($koneksi);
    
    // Simpan transaksi (untuk multiple produk)
    if (isset($_POST['produk']) && isset($_POST['jumlah'])) {
        for ($i = 0; $i < count($_POST['produk']); $i++) {
            $id_produk = mysqli_real_escape_string($koneksi, $_POST['produk'][$i]);
            $jumlah = mysqli_real_escape_string($koneksi, $_POST['jumlah'][$i]);
            
            if (!empty($id_produk) && !empty($jumlah)) {
                $query = "INSERT INTO transaksi (id_pembeli, id_produk, jumlah) 
                          VALUES ('$id_pembeli', '$id_produk', '$jumlah')";
                mysqli_query($koneksi, $query);
            }
        }
    }
    
   header("Location: pembeli.php?success=1");
exit();
}

if (isset($_POST['update'])) {
    // Validasi input
    $id = mysqli_real_escape_string($koneksi, $_POST['id_pembeli']);
    $nama = mysqli_real_escape_string($koneksi, $_POST['nama_pembeli']);
    $alamat = mysqli_real_escape_string($koneksi, $_POST['alamat']);
    $telepon = mysqli_real_escape_string($koneksi, $_POST['telepon']);
    
    if (empty($id) || empty($nama) || empty($alamat) || empty($telepon)) {
        die("Semua field harus diisi!");
    }
    
    // Update data pembeli
    $query = "UPDATE pembeli SET nama_pembeli='$nama', alamat='$alamat', telepon='$telepon' 
              WHERE id_pembeli='$id'";
    if (!mysqli_query($koneksi, $query)) {
        die("Error mengupdate pembeli: " . mysqli_error($koneksi));
    }
    
    // Hapus transaksi lama
    $query = "DELETE FROM transaksi WHERE id_pembeli='$id'";
    mysqli_query($koneksi, $query);
    
    // Simpan transaksi baru (untuk multiple produk)
    if (isset($_POST['produk']) && isset($_POST['jumlah'])) {
        for ($i = 0; $i < count($_POST['produk']); $i++) {
            $id_produk = mysqli_real_escape_string($koneksi, $_POST['produk'][$i]);
            $jumlah = mysqli_real_escape_string($koneksi, $_POST['jumlah'][$i]);
            
            if (!empty($id_produk) && !empty($jumlah)) {
                $query = "INSERT INTO transaksi (id_pembeli, id_produk, jumlah) 
                          VALUES ('$id', '$id_produk', '$jumlah')";
                mysqli_query($koneksi, $query);
            }
        }
    }
    
    header("Location: pembeli.php?success=1");
exit();
}

if (isset($_GET['hapus'])) {
    $id = mysqli_real_escape_string($koneksi, $_GET['hapus']);
    
    // Hapus transaksi terkait dulu
    $query = "DELETE FROM transaksi WHERE id_pembeli='$id'";
    mysqli_query($koneksi, $query);
    
    // Hapus pembeli
    $query = "DELETE FROM pembeli WHERE id_pembeli='$id'";
    mysqli_query($koneksi, $query);
    
    header("Location: pembeli.php?success=1");
exit();
}
?>