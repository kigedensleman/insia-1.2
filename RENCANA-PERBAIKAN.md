# Rencana Perbaikan INSIA 1.2

Disusun 23 Desember 2026 dari commit `652ac6a`.

> **Jangan unggah dokumen ini ke repo publik.** Isinya menjelaskan celah yang belum ditutup.

Masalah bertanda **Uji** sudah saya buktikan dengan menjalankan aplikasi di MariaDB. Yang bertanda **Kode** baru terlihat dari membaca kode.

## Ringkasan

| Tahap | Fokus | Masalah |
|---|---|---|
| 0 | Persiapan: cadangan data dan tes | 1 |
| 1 | Kebocoran dan kehilangan data | 6 |
| 2 | Fitur yang rusak atau salah | 7 |
| 3 | Ketertiban kas dan jejak audit | 6 |
| 4 | Penguatan dan kerapian | 5 |

Aplikasi sebaiknya tidak dipakai untuk data asli sebelum Tahap 1 selesai, dan tidak dipakai untuk kas sungguhan sebelum Tahap 3 selesai.

### Jika aplikasi sudah online

Lakukan ini sekarang, tanpa menunggu tahap lain:

1. Cadangkan database.
2. Matikan `Features::accountDeletion()` di `config/jetstream.php` (masalah 1.1).
3. Pindahkan tiga rute cetak ke dalam grup login (masalah 1.3).
4. Minta admin tidak menghapus akun siapa pun sampai masalah 1.2 dan 3.4 selesai.

---

## Tahap 0 – Persiapan

| No | Masalah | Perbaikan | Bukti |
|---|---|---|---|
| 0.1 | Migrasi gagal di SQLite, padahal `.env.example` dan tes memakainya. Akibatnya 30 dari 33 tes gagal. | Jadikan MySQL sebagai bawaan `.env.example` dan `phpunit.xml`. | Uji |

Pekerjaan lain: cadangkan database, buat branch perbaikan, dan tulis tes untuk alur bayar, konfirmasi, dan pembatalan sebelum kodenya diubah.

**Selesai jika:** instalasi baru berhasil dengan mengikuti README, dan semua tes lulus di MySQL.

---

## Tahap 1 – Kebocoran dan kehilangan data

| No | Masalah | Perbaikan | Bukti |
|---|---|---|---|
| 1.1 | **Mahasiswa bisa menghapus tagihannya sendiri.** Menghapus akun dari halaman profil ikut menghapus data mahasiswa, tagihan, dan pembayarannya. | Matikan fitur hapus akun sendiri. | Uji |
| 1.2 | **Admin yang menghapus akun mahasiswa ikut menghapus seluruh data keuangannya.** Catatan kasnya tertinggal tanpa pemilik. | Ganti hapus menjadi nonaktifkan akun. Ubah relasi database agar data keuangan tidak ikut terhapus. | Uji |
| 1.3 | **Tiga halaman cetak terbuka tanpa login**: `/kuitansi/cetak/{id}`, `/keuangan/cetak-tunggakan/...`, `/keuangan/laporan/cetak`. Dua yang pertama menampilkan nama dan NIM. | Pindahkan ke grup login dan peran keuangan. | Uji |
| 1.4 | **Password awal sama dengan NIM**, dan kembali menjadi NIM setiap kali data mahasiswa diedit. Dari kode, impor ulang Excel melakukan hal yang sama. | Atur password hanya saat akun dibuat. Pakai password awal acak dan wajibkan penggantian saat login pertama. | Uji |
| 1.5 | **Admin bisa mengambil alih superadmin**: mengganti password superadmin atau menaikkan perannya sendiri. | Hanya superadmin yang boleh membuat atau mengubah superadmin. Larang mengubah peran sendiri. | Uji |
| 1.6 | **Akademik bisa menghapus pembayaran dan catatan kas** lewat mutasi dengan opsi "hapus tunggakan". Pada tes, saldo kasir Rp400.000 menjadi Rp0. | Arsipkan tagihan, bukan hapus permanen. Pembayaran yang sudah diterima tidak boleh hilang. | Uji |

**Selesai jika:**
- Pengunjung tanpa login ditolak di ketiga halaman cetak.
- Tidak ada penghapusan akun atau mutasi yang mengurangi jumlah pembayaran dan catatan kas.
- Mengedit atau mengimpor ulang mahasiswa tidak mengubah password.
- Admin tidak bisa mengubah akun superadmin.

---

## Tahap 2 – Fitur yang rusak atau salah

| No | Masalah | Perbaikan | Bukti |
|---|---|---|---|
| 2.1 | **Tagihan Perorangan tidak bisa dipakai.** Halamannya error begitu hasil pencarian mahasiswa muncul. | Ganti `id` menjadi `id_mhs` di tampilan dan komponennya. | Uji |
| 2.2 | Kasir dan superadmin ditolak (403) saat membuka bukti transfer. | Tambahkan kedua peran di `BuktiPembayaranController`. | Uji |
| 2.3 | Petugas tidak bisa menolak bukti transfer yang salah. Tagihannya terkunci dari potongan dan pengarsipan. | Tambahkan tombol tolak dengan alasan yang terlihat oleh mahasiswa. | Kode |
| 2.4 | Dua mahasiswa bisa memakai NIM yang sama, dan keduanya memakai satu akun login. | Tambahkan validasi dan batasan unik di database, setelah data ganda dibersihkan. | Uji |
| 2.5 | Jika email akun berbeda dari `NIM@kampus.ac.id`, mengedit data mahasiswa membuat akun kedua. Akun lama terputus dari tagihannya. | Perbarui akun yang sudah terhubung, bukan mencari lewat email. | Uji |
| 2.6 | Cetak tunggakan tidak memuat tagihan baru, karena tagihan baru disimpan tanpa periode. | Sertakan tagihan tanpa periode, seperti di halaman laporannya. Periksa juga cetak laporan per prodi, yang memakai penyaring sama. | Uji |
| 2.7 | Aplikasi memakai zona waktu UTC. Transaksi antara pukul 00.00 dan 07.00 WIB tercatat pada tanggal kemarin. | Gunakan `Asia/Jakarta`. Jika sudah ada data, putuskan dulu apakah jam lama perlu dikoreksi. | Uji |

