# Produk Requirements Document (PRD)
# STB - Business & Innovation portal 

Institusi: Sekolah Tinggi Bisnis
Jenis aplikasi: Portal website institusi perguruan tinggi
Nomor project: 5
Modul khusus: Inkubator Bisnis Mahasiswa dan Produk
Data utama: Starups

# 1. Latar Belakang
Sekolah Tinggi Bisnis membutuhkan sebuah portal website sebagai media informasi resmi yang dapat diakses oleh mahasiswa, calon mahasiswa, dan masyarakat umum.

Website ini dirancang untuk menyediakan informasi mengenai profil institusi, berita, pengumuman, program studi, fasilitas, serta kegiatan akademik.
Selain itu, website memiliki modul khusus berupa Inkubator Bisnis Mahasiswa dan Produk yang digunakan untuk memperkenalkan startup atau usaha rintisan mahasiswa beserta produk yang dihasilkan.

Dengan adanya website ini, informasi mengenai kegiatan kewirausahaan mahasiswa dapat disampaikan secara lebih terstruktur dan mudah diakses masyarakat.

# 2. Tujuan Aplikasi
1. Menyediakan portal informasi resmi Sekolah Tinggi Bisnis.
2. Memudahkan pengunjung memperoleh informasi institusi.
3. Menampilkan berita dan pengumuman kampus.
4. Memperkenalkan startup mahasiswa kepada masyarakat.
5. Menampilkan katalog produk yang dihasilkan startup mahasiswa.
6. Memudahkan admin dan editor mengelola konten website.

# 3. Target Pengguna
A. Pengunjung
Pengunjung adalah masyarakat umum, mahasiswa, dan calon mahasiswa yang mengakses website tanpa harus login.

B. Admin
Admin merupakan pengguna yang mempunyai akses penuh untuk mengelola seluruh data dan fitur website, termasuk manajemen pengguna.

C. Editor
Editor merupakan pengguna yang bertugas mengelola konten website sesuai dengan hak akses yang diberikan. Editor tidak memiliki akses terhadap manajemen pengguna.

# 4. Fitur Halaman Publik
A. Beranda
- Hero section yang menampilkan identitas institusi.
- Sambutan atau pengenalan institusi.
- Ringkasan visi dan misi.
- Informasi program studi.
- Informasi fasilitas kampus.
- Berita terbaru.
- Pengumuman terbaru.
- Ringkasan startup dan produk mahasiswa.
- Footer berisi informasi institusi dan kontak.

B. Profil Institusi
Menampilkan informasi umum Sekolah Tinggi Bisnis, sejarah singkat, visi, dan misi.

C. Berita
- Menampilkan daftar berita.
- Menampilkan gambar, judul, dan tanggal publikasi.
- Menampilkan detail berita.
- Mendukung pagination.

D. Pengumuman
- Menampilkan daftar pengumuman.
- Menampilkan detail pengumuman.
- Mendukung pagination.

E. Program Studi
Menampilkan daftar program studi beserta deskripsi dan informasi pendukung.

F. Fasilitas
Menampilkan fasilitas yang tersedia di lingkungan institusi.

G. Modul Khusus: Inkubator Bisnis Mahasiswa dan Produk
- Menampilkan daftar startup mahasiswa.
- Menampilkan nama dan deskripsi startup.
- Menampilkan nama pendiri atau tim mahasiswa.
- Menampilkan kategori bisnis.
- Menampilkan logo atau gambar startup.
- Menampilkan status perkembangan startup.
- Menampilkan daftar produk dari setiap startup.
- Menampilkan detail produk, gambar, deskripsi, dan harga.
- Menyediakan halaman detail startup dan produk.

# 5. Fitur Halaman Admin
A. Dashboard
Menampilkan ringkasan jumlah berita, pengumuman, program studi, fasilitas, startup, dan produk.

B. Manajemen Berita
Admin dan editor dapat menambah, melihat, mengubah, dan menghapus berita.

C. Manajemen Pengumuman
Admin dan editor dapat mengelola informasi pengumuman.

