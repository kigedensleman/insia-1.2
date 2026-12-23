# INSIA Indramayu – Portal Terpadu

Aplikasi web untuk mengelola data mahasiswa dan administrasi keuangan kampus: tagihan, cicilan, kasir, kuitansi, buku kas umum (BKU), dan laporan.

> **Status:** masih dalam perbaikan. Belum disarankan untuk data mahasiswa asli.

## Fitur

**Akademik**
- Data program studi, periode akademik, dan mahasiswa
- Impor dan ekspor data mahasiswa lewat Excel
- Mutasi mahasiswa

**Tagihan**
- Kategori biaya: per semester, per tahun, sekali bayar, atau fleksibel, dan bisa dibatasi per angkatan
- Pembuatan tagihan massal per angkatan atau perorangan
- Potongan biaya
- Sinkronisasi tagihan yang belum dibayar saat aturan kategori berubah

**Pembayaran**
- Pembayaran langsung di kasir, bisa dicicil dan mencakup beberapa tagihan sekaligus
- Unggah bukti transfer oleh mahasiswa, lalu konfirmasi oleh petugas
- Kuitansi dengan QR verifikasi dan tautan untuk dibagikan
- Pembatalan pembayaran dengan persetujuan

**Kas dan laporan**
- Buku Kas Umum untuk pemasukan dan pengeluaran
- Rekening kas per petugas dan pemindahbukuan antarpetugas
- Laporan pembayaran, laporan per mahasiswa, dan laporan global

## Peran pengguna

| Peran | Tugas utama |
|---|---|
| `superadmin` | Semua halaman staf, termasuk mengubah dan menghapus transaksi BKU |
| `admin` | Pengguna, akademik, dan keuangan |
| `akademik` | Program studi, periode, dan data mahasiswa |
| `keuangan` | Tagihan, kas, laporan, dan persetujuan pembatalan |
| `kasir` | Pembayaran, konfirmasi transfer, dan kuitansi |
| `mahasiswa` | Melihat tagihan sendiri dan mengunggah bukti transfer |

Pengguna masuk dengan email. Mahasiswa juga bisa memakai NIM. Pendaftaran mandiri dinonaktifkan; akun dibuat oleh petugas.

## Teknologi

- PHP 8.2+, Laravel 12, Livewire 3
- Jetstream dan Fortify untuk login dan autentikasi dua faktor
- Tailwind CSS 3 dan Vite 7
- Laravel Excel
- MySQL atau MariaDB

## Instalasi

### Kebutuhan
- PHP 8.2 atau lebih baru, dengan ekstensi `gd`, `zip`, `mbstring`, `xml`, `fileinfo`, dan `pdo_mysql`
- Composer 2
- Node.js 20.19+ atau 22.12+
- MySQL atau MariaDB, misalnya dari XAMPP

### Langkah

1. Ambil kode dan pasang dependensi.

   ```bash
   git clone https://github.com/kigedensleman/insia-1.2.git
   cd insia-1.2
   composer install
   npm install
   ```

2. Buat database kosong.

   ```sql
   CREATE DATABASE insia CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
   ```

3. Salin `.env.example` menjadi `.env`, lalu ganti bagian database. Bawaannya SQLite, yang belum didukung.

   ```env
   APP_NAME="INSIA Indramayu"

   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=insia
   DB_USERNAME=root
   DB_PASSWORD=
   ```

4. Siapkan aplikasi.

   ```bash
   php artisan key:generate
   php artisan migrate
   php artisan db:seed --class=UserSeeder
   npm run build
   ```

5. Jalankan, lalu buka <http://localhost:8000>.

   ```bash
   php artisan serve
   ```

Jangan memakai `composer run setup` sebelum `.env` diganti ke MySQL, karena migrasinya akan gagal di SQLite.

### Akun contoh

`UserSeeder` membuat akun berikut dengan password `password`:

