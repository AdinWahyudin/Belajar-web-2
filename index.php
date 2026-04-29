<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Adin Wahyudin — Portfolio</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body>

<!-- HEADER -->
<header>
    <div class="container">
        <h1>Adin Wahyudin</h1>
        <p>Web Developer Pemula 🚀</p>
        <nav>
            <a href="#about">About</a>
            <a href="#skills">Skills</a>
            <a href="#projects">Projects</a>
        </nav>
    </div>
</header>

<!-- TENTANG SAYA -->
<section id="about">
    <div class="container">
        <h2>👤 Tentang Saya</h2>
        <div class="about-box">
            <img src="foto1.jpeg" alt="Foto Adin" class="foto">
            <div>
                <p>Hallo! Nama saya <strong>Adin Wahyudin</strong>, tinggal di Selabintana. 
                Saya Mahasiswa semester 4 di <strong>Universitas Muhammadiyah Sukabumi</strong>, 
                prodi Teknik Informatika, Fakultas Sains dan Teknologi.</p>
                <p>Saat ini saya sedang mengerjakan tugas mata kuliah Pemrograman Web.</p>
            </div>
        </div>
    </div>
</section>

<!-- SKILL -->
<section id="skills">
    <div class="container">
        <h2>💡 Skills</h2>
        <div class="skill-list">
            <div class="skill-item">
                <span>HTML</span>
                <div class="bar"><div class="fill" style="width: 85%"></div></div>
            </div>
            <div class="skill-item">
                <span>CSS</span>
                <div class="bar"><div class="fill" style="width: 75%"></div></div>
            </div>
            <div class="skill-item">
                <span>JavaScript</span>
                <div class="bar"><div class="fill" style="width: 65%"></div></div>
            </div>
            <div class="skill-item">
                <span>PHP & MySQL</span>
                <div class="bar"><div class="fill" style="width: 70%"></div></div>
            </div>
        </div>
    </div>
</section>

<!-- PROJECTS -->
<section id="projects">
    <div class="container">
        <h2>📂 Projects</h2>

        <!-- FORM TAMBAH -->
        <div class="form-box">
            <h3>➕ Tambah Project</h3>
            <form method="POST" action="proses.php">
                <input type="text" name="judul" placeholder="Nama Project" required>
                <textarea name="isi" placeholder="Deskripsi Project" rows="3" required></textarea>
                <button type="submit">Simpan</button>
            </form>
        </div>

        <!-- DAFTAR PROJECT -->
        <?php
        include 'koneksi.php';
        $data = mysqli_query($conn, "SELECT * FROM posts ORDER BY id DESC");

        if (mysqli_num_rows($data) > 0) {
            while ($row = mysqli_fetch_assoc($data)) {
        ?>
            <div class="card">
                <h3><?= htmlspecialchars($row['judul']) ?></h3>
                <p><?= htmlspecialchars($row['isi']) ?></p>
                <div class="card-actions">
                    <a href="edit.php?id=<?= $row['id'] ?>" class="btn-edit">✏️ Edit</a>
                    <a href="hapus.php?id=<?= $row['id'] ?>" class="btn-hapus" onclick="return confirm('Yakin hapus?')">🗑️ Hapus</a>
                </div>
            </div>
        <?php }} else { ?>
            <p class="empty">Belum ada project. Tambahkan yang pertama!</p>
        <?php } ?>
    </div>
</section>

<!-- FOOTER -->
<footer>
    <p>Dibuat oleh <strong>Adin Wahyudin</strong> - <?= date('Y') ?></p>
</footer>

<script src="script.js"></script>
</body>
</html>