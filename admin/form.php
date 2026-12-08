<?php
declare(strict_types=1);
require __DIR__ . '/../bootstrap.php';
require __DIR__ . '/../includes/layout.php';
wajibAdmin();

$id = (int) ($_GET['id'] ?? 0);
$lama = $id > 0 ? repo()->cari($id) : null;
if ($id > 0 && $lama === null) {
    setFlash('err', 'Produk tidak ditemukan.');
    header('Location: index.php');
    exit;
}

function unggahGambar(): ?string
{
    $f = $_FILES['unggah'] ?? null;
    if (!$f || $f['error'] === UPLOAD_ERR_NO_FILE) {
        return null;
    }
    if ($f['error'] !== UPLOAD_ERR_OK) {
        throw new InvalidArgumentException('Gagal mengunggah gambar.');
    }
    $ext = strtolower(pathinfo($f['name'], PATHINFO_EXTENSION));
    if (!in_array($ext, ['jpg', 'jpeg', 'png', 'webp'], true) || @getimagesize($f['tmp_name']) === false) {
        throw new InvalidArgumentException('Gambar harus berformat JPG, PNG, atau WEBP.');
    }
    if ($f['size'] > 2 * 1024 * 1024) {
        throw new InvalidArgumentException('Ukuran gambar maksimal 2 MB.');
    }
    $nama = 'produk-' . time() . '.' . $ext;
    if (!move_uploaded_file($f['tmp_name'], __DIR__ . '/../assets/img/' . $nama)) {
        throw new InvalidArgumentException('Gambar tidak dapat disimpan.');
    }
    return $nama;
}

$daftarGambar = [];
foreach (glob(__DIR__ . '/../assets/img/*.{jpg,jpeg,png,webp}', GLOB_BRACE) ?: [] as $berkas) {
    $n = basename($berkas);
    if (preg_match('/^(tas|kaos|produk)-/', $n)) {
        $daftarGambar[] = $n;
    }
}

$error = '';
$kategori = $lama ? $lama->getKategori() : ($_POST['kategori'] ?? Produk::KATEGORI_TAS);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $idBaru  = $lama ? $lama->getId() : repo()->idBerikutnya();
        $nama    = (string) ($_POST['nama'] ?? '');
        $harga   = (int) ($_POST['harga'] ?? 0);
        $stok    = (int) ($_POST['stok'] ?? 0);
        $bahan   = (string) ($_POST['bahan'] ?? '');
        $gambar  = unggahGambar() ?? (string) ($_POST['gambar'] ?? '');
        $arsip   = isset($_POST['diarsipkan']);

        if ($kategori === Produk::KATEGORI_KAOS) {
            $produk = new Kaos($idBaru, $nama, $harga, $stok, $gambar, $bahan, (array) ($_POST['ukuran'] ?? []), $arsip);
        } else {
            $produk = new Tas($idBaru, $nama, $harga, $stok, $gambar, $bahan, $arsip);
        }
        repo()->simpan($produk);
        setFlash('ok', $lama ? 'Produk berhasil diperbarui.' : 'Produk berhasil ditambahkan.');
        header('Location: index.php');
        exit;
    } catch (InvalidArgumentException $ex) {
        $error = $ex->getMessage();
    }
}

// Nilai awal form
$v = [
    'nama'   => $_POST['nama']   ?? ($lama ? $lama->getNama() : ''),
    'harga'  => $_POST['harga']  ?? ($lama ? $lama->getHarga() : 75000),
    'stok'   => $_POST['stok']   ?? ($lama ? $lama->getStok() : 10),
    'bahan'  => $_POST['bahan']  ?? ($lama && method_exists($lama, 'getBahan') ? $lama->getBahan() : ''),
    'gambar' => $_POST['gambar'] ?? ($lama ? $lama->getGambar() : ($daftarGambar[0] ?? '')),
];
$ukuranTerpilih = $_POST['ukuran'] ?? ($lama instanceof DapatDipilihUkuran ? $lama->getUkuranTersedia() : Kaos::SEMUA_UKURAN);
$arsipAktif = $_SERVER['REQUEST_METHOD'] === 'POST' ? isset($_POST['diarsipkan']) : ($lama ? $lama->isDiarsipkan() : false);

tampilHeader($lama ? 'Edit Produk' : 'Tambah Produk', '../', false);
?>
<main class="wrap" style="max-width:640px">
    <p><a href="index.php">&larr; Kembali ke dashboard</a></p><br>
    <h2 style="margin-bottom:20px"><?= $lama ? 'Edit Produk' : 'Tambah Produk' ?></h2>
    <?php if ($error): ?><div class="alert err"><?= e($error) ?></div><?php endif; ?>

    <form method="post" enctype="multipart/form-data">
        <div class="baris">
            <label for="kategori">Kategori</label>
            <?php if ($lama): ?>
                <input type="text" value="<?= e(ucfirst($kategori)) ?>" disabled>
            <?php else: ?>
                <select id="kategori" name="kategori">
                    <option value="tas" <?= $kategori === 'tas' ? 'selected' : '' ?>>Tas</option>
                    <option value="kaos" <?= $kategori === 'kaos' ? 'selected' : '' ?>>Kaos</option>
                </select>
            <?php endif; ?>
        </div>
        <div class="baris"><label>Nama produk</label><input type="text" name="nama" value="<?= e((string) $v['nama']) ?>" required></div>
        <div class="baris"><label>Harga (Rp)</label><input type="number" name="harga" min="1" value="<?= e((string) $v['harga']) ?>" required></div>
        <div class="baris"><label>Stok (Pcs)</label><input type="number" name="stok" min="0" value="<?= e((string) $v['stok']) ?>" required></div>
        <div class="baris"><label>Bahan</label><input type="text" name="bahan" value="<?= e((string) $v['bahan']) ?>" placeholder="Cordura Waterproof / Cotton Combed 30s"></div>

        <div class="baris" id="boxUkuran" <?= $kategori === 'kaos' ? '' : 'style="display:none"' ?>>
            <label>Ukuran tersedia (khusus kaos)</label>
            <div class="ukuran">
                <?php foreach (Kaos::SEMUA_UKURAN as $u): ?>
                    <label><input type="checkbox" name="ukuran[]" value="<?= $u ?>" <?= in_array($u, $ukuranTerpilih, true) ? 'checked' : '' ?>> <?= $u ?></label>
                <?php endforeach; ?>
            </div>
        </div>

        <div class="baris">
            <label>Pilih gambar</label>
            <select name="gambar">
                <?php foreach ($daftarGambar as $g): ?>
                    <option value="<?= e($g) ?>" <?= $g === $v['gambar'] ? 'selected' : '' ?>><?= e($g) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="baris"><label>Atau unggah gambar baru (JPG/PNG/WEBP, maks 2 MB)</label><input type="file" name="unggah" accept="image/*"></div>
        <div class="baris"><label style="font-weight:500"><input type="checkbox" name="diarsipkan" <?= $arsipAktif ? 'checked' : '' ?>> Arsipkan (sembunyikan dari pembeli)</label></div>

        <button class="btn" type="submit">Simpan</button>
    </form>
</main>
<script>
var k = document.getElementById('kategori');
if (k) k.addEventListener('change', function () {
    document.getElementById('boxUkuran').style.display = this.value === 'kaos' ? '' : 'none';
});
</script>
<?php tampilFooter('../'); ?>
