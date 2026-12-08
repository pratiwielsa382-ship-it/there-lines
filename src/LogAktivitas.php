<?php
declare(strict_types=1);

/** Constructor membuka berkas log, destructor menutupnya kembali. */
class LogAktivitas
{
    /** @var resource|false */
    private $handle;

    public function __construct(string $berkas)
    {
        $this->handle = @fopen($berkas, 'ab');
    }

    public function catat(string $pesan): void
    {
        if ($this->handle) {
            fwrite($this->handle, '[' . date('Y-m-d H:i:s') . '] ' . $pesan . PHP_EOL);
        }
    }

    public function __destruct()
    {
        if ($this->handle) {
            fclose($this->handle);
        }
    }
}
