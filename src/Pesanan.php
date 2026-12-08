<?php
declare(strict_types=1);

/** Satu catatan pesanan. Properti private, diakses lewat getter. */
class Pesanan
{
    private int $id;
    private string $waktu;
    private string $pembeli;
    private int $idProduk;
    private string $namaProduk;
    private string $ukuran;
    private int $jumlah;
    private int $hargaSatuan;

    public function __construct(
        int $id,
        string $pembeli,
        int $idProduk,
        string $namaProduk,
        string $ukuran,
        int $jumlah,
        int $hargaSatuan,
        ?string $waktu = null
    ) {
        if (trim($pembeli) === '') {
            throw new InvalidArgumentException('Nama pembeli tidak boleh kosong.');
        }
        if ($jumlah <= 0) {
            throw new InvalidArgumentException('Jumlah pesanan harus lebih dari 0.');
        }
        $this->id = $id;
        $this->pembeli = trim($pembeli);
        $this->idProduk = $idProduk;
        $this->namaProduk = $namaProduk;
        $this->ukuran = $ukuran;
        $this->jumlah = $jumlah;
        $this->hargaSatuan = $hargaSatuan;
        $this->waktu = $waktu ?? date('Y-m-d H:i:s');
    }

    public function getId(): int { return $this->id; }
    public function getWaktu(): string { return $this->waktu; }
    public function getPembeli(): string { return $this->pembeli; }
    public function getIdProduk(): int { return $this->idProduk; }
    public function getNamaProduk(): string { return $this->namaProduk; }
    public function getUkuran(): string { return $this->ukuran; }
    public function getJumlah(): int { return $this->jumlah; }
    public function getHargaSatuan(): int { return $this->hargaSatuan; }

    public function getTotal(): int
    {
        return $this->jumlah * $this->hargaSatuan;
    }

    public function toArray(): array
    {
        return [
            'id' => $this->id, 'waktu' => $this->waktu, 'pembeli' => $this->pembeli,
            'id_produk' => $this->idProduk, 'nama_produk' => $this->namaProduk,
            'ukuran' => $this->ukuran, 'jumlah' => $this->jumlah, 'harga_satuan' => $this->hargaSatuan,
        ];
    }

    public static function dariArray(array $d): self
    {
        return new self(
            (int) $d['id'], (string) $d['pembeli'], (int) $d['id_produk'], (string) $d['nama_produk'],
            (string) ($d['ukuran'] ?? ''), (int) $d['jumlah'], (int) $d['harga_satuan'], (string) $d['waktu']
        );
    }
}
