# PAYROLL APP
## Sistem Informasi Penggajian Karyawan Sederhana

### Identitas Mahasiswa

- **Nama:** Putri Delimayanti Sumbayak
- **NIM:** 253303621223
- **Program Studi:** Sistem Informasi
- **Universitas:** Universitas Prima Indonesia
- **Mata Kuliah:** Project Web 2

---

## 1. Deskripsi Project

PAYROLL APP merupakan aplikasi berbasis web yang dibuat untuk membantu pengelolaan data karyawan dan proses penggajian secara lebih mudah, cepat, dan teratur.

Aplikasi ini memiliki tampilan Rose Pink Edition dengan desain sederhana, elegan, dan mudah digunakan.

## 2. Fitur Aplikasi

### A. Dashboard
- Menampilkan total karyawan.
- Menampilkan total transaksi penggajian.
- Menampilkan total gaji yang dibayarkan.

### B. Data Karyawan
- Menampilkan data karyawan.
- Menambahkan data karyawan.
- Mengelola informasi NIK, nama, jabatan, gaji pokok, dan tunjangan.

### C. Proses Penggajian
- Memilih karyawan yang akan digaji.
- Menentukan tanggal penggajian.
- Memasukkan potongan gaji.
- Menghitung gaji bersih secara otomatis.
- Mencegah karyawan menerima gaji dua kali dalam bulan yang sama.

### D. Riwayat Gaji
- Menampilkan riwayat transaksi penggajian.
- Menampilkan rincian gaji pokok, tunjangan, potongan, dan gaji bersih.

### E. Kelola Jabatan & Gaji
- Mengelola data jabatan.
- Menambahkan jabatan baru.
- Mengubah gaji pokok dan tunjangan.
- Menghapus jabatan yang tidak digunakan.

## 3. Teknologi yang Digunakan

- PHP
- MySQL
- HTML
- CSS
- JavaScript
- XAMPP

## 4. Database

Nama database: `db_penggajian`

File database: `database.sql`

Tabel utama:
- `karyawan`
- `penggajian`
- `jabatan`

## 5. Struktur File Project

- `index.php` – Halaman utama dan dashboard aplikasi.
- `koneksi.php` – Menghubungkan aplikasi dengan database.
- `karyawan.php` – Pengelolaan data karyawan.
- `tambah_karyawan.php` – Menambahkan karyawan.
- `hapus_karyawan.php` – Menghapus data karyawan.
- `kelola_jabatan.php` – Pengelolaan jabatan.
- `penggajian.php` – Halaman penggajian.
- `simpan_gaji.php` – Menyimpan transaksi penggajian.
- `riwayat.php` – Menampilkan riwayat gaji.
- `style.css` – Mengatur tampilan aplikasi.

## 6. Cara Menjalankan Project

1. Install XAMPP.
2. Jalankan Apache dan MySQL.
3. Simpan folder project di dalam folder `htdocs`.
4. Buka phpMyAdmin.
5. Buat database dengan nama `db_penggajian`.
6. Import file `database.sql`.
7. Pastikan konfigurasi database pada `koneksi.php` sudah sesuai.
8. Buka browser dan akses:

   `http://localhost/sistempenggajian/`

## 7. Rumus Perhitungan Gaji

Gaji bersih dihitung menggunakan rumus:

**Gaji Bersih = Gaji Pokok + Tunjangan - Potongan**

## 8. Tujuan Project

Project ini dibuat untuk memenuhi tugas mata kuliah Project Web 2 serta menerapkan pemahaman mengenai pengembangan aplikasi berbasis web, pengelolaan database MySQL, dan penggunaan PHP dalam membangun sistem informasi penggajian karyawan.

---

**PAYROLL APP – Sistem Informasi Penggajian Karyawan Sederhana**

Universitas Prima Indonesia  
Program Studi Sistem Informasi