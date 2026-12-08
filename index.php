<?php
declare(strict_types=1);
require __DIR__ . '/bootstrap.php';
require __DIR__ . '/includes/layout.php';

$kat = $_GET['kat'] ?? '';
$q   = trim($_GET['q'] ?? '');

$produk = array_filter(repo()->semua(), function (Produk $p) use ($kat, $q): bool {
    if ($p->isDiarsipkan()) return false;
    if ($kat !== '' && $p->getKategori() !== $kat) return false;
    if ($q !== '' && stripos($p->getNama(), $q) === false) return false;
    return true;
});

tampilHeader('Katalog');
?>
<section class="hero">
    <h1>THERE</h1>
    <h1 class="garis">LINES</h1>
    <p>Nothing is straight except lines</p>
    <a class="pill" href="#katalog">EXPLORE</a>
    <div class="dots"><span class="on"></span><span></span><span></span><span></span></div>
</section>

<div class="strip">
    <b>New Arrival!</b>
    <a href="#katalog">Explore &rsaquo;</a>
</div>

<main class="wrap" id="katalog">
    <?php tampilFlash(); ?>
    <div class="judul">
        <h2>Katalog Produk Kami</h2>
        <p>Temukan berbagai produk pilihan terbaik di sini</p>
    </div>

    <div class="filter">
        <a class="chip <?= $kat === '' ? 'aktif' : '' ?>" href="index.php#katalog">Semua</a>
        <a class="chip <?= $kat === 'tas' ? 'aktif' : '' ?>" href="index.php?kat=tas#katalog">Tas</a>
        <a class="chip <?= $kat === 'kaos' ? 'aktif' : '' ?>" href="index.php?kat=kaos#katalog">Kaos</a>
    </div>

    <?php if (!$produk): ?>
        <p style="text-align:center">Produk tidak ditemukan.</p>
    <?php else: ?>
    <div class="grid">
        <?php foreach ($produk as $p): ?>
        <article class="kartu">
            <div class="foto"><img src="assets/img/<?= e($p->getGambar()) ?>" alt="<?= e($p->getNama()) ?>"></div>
            <div class="isi">
                <span class="badge"><?= e($p->getKategori()) ?></span>
                <h3><?= e($p->getNama()) ?></h3>
                <div class="harga"><?= rupiah($p->getHarga()) ?></div>
                <div class="stok">Stok tersedia: <?= $p->getStok() ?> Pcs (<?= e($p->getStatusStok()) ?>)</div>
                <div class="stok"><?= e($p->getDeskripsiKhusus()) ?></div>
                <?php if ($p->getStok() > 0): ?>
                    <a class="btn" href="beli.php?id=<?= $p->getId() ?>">Beli Sekarang</a>
                <?php else: ?>
                    <span class="btn mati">Stok Habis</span>
                <?php endif; ?>
            </div>
        </article>
        <?php endforeach; ?>
    </div>
    <?php endif; ?>
</main>
<?php tampilFooter(); ?>
