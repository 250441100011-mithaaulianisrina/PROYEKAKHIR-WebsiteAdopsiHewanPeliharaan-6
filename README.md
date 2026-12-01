# AnimalFriends — Website Adopsi Hewan Peliharaan

AnimalFriends adalah platform berbasis web yang memfasilitasi proses adopsi hewan peliharaan dengan menghubungkan pemilik hewan dan calon adopter melalui proses adopsi yang terstruktur, aman, dan terverifikasi.

Platform ini dikembangkan sebagai sarana untuk membantu hewan peliharaan menemukan keluarga baru yang bertanggung jawab. AnimalFriends berperan sebagai perantara yang mempertemukan pemilik hewan dengan calon adopter serta menyediakan proses pengajuan dan verifikasi adopsi.

## 🌐 Informasi Proyek

| Keterangan | Detail |
|---|---|
| Nama Aplikasi | AnimalFriends |
| Kategori | Website Adopsi Hewan Peliharaan |
| Kelompok | 6 |
| Kelas | C |
| Mata Kuliah | Praktikum Pemrograman Berbasis Web Lanjut (PBWL) |
| Framework | Laravel |
| Repository | `PROYEKAKHIR-WebsiteAdopsiHewanPeliharaan-6` |
| Website | https://animalfriends-delta.vercel.app |
| Link Repository | https://github.com/250441100011-mithaaulianisrina/PROYEKAKHIR-WebsiteAdopsiHewanPeliharaan-6 |

## 🎯 Tujuan Pengembangan

1. Mempermudah pemilik hewan dalam mengumumkan hewan yang membutuhkan keluarga baru.
2. Membantu calon adopter menemukan hewan yang sesuai dengan preferensi mereka.
3. Menyediakan proses pengajuan adopsi yang terstruktur dan transparan.
4. Memastikan setiap pengumuman adopsi melalui proses verifikasi petugas.
5. Mendorong pelaksanaan adopsi hewan peliharaan secara bertanggung jawab.

## ✨ Fitur Utama

### 1. Fitur Pengunjung (Guest)
- Melihat katalog pengumuman adopsi hewan.
- Melihat detail informasi hewan.
- Mencari dan memfilter hewan berdasarkan kategori, jenis, lokasi, jenis kelamin, dan tingkat urgensi.
- Melihat artikel, informasi, dan FAQ.
- Mengakses informasi mengenai AnimalFriends.
- Melakukan registrasi dan login.

### 2. Fitur Member
- Mengelola profil akun.
- Membuat pengumuman adopsi hewan.
- Mengunggah beberapa foto hewan dan menentukan foto utama.
- Mengelola pengumuman adopsi milik sendiri.
- Mengajukan permohonan adopsi.
- Mengunggah dokumen persyaratan adopsi.
- Memantau status pengajuan adopsi.
- Berkomunikasi melalui fitur chat.
- Menerima notifikasi terkait aktivitas dan proses adopsi.

### 3. Fitur Petugas
- Mengelola dan memverifikasi pengumuman adopsi.
- Memeriksa informasi dan foto hewan.
- Menyetujui, menolak, atau meminta revisi pengumuman.
- Memeriksa permohonan dan dokumen pengajuan adopsi.
- Memantau proses serah terima hewan.
- Mengelola koordinasi dengan mitra.
- Mengelola informasi dan konten sesuai hak akses yang dimiliki.

### 4. Fitur Super Admin
- Mengakses dashboard administrasi.
- Mengelola data pengguna dan hak akses.
- Mengelola kategori dan jenis hewan.
- Mengelola seluruh pengumuman adopsi.
- Mengelola permohonan adopsi.
- Mengelola petugas dan mitra.
- Mengelola artikel, FAQ, dan informasi platform.
- Melihat statistik dan laporan aktivitas.
- Mengunduh laporan dalam format PDF.
- Memantau aktivitas sistem.
- Memiliki hak pengelolaan menyeluruh terhadap platform.

## 🔄 Alur Aplikasi

### 1. Registrasi dan Login
Pengguna melakukan registrasi akun untuk memperoleh akses sebagai Member. Setelah berhasil masuk, pengguna dapat menggunakan fitur sesuai hak akses yang dimiliki.

### 2. Pembuatan Pengumuman Adopsi
Member mengisi informasi hewan yang akan diadopsikan, seperti nama, kategori, jenis, usia, jenis kelamin, lokasi, deskripsi, alasan adopsi, tingkat urgensi, dan foto hewan.

Setelah dikirim, pengumuman memiliki status menunggu verifikasi.

### 3. Verifikasi Pengumuman
Petugas memeriksa informasi dan kelengkapan pengumuman. Hasil pemeriksaan dapat berupa:
- **Disetujui:** Pengumuman dapat dipublikasikan.
- **Perlu Revisi:** Member diminta memperbaiki informasi yang belum sesuai.
- **Ditolak:** Pengumuman tidak dapat dipublikasikan.

### 4. Pencarian Hewan
Pengunjung dan Member dapat melihat katalog pengumuman adopsi yang telah dipublikasikan. Pengguna dapat menggunakan fitur pencarian dan filter untuk menemukan hewan yang sesuai.

### 5. Pengajuan Adopsi
Member yang tertarik dapat mengajukan permohonan adopsi dengan mengisi informasi yang diperlukan dan mengunggah dokumen persyaratan.

### 6. Pemeriksaan Pengajuan
Petugas melakukan pemeriksaan terhadap permohonan dan dokumen calon adopter. Status permohonan dapat dipantau melalui akun Member.

### 7. Proses Serah Terima
Setelah permohonan disetujui, proses adopsi dilanjutkan dengan koordinasi antara pemilik hewan dan calon adopter. Proses dinyatakan selesai setelah kedua pihak memberikan konfirmasi serah terima.

