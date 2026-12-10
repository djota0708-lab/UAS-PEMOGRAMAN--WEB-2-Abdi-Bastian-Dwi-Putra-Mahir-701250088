# \# Sistem Manajemen Keuangan Pribadi

# 

# Aplikasi web sederhana berbasis \*\*PHP OOP\*\* dan \*\*Bootstrap\*\* untuk mencatat transaksi keuangan pribadi, menghitung ringkasan pemasukan, pengeluaran, serta saldo, dan memantau status kondisi keuangan menggunakan \*session\* PHP.

# 

# \## Identitas Mahasiswa \& Mata Kuliah

# 

# \- \*\*Nama:\*\* Abdi Bastian Dwi Putra Mahir

# \- \*\*Mata Kuliah:\*\* Pemrograman Web 2 (UAS)

# \- \*\*Teknologi:\*\* PHP 8.3 (OOP), Bootstrap 5, PHP Session

# 

# \## Fitur Utama

# 

# \- \*\*Input Transaksi:\*\* Form pencatatan transaksi meliputi keterangan, jenis transaksi, kategori, dan nominal.

# \- \*\*Logika OOP \& Enkapsulasi (`class Keuangan`):\*\* Mengelola data transaksi, penambahan data, perhitungan ringkasan pemasukan/pengeluaran/saldo, pengecekan status keuangan, penghapusan item, serta aturan kategori dan batas hemat pengeluaran.

# \- \*\*Ringkasan \& Status Keuangan:\*\* Menampilkan kartu total pemasukan, total pengeluaran, saldo, serta indikator status kondisi keuangan secara real-time.

# \- \*\*Daftar Transaksi \& Kontrol Data:\*\* Menampilkan daftar transaksi dalam tabel menggunakan perulangan `foreach`, dilengkapi fitur hapus per transaksi dan reset semua data.

# 

# \## Struktur Proyek

# 

# ```text

# uas-keungan/

# ├── classes/

# │   └── keungan.php     # Definisi class Keuangan (OOP, enkapsulasi, logika transaksi \& status)

# ├── index.php           # Halaman utama (Bootstrap, session, form input, ringkasan, tabel transaksi)

# └── README.md           # Dokumentasi proyek

