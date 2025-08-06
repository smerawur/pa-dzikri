<!doctype html>
<html>
    <head>
        <title>Form tambah buku</title>
        <style>
        
            body {
                font-family: Arial, sans-serif;
                background-color: #f0f0f0;
                padding: 20px;
            }
            h2 {
            text-align: center;
        }
        </style>
    </head>
    <body>
        <h2>form tambah buku perpustakaan</h2>
        <form action="perpustakaan.php" method="POST">
            <label for="judul">judul buku:</label><br>
            <input type="text" id="judul" name="judul" required><br><br>

            <label for="pengarang">pengarang:</label><br>
            <input type="text" id="pengarang" name="pengarang" required><br><br>

            <label for="tahun">tahun terbit:</label><br>
            <input type="number" id="tahun" name="tahun" required><br><br>

            <label for="penerbit">penerbit:</label><br>
            <input type="text" id="penerbit" name="penerbit" required><br><br>

            <input type="submit" value="simpan">
        </form>
    </body>
</html>

<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $judul     = $_POST['judul'];
    $pengarang = $_POST['pengarang'];
    $tahun     = $_POST['tahun'];
    $penerbit  = $_POST['penerbit'];
}

    if (!empty($judul) && !empty($pengarang) && !empty($tahun)) {
        echo "<h2>Data Buku Berhasil Ditambahkan</h2>";
        echo "<p><strong>Judul:</strong> $judul</p>";
        echo "<p><strong>Pengarang:</strong> $pengarang</p>";
        echo "<p><strong>Tahun Terbit:</strong> $tahun</p>";
        echo "<p><strong>Penerbit:</strong> $penerbit</p>";
}