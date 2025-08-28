<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Manajemen Toko</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #4361ee;
            --primary-dark: #3a0ca3;
            --secondary: #f72585;
            --light: #f8f9fa;
            --dark: #212529;
            --shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            padding: 2rem;
            overflow-x: hidden;
        }
        
        .container {
            width: 100%;
            max-width: 1200px;
            padding: 2rem;
            text-align: center;
        }
        
        h1 {
            font-size: 2.5rem;
            color: var(--dark);
            margin-bottom: 2rem;
            position: relative;
            display: inline-block;
            animation: fadeInDown 1s ease;
        }
        
        h1::after {
            content: '';
            position: absolute;
            bottom: -10px;
            left: 50%;
            transform: translateX(-50%);
            width: 80px;
            height: 4px;
            background: var(--secondary);
            border-radius: 2px;
        }
        
        .menu-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 1.5rem;
            margin-top: 2rem;
        }
        
        .menu-card {
            background: white;
            border-radius: 15px;
            padding: 2rem;
            box-shadow: var(--shadow);
            transition: all 0.3s ease;
            transform: translateY(20px);
            opacity: 0;
            animation: fadeInUp 0.5s ease forwards;
            cursor: pointer;
            position: relative;
            overflow: hidden;
        }
        
        .menu-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1);
        }
        
        .menu-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 5px;
            background: var(--primary);
            transition: all 0.3s ease;
        }
        
        .menu-card:hover::before {
            height: 10px;
            background: var(--secondary);
        }
        
        .menu-card i {
            font-size: 2.5rem;
            color: var(--primary);
            margin-bottom: 1rem;
            transition: all 0.3s ease;
        }
        
        .menu-card:hover i {
            color: var(--secondary);
            transform: scale(1.1);
        }
        
        .menu-card h2 {
            font-size: 1.5rem;
            color: var(--dark);
            margin-bottom: 0.5rem;
        }
        
        .menu-card p {
            color: #666;
            font-size: 0.9rem;
        }
        
        /* Animasi delay untuk card */
        .menu-card:nth-child(1) { animation-delay: 0.2s; }
        .menu-card:nth-child(2) { animation-delay: 0.4s; }
        .menu-card:nth-child(3) { animation-delay: 0.6s; }
        .menu-card:nth-child(4) { animation-delay: 0.8s; }
        
        /* Keyframes animasi */
        @keyframes fadeInDown {
            from {
                opacity: 0;
                transform: translateY(-30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        /* Responsive */
        @media (max-width: 768px) {
            h1 {
                font-size: 2rem;
            }
            
            .menu-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>
<body>
    <div class="container">
        <h1>Sistem Manajemen Toko Swalayan</h1>
        
        <div class="menu-grid">
            <a href="data.php" class="menu-card">
                <i class="fas fa-tags"></i>
                <h2>Daftar Produk</h2>
                <p>Menampilakan daftar produk</p>
            </a>
            
            <a href="produk.php" class="menu-card">
                <i class="fas fa-box-open"></i>
                <h2>Manajemen Produk</h2>
                <p>Kelola data produk dan stok barang</p>
            </a>

            <a href="pembeli.php" class="menu-card">
                <i class="fas fa-users"></i>
                <h2>Manajemen Pembeli</h2>
                <p>Kelola data pelanggan dan member</p>
            </a>
            
            <a href="pemasok.php" class="menu-card">
                <i class="fas fa-truck"></i>
                <h2>Manajemen Pemasok</h2>
                <p>Kelola data supplier dan pemasok</p>
            </a>
            
        </div>
    </div>
    <style>
.alert-area {
    background-color: #fff3cd;
    padding: 15px;
    border-left: 5px solid #ffc107;
    margin-bottom: 20px;
    max-width: 100%;
    word-wrap: break-word;
    overflow-wrap: break-word;
    border-radius: 5px;
    box-sizing: border-box;
}
.alert-area ul {
    padding-left: 20px;
    margin: 0;
}
.alert-area li {
    margin-bottom: 8px;
    line-height: 1.5;
}
</style>

    <?php
$conn = new mysqli("localhost", "root", "", "ujian");
if ($conn->connect_error) die("Koneksi gagal: " . $conn->connect_error);

// Ambil produk dengan stok menipis
$peringatan = $conn->query("CALL sp_get_produk_stok_menipis()");
$conn->next_result(); // Wajib setelah CALL

?>

<div class="alert-area" style="background-color: #fff3cd; padding: 15px; border-left: 5px solid #ffc107; margin-bottom: 20px;">
    <h4>Peringatan Stok Menipis</h4>
    <?php if ($peringatan->num_rows > 0): ?>
        <ul>
            <?php while($row = $peringatan->fetch_assoc()): ?>
                <li>
                    <strong><?= htmlspecialchars($row['nama_produk']) ?></strong> 
                    (Stok: <?= $row['stok'] ?>, Kategori: <?= $row['nama_kategori'] ?>, Pemasok: <?= $row['nama_pemasok'] ?>)
                </li>
            <?php endwhile; ?>
        </ul>
    <?php else: ?>
        <p>Semua produk memiliki stok yang cukup.</p>
    <?php endif; ?>
</div>

</body>
</html>