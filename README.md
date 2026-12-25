# Jimpitan Digital

**Sistem Informasi Pengelolaan Jimpitan Berbasis Web**

Jimpitan Digital merupakan aplikasi berbasis web yang dikembangkan untuk membantu digitalisasi kegiatan jimpitan di lingkungan masyarakat. Aplikasi ini dirancang untuk mempermudah pengelolaan data warga, pencatatan jimpitan, pemantauan saldo, serta pengelolaan transaksi secara terintegrasi.

Aplikasi ini dikembangkan menggunakan framework Laravel dengan sistem pengelolaan database MySQL dan antarmuka web yang dirancang agar mudah digunakan oleh masyarakat.

## Tujuan Pengembangan

Pengembangan Jimpitan Digital bertujuan untuk:

- Mempermudah proses pencatatan dan pengelolaan jimpitan.
- Mengurangi ketergantungan pada pencatatan manual.
- Meningkatkan transparansi pengelolaan saldo dan transaksi.
- Memudahkan petugas dalam melakukan pencatatan jimpitan.
- Menyediakan informasi transaksi yang dapat diakses sesuai hak pengguna.

## Fitur Aplikasi

### 1. Manajemen Pengguna
- Pengelolaan akun berdasarkan peran pengguna.
- Pengelolaan informasi profil pengguna.
- Pengubahan nama, username, dan password.
- Pembatasan akses berdasarkan hak masing-masing pengguna.

### 2. Pengelolaan Data Warga
- Pengelolaan data warga.
- Pengelolaan informasi rumah atau kepala keluarga.
- Pengaitan akun warga dengan data rumah yang terdaftar.

### 3. Pencatatan Jimpitan
- Pencatatan jimpitan oleh petugas.
- Pemindaian QR Code sebagai mekanisme identifikasi rumah.
- Penyimpanan catatan jimpitan ke dalam sistem.
- Pemantauan riwayat pencatatan jimpitan.

### 4. Pengelolaan Saldo
- Penyimpanan informasi saldo warga.
- Pemantauan perubahan saldo.
- Pencatatan riwayat transaksi.
- Pengelolaan transaksi berdasarkan aktivitas yang dilakukan dalam aplikasi.

### 5. Top Up Saldo
- Penyediaan fitur pengisian saldo warga.
- Integrasi payment gateway Midtrans.
- Pemrosesan status pembayaran melalui mekanisme notifikasi transaksi.
- Pembaruan saldo berdasarkan hasil verifikasi pembayaran.

### 6. Rekapitulasi dan Laporan
- Penyajian informasi rekapitulasi jimpitan.
- Pemantauan aktivitas transaksi.
- Penyediaan informasi pengelolaan jimpitan untuk kebutuhan administrasi.

## Hak Akses Pengguna

Aplikasi memiliki tiga kelompok pengguna utama:

| Pengguna | Hak Akses |
|---|---|
| Admin | Mengelola data pengguna, data rumah, serta memantau dan mengelola aktivitas sistem. |
| Petugas Ronda | Melakukan pencatatan jimpitan melalui pemindaian QR Code dan melihat informasi yang berkaitan dengan tugasnya. |
| Warga | Mengakses informasi akun, saldo, riwayat transaksi, serta fitur pengisian saldo. |

## Teknologi yang Digunakan

| Teknologi | Kegunaan |
|---|---|
| PHP | Bahasa pemrograman backend |
| Laravel | Framework pengembangan aplikasi |
| MySQL | Sistem manajemen database |
| HTML | Struktur halaman web |
| CSS | Pengaturan tampilan antarmuka |
| JavaScript | Interaksi pada halaman web |
| Vite | Pengelolaan aset frontend |
| Midtrans | Integrasi payment gateway |
| Composer | Pengelolaan dependensi PHP |
| NPM | Pengelolaan dependensi frontend |
| Git & GitHub | Pengelolaan versi dan source code |

## Persyaratan Sistem

Sebelum menjalankan aplikasi, pastikan perangkat telah memiliki:

- PHP 8.2 atau versi yang sesuai dengan kebutuhan Laravel.
- Composer.
- MySQL atau MariaDB.
- Node.js dan NPM.
- Web browser modern.
- Git (opsional, untuk pengelolaan repository).

## Instalasi dan Konfigurasi

### 1. Clone Repository

```bash
git clone https://github.com/MazAmmar/jimpitan-digital-framework-ammar-098.git
```

Masuk ke direktori proyek:

```bash
cd jimpitan-digital
```

### 2. Instal Dependensi PHP

```bash
composer install
```

### 3. Instal Dependensi Frontend

```bash
npm install
```

### 4. Konfigurasi Environment

Salin file `.env.example` menjadi `.env`.

Pada Windows:

```powershell
copy .env.example .env
```

Kemudian sesuaikan konfigurasi database pada file `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=jimpitan_digital_test
DB_USERNAME=root
DB_PASSWORD=
```

Sesuaikan nama database, username, dan password dengan konfigurasi MySQL yang digunakan.

### 5. Generate Application Key

```bash
php artisan key:generate
```

### 6. Migrasi Database

Jalankan perintah berikut untuk membuat struktur tabel:

```bash
php artisan migrate
```

Jika proyek menyediakan seeder dan ingin mengisi database dengan data awal:

```bash
php artisan db:seed
```

**Catatan:** Jangan menjalankan `migrate:fresh` pada database yang berisi data penting karena perintah tersebut menghapus tabel sebelum membuatnya kembali.

### 7. Konfigurasi Midtrans

Untuk mengaktifkan integrasi pembayaran Midtrans:

1. Siapkan akun dan kredensial Midtrans.
2. Masukkan konfigurasi kredensial sesuai variabel environment yang digunakan aplikasi.
3. Pastikan konfigurasi server key dan client key sesuai dengan lingkungan pengujian atau produksi.
4. Konfigurasikan URL notifikasi pembayaran (webhook) agar Midtrans dapat mengirimkan informasi status transaksi ke aplikasi.
5. Gunakan kredensial Sandbox untuk pengujian sebelum menggunakan lingkungan produksi.

Jangan memasukkan kredensial asli ke dalam repository GitHub.

### 8. Jalankan Aplikasi

Jalankan server Laravel:

```bash
php artisan serve
```

Jalankan Vite untuk kebutuhan frontend:

```bash
npm run dev
```

Buka aplikasi melalui browser:

```text
http://127.0.0.1:8000
```

## Catatan Keamanan

- File `.env` tidak boleh dipublikasikan ke repository.
- Kredensial database dan Midtrans harus disimpan secara aman.
- Setiap pengguna hanya dapat mengakses fitur sesuai hak aksesnya.
- Proses pembayaran harus melalui verifikasi status transaksi.
- Pemrosesan transaksi perlu memperhatikan konsistensi data agar tidak terjadi pencatatan ganda.

## Pengembangan

Jimpitan Digital dikembangkan sebagai proyek sistem informasi berbasis web. Pengembangan dilakukan secara bertahap dengan memperhatikan kebutuhan pengelolaan jimpitan, kemudahan penggunaan, keamanan data, serta keandalan proses transaksi.

## Lisensi

Informasi lisensi proyek ini mengikuti ketentuan yang ditetapkan oleh pengembang.