D. Manajemen Program Studi
Admin dan editor dapat mengelola data program studi.

E. Manajemen Fasilitas
Admin dan editor dapat mengelola data fasilitas.

F. Manajemen Startup
Admin dan editor dapat:
- Menambahkan startup.
- Mengubah informasi startup.
- Menghapus startup.
- Mengunggah gambar startup.
- Mengatur kategori dan status perkembangan.
- Melihat daftar startup.

G. Manajemen Produk
Admin dan editor dapat:
- Menambahkan produk.
- Mengubah informasi produk.
- Menghapus produk.
- Mengunggah foto produk.
- Menghubungkan produk dengan startup terkait.

H. Manajemen Pengguna
Hanya admin yang dapat:
- Melihat daftar pengguna.
- Menambahkan pengguna.
- Mengubah data pengguna.
- Menghapus pengguna.
- Mengatur role pengguna.

Editor tidak diperbolehkan mengakses manajemen pengguna.

# 6. Hak Akses Pengguna

|              Fitur |     Admin |     Editor  |
|                 ---|        ---|         --- |
|          Dashboard | Akses     | Akses       | 
|             Berita | CRUD      | CRUD        | 
|         Pengumuman | CRUD      | CRUD        |
|      Program studi | CRUD      | CRUD        |
|          Fasilitas | CRUD      | CRUD        |   
|            Startup | CRUD      | CRUD        |
|             Produk | CRUD      | CRUD        |
| Manajemen pengguna | CRUD      | Tidak boleh |
|    Pengaturan role | Akses     | Tidak boleh |

# 7. Struktur Database

Tabel yang direncanakan:

1. users
2. news
3. announcements
4. study_programs
5. facilities
6. startups
7. products

Relasi:
- Satu startups dapat mempunyai banyak produk.
- Setiap produk terhubung dengan satu startups.
- Pengguna memiliki role admin atau editor.

# 8. Validasi dan Keamanan

- Validasi data dilakukan di sisi server menggunakan Laravel.
- Email pengguna harus unik.
- Slug konten publik harus unik.
- Password disimpan menggunakan hashing.
- Halaman admin hanya dapat diakses pengguna yang sudah login.
- Manajemen pengguna hanya dapat diakses admin.
- Editor yang mencoba mengakses manajemen pengguna harus menerima respons HTTP 403.
- Form unggah gambar harus memvalidasi jenis dan ukuran file.
- Penghapusan data harus melalui proses otorisasi.

# 9. Ketentuan Teknis

- Framework: Laravel 13.
- Template: Blade.
- CSS: Tailwind CSS.
- Interaksi: Alpine.js.
- Database lokal: MySQL.
- Database online: PostgreSQL Supabase.
- Penyimpanan gambar: Supabase Storage.
- Deployment: Vercel.
- Sistem autentikasi dan role: admin dan editor.
- Pagination pada halaman daftar data.
- Responsive design pada ukuran layar 360 px dan 1366 px.

# 10. Kriteria Selesai (Acceptance Criteria)

Aplikasi dinyatakan selesai apabila:

1. Halaman publik dapat diakses tanpa login.
2. Seluruh fitur dasar portal dapat ditampilkan.
3. Modul startup dan produk tersedia di halaman publik.
4. Admin dapat login dan mengelola seluruh modul.
5. Editor dapat login dan mengelola konten sesuai hak akses.
6. Editor tidak dapat mengakses manajemen pengguna dan menerima HTTP 403.
7. Seluruh proses CRUD berjalan dengan benar.
8. Validasi server berjalan.
9. Slug konten publik bersifat unik.
10. Pagination berjalan.
11. Minimal lima feature test berhasil dijalankan.
12. Tampilan responsif pada ukuran 360 px dan 1366 px.
13. Database online berjalan menggunakan PostgreSQL Supabase.
14. Gambar dapat disimpan melalui Supabase Storage.
15. Aplikasi berhasil di-deploy dan dapat diakses melalui internet.