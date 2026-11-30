<?php
// Aktifkan pelaporan error saat pengembangan (matikan atau sesuaikan di server produksi)
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Mulai session jika dibutuhkan (misalnya untuk data pengguna atau pesan flash)
session_start();

// Fungsi bantu untuk membersihkan output HTML agar aman dari XSS
function e(string $text): string
{
    return htmlspecialchars($text, ENT_QUOTES, 'UTF-8');
}

// Data contoh
$judulHalaman = 'Beranda Sederhana';
$namaPengunjung = 'Pengunjung';
$pesan = '';

// Proses form jika metode permintaan adalah POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $inputNama = trim($_POST['nama'] ?? '');

    if ($inputNama === '') {
        $pesan = 'Silakan masukkan nama Anda terlebih dahulu.';
    } else {
        $namaPengunjung = $inputNama;
        $pesan = 'Halo, ' . $namaPengunjung . '! Data berhasil diproses.';
    }
}

// Muat bagian header
require_once __DIR__ . '/includes/header.php';
?>

<main class="container">
    <h1><?= e($judulHalaman) ?></h1>
    <p>Selamat datang, <strong><?= e($namaPengunjung) ?></strong>.</p>

    <?php if ($pesan !== ''): ?>
        <div class="alert">
            <?= e($pesan) ?>
        </div>
    <?php endif; ?>

    <form method="POST" action="<?= e($_SERVER['PHP_SELF']) ?>">
        <label for="nama">Masukkan Nama:</label>
        <input type="text" id="nama" name="nama" placeholder="Contoh: Budi" required>
        <button type="submit">Kirim</button>
    </form>
</main>

<?php
// Muat bagian footer
require_once __DIR__ . '/includes/footer.php';