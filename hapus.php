<?php
require 'koneksi.php';

// Hapus hanya lewat POST (bukan link biasa) supaya tidak terhapus tidak sengaja
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int) ($_POST['id'] ?? 0);

    $stmt = $pdo->prepare('DELETE FROM mahasiswa WHERE id = ?');
    $stmt->execute([$id]);
}

header('Location: index.php?pesan=hapus');
exit;
