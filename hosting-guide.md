# Panduan Hosting Gratis dengan InfinityFree

Aplikasi ini adalah PHP CodeIgniter dengan database MySQL. InfinityFree cocok karena mendukung PHP dan MySQL gratis.

## 1. Daftar akun InfinityFree
- Buka https://infinityfree.net/
- Daftar akun baru
- Buat akun hosting gratis

## 2. Buat website baru
- Masuk ke panel InfinityFree
- Pilih Create Account / Create Website
- Pilih subdomain gratis di halaman "Choose a Domain Name"
- Masukkan nama subdomain Anda di kotak "Subdomain"
- Pilih salah satu Domain Extension gratis, misalnya:
  - freehosting.dev
  - epizy.com
  - rf.gd
- Contoh hasil URL:
  - https://namaproject.freehosting.dev
  - https://namaproject.epizy.com

## 3. Upload file proyek
Setelah website dibuat:
- buka File Manager InfinityFree
- pastikan Anda berada di folder `htdocs` atau `public_html`
- upload seluruh isi folder proyek Anda ke dalam folder itu

> Pastikan file utama seperti `index.php`, `application`, `system`, `assets`, dan `uploads` ikut terupload.
> Jika ada file default seperti `index2.html`, hapus atau ganti dengan `index.php` aplikasi Anda.

## 4. Buat database MySQL
Di panel InfinityFree:
- buka MySQL Databases
- buat database baru
- buat username dan password
- simpan semua data ini

## 5. Import database
- buka phpMyAdmin dari panel InfinityFree
- pilih database yang tadi dibuat
- import file database.sql dari folder proyek Anda

## 6. Atur koneksi database
Edit file application/config/database.php dan ubah menjadi:
```php
$host = 'sql210.epizy.com';
$username = 'username_database';
$password = 'password_database';
$database = 'nama_database';
```

Catatan:
- Host MySQL InfinityFree biasanya berupa alamat server MySQL yang diberikan panel.
- Ganti nilai sesuai data dari panel Anda.

## 7. Atur folder yang perlu ditulis
Beri permission folder berikut:
- application/cache
- application/logs
- uploads

Biasanya cukup 755 atau 775.

## 8. Buka aplikasi
Setelah upload, database, dan konfigurasi selesai, buka:
- https://namaproject.epizy.com/

## 9. Login awal
Jika database berhasil diimport, Anda bisa login dengan akun default yang sudah ada di database.sql.

### Akun default
- admin: admin@noir.academy
- teacher: teacher@noir.academy
- student: student@noir.academy

Password default biasanya sudah tersedia di file database.sql.
