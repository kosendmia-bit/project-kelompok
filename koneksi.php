<?php
// ============================================
// KONEKSI KE SQL SERVER
// Pengaturan diambil dari config.php (beda di tiap laptop)
// ============================================
if (!file_exists(__DIR__ . '/config.php')) {
    die('File config.php belum ada. Salin config.example.php menjadi config.php lalu isi password database kamu.');
}

$c = require __DIR__ . '/config.php';

try {
    $pdo = new PDO(
        "sqlsrv:Server={$c['server']};Database={$c['db']};TrustServerCertificate=1",
        $c['user'],
        $c['pass']
    );
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die('Koneksi gagal: ' . $e->getMessage());
}

// Fungsi kecil supaya teks aman ditampilkan di HTML (mencegah XSS)
function e($teks)
{
    return htmlspecialchars((string) $teks, ENT_QUOTES, 'UTF-8');
}
