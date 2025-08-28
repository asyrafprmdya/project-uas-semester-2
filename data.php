<?php
// config.php - File untuk koneksi database
$host = 'localhost:3306';
$dbname = 'ujian';
$username = 'root';
$password = '';

try {
    $conn = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    die("Koneksi gagal: " . $e->getMessage());
}

// Ambil keyword pencarian jika ada
$keyword = isset($_GET['search']) ? trim($_GET['search']) : '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
        <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Produk</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<style>
    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(20px); }
        to { opacity: 1; transform: translateY(0); }
    }

    .animated-table {
        animation: fadeIn 0.6s ease-out forwards;
    }

    .table-hover tbody tr:hover {
        background-color: rgba(13, 110, 253, 0.1);
        transform: scale(1.01);
        transition: all 0.3s ease;
        box-shadow: 0 4px 8px rgba(0,0,0,0.1);
    }

    .table-header {
        background: linear-gradient(135deg, #0d6efd 0%, #6610f2 100%);
        color: white;
        position: sticky;
        top: 0;
    }

    .data-card {
        border-radius: 15px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        overflow: hidden;
        border: none;
        margin-top: 30px;
    }

    .harga {
        font-weight: bold;
        color: #28a745;
    }

    .btn-action {
        transition: all 0.3s;
        margin: 0 2px;
        width: 30px;
        height: 30px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
    }

    .btn-action:hover {
        transform: scale(1.1);
    }

    .page-title {
        color: #0d6efd;
        text-shadow: 1px 1px 3px rgba(0,0,0,0.1);
    }

    .search-bar {
        max-width: 500px;
        margin: 20px auto;
    }

    .table-responsive {
        overflow-x: hidden;
    }

    table {
        table-layout: fixed;
        width: 100%;
    }

    th, td {
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }
</style>

</head>
<body>
    <div class="container-fluid py-4">
        <div class="row">
            <div class="col-12">
                <h1 class="text-center page-title mb-4">
                    <i class="fas fa-box-open me-2"></i>Daftar Produk
                </h1>
            </div>
        </div>

        <!-- Search Bar -->
        <div class="row">
            <div class="col-12">
                <form method="GET" class="search-bar">
                    <div class="input-group">
                        <input type="text" name="search" class="form-control" placeholder="Cari produk, kategori, atau pemasok..." value="<?= htmlspecialchars($keyword) ?>">
                        <button class="btn btn-primary" type="submit"><i class="fas fa-search"></i></button>
                    </div>
                </form>
            </div>
        </div>

        <div class="row justify-content-center">
            <div class="col-lg-11">
                <div class="card data-card animated-table">
                    <div class="card-header table-header">
                        <h4 class="mb-0"><i class="fas fa-table me-2"></i>Daftar Produk</h4>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover mb-0">
                                <thead class="table-header">
                                    <tr>
                                        <th>ID</th>
                                        <th>Nama Produk</th>
                                        <th>Harga</th>
                                        <th>Kategori</th>
                                        <th>Pemasok</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    try {
                                        if ($keyword) {
                                            // Prepared statement untuk pencarian
                                            $stmt = $conn->prepare("
                                                SELECT * FROM dataproduk 
                                                WHERE nama_produk LIKE :kw 
                                                OR nama_kategori LIKE :kw 
                                                OR nama_pemasok LIKE :kw 
                                                ORDER BY id_produk
                                            ");
                                            $stmt->execute(['kw' => "%$keyword%"]);
                                        } else {
                                            $stmt = $conn->query("SELECT * FROM dataproduk ORDER BY id_produk");
                                        }

                                        $resultFound = false;
                                        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                                            $resultFound = true;
                                            echo '<tr style="opacity:0;">';
                                            echo '<td>' . htmlspecialchars($row['id_produk']) . '</td>';
                                            echo '<td>' . htmlspecialchars($row['nama_produk']) . '</td>';
                                            echo '<td class="harga">Rp ' . number_format($row['harga'], 0, ',', '.') . '</td>';
                                            echo '<td>' . htmlspecialchars($row['nama_kategori']) . '</td>';
                                            echo '<td>' . htmlspecialchars($row['nama_pemasok']) . '</td>';
                                            echo '</tr>';
                                        }

                                        if (!$resultFound) {
                                            echo '<tr><td colspan="5" class="text-center text-muted p-4">Tidak ada data ditemukan.</td></tr>';
                                        }
                                    } catch(PDOException $e) {
                                        echo '<tr><td colspan="5" class="text-center text-danger p-4">Error: ' . $e->getMessage() . '</td></tr>';
                                    }
                                    ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div class="card-footer text-muted">
                        <small>Data diambil dari view dataproduk | Terakhir diperbarui: <?= date('d M Y H:i:s') ?></small>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        $(document).ready(function() {
            $('tbody tr').each(function(index) {
                $(this).delay(50 * index).animate({ opacity: 1 }, 200);
            });
        });
    </script>
    <center>
        <a href="index.php" style="background-color:rgb(226, 6, 6); color: white; padding: 10px 20px; border-radius: 10px; text-decoration: none; font-size: 16px; display: inline-block; margin-top: 20px;">Kembali</a>
    </center>
</body>
</html>
