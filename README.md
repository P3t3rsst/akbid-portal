# akbid-portal

Portal informasi akademik dan layanan publik **Akbid Bhakti Husada** (proyek UAS Desain Web — NAMA `Siti Nuor Azkia` NIM `C030325047` ABSEN `12`).

## Tech Stack
- **Backend & Frontend:** Laravel, Blade, Tailwind CSS, Vite (runtime FrankenPHP di Vercel)
- **Database & Storage:** PostgreSQL & Storage di Supabase (bucket `portal-images`)
- **Quality & Testing:** PHPUnit Feature Tests, Laravel Pint

## Fitur Utama
- Halaman publik: Beranda, Berita, Pengumuman, Program Studi, Fasilitas, dan Pengabdian Masyarakat (`community_services`)
- Panel admin/editor dengan Role-Based Access Control (RBAC) & CRUD
- Komponen media terpusat (`portal-image.blade.php`) dengan *fallback* `placeholder.svg`

## Konfigurasi Production (Vercel & Supabase)
- `SUPABASE_URL`: `https://<project-ref>.supabase.co` (tanpa `/rest/v1/`)
- `SUPABASE_STORAGE_BUCKET`: `portal-images`
- Key upload sisi server: gunakan *secret / service role key* di Environment Variables (jangan di-expose ke frontend)
- Catatan unggahan: jaga ukuran gambar di bawah ~1 MB agar lolos batas *payload* dan validasi form

## Menjalankan Secara Lokal
```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan storage:link
npm install && npm run build
php artisan test