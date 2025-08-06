<!DOCTYPE html>
<html>
<head>
    <title>Form Bank Mini</title>
</head>
<body>
    <h2>Form Transaksi Bank Mini</h2>
    <form action="proses_bank_mini.php" method="post">
        <label>Nama Siswa:</label><br>
        <input type="text" name="nama" required><br><br>

        <label>Kelas:</label><br>
        <input type="text" name="kelas" required><br><br>

        <label>Jenis Transaksi:</label><br>
        <select name="jenis" required>
            <option value="Setor">Setor</option>
            <option value="Tarik">Tarik</option>
        </select><br><br>

        <label>Jumlah (Rp):</label><br>
        <input type="number" name="jumlah" required><br><br>

        <input type="submit" value="Kirim">
    </form>
</body>
</html>

<?php
$nama   = $_POST['nama'];
$kelas  = $_POST['kelas'];
$jenis  = $_POST['jenis'];
$jumlah = $_POST['jumlah'];

echo "<h2>Transaksi Berhasil!</h2>";
echo "Nama Siswa: $nama<br>";
echo "Kelas: $kelas<br>";
echo "Jenis Transaksi: $jenis<br>";
echo "Jumlah: Rp " . number_format($jumlah, 0, ',', '.') . "<br>";

?>