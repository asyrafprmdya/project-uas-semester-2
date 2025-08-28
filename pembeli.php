<?php
$koneksi = mysqli_connect("localhost", "root", "", "ujian");
if (!$koneksi) die("Koneksi ke database gagal: " . mysqli_connect_error());

$editMode = false;
$editData = [];
$transaksiData = [];

if (isset($_GET['edit'])) {
    $editMode = true;
    $id = $_GET['edit'];
    $result = mysqli_query($koneksi, "SELECT * FROM pembeli WHERE id_pembeli = '$id'");
    $editData = mysqli_fetch_assoc($result);
    $transaksiQuery = mysqli_query($koneksi, "SELECT * FROM transaksi WHERE id_pembeli = '$id'");
    while ($row = mysqli_fetch_assoc($transaksiQuery)) {
        $transaksiData[] = $row;
    }
}

$pembeliQuery = "
    SELECT 
        p.*,
        GROUP_CONCAT(pr.nama_produk SEPARATOR ', ') as produk_dibeli,
        GROUP_CONCAT(t.jumlah SEPARATOR ', ') as jumlah_produk,
        SUM(t.jumlah * pr.harga) as total_belanja
    FROM pembeli p
    LEFT JOIN transaksi t ON p.id_pembeli = t.id_pembeli
    LEFT JOIN produk pr ON t.id_produk = pr.id_produk
    GROUP BY p.id_pembeli
";

$pembeli = mysqli_query($koneksi, $pembeliQuery);
if (!$pembeli) die("Query pembeli gagal: " . mysqli_error($koneksi));

