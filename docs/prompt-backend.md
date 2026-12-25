# Prompt Backend - Akbid Bhakti Husada

Baca `AGENTS.md` dan `docs/PRD.md` sebelum mengubah kode.

Bangun backend Laravel 13 di folder `akbid-portal` untuk Project 12 (Akademi Kebidanan):
1. Migration 
2. Seeder data awal termasuk akun uji `admin` dan `editor`.
3. RBAC: `admin` akses penuh termasuk manajemen pengguna; `editor` hanya kelola konten dan wajib mendapat HTTP 403 pada manajemen pengguna.
4. CRUD admin untuk seluruh modul termasuk `community_services` dengan dukungan upload gambar dan fallback `portal-image.blade.php` / `placeholder.svg`.
5. Feature test minimal 5 skenario (termasuk 1 test yang membuktikan `editor` ditolak 403 pada manajemen pengguna), lalu jalankan `php artisan test`.
