<?php
require 'koneksi.php';

// ============================================
// 1. AMBIL DATA YANG MAU DIEDIT BERDASARKAN ID
// ============================================
$id = (int) ($_GET['id'] ?? 0);

$stmt = $pdo->prepare('SELECT * FROM mahasiswa WHERE id = ?');
$stmt->execute([$id]);
$m = $stmt->fetch();

if (!$m) {
    die('Data tidak ditemukan. <a href="index.php">Kembali</a>');
}

// ============================================
// 2. PROSES UPDATE (jalan saat form dikirim)
// ============================================
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama    = trim($_POST['nama'] ?? '');
    $jurusan = trim($_POST['jurusan'] ?? '');

    if ($nama === '' || $jurusan === '') {
        $error = 'Nama dan jurusan wajib diisi.';
        $m['nama']    = $nama;
        $m['jurusan'] = $jurusan;
    } else {
        $stmt = $pdo->prepare('UPDATE mahasiswa SET nama = ?, jurusan = ? WHERE id = ?');
        $stmt->execute([$nama, $jurusan, $id]);

        header('Location: index.php?pesan=ubah');
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Mahasiswa</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="wadah">
    <h1>Edit Mahasiswa</h1>

    <?php if ($error): ?>
        <div class="gagal"><?= e($error) ?></div>
    <?php endif; ?>

    <form method="POST" class="form">
        <input type="text" name="nama" value="<?= e($m['nama']) ?>" required>
        <input type="text" name="jurusan" value="<?= e($m['jurusan']) ?>" required>
        <button type="submit">Simpan Perubahan</button>
    </form>

    <a href="index.php">&larr; Kembali</a>
</div>
</body>
</html>
