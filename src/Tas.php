<?php
declare(strict_types=1);

class Tas extends Produk
{
    private string $bahan;

    public function __construct(
        int $id,
        string $nama,
        int $harga,
        int $stok,
        string $gambar,
        string $bahan,
        bool $diarsipkan = false
    ) {
        parent::__construct($id, $nama, $harga, $stok, $gambar, $diarsipkan);
        $this->bahan = trim($bahan) !== '' ? trim($bahan) : 'Cordura Waterproof';
    }

    public function getBahan(): string { return $this->bahan; }

    public function getKategori(): string
    {
        return self::KATEGORI_TAS;
    }

    public function getDeskripsiKhusus(): string
    {
        return "Bahan: {$this->bahan}";
    }

    public function toArray(): array
    {
        return parent::toArray() + ['bahan' => $this->bahan];
    }
}
