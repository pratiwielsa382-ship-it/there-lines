<?php
declare(strict_types=1);

/** $base = '' untuk halaman utama, '../' untuk halaman di folder admin. */
function tampilHeader(string $judul, string $base = '', bool $adaCari = true): void
{
    $q = e($_GET['q'] ?? '');
    $admin = !empty($_SESSION['admin']);
    ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($judul) ?> | There Lines</title>
    <link rel="stylesheet" href="<?= $base ?>assets/css/style.css">
</head>
<body>
<header class="nav">
    <a class="logo" href="<?= $base ?>index.php" title="There Lines">TL</a>
    <?php if ($adaCari): ?>
    <form class="cari" action="<?= $base ?>index.php" method="get">
        <input type="text" name="q" value="<?= $q ?>" placeholder="There Lines — Supply">
        <button type="submit" aria-label="Cari">&#128269;</button>
    </form>
    <?php endif; ?>
    <button class="burger" id="burger" aria-label="Menu">&#9776;</button>
    <nav class="menu" id="menu">
        <a href="<?= $base ?>index.php">Katalog</a>
        <a href="<?= $base ?>info.php?hal=ukuran">Size Chart Kaos</a>
        <a href="<?= $base ?>info.php?hal=tos">Syarat Penukaran</a>
        <?php if ($admin): ?>
            <a href="<?= $base ?>admin/index.php">Dashboard Admin</a>
            <a href="<?= $base ?>admin/pesanan.php">Riwayat Pesanan</a>
            <a href="<?= $base ?>admin/login.php?keluar=1">Keluar</a>
        <?php else: ?>
            <a href="<?= $base ?>admin/login.php">Masuk Admin</a>
        <?php endif; ?>
    </nav>
</header>
<?php
}

function tampilFooter(string $base = ''): void
{
    ?>
<footer>
    <p>&copy; <?= date('Y') ?> THERE LINES &mdash; Nothing is straight except lines.</p>
    <p>
        <a href="<?= $base ?>info.php?hal=tos">Syarat Penukaran</a>
        <a href="<?= $base ?>info.php?hal=ukuran">Size Chart</a>
    </p>
</footer>
<script>
document.getElementById('burger').addEventListener('click', function () {
    document.getElementById('menu').classList.toggle('buka');
});
</script>
</body>
</html>
<?php
}

function tampilFlash(): void
{
    $f = ambilFlash();
    if ($f) {
        echo '<div class="alert ' . ($f[0] === 'ok' ? 'ok' : 'err') . '">' . e($f[1]) . '</div>';
    }
}
