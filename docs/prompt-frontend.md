# Prompt Frontend - Akbid Bhakti Husada

Baca `AGENTS.md`, `docs/PRD.md`, `docs/audit-desain.md`, dan `design/stitch_akbid_bhakti_husada_portal/akbid_bhakti_husada_design_system.md` sebelum mengubah kode.

Bangun frontend Laravel 13 di folder `akbid-portal` dengan ketentuan:
1. Konversi desain Stitch ke Blade + Tailwind CSS + Alpine.js (menu mobile, filter, toggle password).
2. Hapus duplikasi ID marker Stitch (card-elevated, card-action, badge-status-upcoming, card-interactive).
3. Ekstrak gambar base64 dari HTML Stitch ke aset/storage dan pakai komponen `portal-image.blade.php` dengan fallback `placeholder.svg`.
4. Ganti semua link statis `../...html` menjadi `route(...)`.
5. Pastikan halaman publik mencakup hero, sambutan, visi-misi, program studi, fasilitas, berita, pengumuman, footer, serta indeks 
6. Pastikan tata letak rapi tanpa overflow horizontal pada lebar `360px` dan `1366px`.
