<!DOCTYPE html>
<html>
<head>
    <title>Form Pembelian mimake</title>
</head>
<body>
    <h2>Form Pembelian Barang di mimake</h2>
    <form action="proses_supermarket.php" method="post">
        <label for="nama_pembeli">Nama Pembeli:</label><br>
        <input type="text" name="nama_pembeli" required><br><br>

        <label for="nama_barang">Nama Barang:</label><br>
        <input type="text" name="nama_barang" required><br><br>

        <label for="jumlah">Jumlah:</label><br>
        <input type="number" name="jumlah" min="1" required><br><br>

        <label for="harga_satuan">Harga Satuan (Rp):</label><br>
        <input type="number" name="harga_satuan" min="100" required><br><br>

        <input type="submit" value="Hitung Total">
    </form>
</body>
</html>

<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nama = $_POST['nama_pembeli'];
    $barang = $_POST['nama_barang'];
    $jumlah = $_POST['jumlah'];
    $harga = $_POST['harga_satuan'];
    
    $total = $jumlah * $harga;

    echo "<h2>Detail Pembelian</h2>";
    echo "Nama Pembeli: " . htmlspecialchars($nama) . "<br>";
    echo "Nama Barang: " . htmlspecialchars($barang) . "<br>";
    echo "Jumlah: " . intval($jumlah) . "<br>";
    echo "Harga Satuan: Rp " . number_format($harga, 0, ',', '.') . "<br>";
    echo "<strong>Total Bayar: Rp " . number_format($total, 0, ',', '.') . "</strong>";
} else {
    echo "Data belum dikirim.";
}
?>