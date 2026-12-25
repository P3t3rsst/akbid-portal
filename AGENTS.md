# AGENTS.md — Panduan Agen untuk `akbid-portal`

## Aturan Kerja Utama
- Ikuti PRD di `docs/PRD.md` dan stack wajib: **Laravel 13, Blade, Tailwind CSS, Alpine.js**.
- Jangan pernah mengubah atau mengekspos kredensial rahasia (`.env`, API key, password).
- Pertahankan komponen gambar `portal-image.blade.php` dengan fallback `placeholder.svg` agar tidak ada gambar rusak.
- Setiap perubahan rute sensitif (khususnya manajemen pengguna) harus menjaga middleware/policy RBAC (`admin` vs `editor` -> 403).

## Perintah & Verifikasi
- Jalankan perintah CLI/artisan/test di terminal yang stabil (hindari blokir execution policy).
- Setelah perubahan backend/RBAC, jalankan `php artisan test` dan pastikan minimal 5 feature test lulus.
- Pastikan tampilan responsif pada viewport `360px` dan `1366px`.

## Konvensi Kode
- Gunakan Form Request / validasi server-side dan `Str::slug` unik untuk konten publik.
- Gunakan paginasi pada indeks publik dan admin.
- Jaga konsistensi desain dengan ekspor di `design/` (hasil MCP Stitch).