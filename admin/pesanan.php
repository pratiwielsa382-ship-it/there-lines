<?php
declare(strict_types=1);
require __DIR__ . '/../bootstrap.php';
require __DIR__ . '/../includes/layout.php';
wajibAdmin();

$daftar = pesananRepo()->semua();
$totalPendapatan = array_sum(array_map(fn(Pesanan $o) => $o->getTotal(), $daftar));
$totalItem = array_sum(array_map(fn(Pesanan $o) => $o->getJumlah(), $daftar));

tampilHeader('Riwayat Pesanan', '../', false);
?>
<main class="wrap">
    <p><a href="index.php">&larr; Kembali ke dashboard</a></p><br>
    <h2 style="margin-bottom:20px">Riwayat Pesanan</h2>

    <div class="statistik">
        <div class="stat"><b><?= count($daftar) ?></b>Total pesanan</div>
        <div class="stat"><b><?= $totalItem ?></b>Barang terjual (Pcs)</div>
        <div class="stat"><b><?= rupiah($totalPendapatan) ?></b>Total pendapatan</div>
    </div>

    <div class="tabel-scroll">
    <table>
        <thead><tr><th>No</th><th>Waktu</th><th>Pembeli</th><th>Produk</th><th>Ukuran</th><th>Jumlah</th><th>Total</th></tr></thead>
        <tbody>
        <?php foreach ($daftar as $o): ?>
            <tr>
                <td>#<?= $o->getId() ?></td>
                <td><?= e($o->getWaktu()) ?></td>
                <td><?= e($o->getPembeli()) ?></td>
                <td><?= e($o->getNamaProduk()) ?></td>
                <td><?= $o->getUkuran() !== '' ? e($o->getUkuran()) : '-' ?></td>
                <td><?= $o->getJumlah() ?></td>
                <td><b><?= rupiah($o->getTotal()) ?></b></td>
            </tr>
        <?php endforeach; ?>
        <?php if (!$daftar): ?><tr><td colspan="7">Belum ada pesanan.</td></tr><?php endif; ?>
        </tbody>
    </table>
    </div>
</main>
<?php tampilFooter('../'); ?>
