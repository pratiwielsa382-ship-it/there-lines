<?php
declare(strict_types=1);

/** Kaos: turunan Produk + memenuhi kontrak DapatDipilihUkuran (implements lebih dari satu interface lewat Produk). */
class Kaos extends Produk implements DapatDipilihUkuran
{
    public const SEMUA_UKURAN = ['S', 'M', 'L', 'XL', '2XL'];

    private string $bahan;
    private array $ukuran;

    public function __construct(
        int $id,
        string $nama,
        int $harga,
        int $stok,
        string $gambar,
        string $bahan,
        array $ukuran,
        bool $diarsipkan = false
    ) {
        parent::__construct($id, $nama, $harga, $stok, $gambar, $diarsipkan);
        $this->bahan = trim($bahan) !== '' ? trim($bahan) : 'Cotton Combed 30s';
        $valid = array_values(array_intersect(self::SEMUA_UKURAN, $ukuran));
        if (count($valid) === 0) {
            throw new InvalidArgumentException('Pilih minimal satu ukuran kaos.');
        }
        $this->ukuran = $valid;
    }

    public function getBahan(): string { return $this->bahan; }

    public function getUkuranTersedia(): array
    {
        return $this->ukuran;
    }

    public function getKategori(): string
    {
        return self::KATEGORI_KAOS;
    }

    public function getDeskripsiKhusus(): string
    {
        return "Bahan: {$this->bahan} | Ukuran: " . implode(', ', $this->ukuran);
    }

    public function toArray(): array
    {
        return parent::toArray() + ['bahan' => $this->bahan, 'ukuran' => $this->ukuran];
    }
}
