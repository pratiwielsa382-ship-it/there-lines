<?php
declare(strict_types=1);

/** Mengelola CRUD produk. Data disimpan di berkas JSON (tanpa database). */
class ProdukRepository
{
    private string $berkas;
    private LogAktivitas $log;

    public function __construct(string $berkas, LogAktivitas $log)
    {
        $this->berkas = $berkas;
        $this->log = $log;
    }

    private function bacaMentah(): array
    {
        if (!is_file($this->berkas)) {
            return [];
        }
        $data = json_decode((string) file_get_contents($this->berkas), true);
        return is_array($data) ? $data : [];
    }

    private function tulis(array $data): void
    {
        file_put_contents(
            $this->berkas,
            json_encode(array_values($data), JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE),
            LOCK_EX
        );
    }

    /** Polymorphism: mengembalikan objek Tas atau Kaos sesuai kategori. */
    private function buatObjek(array $d): Produk
    {
        if (($d['kategori'] ?? '') === Produk::KATEGORI_KAOS) {
            return new Kaos(
                (int) $d['id'], $d['nama'], (int) $d['harga'], (int) $d['stok'],
                $d['gambar'], $d['bahan'] ?? '', $d['ukuran'] ?? ['M'], (bool) ($d['diarsipkan'] ?? false)
            );
        }
        return new Tas(
            (int) $d['id'], $d['nama'], (int) $d['harga'], (int) $d['stok'],
            $d['gambar'], $d['bahan'] ?? '', (bool) ($d['diarsipkan'] ?? false)
        );
    }

    // READ (semua)
    public function semua(): array
    {
        return array_map(fn(array $d) => $this->buatObjek($d), $this->bacaMentah());
    }

    // READ (satu)
    public function cari(int $id): ?Produk
    {
        foreach ($this->bacaMentah() as $d) {
            if ((int) $d['id'] === $id) {
                return $this->buatObjek($d);
            }
        }
        return null;
    }

    public function idBerikutnya(): int
    {
        $ids = array_map(fn(array $d) => (int) $d['id'], $this->bacaMentah());
        return $ids ? max($ids) + 1 : 1;
    }

    // CREATE + UPDATE
    public function simpan(Produk $produk): void
    {
        $data = $this->bacaMentah();
        $ditemukan = false;
        foreach ($data as $i => $d) {
            if ((int) $d['id'] === $produk->getId()) {
                $data[$i] = $produk->toArray();
                $ditemukan = true;
                break;
            }
        }
        if (!$ditemukan) {
            $data[] = $produk->toArray();
        }
        $this->tulis($data);
        $this->log->catat(($ditemukan ? 'UPDATE' : 'CREATE') . " produk #{$produk->getId()} {$produk->getNama()}");
    }

    // DELETE
    public function hapus(int $id): bool
    {
        $data = $this->bacaMentah();
        $baru = array_filter($data, fn(array $d) => (int) $d['id'] !== $id);
        if (count($baru) === count($data)) {
            return false;
        }
        $this->tulis($baru);
        $this->log->catat("DELETE produk #{$id}");
        return true;
    }

    public function catat(string $pesan): void
    {
        $this->log->catat($pesan);
    }
}
