# PRD — Portal Akademi Kebidanan (Akbid Bhakti Husada)

- **Identitas Mahasiswa:** Siti Nuor Azkia (NIM: C030325047, Absen: 12, Kelas: 3C TI)
- **Mata Kuliah:** Praktik Web (UAS)
- **Stack Wajib:** Laravel 13, Blade, Tailwind CSS, Alpine.js, MySQL (lokal) -> PostgreSQL di Supabase + Supabase Storage, deploy ke Vercel
- **Modul Khusus (Project 12):** Kegiatan Pengabdian Masyarakat (`community_services`)

## 1. Tujuan & Ruang Lingkup
Membangun portal institusi perguruan tinggi Akademi Kebidanan yang menyajikan informasi dasar kampus serta modul khusus Kegiatan Pengabdian Masyarakat, lengkap dengan panel admin/editor dan alur deployment cloud.

## 2. Peran & Hak Akses (RBAC)
- **Publik (Guest):** Akses halaman beranda (hero, sambutan, visi-misi, program studi, fasilitas, berita terbaru, pengumuman, kegiatan pengabdian masyarakat, footer), daftar & detail berita/pengumuman/pengabdian masyarakat (slug unik, paginasi).
- **Editor:** Kelola konten yang ditentukan di PRD (berita, pengumuman, program studi, fasilitas, kegiatan pengabdian masyarakat). **Wajib ditolak HTTP 403** pada manajemen pengguna.
- **Admin:** Akses penuh semua modul termasuk CRUD konten, modul khusus `community_services`, dan manajemen pengguna.

## 3. Fitur Dasar Portal
- Hero section & sambutan pimpinan
- Visi-misi institusi
- Program studi (D3 Kebidanan / Sarjana Terapan terkait)
- Fasilitas kampus & laboratorium praktik
- Berita & pengumuman (dengan slug unik & paginasi)
- Footer institusi

## 4. Modul Khusus: Kegiatan Pengabdian Masyarakat (`community_services`)
- **Publik:** Daftar kegiatan dengan paginasi, filter tahun/status/lokasi (opsional), halaman detail berbasis `slug` unik (menampilkan ringkasan, mitra desa/puskesmas, tanggal, dokumentasi foto).
- **Admin / Editor:** CRUD lengkap, validasi server-side, unggah gambar ke Supabase Storage (fallback `portal-image.blade.php` / `placeholder.svg` bila belum ada aset).

## 5. Struktur Data (Minimal 4 Tabel Utama Selain `users`)
1. `posts` — berita dan pengumuman (`id`, `title`, `slug` unique, `type`, `excerpt`, `body`, `image_path`, `published_at`, `user_id`, timestamps)
2. `study_programs` — program studi (`id`, `name`, `slug` unique, `degree`, `description`, `accreditation`, timestamps)
3. `facilities` — fasilitas kampus (`id`, `name`, `slug` unique, `location`, `description`, `image_path`, timestamps)
4. `community_services` — modul khusus pengabdian masyarakat (`id`, `title`, `slug` unique, `partner_location`, `activity_date`, `summary`, `body`, `image_path`, `status`, `user_id`, timestamps)

## 6. Kebutuhan Non-Fungsional & Kualitas
- Responsif rapi di lebar **360 px** dan **1366 px**.
- Validasi server-side pada seluruh form, paginasi konten publik, slug unik.
- Minimal **5 feature test** (`php artisan test`), wajib menyertakan 1 test yang membuktikan `editor` mendapat **403** pada manajemen pengguna.
- Keamanan: `.env`, API key, dan password dilarang masuk GitHub; Data API Supabase dinonaktifkan.

## 7. Kriteria Selesai (Definition of Done)
- Tugas 1–12 tuntas beserta bukti screenshot/berkas di `docs/`.
- `php artisan migrate --seed` sukses di PostgreSQL Supabase & gambar tersimpan di Supabase Storage.
- Seluruh feature test lulus.
- URL Vercel aktif (publik & admin berfungsi), repo GitHub bersih, akun admin uji dikirim terpisah, PDF laporan & video YouTube 5–8 menit siap.