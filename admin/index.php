<?php
declare(strict_types=1);
require __DIR__ . '/../bootstrap.php';
require __DIR__ . '/../includes/layout.php';
wajibAdmin();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id   = (int) ($_POST['id'] ?? 0);
    $aksi = $_POST['aksi'] ?? '';
    $p    = repo()->cari($id);
    if ($p === null) {
        setFlash('err', 'Produk tidak ditemukan.');
    } elseif ($aksi === 'hapus') {
        repo()->hapus($id);
        setFlash('ok', "Produk \"{$p->getNama()}\" dihapus.");
    } elseif ($aksi === 'arsip') {
        if ($p->arsipkan()) {
            repo()->simpan($p);
            setFlash('ok', "Produk \"{$p->getNama()}\" diarsipkan dan tidak tampil ke pembeli.");
        } else {
            setFlash('err', 'Produk sudah diarsipkan.');
        }
    }
    header('Location: index.php');
    exit;
}

$semua = repo()->semua();
$totalStok = array_sum(array_map(fn(Produk $p) => $p->getStok(), $semua));
$menipis = count(array_filter($semua, fn(Produk $p) => $p->getStok() <= Produk::STOK_MENIPIS && !$p->isDiarsipkan()));

tampilHeader('Dashboard Admin', '../', false);
?>
<main class="wrap">
    <?php tampilFlash(); ?>
    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:20px;gap:10px;flex-wrap:wrap">
        <h2>Dashboard Admin</h2>
        <div class="aksi"><a class="btn kecil outline" href="pesanan.php">Riwayat Pesanan</a><a class="btn kecil" href="form.php">+ Tambah Produk</a></div>
    </div>

    <div class="statistik">
        <div class="stat"><b><?= count($semua) ?></b>Total produk</div>
        <div class="stat"><b><?= $totalStok ?></b>Total stok (Pcs)</div>
        <div class="stat"><b><?= $menipis ?></b>Stok menipis / habis</div>
    </div>

    <div class="tabel-scroll">
    <table>
        <thead><tr><th>Foto</th><th>Nama</th><th>Kategori</th><th>Harga</th><th>Stok</th><th>Status</th><th>Aksi</th></tr></thead>
        <tbody>
        <?php foreach ($semua as $p): ?>
            <tr>
                <td><img class="thumb" src="../assets/img/<?= e($p->getGambar()) ?>" alt=""></td>
                <td><b><?= e($p->getNama()) ?></b><br><small><?= e($p->getDeskripsiKhusus()) ?></small></td>
                <td><span class="badge"><?= e($p->getKategori()) ?></span></td>
                <td><?= rupiah($p->getHarga()) ?></td>
                <td><?= $p->getStok() ?> <small>(<?= e($p->getStatusStok()) ?>)</small></td>
                <td><?= $p->isDiarsipkan() ? '<span class="badge putih">Diarsipkan</span>' : '<span class="badge">Tayang</span>' ?></td>
                <td>
                    <div class="aksi">
                        <a class="btn kecil outline" href="form.php?id=<?= $p->getId() ?>">Edit</a>
                        <?php if (!$p->isDiarsipkan()): ?>
                        <form method="post"><input type="hidden" name="id" value="<?= $p->getId() ?>"><input type="hidden" name="aksi" value="arsip">
                            <button class="btn kecil outline" type="submit">Arsipkan</button></form>
                        <?php endif; ?>
                        <form method="post" onsubmit="return confirm('Hapus produk ini secara permanen?')">
                            <input type="hidden" name="id" value="<?= $p->getId() ?>"><input type="hidden" name="aksi" value="hapus">
                            <button class="btn kecil bahaya" type="submit">Hapus</button></form>
                    </div>
                </td>
            </tr>
        <?php endforeach; ?>
        <?php if (!$semua): ?><tr><td colspan="7">Belum ada produk.</td></tr><?php endif; ?>
        </tbody>
    </table>
    </div>
</main>
<?php tampilFooter('../'); ?>
