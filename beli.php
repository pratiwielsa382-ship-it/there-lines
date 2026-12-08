<?php
declare(strict_types=1);
require __DIR__ . '/bootstrap.php';
require __DIR__ . '/includes/layout.php';

$id = (int) ($_GET['id'] ?? $_POST['id'] ?? 0);
$p  = repo()->cari($id);

if ($p === null || $p->isDiarsipkan()) {
    http_response_code(404);
    tampilHeader('Produk tidak ditemukan');
    echo '<main class="wrap"><p>Produk tidak ditemukan. <a href="index.php"><b>Kembali ke katalog</b></a></p></main>';
    tampilFooter();
    exit;
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $nama = trim($_POST['nama'] ?? '');
        if ($nama === '') {
            throw new InvalidArgumentException('Nama pembeli wajib diisi.');
        }
        $jumlah = (int) ($_POST['jumlah'] ?? 0);
        $ukuran = '';
        if ($p instanceof DapatDipilihUkuran) {
            $ukuran = $_POST['ukuran'] ?? '';
            if (!in_array($ukuran, $p->getUkuranTersedia(), true)) {
                throw new InvalidArgumentException('Pilih ukuran yang tersedia.');
            }
        }
        $p->kurangiStok($jumlah);
        repo()->simpan($p);
        pesananRepo()->tambah(new Pesanan(
            pesananRepo()->idBerikutnya(), $nama, $p->getId(), $p->getNama(), $ukuran, $jumlah, $p->getHarga()
        ));
        repo()->catat("BELI {$jumlah}x {$p->getNama()} oleh {$nama}" . ($ukuran ? " (ukuran {$ukuran})" : ''));
        setFlash('ok', "Terima kasih, {$nama}! Pesanan {$jumlah}x {$p->getNama()}" . ($ukuran ? " ukuran {$ukuran}" : '') . ' berhasil dibuat.');
        header('Location: index.php#katalog');
        exit;
    } catch (InvalidArgumentException | LogicException $ex) {
        $error = $ex->getMessage();
    }
}

tampilHeader($p->getNama());
?>
<main class="wrap">
    <p><a href="index.php#katalog">&larr; Kembali ke katalog</a></p><br>
    <?php if ($error): ?><div class="alert err"><?= e($error) ?></div><?php endif; ?>
    <div class="detail">
        <div class="kartu"><div class="foto"><img src="assets/img/<?= e($p->getGambar()) ?>" alt="<?= e($p->getNama()) ?>"></div></div>
        <div>
            <span class="badge"><?= e($p->getKategori()) ?></span>
            <h2 style="margin:10px 0"><?= e($p->getNama()) ?></h2>
            <div class="harga" style="font-size:26px"><?= rupiah($p->getHarga()) ?></div>
            <p class="stok" style="margin:8px 0 20px">
                Stok: <?= $p->getStok() ?> Pcs (<?= e($p->getStatusStok()) ?>)<br>
                <?= e($p->getDeskripsiKhusus()) ?>
            </p>

            <form method="post">
                <input type="hidden" name="id" value="<?= $p->getId() ?>">
                <div class="baris">
                    <label for="nama">Nama pembeli</label>
                    <input type="text" id="nama" name="nama" value="<?= e($_POST['nama'] ?? '') ?>" required>
                </div>
                <?php if ($p instanceof DapatDipilihUkuran): ?>
                <div class="baris">
                    <label for="ukuran">Ukuran <a href="info.php?hal=ukuran" style="text-decoration:underline;font-weight:400">(lihat size chart)</a></label>
                    <select id="ukuran" name="ukuran" required>
                        <?php foreach ($p->getUkuranTersedia() as $u): ?>
                            <option value="<?= e($u) ?>"><?= e($u) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <?php endif; ?>
                <div class="baris">
                    <label for="jumlah">Jumlah</label>
                    <input type="number" id="jumlah" name="jumlah" min="1" max="<?= $p->getStok() ?>" value="1" required>
                </div>
                <button class="btn" type="submit" <?= $p->getStok() === 0 ? 'disabled' : '' ?>>Beli Sekarang</button>
            </form>
        </div>
    </div>
</main>
<?php tampilFooter(); ?>