| Email | Peran |
|---|---|
| `superadmin@test.com` | superadmin |
| `admin@test.com` | admin |
| `akademik@test.com` | akademik |
| `keuangan@test.com` | keuangan |
| `kasir@test.com` | kasir |

Untuk menambah contoh mahasiswa (`mahasiswa@test.com`, NIM `2024001`):

```bash
php artisan db:seed --class=MahasiswaTesterSeeder
```

**Akun contoh hanya untuk komputer lokal.** Jangan jalankan seeder ini di server yang bisa diakses publik.

## Urutan penggunaan pertama

1. **Akademik:** isi program studi dan periode akademik, lalu aktifkan periodenya.
2. **Akademik:** tambah mahasiswa satu per satu atau impor dari Excel. Template tersedia di halaman Data Mahasiswa.
3. **Keuangan:** buat kategori biaya, lalu buat tagihan per angkatan.
4. **Kasir:** catat pembayaran langsung atau konfirmasi bukti transfer.
5. **Keuangan:** periksa BKU dan laporan.

Contoh: SPP Rp1.000.000 per semester untuk 8 semester menjadi satu tagihan Rp8.000.000 yang bisa dicicil.

## Struktur kode

| Lokasi | Isi |
|---|---|
| `app/Livewire/Akademik` | Mahasiswa, prodi, periode |
| `app/Livewire/Keuangan` | Tagihan, kasir, kas, laporan |
| `app/Livewire/Mahasiswa` | Halaman tagihan mahasiswa |
| `app/Livewire/Admin` | Kelola pengguna |
| `app/Services` | Pembatalan, perubahan BKU, mutasi, laporan global |
| `app/Http/Controllers/Keuangan` | Kuitansi, bukti pembayaran, dan halaman cetak |
| `app/Http/Middleware/CekPeran.php` | Pembatasan akses berdasarkan peran |
| `app/Imports`, `app/Exports` | Impor dan ekspor Excel |
| `routes/web.php` | Daftar halaman dan hak aksesnya |

### Tabel utama

| Tabel | Isi |
|---|---|
| `mahasiswa` | Data mahasiswa, dengan kunci utama `id_mhs` |
| `kategori_tagihan` | Jenis biaya dan nominalnya |
| `tagihan_mahasiswa` | Kewajiban, total dibayar, dan sisa per mahasiswa |
| `pembayaran_tagihan` | Riwayat setiap pembayaran |
| `permintaan_pembatalan_pembayaran` | Pengajuan dan keputusan pembatalan |
| `kas_umum` | Semua uang masuk dan keluar |
| `rekening_kas`, `pemindahbukuan` | Rekening petugas dan perpindahan saldonya |

## Pengujian

Tes harus memakai database terpisah karena **isinya akan dihapus setiap kali tes dijalankan**.

1. Buat database `insia_test`.
2. Di `phpunit.xml`, ubah dua baris berikut:

   ```xml
   <env name="DB_CONNECTION" value="mysql"/>
   <env name="DB_DATABASE" value="insia_test"/>
   ```

3. Jalankan:

   ```bash
   php artisan test
   ```

## Pemasangan di server

- Atur `APP_ENV=production`, `APP_DEBUG=false`, dan `APP_URL` dengan alamat `https://`.
- Arahkan web server ke folder `public`, bukan ke folder utama proyek.
- Pastikan `storage` dan `bootstrap/cache` bisa ditulis.
- Atur `MAIL_*` agar fitur lupa password bisa mengirim email.
- Impor Excel menerima file sampai 40 MB. Sesuaikan `upload_max_filesize` dan `post_max_size` di PHP.
- Cadangkan database secara rutin, terutama sebelum `php artisan migrate`.

## Keterbatasan yang diketahui

- Migrasi dan tes belum berjalan di SQLite.
- Pencarian mahasiswa di halaman Tagihan Perorangan masih error.
- Cetak tunggakan belum memuat tagihan yang tidak terikat periode.