### 8. Notifikasi dan Pemantauan
Sistem memberikan notifikasi mengenai perubahan status pengumuman dan permohonan adopsi, serta informasi penting lainnya.

## 🛠️ Teknologi yang Digunakan

- **PHP:** Bahasa pemrograman sisi server.
- **Laravel:** Framework pengembangan aplikasi web.
- **Blade:** Template engine untuk membangun antarmuka.
- **HTML:** Struktur halaman web.
- **CSS:** Pengaturan tampilan dan desain antarmuka.
- **JavaScript:** Interaksi dan proses dinamis pada halaman.
- **MySQL / PostgreSQL:** Sistem manajemen basis data sesuai lingkungan pengembangan dan deployment.
- **Supabase Storage:** Penyimpanan media dan foto hewan.
- **Vite:** Pengelolaan dan proses build aset frontend.
- **Git dan GitHub:** Pengelolaan versi dan kolaborasi pengembangan.
- **Vercel:** Platform deployment aplikasi.

## 📚 Implementasi Materi Modul 1–7

Proyek AnimalFriends dikembangkan dengan menerapkan materi Praktikum Pemrograman Berbasis Web Lanjut sebagai berikut:

| Modul | Materi | Penerapan |
|---|---|---|
| Modul 1 | MVC dan Blade | Pemisahan Model, View, dan Controller serta penggunaan template Blade. |
| Modul 2 | Database dan Eloquent | Pengelolaan basis data, relasi antartabel, dan ORM Eloquent. |
| Modul 3 | CRUD dan Validasi | Pengelolaan data pengguna, hewan, pengumuman, dan permohonan disertai validasi. |
| Modul 4 | REST API | Pengelolaan komunikasi data melalui API dan pemrosesan data secara dinamis. |
| Modul 5 | Authentication dan RBAC | Autentikasi pengguna serta pengaturan hak akses Guest, Member, Petugas, dan Super Admin. |
| Modul 6 | Security | Penerapan perlindungan aplikasi melalui autentikasi, otorisasi, validasi, dan pengamanan data. |
| Modul 7 | SPA, CI/CD, dan Deployment | Pengembangan antarmuka dinamis serta proses build dan deployment aplikasi. |

## ⚙️ Petunjuk Instalasi

### Persyaratan Sistem

Pastikan perangkat telah memiliki:
- PHP 8.4 atau versi yang kompatibel dengan proyek.
- Composer.
- Node.js dan npm.
- MySQL atau PostgreSQL.
- Git.
- Web browser.

Untuk pengguna Windows, Laragon dapat digunakan sebagai lingkungan pengembangan lokal.

### 1. Clone Repository

```bash
git clone https://github.com/250441100011-mithaaulianisrina/PROYEKAKHIR-WebsiteAdopsiHewanPeliharaan-6.git
```

Masuk ke direktori proyek:

```bash
cd PROYEKAKHIR-WebsiteAdopsiHewanPeliharaan-6
```

### 2. Instalasi Dependency Backend

```bash
composer install
```

### 3. Instalasi Dependency Frontend

```bash
npm install
```

### 4. Konfigurasi Environment

Salin file `.env.example` menjadi `.env`.

Windows:

```bash
copy .env.example .env
```

Linux / macOS:

```bash
cp .env.example .env
```

Sesuaikan konfigurasi aplikasi dan basis data pada file `.env`. Contoh konfigurasi untuk MySQL lokal:

```env
APP_NAME=AnimalFriends
APP_ENV=local
APP_DEBUG=true
APP_URL=http://127.0.0.1:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=animalfriends_db
DB_USERNAME=root
DB_PASSWORD=
```

Buat basis data dengan nama `animalfriends_db` melalui phpMyAdmin atau pengelola basis data yang digunakan.

Sesuaikan konfigurasi dengan lingkungan masing-masing. Jangan mengunggah file `.env` atau kredensial rahasia ke repository publik.

### 5. Generate Application Key

```bash
php artisan key:generate
```

### 6. Migrasi dan Pengisian Data Awal

```bash
php artisan migrate --seed
```

Perintah tersebut menjalankan migrasi dan seeder yang terdaftar pada konfigurasi proyek.

### 7. Build Aset Frontend

```bash
npm run build
```

### 8. Jalankan Aplikasi

```bash
php artisan serve
```

Buka aplikasi melalui browser:

```text
http://127.0.0.1:8000
```

Untuk pengembangan frontend, jalankan Vite pada terminal terpisah:

```bash
npm run dev
```

## 🚀 Deployment

AnimalFriends telah di-deploy dan dapat diakses melalui tautan berikut:

**Website:** https://animalfriends-delta.vercel.app

Aplikasi menggunakan Supabase untuk layanan basis data dan penyimpanan media pada lingkungan produksi.

## 👥 Anggota Kelompok

Proyek ini dikembangkan oleh Kelompok 6, Kelas C.

| NIM | Nama |
|---|---|
| 250441100011 | Mitha Aulia Nisrina |
| 250441100032 | Kaila Najwa Olivia |
| 250441100087 | Ahmad Fachriel Pasha El Dharreen |

## 📌 Ketentuan Proyek

Proyek ini merupakan tugas akhir Praktikum Pemrograman Berbasis Web Lanjut (PBWL) dengan ketentuan implementasi keseluruhan materi Modul 1–7.

Repository GitHub menggunakan format nama:

`PROYEKAKHIR-Kategoritema-NomorKelompok`

Link repository dikumpulkan oleh satu perwakilan kelompok melalui Google Form sesuai instruksi pengumpulan.

---

**AnimalFriends — Helping Every Pet Find a Loving Home.** 🐾
