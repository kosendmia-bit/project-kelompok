# Project Kelompok — Web CRUD PHP + SQL Server

## Kebutuhan
- XAMPP (PHP 8.2) dengan driver `pdo_sqlsrv` aktif
- SQL Server + SSMS
- Git

## Cara setup (untuk setiap anggota)

1. **Clone project ke folder htdocs**
   ```bash
   cd C:\xampp\htdocs
   git clone <URL-REPOSITORY>
   ```

2. **Buat database**
   Buka `database/schema.sql` di SSMS, lalu klik **Execute**.

3. **Atur koneksi database**
   Salin `config.example.php` menjadi `config.php`, lalu isi password SQL Server kamu sendiri.
   (`config.php` tidak ikut ke GitHub, jadi password kamu aman.)

4. **Jalankan**
   Nyalakan Apache di XAMPP, lalu buka `http://localhost/<nama-folder-project>/`

## Alur kerja sehari-hari
```bash
git pull                         # ambil perubahan terbaru dari teman
# ... ngoding ...
git add .
git commit -m "pesan perubahan"
git push                         # kirim ke GitHub
```

## Aturan tim
- Selalu `git pull` sebelum mulai ngoding.
- Kalau mengubah struktur tabel, update juga `database/schema.sql`.
- Jangan pernah upload `config.php`.
