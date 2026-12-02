# DOKUMENTASI PROYEK BASIS DATA FASE 4
## PROJECT DESK

Mata Kuliah: Basis Data  
Kelompok: 19

<<<<<<< HEAD
## Isi fitur syaakirah
- Read: daftar proyek beserta nama customer dan pegawai penanggung jawab.
- Create: tambah proyek dengan validasi field wajib dan pemeriksaan rentang tanggal.
- Update: ubah data proyek.
- Delete: hapus proyek melalui tombol dengan konfirmasi JavaScript.
- Query memakai PDO prepared statements.
=======
Anggota Kelompok:
>>>>>>> 2f33178942182c7d362708bb97fcf25a6b41665d


Ayesha Sahla Fazila (M0403251060)


Fatia Saybah (M0403251062)


Syaakirah Adinda Salsabila (M0403251022)


Program Studi: Ilmu Komputer – IPB University   


---

## 1. Nama Proses Bisnis Utama

**"Manajemen Data dan Proyek PT Boon Software Indonesia"**

BOON Project Desk merupakan aplikasi berbasis web yang digunakan untuk mengelola data perusahaan dan aktivitas proyek secara terintegrasi. Sistem ini mendukung proses pengelolaan data customer, employee, department, dan role, serta pengelolaan proyek mulai dari pencatatan requirement, pembagian task, pemantauan progress, hingga pencatatan dokumen proyek.

Proses bisnis utama sistem meliputi:

1. **Pengelolaan Customer dan Project:** Pencatatan data customer, pembuatan proyek, serta penentuan employee yang bertanggung jawab terhadap proyek.
2. **Pengelolaan Requirement dan Task:** Pencatatan kebutuhan proyek, pembagian tugas, pemantauan progress, dan pembaruan status proyek secara otomatis.

---

## 2. Fitur CRUD yang Diimplementasikan

### A. Modul Customer
- **Create (`/customer/create.php`):** Menambahkan data customer berupa ID customer, nama perusahaan, contact person, dan nomor telepon.
- **Read (`/customer/index.php`):** Menampilkan daftar customer beserta informasi perusahaan dan jumlah project.
- **Update (`/customer/edit.php`):** Memperbarui informasi customer.
- **Delete (`/customer/delete.php`):** Menghapus data customer dengan konfirmasi.

### B. Modul Employee
- **Create (`/employee/create.php`):** Menambahkan data employee beserta department dan role.
- **Read (`/employee/index.php`):** Menampilkan daftar employee.
- **Update (`/employee/edit.php`):** Memperbarui informasi employee.
- **Delete (`/employee/delete.php`):** Menghapus data employee dengan konfirmasi.

### C. Modul Department
- **Create (`/department/create.php`):** Menambahkan data department.
- **Read (`/department/index.php`):** Menampilkan daftar department.
- **Update (`/department/edit.php`):** Memperbarui data department.
- **Delete (`/department/delete.php`):** Menghapus data department dengan konfirmasi.

### D. Modul Role
- **Create (`/role/create.php`):** Menambahkan data role atau jabatan.
- **Read (`/role/index.php`):** Menampilkan daftar role.
- **Update (`/role/edit.php`):** Memperbarui data role.
- **Delete (`/role/delete.php`):** Menghapus data role dengan konfirmasi.

### E. Modul Project (Proses Bisnis Utama)
- **Create (`/project/create.php`):** Membuat project baru dengan menentukan customer, employee penanggung jawab, nama project, dan tanggal pelaksanaan.
- **Read (`/project/index.php` dan `/project/detail.php`):** Menampilkan daftar project dan detail project beserta requirement, task, dan document.
- **Update (`/project/edit.php`):** Memperbarui informasi project.
- **Delete (`/project/delete.php`):** Menghapus data project dengan konfirmasi.

