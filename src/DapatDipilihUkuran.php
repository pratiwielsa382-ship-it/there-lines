<?php
declare(strict_types=1);

/** Kontrak: produk yang punya pilihan ukuran (hanya Kaos). */
interface DapatDipilihUkuran
{
    public function getUkuranTersedia(): array;
}
