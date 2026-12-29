Baca AGENTS.md dan docs/PRD.md. Kerjakan backend di folder portal-bisnis (Laravel 13, MySQL), tanpa merusak tampilan yang sudah ada.

- Migration, model, relasi, dan seeder. Minimal 4 tabel utama selain users, termasuk startups dan produk.
- Login dan logout.
- Dua role: admin (semua modul) dan editor (hanya konten sesuai PRD).
- CRUD admin untuk semua konten, termasuk modul startup dan produk.
- Validasi server, paginasi, slug unik, upload gambar.
- Halaman publik mengambil data dari database.
- Minimal 5 feature test, termasuk editor mendapat 403 di manajemen pengguna.
- Password akun seeder dibaca dari ADMIN_PASSWORD dan EDITOR_PASSWORD di .env lewat file config. Tambahkan nama variabelnya (tanpa isi) ke .env.example.

Setelah selesai, jelaskan fungsi tiap file dengan bahasa sederhana dan sebutkan email akun admin serta editor.