### F. Modul Requirement
- **Create (`/requirement/create.php`):** Menambahkan requirement atau kebutuhan proyek.
- **Read (`/requirement/index.php`):** Menampilkan daftar requirement.
- **Update (`/requirement/edit.php`):** Memperbarui nama dan deskripsi requirement.
- **Delete (`/requirement/delete.php`):** Menghapus data requirement.

### G. Modul Task
- **Create (`/task/create.php`):** Menambahkan task berdasarkan requirement.
- **Read (`/task/index.php`):** Menampilkan daftar task beserta status dan progress.
- **Update (`/task/edit.php`):** Memperbarui informasi task dan persentase progress.
- **Delete (`/task/delete.php`):** Menghapus data task.

### H. Modul Document
- **Create (`/document/create.php`):** Menambahkan dokumen yang berkaitan dengan project.
- **Read (`/document/index.php`):** Menampilkan daftar dokumen proyek.
- **Update (`/document/edit.php`):** Memperbarui informasi dokumen.
- **Delete (`/document/delete.php`):** Menghapus data dokumen.

### I. Fitur Pendukung Aplikasi
- Menampilkan jumlah project pada setiap customer.
- Menampilkan detail customer dan daftar project terkait.
- Menampilkan detail project beserta requirement, task, dan document.
- Menentukan status task berdasarkan progress.
- Memperbarui status project secara otomatis berdasarkan perkembangan task.
- Melakukan validasi input dan menggunakan PDO prepared statements untuk interaksi database.

---

## 3. Cara Menjalankan Aplikasi

### 1. Persiapan Database
- Pastikan PostgreSQL sudah berjalan.
- Buat database dengan nama `boon_software_db`.
- Import atau jalankan SQL Fase 3 melalui DBeaver menggunakan database tersebut.

### 2. Konfigurasi Koneksi Database

Periksa file `config/db.php` dan sesuaikan konfigurasi koneksi dengan PostgreSQL yang digunakan.

```php
$host = 'localhost';
$port = '5432';
$dbname = 'boon_software_db';
$username = 'postgres';
$password = 'fatia04';
```

### 3. Menjalankan Web Server

- Buka terminal pada Visual Studio Code.
- Masuk ke folder utama proyek.
- Jalankan perintah berikut:

```powershell
& "C:\xampp\php\php.exe" -S localhost:8000
```

### 4. Membuka Aplikasi

Buka browser dan akses alamat berikut:

```text
http://localhost:8000
```

Aplikasi akan langsung menampilkan halaman daftar Project BOON Project Desk.

---

## 4. Struktur Folder Proyek

```text
boon-php-postgres/
│
├── config/
│   └── db.php
│
├── layout/
│   ├── header.php
│   └── footer.php
│
├── customer/
│   ├── index.php
│   ├── create.php
│   ├── edit.php
│   ├── detail.php
│   └── delete.php
│
├── employee/
│   ├── index.php
│   ├── create.php
│   ├── edit.php
│   └── delete.php
│
├── department/
│   ├── index.php
│   ├── create.php
│   ├── edit.php
│   └── delete.php
│
├── role/
│   ├── index.php
│   ├── create.php
│   ├── edit.php
│   └── delete.php
│
├── project/
│   ├── index.php
│   ├── create.php
│   ├── edit.php
│   ├── detail.php
│   └── delete.php
│
├── requirement/
│   ├── index.php
│   ├── create.php
│   ├── edit.php
│   └── delete.php
│
├── task/
│   ├── index.php
│   ├── create.php
│   ├── edit.php
│   └── delete.php
│
├── document/
│   ├── index.php
│   ├── create.php
│   ├── edit.php
│   └── delete.php
│
└── index.php
```

**Keterangan:**
- `config/`: Menyimpan konfigurasi koneksi database.
- `layout/`: Menyimpan tampilan header, navigasi, dan footer.
- Folder modul: Menyimpan file CRUD untuk masing-masing entitas.
- `index.php`: Mengarahkan pengguna ke halaman daftar Project.