**Selesai jika:** setiap alur di atas punya tes yang lulus, dan sudah dicoba langsung di browser oleh petugas yang memakainya.

---

## Tahap 3 – Ketertiban kas dan jejak audit

| No | Masalah | Perbaikan | Bukti |
|---|---|---|---|
| 3.1 | Pengembalian uang dipotong dari rekening petugas yang menyetujui, bukan dari penerima uang. Pada tes, saldonya menjadi −Rp3.000.000. | Pilih rekening sumber saat menyetujui, lalu periksa saldonya. | Uji |
| 3.2 | Kas keluar bisa dicatat melebihi saldo rekening. | Tolak jika saldo tersedia tidak cukup. | Uji |
| 3.3 | Superadmin bisa menghapus transaksi BKU tanpa jejak. Tabel `permintaan_perubahan_bku` sudah ada tetapi tidak dipakai. | Wajibkan alasan, simpan data sebelum dan sesudah, dan ganti hapus permanen menjadi pembatalan. | Uji |
| 3.4 | Menghapus akun petugas membuat transaksi kasnya kehilangan rekening dan nama pencatat. | Nonaktifkan akun, seperti pada 1.2. | Uji |
| 3.5 | Uang masuk dari pemindahbukuan memakai kategori berjenis "keluar". | Cari kategori berdasarkan nama dan jenis, lalu perbaiki data lama. | Uji |
| 3.6 | Kasir bisa membuka kategori biaya, sinkronisasi, kelola tagihan, BKU, dan laporan global lewat alamat langsung, walaupun menunya disembunyikan. | Pisahkan rute kasir dari rute keuangan. | Uji |

**Selesai jika:**
- Saldo rekening tidak bisa menjadi minus lewat alur normal.
- Setiap perubahan BKU mencatat siapa, kapan, alasan, serta nilai sebelum dan sesudah.
- Total pembayaran aktif sama dengan catatan kas yang terkait.

---

## Tahap 4 – Penguatan dan kerapian

| No | Masalah | Perbaikan | Bukti |
|---|---|---|---|
| 4.1 | Batas percobaan login bisa dilewati dengan memalsukan alamat IP, karena semua proxy dipercaya. | Percayai hanya alamat proxy yang dipakai, dan tambahkan batas per akun. | Uji |
| 4.2 | Bukti transfer disimpan di penyimpanan publik. Jika `storage:link` aktif, siapa pun yang punya alamat filenya bisa membukanya. | Pindahkan ke penyimpanan privat, termasuk file lama. | Kode |
| 4.3 | Pemeriksaan peran hanya terjadi saat halaman dibuka, tidak pada setiap aksi Livewire. Petugas yang perannya dicabut mungkin masih bisa memakai halaman yang sudah terbuka. | Daftarkan `CekPeran` sebagai *persistent middleware* Livewire. | Kode |
| 4.4 | Laporan global memuat semua data sekaligus dan bisa lambat saat datanya banyak. | Hitung total di database dan beri halaman pada daftarnya. | Kode |
| 4.5 | Sisa bawaan pengembangan: `public/test.php`, nama aplikasi "Laravel", dan foto halaman depan yang diambil dari situs luar. | Hapus atau ganti. | Kode |

**Selesai jika:** semua tes lulus, dan aplikasi sudah dicoba di server uji dengan salinan data yang mirip data asli.

---

## Pemeriksaan data lama

Jika aplikasi sudah pernah dipakai, periksa ini setelah membuat cadangan:

- NIM yang dipakai lebih dari satu mahasiswa (sebelum 2.4)
- Akun mahasiswa yang passwordnya masih sama dengan NIM (1.4)
- Akun mahasiswa yang tidak terhubung ke data mahasiswa mana pun (2.5)
- Penerimaan kas mahasiswa yang sudah tidak punya data pembayaran (1.2)
- Rekening bersaldo minus dan transaksi tanpa rekening (3.1, 3.2, 3.4)

## Keputusan yang diperlukan

| No | Pertanyaan | Saran | Tahap |
|---|---|---|---|
| 1 | Apakah aplikasi sudah online atau berisi data asli? | – | Sekarang |
| 2 | Bagaimana password awal dibagikan ke mahasiswa? | Acak, diunduh sekali oleh Akademik, wajib diganti saat login pertama | 1 |
| 3 | Saat mutasi, siapa yang boleh menghapus tunggakan? | Akademik mengajukan, Keuangan menyetujui; pembayaran lama tetap tersimpan | 1 |
| 4 | Pengembalian uang diambil dari rekening siapa? | Dipilih saat persetujuan, dengan rekening penerima awal sebagai bawaan | 3 |
| 5 | Halaman apa saja yang boleh dibuka kasir? | Hanya halaman di menu Kasir, ditambah rekening kasnya sendiri | 3 |

## Cara kerja tiap tahap

1. Tulis tes yang membuktikan masalahnya.
2. Perbaiki sampai tes itu lulus.
3. Jalankan semua tes.
4. Simpan satu commit per nomor masalah agar mudah diperiksa dan dibatalkan.
5. Coba di browser sebelum lanjut ke tahap berikutnya.
