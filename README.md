# Boon Project Desk — PHP Native + PostgreSQL

Website CRUD untuk proses bisnis **Pengelolaan Proyek**. Menggunakan database Fase 3 yang sudah ada; tidak membuat database baru.

## Isi fitur syaakirah
- Read: daftar proyek beserta nama customer dan pegawai penanggung jawab.
- Create: tambah proyek dengan validasi field wajib dan pemeriksaan rentang tanggal.
- Update: ubah data proyek.
- Delete: hapus proyek melalui tombol dengan konfirmasi JavaScript.
- Query memakai PDO prepared statements.

## Prasyarat
- PHP dengan ekstensi `pdo_pgsql` aktif.
- PostgreSQL aktif dan database Fase 3 sudah tersedia.
- Tabel `project`, `customer`, dan `employee` beserta data customer/employee sudah ada.

## Pengaturan koneksi
Buka `config/db.php`, lalu sesuaikan `$host`, `$port`, `$dbname`, `$user`, dan `$password`.

## Jalankan
Dari terminal, masuk ke folder proyek, lalu jalankan:

```bash
php -S localhost:8000
```

Buka `http://localhost:8000` di browser.

Alternatif bila memakai XAMPP: letakkan folder ini di `htdocs`, sesuaikan koneksi, lalu buka `http://localhost/boon-php-postgres/`.

## Asumsi nama tabel/kolom
Kode mengasumsikan nama tabel PostgreSQL lowercase:
- `project(id_project, id_customer, id_employee, nama_project, tanggal_mulai, target_selesai, status)`
- `customer(id_customer, nama_perusahaan)`
- `employee(id_employee, nama_employee)`

Jika tabel dibuat menggunakan identifier berhuruf besar dengan tanda kutip, atau nama kolom berbeda, sesuaikan query pada file `project/*.php`. PostgreSQL menurunkan identifier yang tidak diberi tanda kutip menjadi lowercase.

## Catatan penting
1. Website ini mengelola CRUD untuk entitas utama `Project`. Customer dan Employee dipakai sebagai referensi dropdown, sehingga data keduanya perlu tersedia terlebih dahulu.
2. Hapus proyek dapat ditolak PostgreSQL jika proyek masih direferensikan tabel Requirement atau Document. Ini mengikuti aturan foreign key; hapus data terkait terlebih dahulu atau gunakan kebijakan relasi yang memang ditetapkan pada Fase 3.
3. Jangan masukkan password database ke GitHub atau membagikan `config/db.php` yang berisi password asli.
