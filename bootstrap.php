<?php
declare(strict_types=1);
session_start();

const ADMIN_USER = 'admin';
const ADMIN_PASS = 'admin123';

// Autoload: class dimuat otomatis dari folder src/
spl_autoload_register(function (string $kelas): void {
    $berkas = __DIR__ . '/src/' . $kelas . '.php';
    if (is_file($berkas)) {
        require $berkas;
    }
});

function e(string $teks): string
{
    return htmlspecialchars($teks, ENT_QUOTES, 'UTF-8');
}

function rupiah(int $angka): string
{
    return 'Rp ' . number_format($angka, 0, ',', '.');
}

function repo(): ProdukRepository
{
    static $r = null;
    return $r ??= new ProdukRepository(
        __DIR__ . '/data/produk.json',
        new LogAktivitas(__DIR__ . '/data/aktivitas.log')
    );
}

function pesananRepo(): PesananRepository
{
    static $r = null;
    return $r ??= new PesananRepository(__DIR__ . '/data/pesanan.json');
}

function setFlash(string $jenis, string $pesan): void
{
    $_SESSION['flash'] = [$jenis, $pesan];
}

function ambilFlash(): ?array
{
    $f = $_SESSION['flash'] ?? null;
    unset($_SESSION['flash']);
    return $f;
}

function wajibAdmin(): void
{
    if (empty($_SESSION['admin'])) {
        header('Location: login.php');
        exit;
    }
}
