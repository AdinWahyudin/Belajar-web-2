<?php
include 'koneksi.php';

$id = $_GET['id'];
$data = mysqli_query($conn, "SELECT * FROM posts WHERE id = $id");
$row = mysqli_fetch_assoc($data);

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $judul = $_POST['judul'];
    $isi = $_POST['isi'];
    mysqli_query($conn, "UPDATE posts SET judul='$judul', isi='$isi' WHERE id=$id");
    header("Location: index.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Project</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="edit-page">
        <div class="edit-box">
            <h2>✏️ Edit Project</h2>
            <form method="POST">
                <input type="text" name="judul" value="<?= htmlspecialchars($row['judul']) ?>" required>
                <textarea name="isi" rows="5" required><?= htmlspecialchars($row['isi']) ?></textarea>
                <div class="edit-actions">
                    <button type="submit">💾 Simpan</button>
                    <a href="index.php">← Kembali</a>
                </div>
            </form>
        </div>
    </div>
</body>
</html>