$produkQuery = "SELECT id_produk, nama_produk, harga FROM produk";
$produkResult = mysqli_query($koneksi, $produkQuery);
$produkList = [];
while ($row = mysqli_fetch_assoc($produkResult)) {
    $produkList[] = $row;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Manajemen Pembeli</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .produk-row { margin-bottom: 10px; display: flex; gap: 10px; align-items: center; }
        .produk-row select, .produk-row input { padding: 5px; }
        .produk-row input[readonly] { background-color: #f0f0f0; width: 120px; }
        .produk-list span { display: block; margin: 3px 0; font-size: 0.9em; color: #555; }
        #totalBelanja { font-weight: bold; font-size: 18px; margin-top: 10px; }
    </style>
</head>
<body>
<?php if (isset($_GET['success'])): ?>
    <div id="successPopup" style="background-color: #d4edda; color: #155724; padding: 15px; margin-bottom: 15px; border: 1px solid #c3e6cb; border-radius: 5px; text-align: center;">
        Data berhasil disimpan!
    </div>
    <script>
        setTimeout(() => document.getElementById('successPopup').style.display = 'none', 3000);
    </script>
<?php endif; ?>

<div class="container">
    <h1><?= $editMode ? "Edit Pembeli" : "Tambah Pembeli" ?></h1>
    <form method="POST" action="prosespembeli.php" oninput="hitungTotal()">
        <?php if ($editMode): ?>
            <input type="hidden" name="id_pembeli" value="<?= $editData['id_pembeli'] ?>">
        <?php endif; ?>
        <input type="text" name="nama_pembeli" placeholder="Nama Pembeli" required value="<?= $editData['nama_pembeli'] ?? '' ?>">
        <input type="text" name="alamat" placeholder="Alamat" required value="<?= $editData['alamat'] ?? '' ?>">
        <input type="text" name="telepon" placeholder="No. HP" required value="<?= $editData['telepon'] ?? '' ?>">

        <label>Produk dan Jumlah:</label>
        <div id="produk-container">
            <div class="produk-row">
                <select name="produk[]" onchange="updateHarga(this); hitungTotal();" required>
                    <option value="">-- Pilih Barang --</option>
                    <?php foreach ($produkList as $produk): ?>
                        <option value="<?= $produk['id_produk'] ?>" data-harga="<?= $produk['harga'] ?>">
                            <?= $produk['nama_produk'] ?>
                        </option>
                    <?php endforeach; ?>
                </select>
                <input type="number" name="jumlah[]" min="1" required placeholder="Jumlah" oninput="hitungTotal()">
                <input type="text" class="harga-satuan" placeholder="Harga Satuan" readonly>
                <button type="button" onclick="hapusProduk(this)">Hapus</button>
            </div>
        </div>

        <center><button type="button" onclick="tambahProduk()">Tambah Produk</button></center>
<br>
        <center><div id="totalBelanja">Total Belanja: Rp 0</div></center>
             
        <br><br>
        <center>
            <input type="submit" name="<?= $editMode ? 'update' : 'simpan' ?>" value="<?= $editMode ? 'Update' : 'Simpan' ?>">
        </center>
    </form>

    <h2>Daftar Pembeli</h2>
<table border="1" cellpadding="5" cellspacing="0" width="100%">
    <tr>
        <th>No</th>
        <th>Nama</th>
        <th>Alamat</th>
        <th>No. HP</th>
        <th>Produk Dibeli</th>
        <th>Total Belanja</th>
        <th>Aksi</th>
    </tr>
    <?php $no = 1; ?>
    <?php while ($row = mysqli_fetch_assoc($pembeli)): ?>
        <tr>
            <td><?= $no++ ?></td>
            <td><?= htmlspecialchars($row['nama_pembeli']) ?></td>
            <td><?= htmlspecialchars($row['alamat']) ?></td>
            <td><?= htmlspecialchars($row['telepon']) ?></td>
            <td>
                <?php if (!empty($row['produk_dibeli'])): ?>
                    <div class="produk-list">
                        <?php
                        $produk = explode(', ', $row['produk_dibeli']);
                        $jumlah = explode(', ', $row['jumlah_produk']);
                        for ($i = 0; $i < count($produk); $i++): ?>
                            <span><?= htmlspecialchars($produk[$i]) ?> (<?= htmlspecialchars($jumlah[$i]) ?> pcs)</span>
                        <?php endfor; ?>
                    </div>
                <?php else: ?>
                    Belum ada pembelian
                <?php endif; ?>
            </td>
            <td><?= $row['total_belanja'] !== null ? 'Rp ' . number_format($row['total_belanja'], 0, ',', '.') : '-' ?></td>
            <td>
                <a href="?edit=<?= $row['id_pembeli'] ?>">Edit</a> |
                <a href="prosespembeli.php?hapus=<?= $row['id_pembeli'] ?>" onclick="return confirm('Yakin hapus?')">Hapus</a>
            </td>
        </tr>
    <?php endwhile; ?>
</table>

</div>

<center><a href="index.php" style="background-color:rgb(226, 6, 6); color: white; padding: 10px 20px; border-radius: 10px; text-decoration: none; font-size: 16px; display: inline-block;">Kembali</a></center>

<script>
function tambahProduk() {
    const container = document.getElementById('produk-container');
    const row = document.createElement('div');
    row.className = 'produk-row';

    const produkOptions = `<?php foreach ($produkList as $produk): ?>
        <option value="<?= $produk['id_produk'] ?>" data-harga="<?= $produk['harga'] ?>">
            <?= $produk['nama_produk'] ?>
        </option>
    <?php endforeach; ?>`;

    row.innerHTML = `
        <select name="produk[]" onchange="updateHarga(this); hitungTotal();" required>
            <option value="">-- Pilih Barang --</option>
            ${produkOptions}
        </select>
        <input type="number" name="jumlah[]" min="1" required placeholder="Jumlah" oninput="hitungTotal()">
        <input type="text" class="harga-satuan" placeholder="Harga Satuan" readonly>
        <button type="button" onclick="hapusProduk(this)">Hapus</button>
    `;
    container.appendChild(row);
}

function hapusProduk(button) {
    const row = button.parentElement;
    row.remove();
    hitungTotal();
}

function updateHarga(select) {
    const harga = select.options[select.selectedIndex].getAttribute('data-harga');
    const hargaInput = select.parentElement.querySelector('.harga-satuan');
    hargaInput.value = harga ? 'Rp ' + Number(harga).toLocaleString('id-ID') : '';
}

function hitungTotal() {
    let total = 0;
    document.querySelectorAll('.produk-row').forEach(row => {
        const select = row.querySelector('select');
        const jumlah = parseInt(row.querySelector('input[name="jumlah[]"]').value) || 0;
        const harga = parseInt(select.options[select.selectedIndex]?.getAttribute('data-harga')) || 0;
        total += harga * jumlah;
    });
    document.getElementById('totalBelanja').innerText = 'Total Belanja: Rp ' + total.toLocaleString('id-ID');
}
</script>
</body>
</html>
