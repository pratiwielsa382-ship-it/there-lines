# There Lines — Toko Tas & Kaos (UTS Pemrograman Berorientasi Objek)

Project CRUD sederhana dengan PHP OOP. Data disimpan di `data/produk.json` (tanpa database).

## Gambaran singkat project
**Toko tas dan kaos dengan dua sisi. Pembeli bisa melihat katalog dan membeli. Admin bisa mengelola produk (CRUD) dan melihat riwayat pesanan. Data disimpan di berkas JSON, tanpa database.

**Login admin:** username `admin`, password `admin123` (ubah di `bootstrap.php`).

## Fitur
- Pembeli: lihat katalog, cari, filter tas/kaos, beli (stok berkurang), size chart, syarat penukaran.
- Admin: Create (tambah produk + unggah gambar), Read (dashboard), Update (edit), Delete (hapus), arsipkan produk, dan riwayat pesanan (`admin/pesanan.php`, data di `data/pesanan.json`).

## Penerapan materi
| Pertemuan | Materi | Lokasi |
|---|---|---|
| 1-2 | Class, object, properti, method | seluruh folder `src/` |
| 3 | Constructor & destructor | `Produk::__construct`, `LogAktivitas` (`__construct` buka log, `__destruct` tutup log) |
| 4 | Access modifier, getter/setter, validasi, constant | `Produk` (property protected, setter + exception, `KATEGORI_TAS`, `STOK_MENIPIS`) |
| 1-4 | Class `Pesanan` | `Pesanan` (properti private, getter, constructor dengan validasi) dan `PesananRepository` |
| 5 | Inheritance, `parent::__construct()`, overriding | `Tas` dan `Kaos` extends `Produk`; `toArray()` di-override |
| 6 | Abstract class & abstract method | `Produk` (`getKategori()`, `getDeskripsiKhusus()`) |
| 7 | Interface, implements, interface extends interface | `DapatDibeli`, `DapatDiarsipkan`, `LayananProduk` (extends keduanya), `DapatDipilihUkuran` (khusus `Kaos`) |
