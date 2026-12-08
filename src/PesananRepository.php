<?php
declare(strict_types=1);

/** Menyimpan dan membaca riwayat pesanan (berkas JSON). */
class PesananRepository
{
    private string $berkas;

    public function __construct(string $berkas)
    {
        $this->berkas = $berkas;
    }

    private function bacaMentah(): array
    {
        if (!is_file($this->berkas)) {
            return [];
        }
        $data = json_decode((string) file_get_contents($this->berkas), true);
        return is_array($data) ? $data : [];
    }

    /** Pesanan terbaru tampil paling atas. */
    public function semua(): array
    {
        $daftar = array_map(fn(array $d) => Pesanan::dariArray($d), $this->bacaMentah());
        return array_reverse($daftar);
    }

    public function idBerikutnya(): int
    {
        $ids = array_map(fn(array $d) => (int) $d['id'], $this->bacaMentah());
        return $ids ? max($ids) + 1 : 1;
    }

    public function tambah(Pesanan $pesanan): void
    {
        $data = $this->bacaMentah();
        $data[] = $pesanan->toArray();
        file_put_contents($this->berkas, json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE), LOCK_EX);
    }
}
