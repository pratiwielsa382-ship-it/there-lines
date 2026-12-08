<?php
declare(strict_types=1);

/** Kontrak: sesuatu yang bisa dibeli (stok berkurang). */
interface DapatDibeli
{
    public function kurangiStok(int $jumlah): void;
    public function getStatusStok(): string;
}
