<?php
include 'koneksi.php';

$judul = $_POST['judul'];
$isi = $_POST['isi'];

$query = "INSERT INTO posts (judul, isi) VALUES ('$judul', '$isi')";
mysqli_query($conn, $query);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Berhasil Disimpan</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="proses-page">
        <div class="proses-box">
            <div style="font-size: 2.5rem">✅</div>
            <h2>Berhasil Disimpan!</h2>
            <p>Project baru sudah ditambahkan.</p>
            <a href="index.php">← Kembali</a>
        </div>
    </div>
</body>
</html>