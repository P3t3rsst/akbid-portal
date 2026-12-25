<?php

namespace Database\Seeders;

use App\Models\CommunityService;
use App\Models\Facility;
use App\Models\Post;
use App\Models\StudyProgram;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $admin = User::updateOrCreate(
            ['email' => 'admin@akbidbhaktihusada.ac.id'],
            [
                'name' => 'Administrator Akbid',
                'role' => User::ROLE_ADMIN,
                'email_verified_at' => now(),
                'password' => Hash::make(env('SEED_ADMIN_PASSWORD', 'Admin12345!')),
            ]
        );

        $editor = User::updateOrCreate(
            ['email' => 'editor@akbidbhaktihusada.ac.id'],
            [
                'name' => 'Editor Konten LPPM',
                'role' => User::ROLE_EDITOR,
                'email_verified_at' => now(),
                'password' => Hash::make(env('SEED_EDITOR_PASSWORD', 'Editor12345!')),
            ]
        );

        $programs = [
            [
                'name' => 'Diploma III (D3) Kebidanan',
                'slug' => 'd3-kebidanan',
                'degree' => 'D3 (Ahli Madya Kebidanan)',
                'accreditation' => 'Baik Sekali — LAM-PTKes',
                'description' => 'Program vokasi unggulan berdurasi 6 semester yang berfokus pada asuhan kebidanan komprehensif, keterampilan klinik terstandar OSCE, kesehatan ibu dan anak, serta pengabdian masyarakat berbasis bukti.',
            ],
            [
                'name' => 'Program Peminatan Kebidanan Komunitas',
                'slug' => 'peminatan-kebidanan-komunitas',
                'degree' => 'D3 Terintegrasi',
                'accreditation' => 'Baik Sekali — LAM-PTKes',
                'description' => 'Jalur penguatan kompetensi lapangan bagi mahasiswi untuk pendampingan keluarga binaan, pencegahan stunting, kelas ibu hamil, serta kolaborasi langsung dengan Puskesmas dan desa mitra.',
            ],
        ];

        foreach ($programs as $program) {
            StudyProgram::updateOrCreate(['slug' => $program['slug']], $program);
        }

        $facilities = [
            [
                'name' => 'Laboratorium OSCE & Skill Lab Terpadu',
                'slug' => 'laboratorium-osce-skill-lab-terpadu',
                'location' => 'Gedung B Lantai 2',
                'description' => 'Ruang simulasi persalinan, antenatal care, dan pemeriksaan neonatus dilengkapi manekin medis modern sesuai standar ujian kompetensi nasional.',
                'image_path' => 'images/fasilitas-osce.jpg',
            ],
            [
                'name' => 'Perpustakaan Digital & Ruang Baca',
                'slug' => 'perpustakaan-digital-ruang-baca',
                'location' => 'Gedung A Lantai 1',
                'description' => 'Koleksi buku kebidanan terkini, akses jurnal nasional dan internasional, serta ruang diskusi yang nyaman untuk menunjang riset mahasiswi.',
                'image_path' => null,
            ],
            [
                'name' => 'Laboratorium Anatomi & Biomedis',
                'slug' => 'laboratorium-anatomi-biomedis',
                'location' => 'Gedung B Lantai 1',
                'description' => 'Fasilitas praktikum dasar anatomi fisiologi, mikrobiologi, dan pemeriksaan laboratorium sederhana kebidanan.',
                'image_path' => null,
            ],
            [
                'name' => 'Klinik Praktik Mandiri Simulasi',
                'slug' => 'klinik-praktik-mandiri-simulasi',
                'location' => 'Gedung C Lantai 1',
                'description' => 'Mini-klinik terpadu untuk melatih komunikasi konseling, administrasi layanan, dan asuhan kehamilan berkesinambungan.',
                'image_path' => null,
            ],
            [
                'name' => 'Asrama Mahasiswi Terpadu',
                'slug' => 'asrama-mahasiswi-terpadu',
                'location' => 'Kompleks Timur Kampus',
                'description' => 'Hunian aman dan kondusif dengan pengawasan pembina asrama, area belajar bersama, dan akses dekat ke gedung kuliah.',
                'image_path' => null,
            ],
        ];

        foreach ($facilities as $facility) {
            Facility::updateOrCreate(['slug' => $facility['slug']], $facility);
        }

        $services = [
            [
                'title' => 'Kelas Ibu Hamil & Pencegahan Stunting Terpadu',
                'slug' => 'kelas-ibu-hamil-pencegahan-stunting-terpadu',
                'partner_location' => 'Desa Sukamaju, Kec. Sukaraja',
                'activity_date' => '2026-11-18',
                'status' => CommunityService::STATUS_AKAN_DATANG,
                'image_path' => 'images/pengabdian-1.jpg',
                'summary' => 'Edukasi gizi 1000 HPK, senam hamil bersama, pemeriksaan antenatal dasar, dan demo MP-ASI lokal bersama bidan pendamping Puskesmas Sukaraja.',
                'body' => "Kegiatan Kelas Ibu Hamil & Pencegahan Stunting Terpadu diselenggarakan oleh LPPM Akbid Bhakti Husada bekerja sama dengan Puskesmas Sukaraja dan Pemerintah Desa Sukamaju.\n\nProgram ini menargetkan 60 ibu hamil dan kader posyandu melalui tiga rangkaian utama: registrasi dan pemeriksaan antenatal dasar (tekanan darah, tinggi fundus uteri, serta konseling buku KIA), sesi edukasi gizi 1000 Hari Pertama Kehidupan disertai senam hamil ringan, serta demo pengolahan menu MP-ASI berbasis pangan lokal.\n\nMelalui keterlibatan langsung dosen dan 12 mahasiswi tingkat akhir, kegiatan ini diharapkan meningkatkan literasi gizi keluarga serta mempercepat penurunan angka risiko stunting di wilayah desa binaan.",
                'user_id' => $admin->id,
            ],
            [
                'title' => 'Skrining Antenatal & Konseling Kesehatan Ibu',
                'slug' => 'skrining-antenatal-konseling-kesehatan-ibu',
                'partner_location' => 'Posyandu Desa Mekarsari',
                'activity_date' => '2026-12-05',
                'status' => CommunityService::STATUS_AKAN_DATANG,
                'image_path' => 'images/pengabdian-2.jpg',
                'summary' => 'Pemeriksaan tekanan darah, kadar hemoglobin, serta konseling tanda bahaya kehamilan bagi ibu hamil trimester I hingga III.',
                'body' => "Skrining Antenatal & Konseling Kesehatan Ibu merupakan agenda rutin pengabdian masyarakat semester ganjil di Posyandu Desa Mekarsari.\n\nTim dosen dan mahasiswi melakukan pemeriksaan dasar seperti pemantauan berat badan, lingkar lengan atas (LiLA), tekanan darah, dan edukasi pemenuhan tablet tambah darah. Setiap peserta juga memperoleh sesi konsultasi personal mengenai persiapan persalinan aman.\n\nHasil skrining akan didokumentasikan dan dikoordinasikan bersama bidan desa setempat untuk memastikan tindak lanjut berkesinambungan bagi ibu hamil dengan risiko tinggi.",
                'user_id' => $editor->id,
            ],
            [
                'title' => 'Pelatihan Kader Posyandu: ASI Eksklusif & Perawatan Bayi',
                'slug' => 'pelatihan-kader-posyandu-asi-eksklusif',
                'partner_location' => 'Desa Harapan Jaya',
                'activity_date' => '2026-09-22',
                'status' => CommunityService::STATUS_SELESAI,
                'image_path' => 'images/pengabdian-3.jpg',
                'summary' => 'Penguatan kapasitas 40 kader posyandu dalam pendampingan menyusui dini, pemantauan tumbuh kembang, dan perawatan tali pusat.',
                'body' => "Pelatihan ini diikuti oleh 40 kader posyandu dari seluruh dusun di Desa Harapan Jaya sebagai bentuk penguatan jejaring kesehatan ibu dan bayi berbasis komunitas.\n\nMateri meliputi teknik pelekatan menyusui yang benar, manajemen laktasi bagi ibu bekerja, deteksi dini ikterus neonatorum, serta pencatatan pertumbuhan bayi di Kartu Menuju Sehat (KMS).\n\nSetelah pelatihan, para kader menerima modul saku bergambar yang disusun tim dosen Akbid Bhakti Husada untuk digunakan dalam kegiatan posyandu bulanan.",
                'user_id' => $editor->id,
            ],
            [
                'title' => 'Penyuluhan Kesehatan Reproduksi Remaja Putri',
                'slug' => 'penyuluhan-kesehatan-reproduksi-remaja-putri',
                'partner_location' => 'SMA Negeri 2 Sukaraja',
                'activity_date' => '2026-08-14',
                'status' => CommunityService::STATUS_SELESAI,
                'image_path' => null,
                'summary' => 'Edukasi pencegahan anemia remaja, kebersihan menstruasi, dan gizi seimbang bagi siswi kelas X dan XI.',
                'body' => "Tim pengabdian Akbid Bhakti Husada berkolaborasi dengan Unit Kesehatan Sekolah (UKS) SMA Negeri 2 Sukaraja menghadirkan penyuluhan kesehatan reproduksi bagi 120 siswi.\n\nKegiatan dilengkapi dengan sesi tanya jawab interaktif, pembagian lembar pemantauan tablet tambah darah, serta pemeriksaan Hb sederhana bagi peserta yang membutuhkan.",
                'user_id' => $admin->id,
            ],
            [
                'title' => 'Pendampingan Kunjungan Rumah Ibu Nifas & Neonatus',
                'slug' => 'pendampingan-kunjungan-rumah-ibu-nifas-neonatus',
                'partner_location' => 'Puskesmas Sindangwangi',
                'activity_date' => '2025-11-10',
                'status' => CommunityService::STATUS_SELESAI,
                'image_path' => 'images/pengabdian-2.jpg',
                'summary' => 'Kolaborasi kunjungan rumah untuk pemantauan pemulihan ibu nifas, edukasi KB pascasalin, dan skrining bayi baru lahir.',
                'body' => "Program pendampingan ini dilaksanakan bersama bidan koordinator Puskesmas Sindangwangi selama dua pekan dengan cakupan 35 keluarga.\n\nMahasiswi terlatih mendampingi proses pemeriksaan tanda vital ibu nifas, evaluasi proses laktasi, serta edukasi tanda bahaya pada masa nifas dan neonatus.",
                'user_id' => $editor->id,
            ],
            [
                'title' => 'Workshop Pemanfaatan TOGA untuk Kesehatan Ibu Hamil',
                'slug' => 'workshop-pemanfaatan-toga-kesehatan-ibu-hamil',
                'partner_location' => 'Desa Karanganyar',
                'activity_date' => '2025-07-19',
                'status' => CommunityService::STATUS_SELESAI,
                'image_path' => 'images/pengabdian-1.jpg',
                'summary' => 'Pelatihan pemanfaatan tanaman obat keluarga yang aman untuk mengurangi keluhan ringan kehamilan seperti mual dan kelelahan.',
                'body' => "Workshop ini memperkenalkan prinsip penggunaan tanaman obat keluarga (TOGA) berbasis bukti untuk mendukung kenyamanan ibu hamil.\n\nPeserta diajarkan cara memilih bahan segar, dosis aman, serta kondisi kapan ibu harus segera berkonsultasi ke tenaga kesehatan profesional.",
                'user_id' => $admin->id,
            ],
            [
                'title' => 'Gerakan Deteksi Dini Kanker Serviks & IVA Test Gratis',
                'slug' => 'gerakan-deteksi-dini-kanker-serviks-iva-test',
                'partner_location' => 'Puskesmas Sukaraja',
                'activity_date' => '2025-04-28',
                'status' => CommunityService::STATUS_SELESAI,
                'image_path' => null,
                'summary' => 'Kampanye kesehatan perempuan dan layanan pemeriksaan IVA gratis bagi ibu usia subur di wilayah kerja Puskesmas Sukaraja.',
                'body' => "Bekerja sama dengan Puskesmas Sukaraja, Akbid Bhakti Husada menggelar sosialisasi dan layanan pemeriksaan Inspeksi Visual Asam Asetat (IVA) gratis.\n\nSebanyak 75 peserta mendapatkan edukasi tentang pentingnya skrining berkala dan pola hidup sehat sebagai pencegahan dini kanker serviks.",
                'user_id' => $editor->id,
            ],
            [
                'title' => 'Posyandu Balita Terpadu & Edukasi Imunisasi Dasar',
                'slug' => 'posyandu-balita-terpadu-edukasi-imunisasi-dasar',
                'partner_location' => 'Desa Cempaka Mulya',
                'activity_date' => '2024-10-12',
                'status' => CommunityService::STATUS_SELESAI,
                'image_path' => 'images/pengabdian-3.jpg',
                'summary' => 'Pemeriksaan antropometri balita, konseling pemberian makan bayi dan anak, serta penguatan kesadaran imunisasi dasar lengkap.',
                'body' => "Kegiatan Posyandu Balita Terpadu bertujuan memastikan pemantauan berat dan tinggi badan anak berjalan akurat setiap bulan.\n\nTim juga memberikan konseling tatap muka bagi orang tua mengenai jadwal imunisasi dasar lengkap dan penanganan demam ringan pascaimunisasi di rumah.",
                'user_id' => $admin->id,
            ],
        ];

        foreach ($services as $service) {
            CommunityService::updateOrCreate(['slug' => $service['slug']], $service);
        }

        $berita = [
            [
                'title' => 'Mahasiswi Akbid Bhakti Husada Raih Juara 1 Lomba KTI Kesehatan Ibu Nasional',
                'slug' => 'mahasiswi-raih-juara-1-lomba-kti-kesehatan-ibu-nasional',
                'category' => 'Prestasi',
                'excerpt' => 'Karya tulis inovatif tentang pendampingan gizi ibu hamil berbasis komunitas berhasil mengungguli 42 perguruan tinggi kesehatan.',
                'body' => "Tim mahasiswi Program Studi D3 Kebidanan Akbid Bhakti Husada berhasil meraih Juara 1 pada ajang Lomba Karya Tulis Ilmiah (KTI) Kesehatan Ibu dan Anak tingkat nasional tahun 2026.\n\nKarya ilmiah tersebut mengangkat model pendampingan ibu hamil berisiko kurang energi kronis (KEK) menggunakan pemantauan digital sederhana bersama kader posyandu desa binaan.\n\nDirektur Akbid Bhakti Husada menyampaikan apresiasi tinggi atas capaian tersebut dan menegaskan komitmen kampus dalam mendorong budaya riset aplikatif di kalangan mahasiswi.",
                'image_path' => 'images/hero.jpg',
                'published_at' => '2026-10-12 09:00:00',
                'user_id' => $admin->id,
            ],
            [
                'title' => 'Penandatanganan MoU Lahan Praktik dengan 4 RSUD dan Puskesmas Mitra',
                'slug' => 'penandatanganan-mou-lahan-praktik-rsud-puskesmas-mitra',
                'category' => 'Kerja Sama',
                'excerpt' => 'Perluasan jejaring klinik untuk memperkuat pengalaman praktik lapangan mahasiswi di bidang kebidanan komunitas dan kegawatdaruratan maternal.',
                'body' => "Akademi Kebidanan Bhakti Husada resmi memperluas kerja sama pendidikan dan pengabdian masyarakat melalui penandatanganan Memorandum of Understanding (MoU) dengan empat fasilitas kesehatan rujukan.\n\nMelalui kesepakatan ini, mahasiswi memperoleh akses rotasi klinik terstruktur di ruang bersalin, poli KIA, serta kegiatan posyandu binaan dengan bimbingan instruktur klinik bersertifikat.",
                'image_path' => 'images/fasilitas-osce.jpg',
                'published_at' => '2026-10-03 10:30:00',
                'user_id' => $editor->id,
            ],
            [
                'title' => 'Workshop Simulasi OSCE Terstandar Persiapan Uji Kompetensi',
                'slug' => 'workshop-simulasi-osce-terstandar-persiapan-ukom',
                'category' => 'Akademik',
                'excerpt' => 'Dosen dan penguji internal menyelenggarakan simulasi 12 stasiun OSCE untuk melatih kesiapan klinis mahasiswi semester akhir.',
                'body' => "Dalam rangka memastikan kelulusan optimal pada Uji Kompetensi Nasional Bidan, Akbid Bhakti Husada menggelar workshop simulasi OSCE terstandar selama dua hari.\n\nSetiap mahasiswi diuji pada skenario asuhan antenatal, pertolongan persalinan normal, resusitasi neonatus, hingga komunikasi konseling keluarga berencana.",
                'image_path' => null,
                'published_at' => '2026-09-20 08:30:00',
                'user_id' => $editor->id,
            ],
            [
                'title' => 'Kuliah Umum: Peran Bidan dalam Percepatan Penurunan Angka Kematian Ibu',
                'slug' => 'kuliah-umum-peran-bidan-penurunan-aki',
                'category' => 'Akademik',
                'excerpt' => 'Menghadirkan praktisi kebidanan nasional untuk membahas kolaborasi lintas profesi dan inovasi pelayanan maternal di layanan primer.',
                'body' => "Kuliah umum awal semester ganjil diikuti seluruh mahasiswi dan dosen Akbid Bhakti Husada dengan topik penguatan peran strategis bidan di fasilitas pelayanan kesehatan primer.\n\nNarasumber menekankan pentingnya empati komunikasi, deteksi dini risiko kehamilan, serta dokumentasi asuhan berbasis bukti.",
                'image_path' => 'images/direktur.jpg',
                'published_at' => '2026-09-05 13:00:00',
                'user_id' => $admin->id,
            ],
            [
                'title' => 'Bakti Sosial dan Cek Kesehatan Gratis Memperingati Dies Natalis Kampus',
                'slug' => 'bakti-sosial-cek-kesehatan-gratis-dies-natalis',
                'category' => 'Pengabdian',
                'excerpt' => 'Ratusan warga sekitar kampus antusias mengikuti pemeriksaan kesehatan ibu, anak, dan konsultasi gizi keluarga.',
                'body' => "Rangkaian Dies Natalis Akademi Kebidanan Bhakti Husada tahun ini dimeriahkan dengan kegiatan bakti sosial terbuka untuk masyarakat sekitar.\n\nLayanan yang diberikan meliputi pemeriksaan tekanan darah, gula darah sewaktu, konsultasi menyusui, serta pembagian paket makanan tambahan untuk balita.",
                'image_path' => 'images/pengabdian-1.jpg',
                'published_at' => '2026-08-18 09:15:00',
                'user_id' => $editor->id,
            ],
            [
                'title' => 'Pelatihan Penulisan Artikel Ilmiah dan Publikasi Jurnal bagi Dosen',
                'slug' => 'pelatihan-penulisan-artikel-ilmiah-publikasi-jurnal-dosen',
                'category' => 'Riset',
                'excerpt' => 'LPPM mendorong peningkatan publikasi hasil pengabdian masyarakat dan penelitian kesehatan ibu di jurnal terakreditasi.',
                'body' => "Lembaga Penelitian dan Pengabdian kepada Masyarakat (LPPM) menyelenggarakan klinik penulisan artikel ilmiah untuk seluruh dosen tetap Akbid Bhakti Husada.\n\nFokus kegiatan mencakup metodologi penelitian terapan kebidanan, etika publikasi, dan strategi submit pada jurnal nasional terakreditasi SINTA.",
                'image_path' => null,
                'published_at' => '2026-07-29 10:00:00',
                'user_id' => $admin->id,
            ],
            [
                'title' => 'Kunjungan Studi Banding Peningkatan Mutu Laboratorium Kebidanan',
                'slug' => 'kunjungan-studi-banding-mutu-laboratorium-kebidanan',
                'category' => 'Kerja Sama',
                'excerpt' => 'Berbagi praktik baik pengelolaan skill lab dan integrasi modul praktik klinik antar institusi vokasi kesehatan.',
                'body' => "Delegasi pengelola laboratorium Akbid Bhakti Husada melaksanakan kunjungan studi banding guna memperkuat standar manajemen alat dan keselamatan pasien di ruang simulasi.\n\nHasil kunjungan akan diterapkan pada penyempurnaan SOP praktikum semester genap mendatang.",
                'image_path' => 'images/fasilitas-osce.jpg',
                'published_at' => '2026-06-14 11:00:00',
                'user_id' => $editor->id,
            ],
        ];

        foreach ($berita as $item) {
            Post::updateOrCreate(
                ['slug' => $item['slug']],
                array_merge($item, ['type' => Post::TYPE_BERITA])
            );
        }

        $pengumuman = [
            [
                'title' => 'Pendaftaran Gelombang II & Jalur Beasiswa Prestasi',
                'slug' => 'pendaftaran-gelombang-ii-jalur-beasiswa-prestasi',
                'category' => 'PMB 2026/2027',
                'excerpt' => 'Penerimaan mahasiswa baru D3 Kebidanan Gelombang II resmi dibuka lengkap dengan informasi syarat beasiswa prestasi.',
                'body' => "Diberitahukan kepada calon mahasiswa baru bahwa Penerimaan Mahasiswa Baru (PMB) Program Studi D3 Kebidanan Gelombang II Tahun Akademik 2026/2027 resmi dibuka.\n\nCalon pendaftar dengan prestasi akademik maupun non-akademik tingkat kabupaten/provinsi berhak mengajukan potongan biaya pendidikan melalui jalur Beasiswa Prestasi.\n\nInformasi jadwal tes tulis, wawancara, dan pemeriksaan kesehatan dapat diperoleh melalui panitia PMB di Gedung A Lantai 1 atau kontak resmi kampus.",
                'image_path' => null,
                'published_at' => '2026-10-15 08:00:00',
                'user_id' => $admin->id,
            ],
            [
                'title' => 'Jadwal Pembekalan Praktik Klinik Kebidanan Komunitas',
                'slug' => 'jadwal-pembekalan-praktik-klinik-kebidanan-komunitas',
                'category' => 'Akademik',
                'excerpt' => 'Seluruh mahasiswi semester V wajib mengikuti pembekalan etika lapangan dan manajemen posyandu sebelum turun ke desa binaan.',
                'body' => "Pembekalan Praktik Klinik Kebidanan Komunitas bagi mahasiswi semester V akan dilaksanakan pada tanggal 2–4 November 2026 pukul 08.00–14.30 WIB di Aula Kampus.\n\nSeluruh peserta wajib mengenakan seragam akademik lengkap, membawa buku panduan praktik komunitas, serta mengumpulkan surat izin orang tua paling lambat H-2 sebelum kegiatan.",
                'image_path' => null,
                'published_at' => '2026-10-09 09:00:00',
                'user_id' => $editor->id,
            ],
            [
                'title' => 'Pengumuman Kelulusan Try Out Nasional UKOM Bidan',
                'slug' => 'pengumuman-kelulusan-try-out-nasional-ukom-bidan',
                'category' => 'Uji Kompetensi',
                'excerpt' => 'Rekapitulasi nilai try out nasional tahap II sudah dapat diakses melalui bagian akademik dan wali dosen masing-masing.',
                'body' => "Hasil evaluasi Try Out Nasional Uji Kompetensi Bidan Tahap II telah diterbitkan oleh bagian akademik.\n\nMahasiswi yang membutuhkan sesi pendampingan tambahan pada kompetensi kegawatdaruratan maternal dan neonatal diimbau segera mendaftar kelas bimbingan intensif bersama tim dosen pembimbing.",
                'image_path' => null,
                'published_at' => '2026-10-01 10:00:00',
                'user_id' => $admin->id,
            ],
            [
                'title' => 'Pengajuan Proposal Pengabdian Masyarakat Dosen Semester Ganjil',
                'slug' => 'pengajuan-proposal-pengabdian-masyarakat-dosen-ganjil',
                'category' => 'LPPM',
                'excerpt' => 'LPPM membuka penerimaan proposal program kemitraan desa binaan dengan batas akhir pengumpulan 30 Oktober 2026.',
                'body' => "Kepada seluruh dosen tetap, LPPM Akbid Bhakti Husada mengundang pengajuan proposal Kegiatan Pengabdian Masyarakat untuk pendanaan internal semester ganjil 2026/2027.\n\nTema prioritas mencakup pencegahan stunting, literasi gizi ibu hamil, kesehatan reproduksi remaja, serta penguatan kapasitas kader posyandu.",
                'image_path' => null,
                'published_at' => '2026-09-24 08:30:00',
                'user_id' => $editor->id,
            ],
            [
                'title' => 'Perpanjangan Layanan Perpustakaan Digital Selama Pekan UTS',
                'slug' => 'perpanjangan-layanan-perpustakaan-digital-pekan-uts',
                'category' => 'Fasilitas',
                'excerpt' => 'Jam layanan ruang baca diperpanjang hingga pukul 18.00 WIB untuk mendukung persiapan ujian tengah semester mahasiswi.',
                'body' => "Selama pekan Ujian Tengah Semester (UTS), perpustakaan kampus memperpanjang jam layanan menjadi Senin–Jumat pukul 08.00–18.00 WIB.\n\nMahasiswi juga dapat memanfaatkan akses katalog jurnal digital dari luar kampus menggunakan akun email institusi.",
                'image_path' => null,
                'published_at' => '2026-09-12 07:45:00',
                'user_id' => $editor->id,
            ],
            [
                'title' => 'Daftar Ulang dan Pengisian KRS Semester Ganjil 2026/2027',
                'slug' => 'daftar-ulang-pengisian-krs-semester-ganjil-2026-2027',
                'category' => 'Akademik',
                'excerpt' => 'Pengingat jadwal daftar ulang administrasi dan konsultasi rencana studi bersama dosen pembimbing akademik.',
                'body' => "Mahasiswi aktif diharapkan menyelesaikan proses daftar ulang dan pengisian Kartu Rencana Studi (KRS) sebelum batas waktu yang ditetapkan pada kalender akademik.\n\nKonsultasi akademik dapat dilakukan langsung di ruang dosen atau melalui jadwal daring yang ditentukan masing-masing pembimbing.",
                'image_path' => null,
                'published_at' => '2026-08-28 08:00:00',
                'user_id' => $admin->id,
            ],
            [
                'title' => 'Jadwal Pengenalan Kehidupan Kampus bagi Mahasiswa Baru',
                'slug' => 'jadwal-pengenalan-kehidupan-kampus-mahasiswa-baru',
                'category' => 'PMB 2026/2027',
                'excerpt' => 'Informasi perlengkapan, seragam, dan agenda orientasi akademik bagi seluruh calon bidan angkatan terbaru.',
                'body' => "Kegiatan Pengenalan Kehidupan Kampus bagi Mahasiswa Baru (PKKMB) diselenggarakan untuk memperkenalkan nilai institusi, sistem pembelajaran vokasi, fasilitas laboratorium, serta organisasi kemahasiswaan.\n\nDaftar perlengkapan dan panduan tata tertib dapat diambil melalui sekretariat kemahasiswaan.",
                'image_path' => null,
                'published_at' => '2026-08-10 09:00:00',
                'user_id' => $admin->id,
            ],
        ];

        foreach ($pengumuman as $item) {
            Post::updateOrCreate(
                ['slug' => $item['slug']],
                array_merge($item, ['type' => Post::TYPE_PENGUMUMAN])
            );
        }
    }
}
