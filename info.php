<?php
declare(strict_types=1);
require __DIR__ . '/bootstrap.php';
require __DIR__ . '/includes/layout.php';

$hal = $_GET['hal'] ?? 'tos';
if ($hal === 'ukuran') {
    $judul = 'Size Chart Kaos';
    $gambar = 'size-chart-kaos.jpg';
} else {
    $judul = 'Syarat Penukaran Barang';
    $gambar = 'syarat-penukaran.jpg';
}
tampilHeader($judul);
?>
<main class="wrap info" style="max-width:760px">
    <div class="judul"><h2><?= e($judul) ?></h2></div>
    <img src="assets/img/<?= $gambar ?>" alt="<?= e($judul) ?>">
</main>
<?php tampilFooter(); ?>
