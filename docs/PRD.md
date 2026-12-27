# PRD Portal Sekolah Pascasarjana Universitas Republik Indonesia
## 1. Latar belakang dan tujuan
Portal resmi Sekolah Pascasarjana sebagai pusat informasi program S2/S3 dan jadwal seminar akademik. Konten dikelola lewat halaman admin.
## 2. Pengguna
- Pengunjung: calon mahasiswa S2/S3, mahasiswa, dosen, mitra
- Editor: mengelola berita dan pengumuman
- Admin: mengelola seluruh konten dan pengguna
## 3. Fitur publik
Beranda (hero slider, sambutan direktur, seminar terdekat, berita, pengumuman, program studi, fasilitas, testimoni, footer tautan), profil (visi-misi), program S2/S3 (filter jenjang, detail), fasilitas, daftar, pencarian dan detail berita.
## 4. Modul khusus: Jadwal seminar dan info program S2/S3
- Data seminar: judul, jenis (Seminar Proposal, Seminar Hasil, Ujian Tertutup, Promosi Doktor, Kuliah Tamu), program studi, pemateri, moderator, waktu, lokasi, tautan daring, deskripsi, status terbit.
- Publik: daftar seminar akan datang dan selesai, filter jenjang dan jenis, pencarian judul/pemateri, paginasi, halaman detail.
- Info program: jenjang, gelar, lama studi, akreditasi, deskripsi, persyaratan, seminar terkait.
- Admin: tambah, ubah, hapus seminar dan program.
## 5. Fitur admin
Login, dashboard, CRUD: seminar, program studi, berita/pengumuman, sambutan dan visi-misi, fasilitas, hero slider, testimoni, tautan, pengguna.
## 6. Hak akses
Admin: semua modul. Editor: hanya berita dan pengumuman. Editor membuka modul lain mendapat 403. Tanpa registrasi publik.
## 7. Data
users, seminars, study_programs, posts, pages, facilities, hero_slides, testimonials, site_links.
Relasi: study_programs 1 - banyak seminars.
## 8. Kebutuhan non-fungsional
Responsif, validasi di server, CSRF, hash password, pembatasan percobaan login, paginasi, slug unik, unggah gambar maks 2 MB.
## 9. Teknologi
Laravel 13, Blade, Tailwind CSS, Alpine.js, MySQL (lokal), PostgreSQL Supabase, Supabase Storage, Vercel.
## 10. Di luar lingkup
PMB online, SIAKAD, pembayaran, pendaftaran peserta seminar.
## 11. Kriteria selesai
- Seminar yang disimpan admin tampil di halaman publik
- Filter S2/S3 hanya menampilkan jenjang yang dipilih
- Pencarian seminar menemukan berdasarkan judul atau pemateri
- Dua seminar berjudul sama mendapat slug berbeda
- Data wajib yang kosong ditolak server
- Editor ditolak (403) saat membuka manajemen pengguna
- Minimal 5 feature test lulus
- Tampilan rapi pada lebar 360 px dan 1366 px
