# Panduan Deploy Pertama Kali di aaPanel (One-Time Installer)

Panduan ini dirancang khusus untuk men-deploy **Ahmad Azky Muzaki Portfolio CMS** dari GitHub (`https://github.com/ahmadazkymuzaki/portofolio`) ke VPS yang menggunakan **aaPanel** (Nginx + PHP 8.1/8.2/8.3 + MySQL).

---

## Prasyarat di aaPanel App Store
1. **Nginx** (sudah terpasang).
2. **MySQL / MariaDB** (sudah terpasang).
3. **PHP 8.1, 8.2, atau 8.3**:
   - Buka **App Store > PHP 8.x > Setting > Disabled functions**.
   - Hapus `proc_open` dan `putenv` dari daftar *Disabled functions* agar Composer dapat berjalan lancar di terminal. (Jika `symlink` masih diblokir tidak masalah, karena skrip dan Laravel sudah memiliki penanganan otomatis).

---

## Langkah 1: Buat Website & Database di aaPanel
1. Masuk ke menu **Website > Add site**:
   - **Domain**: isi domain kamu (contoh: `azkymuzaki.com`).
   - **Database**: pilih **MySQL** (`utf8mb4`), lalu catat **Database Name**, **Username**, dan **Password** yang dibuatkan aaPanel.
   - **PHP Version**: pilih **PHP-81**, **PHP-82**, atau **PHP-83**.
   - Klik **Submit**.

---

## Langkah 2: Clone dari GitHub & Jalankan Skrip Bootstrap Sekali Pakai
Buka **Terminal** di aaPanel (atau SSH ke server), lalu jalankan perintah berikut (ganti `namadomain.com` dengan folder website kamu):

```bash
cd /www/wwwroot/namadomain.com

# Bersihkan file bawaan index.html & 404.html dari aaPanel
chattr -i .user.ini 2>/dev/null || true
rm -rf index.html 404.html .htaccess .user.ini

# Clone repository dari GitHub
git clone https://github.com/ahmadazkymuzaki/portofolio.git .

# Jalankan skrip persiapan aaPanel (otomatis composer install, APP_KEY, symlink storage, & izin www:www)
bash deploy/aapanel-install.sh
```

---

## Langkah 3: Atur Site Directory & URL Rewrite di aaPanel
Kembali ke panel **Website > klik nama domain kamu**:
1. Buka tab **Site directory**:
   - **Anti-XSS attack (Base directory limit)(open_basedir)**: **Matikan / Uncheck** centangnya.
   - **Running directory**: pilih **`/public`**, lalu klik **Save**.
2. Buka tab **URL rewrite**:
   - Pilih preset **`laravel5`** dari dropdown (atau salin isi file `deploy/aapanel-nginx-rewrite.conf`), lalu klik **Save**.
3. Buka tab **SSL**:
   - Aktifkan **Let's Encrypt** dan nyalakan **Force HTTPS**.

---

## Langkah 4: Jalankan Web Installer Sekali Pakai (`/install`)
1. Buka browser dan kunjungi domain kamu: `https://namadomain.com`
2. Karena ini adalah deploy pertama kali, website **otomatis mengarahkan ke `https://namadomain.com/install`**.
3. Pada halaman **One-Time First-Deploy Installer**:
   - Pastikan seluruh cek diagnostik di panel kiri berwarna hijau (**OK**).
   - Masukkan **Database Name**, **Database Username**, dan **Database Password** dari Langkah 1.
   - Buat **Email Admin** dan **Password Admin** utamamu.
   - Biarkan centang *Populate initial Ahmad Azky Muzaki profile, 4 timeline entries, 5 projects, and technology stack* aktif.
   - Klik **Run First-Time Installation & Lock Wizard**.
4. Sistem secara otomatis akan:
   - Menguji koneksi MySQL dan menulis `.env` produksi (`APP_DEBUG=false`).
   - Menjalankan seluruh migrasi 13 tabel MySQL dan mengisi data awal.
   - Membuat akun Admin dengan password terenkripsi Bcrypt dan langsung memasukkanmu ke `/admin`.
   - Menulis file kunci permanen `storage/installed.lock` sehingga halaman `/install` otomatis tertutup (**404 Not Found**) selamanya.

---

## Cara Update Kode dari GitHub di Kemudian Hari
Jika nanti ada pembaruan fitur di GitHub, cukup jalankan di terminal aaPanel:
```bash
cd /www/wwwroot/namadomain.com
bash deploy/aapanel-update.sh
```
Data database, foto yang sudah diunggah di Media Library, serta kunci instalasi tidak akan terganggu.
