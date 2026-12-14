<?php
require 'koneksi.php';

// ============================================
// 1. PROSES SIMPAN (jalan saat form dikirim)
// ============================================
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama    = trim($_POST['nama'] ?? '');
    $jurusan = trim($_POST['jurusan'] ?? '');

    if ($nama === '' || $jurusan === '') {
        $error = 'Nama dan jurusan wajib diisi.';
    } else {
        // Tanda ? diisi belakangan -> aman dari SQL injection
        $stmt = $pdo->prepare('INSERT INTO mahasiswa (nama, jurusan) VALUES (?, ?)');
        $stmt->execute([$nama, $jurusan]);

        // Kembali ke halaman ini supaya data tidak terkirim dua kali saat refresh
        header('Location: index.php?pesan=tambah');
        exit;
    }
}

// ============================================
// 2. AMBIL SEMUA DATA UNTUK DITAMPILKAN
// ============================================
$mahasiswa = $pdo->query('SELECT * FROM mahasiswa ORDER BY id DESC')->fetchAll();

$pesan = [
    'tambah' => 'Data berhasil ditambahkan.',
    'ubah'   => 'Data berhasil diubah.',
    'hapus'  => 'Data berhasil dihapus.',
][$_GET['pesan'] ?? ''] ?? '';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Mahasiswa</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="wadah">
    <h1>Data Mahasiswa</h1>

    <?php if ($pesan): ?>
        <div class="sukses"><?= e($pesan) ?></div>
    <?php endif; ?>
    <?php if ($error): ?>
        <div class="gagal"><?= e($error) ?></div>
    <?php endif; ?>

    <!-- FORM TAMBAH DATA -->
    <form method="POST" class="form">
        <input type="text" name="nama" placeholder="Nama" required>
        <input type="text" name="jurusan" placeholder="Jurusan" required>
        <button type="submit">Simpan</button>
    </form>

    <!-- TABEL DATA -->
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama</th>
                <th>Jurusan</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
        <?php if (!$mahasiswa): ?>
            <tr><td colspan="4" class="kosong">Belum ada data.</td></tr>
        <?php endif; ?>

        <?php foreach ($mahasiswa as $i => $m): ?>
            <tr>
                <td><?= $i + 1 ?></td>
                <td><?= e($m['nama']) ?></td>
                <td><?= e($m['jurusan']) ?></td>
                <td>
                    <a href="edit.php?id=<?= e($m['id']) ?>" class="btn-edit">Edit</a>
                    <form method="POST" action="hapus.php" class="inline"
                          onsubmit="return confirm('Yakin hapus data ini?')">
                        <input type="hidden" name="id" value="<?= e($m['id']) ?>">
                        <button type="submit" class="btn-hapus">Hapus</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>
</body>
</html>
