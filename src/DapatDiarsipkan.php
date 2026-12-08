<?php
declare(strict_types=1);

/** Kontrak: sesuatu yang bisa diarsipkan (disembunyikan dari pembeli). */
interface DapatDiarsipkan
{
    public function arsipkan(): bool;
    public function isDiarsipkan(): bool;
}
