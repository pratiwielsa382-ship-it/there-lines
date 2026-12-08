<?php
declare(strict_types=1);

/**
 * Abstract class: dasar untuk semua jenis produk.
 * Tidak bisa dibuat objek langsung (new Produk(...) akan error).
 */
abstract class Produk implements LayananProduk
{
    // Constant (Pertemuan 4)
    public const KATEGORI_TAS   = 'tas';
    public const KATEGORI_KAOS  = 'kaos';
    public const STOK_MENIPIS   = 5;

    // Properti protected: bisa dipakai class turunan (Pertemuan 4-5)
    protected int $id;
    protected string $nama;
    protected int $harga;
    protected int $stok;
    protected string $gambar;
    protected bool $diarsipkan;

    // Constructor (Pertemuan 3)
    public function __construct(
        int $id,
        string $nama,
        int $harga,
        int $stok,
        string $gambar,
        bool $diarsipkan = false
    ) {
        $this->id = $id;
        // Memakai setter agar validasi selalu berjalan
        $this->setNama($nama);
        $this->setHarga($harga);
        $this->setStok($stok);
        $this->setGambar($gambar);
        $this->diarsipkan = $diarsipkan;
    }

    // ----- Abstract method: wajib diisi class turunan -----
    abstract public function getKategori(): string;
    abstract public function getDeskripsiKhusus(): string;

    // ----- Getter -----
    public function getId(): int { return $this->id; }
    public function getNama(): string { return $this->nama; }
    public function getHarga(): int { return $this->harga; }
    public function getStok(): int { return $this->stok; }
    public function getGambar(): string { return $this->gambar; }

    // ----- Setter dengan validasi (Pertemuan 4) -----
    public function setNama(string $nama): void
    {
        $nama = trim($nama);
        if ($nama === '') {
            throw new InvalidArgumentException('Nama produk tidak boleh kosong.');
        }
        $this->nama = $nama;
    }

    public function setHarga(int $harga): void
    {
        if ($harga <= 0) {
            throw new InvalidArgumentException('Harga harus lebih dari 0.');
        }
        $this->harga = $harga;
    }

    public function setStok(int $stok): void
    {
        if ($stok < 0) {
            throw new InvalidArgumentException('Stok tidak boleh negatif.');
        }
        $this->stok = $stok;
    }

    public function setGambar(string $gambar): void
    {
        $gambar = basename(trim($gambar));
        if ($gambar === '') {
            throw new InvalidArgumentException('Gambar produk wajib dipilih.');
        }
        $this->gambar = $gambar;
    }

    // ----- Implementasi interface DapatDibeli -----
    public function kurangiStok(int $jumlah): void
    {
        if ($jumlah <= 0) {
            throw new InvalidArgumentException('Jumlah pembelian harus lebih dari 0.');
        }
        if ($jumlah > $this->stok) {
            throw new LogicException("Stok tidak cukup. Sisa stok: {$this->stok}.");
        }
        $this->stok -= $jumlah;
    }

    public function getStatusStok(): string
    {
        if ($this->stok === 0) {
            return 'Habis';
        }
        return $this->stok <= self::STOK_MENIPIS ? 'Menipis' : 'Tersedia';
    }

    // ----- Implementasi interface DapatDiarsipkan -----
    public function arsipkan(): bool
    {
        if ($this->diarsipkan) {
            return false; // sudah diarsipkan
        }
        $this->diarsipkan = true;
        return true;
    }

    public function isDiarsipkan(): bool
    {
        return $this->diarsipkan;
    }

    // Method konkret: class turunan boleh menimpa (overriding) dan memanggil parent::toArray()
    public function toArray(): array
    {
        return [
            'id'         => $this->id,
            'kategori'   => $this->getKategori(),
            'nama'       => $this->nama,
            'harga'      => $this->harga,
            'stok'       => $this->stok,
            'gambar'     => $this->gambar,
            'diarsipkan' => $this->diarsipkan,
        ];
    }
}
