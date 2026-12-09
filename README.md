# TOSX: Terminal Operating System Petikemas

Aplikasi web sederhana untuk operasional terminal / depo petikemas. Dibuat dengan **Laravel 13** + **PostgreSQL**, tampilan Blade + CSS/JS biasa (tanpa build Node).

## Fitur versi pertama (MVP)
- **Login & peran**: Admin, Perencana, Petugas Gate, Operator Yard. Akun dibuat oleh admin (tidak ada daftar mandiri).
- **Kapal & voyage**: data kapal, jadwal voyage (ETA/ETD/ATA/ATD, dermaga, status Rencana/Sandar/Berangkat).
- **Gate In**: nomor kontainer dicek otomatis (check digit ISO 6346), ukuran/tipe, full/empty, kategori (impor/ekspor/empty/storage), voyage, truk, sopir, segel, kondisi. Bisa langsung ditempatkan ke yard (slot dipilih otomatis).
- **Gate Out**: cari kontainer, catat truk/sopir/segel. Ditolak bila ada kontainer lain di atasnya.
- **Yard**: block dengan bay × row × tier, peta tumpukan per block, penempatan & pindah lokasi (shifting) dengan aturan: slot tidak boleh dobel, tidak boleh "melayang", kontainer yang tertimpa tidak bisa dipindah.
- **Pencarian kontainer**: filter status/kategori/block/voyage, halaman detail dengan lokasi sekarang, lama di terminal, dan riwayat lengkap.
- **Dasbor**: jumlah di yard, gate in/out hari ini, okupansi per block, kapal aktif, aktivitas terakhir.

Lokasi yard ditulis `BLOCK-BAY-ROW-TIER`, contoh `A-03-02-1`.

## Menjalankan di Windows (Herd + PostgreSQL)
1. Buat database `tosx` di PostgreSQL (lewat pgAdmin: Databases → Create → Database).
2. Di folder proyek (Command Prompt):
   ```bat
   composer install
   copy .env.example .env
   php artisan key:generate
   ```
3. Buka `.env`, isi `DB_PASSWORD` (pakai tanda kutip bila ada `#`, contoh `DB_PASSWORD="ab#cd"`). Isi juga `ADMIN_PASSWORD` bila ingin menentukan kata sandi admin sendiri.
4. Buat tabel dan data awal:
   ```bat
   php artisan migrate --seed
   ```
   Perintah ini menampilkan email dan kata sandi admin. Data contoh kontainer (opsional): `php artisan db:seed --class=DemoSeeder`.
5. Jalankan `php artisan serve` lalu buka http://localhost:8000

## Tes
Buat database `tosx_test`, lalu `php artisan test`.

## Rencana berikutnya (belum termasuk)
Daftar bongkar/muat kapal (discharge/loading list), EDI COPARN/CODECO/BAPLIE, tarif & tagihan (penumpukan, lift on/off), reefer monitoring, cetak EIR/kartu gate.
