# Open Donasi – Karang Taruna Kecamatan Bengkalis (paket kode Laravel)

Donatur **tidak perlu login**. Hanya panel admin yang memakai login.
Struktur folder di paket ini sama dengan struktur proyek Laravel Anda.

## 1. Salin file
Salin semua isi paket ini ke root proyek (`open-donasi-karang-t...`).
**Backup dulu `routes/web.php`** karena file itu akan tertimpa.

## 2. Atur .env
```
APP_LOCALE=id
ADMIN_EMAIL=emailbendahara@contoh.com
ADMIN_PASSWORD=kata-sandi-kuat-anda
DONASI_MIN_AMOUNT=10000
# Email notifikasi (isi sesuai SMTP Anda; default MAIL_MAILER=log hanya menulis ke storage/logs)
```
Di `config/app.php`, ubah `'timezone' => 'UTC'` menjadi `'timezone' => 'Asia/Jakarta'`.

## 3. Jalankan
```
php artisan migrate
php artisan db:seed --class=OpenDonasiSeeder
php artisan storage:link
```
Buka situs lewat Laravel Herd (mis. `http://open-donasi-karang-taruna.test`).
Admin: `/admin/login` memakai ADMIN_EMAIL dan ADMIN_PASSWORD di atas.

## 4. Sesuaikan
- `config/donasi.php`: nomor rekening, e-wallet, nominal minimum, link portal induk.
- Letakkan gambar QRIS di `public/images/qris.png`.
- Warna: blok `:root` paling atas di `public/css/donasi.css`
  (`--navy` = #0f2e5a diambil dari theme-color website induk).
- Contoh program di `database/seeders/OpenDonasiSeeder.php` boleh dihapus.

## Catatan
- Jika proyek Anda sudah memasang starter kit (Breeze/Jetstream/Fortify), hapus baris
  `Route::get('/login', ...)` di bagian bawah `routes/web.php` agar tidak bentrok.
- Tidak ada build frontend (npm) yang dibutuhkan: CSS ada di `public/css/donasi.css`.
- Bukti pembayaran disimpan di `storage/app/private/bukti-donasi` dan hanya bisa dibuka admin.
