@extends('layouts.portal')

@section('title', 'Beranda')

@section('content')
    {{-- Hero Section --}}
    <section id="beranda" class="bg-surface border-b border-outline">
        <div class="max-w-[1240px] mx-auto px-4 md:px-6 py-12 md:py-16 grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12 items-center">
            <div class="lg:col-span-6 flex flex-col gap-6 min-w-0">
                <span class="inline-flex items-center gap-2 self-start px-3 py-1.5 rounded-full bg-primary-container text-on-primary-container font-label text-label-sm">
                    <x-icon name="verified" class="w-4 h-4 text-primary" />
                    Terakreditasi Baik Sekali — LAM-PTKes
                </span>

                <h1 class="font-display text-display-lg-mobile md:text-display-lg text-on-surface text-balance">
                    Mencetak Bidan Profesional, Humanis, dan Mengabdi untuk Negeri
                </h1>

                <p class="font-body text-body-md md:text-body-lg text-on-surface-muted max-w-xl text-pretty">
                    Pendidikan vokasi kebidanan berbasis kompetensi klinis, riset terapan kesehatan ibu dan anak, serta pengabdian masyarakat berkelanjutan di desa binaan.
                </p>

                <div class="flex flex-col sm:flex-row sm:items-center gap-3 pt-1">
                    <a href="#program-studi" class="inline-flex items-center justify-center gap-2 px-6 py-3 rounded-lg bg-primary text-on-primary font-label text-label-lg hover:bg-primary-hover focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary focus-visible:ring-offset-2 transition-colors duration-150">
                        Lihat Program Studi
                        <x-icon name="arrow-right" class="w-5 h-5" />
                    </a>
                    <a href="{{ route('community_services.index') }}" class="inline-flex items-center justify-center gap-2 px-6 py-3 rounded-lg border border-warm-rose bg-surface-card text-warm-rose-dark font-label text-label-lg hover:bg-warm-rose-container focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-warm-rose focus-visible:ring-offset-2 transition-colors duration-150">
                        Pengabdian Masyarakat
                    </a>
                </div>
            </div>

            <div class="lg:col-span-6 min-w-0">
                <div class="rounded-2xl overflow-hidden border border-outline bg-primary-container shadow-[0_4px_20px_-2px_rgba(15,23,42,0.06)]">
                    <x-portal-image
                        src="images/hero.jpg"
                        alt="Mahasiswa dan dosen Akademi Kebidanan Bhakti Husada berdiskusi di laboratorium kebidanan"
                        loading="eager"
                        class="w-full aspect-[4/3] object-cover"
                    />
                </div>
            </div>
        </div>
    </section>

    {{-- Profil & Sambutan Direktur + Visi Misi --}}
    <section id="profil" class="py-12 md:py-[72px] bg-surface-card border-b border-outline">
        <div class="max-w-[1240px] mx-auto px-4 md:px-6 flex flex-col gap-10">
            <div class="bg-surface border border-outline rounded-2xl p-6 md:p-8 shadow-sm grid grid-cols-1 md:grid-cols-12 gap-6 md:gap-8 items-center">
                <div class="md:col-span-4 lg:col-span-3">
                    <div class="rounded-xl overflow-hidden border border-outline bg-primary-container max-w-[260px] mx-auto md:max-w-none">
                        <x-portal-image
                            src="images/direktur.jpg"
                            alt="Potret Hj. Siti Rahmawati, S.Si.T., M.Keb., Direktur Akbid Bhakti Husada"
                            class="w-full aspect-[3/4] object-cover object-top"
                        />
                    </div>
                </div>

                <div class="md:col-span-8 lg:col-span-9 flex flex-col gap-4 min-w-0">
                    <span class="inline-flex self-start px-3 py-1 rounded-full bg-warm-rose-container text-on-warm-rose-container font-label text-label-sm">
                        Sambutan Pimpinan
                    </span>
                    <h2 class="font-headline text-headline-lg-mobile md:text-headline-lg text-on-surface text-balance">
                        Mendidik dengan Ilmu, Melayani dengan Hati
                    </h2>
                    <p class="font-body text-body-md text-on-surface-muted text-pretty">
                        “Selamat datang di Akademi Kebidanan Bhakti Husada. Kami berkomitmen menyiapkan bidan kompeten yang menguasai keterampilan klinik modern, menjunjung tinggi etika profesi, dan hadir langsung mendampingi kesehatan ibu, bayi, serta keluarga di tengah masyarakat.”
                    </p>
                    <div class="pt-2 border-t border-outline">
                        <p class="font-headline text-title-md text-on-surface">Hj. Siti Rahmawati, S.Si.T., M.Keb.</p>
                        <p class="font-body text-body-sm text-on-surface-muted">Direktur Akademi Kebidanan Bhakti Husada</p>
                    </div>
                </div>
            </div>

            <div class="flex flex-col gap-6">
                <div class="flex flex-col gap-2">
                    <h2 class="font-headline text-headline-lg-mobile md:text-headline-lg text-on-surface">Visi &amp; Misi Institusi</h2>
                    <p class="font-body text-body-md text-on-surface-muted max-w-2xl">Arah pengembangan akademik dan kontribusi nyata kampus bagi layanan kesehatan ibu dan anak di Indonesia.</p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 items-stretch">
                    <article class="bg-surface-card border border-outline rounded-2xl p-6 shadow-sm flex flex-col gap-4">
                        <header class="flex items-center gap-4">
                            <span class="w-11 h-11 rounded-lg bg-primary-container text-primary flex items-center justify-center shrink-0">
                                <x-icon name="visibility" class="w-6 h-6" />
                            </span>
                            <div>
                                <h3 class="font-headline text-headline-sm text-on-surface">Visi</h3>
                                <p class="font-body text-body-sm text-on-surface-muted">Arah Pengembangan 2026–2030</p>
                            </div>
                        </header>
                        <p class="font-body text-body-md text-on-surface-muted text-pretty">
                            Menjadi institusi pendidikan tinggi kebidanan yang unggul, humanis, dan berdaya saing dalam pelayanan kesehatan ibu dan anak berbasis pengabdian masyarakat.
                        </p>
                    </article>

                    <article class="bg-surface-card border border-outline rounded-2xl p-6 shadow-sm flex flex-col gap-4">
                        <header class="flex items-center gap-4">
                            <span class="w-11 h-11 rounded-lg bg-warm-rose-container text-warm-rose-dark flex items-center justify-center shrink-0">
                                <x-icon name="flag" class="w-6 h-6" />
                            </span>
                            <div>
                                <h3 class="font-headline text-headline-sm text-on-surface">Misi</h3>
                                <p class="font-body text-body-sm text-on-surface-muted">Tri Dharma Perguruan Tinggi</p>
                            </div>
                        </header>
                        <ul class="flex flex-col gap-2.5 font-body text-body-sm text-on-surface-muted">
                            <li class="flex items-start gap-2">
                                <x-icon name="check-circle" class="w-4 h-4 text-primary mt-0.5 shrink-0" />
                                <span>Menyelenggarakan pendidikan vokasi kebidanan berbasis kompetensi dan teknologi kesehatan terkini.</span>
                            </li>
                            <li class="flex items-start gap-2">
                                <x-icon name="check-circle" class="w-4 h-4 text-primary mt-0.5 shrink-0" />
                                <span>Mengembangkan penelitian terapan di bidang kesehatan maternal, neonatal, dan reproduksi.</span>
                            </li>
                            <li class="flex items-start gap-2">
                                <x-icon name="check-circle" class="w-4 h-4 text-primary mt-0.5 shrink-0" />
                                <span>Melaksanakan pengabdian masyarakat berkelanjutan bersama Puskesmas dan desa binaan.</span>
                            </li>
                        </ul>
                    </article>
                </div>
            </div>
        </div>
    </section>

    {{-- Seksi Unggulan: Kegiatan Pengabdian Masyarakat (community_services) --}}
    <section
        id="pengabdian"
        class="py-12 md:py-[72px] bg-primary-container/40 border-b border-outline"
        x-data="{ activeFilter: 'semua' }"
    >
        <div class="max-w-[1240px] mx-auto px-4 md:px-6 flex flex-col gap-8">
            <div class="flex flex-col md:flex-row md:items-end justify-between gap-4">
                <div class="flex flex-col gap-2">
                    <span class="inline-flex self-start px-3 py-1 rounded-full bg-warm-rose-container text-on-warm-rose-container font-label text-label-sm">
                        Program Unggulan LPPM
                    </span>
                    <h2 class="font-headline text-headline-lg-mobile md:text-headline-lg text-on-surface">Kegiatan Pengabdian Masyarakat</h2>
                    <p class="font-body text-body-md text-on-surface-muted max-w-2xl">
                        Komitmen nyata sivitas akademika dalam mendampingi ibu hamil, kader posyandu, dan masyarakat desa binaan.
                    </p>
                </div>

                <a href="{{ route('community_services.index') }}" class="inline-flex items-center gap-2 self-start md:self-auto px-4 py-2.5 rounded-lg bg-primary text-on-primary font-label text-label-md hover:bg-primary-hover transition-colors duration-150 shrink-0">
                    Lihat Semua Kegiatan
                    <x-icon name="arrow-right" class="w-4 h-4" />
                </a>
            </div>

            <div class="flex flex-wrap items-center gap-2" role="tablist" aria-label="Filter status pengabdian masyarakat">
                @foreach ([
                    'semua' => 'Semua',
                    'akan-datang' => 'Akan Datang',
                    'selesai' => 'Selesai',
                ] as $value => $label)
                    <button
                        type="button"
                        role="tab"
                        :aria-selected="activeFilter === '{{ $value }}' ? 'true' : 'false'"
                        @click="activeFilter = '{{ $value }}'"
                        :class="activeFilter === '{{ $value }}'
                            ? 'bg-primary text-on-primary border-primary'
                            : 'bg-surface-card text-on-surface-muted border-outline hover:border-primary hover:text-primary'"
                        class="px-4 py-1.5 rounded-full border font-label text-label-sm transition-colors duration-150 cursor-pointer"
                    >
                        {{ $label }}
                    </button>
                @endforeach
            </div>

            @if ($communityServices->isEmpty())
                <div class="bg-surface-card border border-outline rounded-2xl p-8 text-center text-on-surface-muted">
                    Belum ada kegiatan pengabdian masyarakat yang dipublikasikan.
                </div>
            @else
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 items-stretch">
                    @foreach ($communityServices->take(6) as $service)
                        <article
                            x-show="activeFilter === 'semua' || activeFilter === '{{ $service->status }}'"
                            x-transition.opacity
                            class="bg-surface-card border border-outline rounded-2xl overflow-hidden shadow-sm hover:border-primary/60 transition-colors duration-200 flex flex-col h-full min-w-0"
                        >
                            <div class="aspect-video bg-primary-container w-full overflow-hidden">
                                <x-portal-image
                                    :src="$service->image_path"
                                    :alt="$service->title"
                                    class="w-full h-full object-cover"
                                />
                            </div>
                            <div class="p-6 flex flex-col gap-3 flex-1 min-w-0">
                                <div class="flex flex-wrap items-center justify-between gap-2">
                                    <div class="flex flex-wrap items-center gap-1.5">
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full font-label text-label-sm {{ $service->statusBadgeClasses() }}">
                                            {{ $service->statusLabel() }}
                                        </span>
                                        <span class="inline-flex items-center px-2 py-0.5 rounded-full bg-surface-subtle text-on-surface-muted font-label text-label-sm tabular-nums">
                                            {{ $service->activity_date->format('Y') }}
                                        </span>
                                    </div>
                                    <span class="font-body text-label-sm text-on-surface-muted tabular-nums">
                                        {{ $service->activity_date->translatedFormat('d M Y') }}
                                    </span>
                                </div>

                                <h3 class="font-headline text-title-md text-on-surface text-balance">
                                    <a href="{{ route('community_services.show', $service) }}" class="hover:text-primary transition-colors duration-150">
                                        {{ $service->title }}
                                    </a>
                                </h3>

                                <p class="font-body text-body-sm text-on-surface-muted flex-1 text-pretty">
                                    {{ $service->summary }}
                                </p>

                                <div class="pt-4 mt-auto border-t border-outline flex items-center justify-between gap-2">
                                    <span class="inline-flex items-center gap-1.5 text-body-sm text-on-surface-muted min-w-0">
                                        <x-icon name="location" class="w-4 h-4 text-warm-rose shrink-0" />
                                        <span class="truncate">{{ $service->partner_location }}</span>
                                    </span>
                                    <a href="{{ route('community_services.show', $service) }}" class="inline-flex items-center gap-1 font-label text-label-md text-primary hover:text-primary-hover shrink-0">
                                        Detail
                                        <x-icon name="arrow-right" class="w-4 h-4" />
                                    </a>
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>
            @endif
        </div>
    </section>

    {{-- Program Studi --}}
    <section id="program-studi" class="py-12 md:py-[72px] bg-surface border-b border-outline">
        <div class="max-w-[1240px] mx-auto px-4 md:px-6 grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12 items-start">
            <div class="lg:col-span-5 flex flex-col gap-5 min-w-0">
                <span class="inline-flex self-start px-3 py-1 rounded-full bg-primary-container text-on-primary-container font-label text-label-sm">
                    Program Akademik
                </span>
                <h2 class="font-headline text-headline-lg-mobile md:text-headline-lg text-on-surface">
                    Diploma III (D3) Kebidanan
                </h2>
                <p class="font-body text-body-md text-on-surface-muted text-pretty">
                    Kurikulum vokasi berbasis praktik klinik intensif di laboratorium OSCE, RSUD, dan Puskesmas mitra untuk menghasilkan lulusan siap kerja dan berdaya saing.
                </p>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 pt-1">
                    <div class="bg-surface-card border border-outline rounded-2xl p-4">
                        <span class="font-headline text-headline-md text-primary tabular-nums block">6 Semester</span>
                        <span class="font-body text-body-sm text-on-surface-muted">Masa Studi Vokasi</span>
                    </div>
                    <div class="bg-surface-card border border-outline rounded-2xl p-4">
                        <span class="font-headline text-headline-md text-warm-rose-dark tabular-nums block">96%</span>
                        <span class="font-body text-body-sm text-on-surface-muted">Lulusan Terserap Kerja</span>
                    </div>
                </div>

                @if ($studyPrograms->isNotEmpty())
                    <div class="flex flex-col gap-3 pt-2">
                        @foreach ($studyPrograms as $program)
                            <div class="bg-surface-card border border-outline rounded-xl p-4 flex flex-col gap-1">
                                <div class="flex flex-wrap items-center justify-between gap-2">
                                    <span class="font-headline text-title-md text-on-surface">{{ $program->name }}</span>
                                    @if ($program->accreditation)
                                        <span class="px-2.5 py-0.5 rounded-full bg-success-container text-on-success-container font-label text-label-sm">
                                            {{ $program->accreditation }}
                                        </span>
                                    @endif
                                </div>
                                <span class="font-label text-label-sm text-primary">{{ $program->degree }}</span>
                                <p class="font-body text-body-sm text-on-surface-muted text-pretty">{{ $program->description }}</p>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>

            <div class="lg:col-span-7 grid grid-cols-1 sm:grid-cols-2 gap-4 items-stretch min-w-0">
                @foreach ([
                    ['icon' => 'pregnant', 'title' => 'Asuhan Kehamilan & Persalinan', 'desc' => 'Penguasaan pemantauan antenatal, pertolongan persalinan normal, dan penanganan awal kegawatdaruratan maternal.'],
                    ['icon' => 'baby', 'title' => 'Kesehatan Bayi & Balita', 'desc' => 'Asuhan neonatus esensial, promosi ASI eksklusif, pemantauan tumbuh kembang, dan deteksi dini stunting.'],
                    ['icon' => 'groups', 'title' => 'Kebidanan Komunitas', 'desc' => 'Pendampingan keluarga binaan, edukasi kader posyandu, serta kolaborasi program kesehatan masyarakat desa.'],
                    ['icon' => 'verified', 'title' => 'Uji Kompetensi Nasional', 'desc' => 'Pembimbingan terstruktur dan try out berkala guna memastikan kesiapan lulusan menghadapi UKOM Bidan.'],
                ] as $pillar)
                    <article class="bg-surface-card border border-outline rounded-2xl p-6 shadow-sm flex flex-col gap-3">
                        <span class="w-10 h-10 rounded-lg bg-primary-container text-primary flex items-center justify-center shrink-0">
                            <x-icon :name="$pillar['icon']" class="w-5 h-5" />
                        </span>
                        <h3 class="font-headline text-title-md text-on-surface">{{ $pillar['title'] }}</h3>
                        <p class="font-body text-body-sm text-on-surface-muted text-pretty">{{ $pillar['desc'] }}</p>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Fasilitas Kampus --}}
    <section id="fasilitas" class="py-12 md:py-[72px] bg-surface-card border-b border-outline">
        <div class="max-w-[1240px] mx-auto px-4 md:px-6 flex flex-col gap-8">
            <div class="flex flex-col gap-2">
                <span class="inline-flex self-start px-3 py-1 rounded-full bg-primary-container text-on-primary-container font-label text-label-sm">
                    Sarana &amp; Prasarana
                </span>
                <h2 class="font-headline text-headline-lg-mobile md:text-headline-lg text-on-surface">Fasilitas Kampus Modern</h2>
                <p class="font-body text-body-md text-on-surface-muted max-w-2xl">
                    Mendukung proses pembelajaran teori dan praktikum klinis yang aman, terstandar, dan nyaman.
                </p>
            </div>

            @if ($facilities->isNotEmpty())
                @php
                    $featuredFacility = $facilities->first();
                    $otherFacilities = $facilities->slice(1);
                @endphp
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-stretch">
                    <article class="lg:col-span-6 bg-surface border border-outline rounded-2xl overflow-hidden shadow-sm flex flex-col min-w-0">
                        <div class="aspect-video bg-primary-container overflow-hidden">
                            <x-portal-image
                                :src="$featuredFacility->image_path"
                                :alt="$featuredFacility->name"
                                class="w-full h-full object-cover"
                            />
                        </div>
                        <div class="p-6 flex flex-col gap-2 flex-1">
                            @if ($featuredFacility->location)
                                <span class="inline-flex items-center gap-1.5 font-label text-label-sm text-primary">
                                    <x-icon name="location" class="w-4 h-4" />
                                    {{ $featuredFacility->location }}
                                </span>
                            @endif
                            <h3 class="font-headline text-headline-sm text-on-surface">{{ $featuredFacility->name }}</h3>
                            <p class="font-body text-body-sm text-on-surface-muted text-pretty">{{ $featuredFacility->description }}</p>
                        </div>
                    </article>

                    <div class="lg:col-span-6 grid grid-cols-1 sm:grid-cols-2 gap-4 items-stretch min-w-0">
                        @php $facilityIcons = ['book', 'science', 'clinic', 'building']; @endphp
                        @foreach ($otherFacilities->values() as $idx => $facility)
                            <article class="bg-surface border border-outline rounded-2xl p-5 flex flex-col gap-2.5 min-w-0">
                                <span class="w-10 h-10 rounded-lg bg-primary-container text-primary flex items-center justify-center shrink-0">
                                    <x-icon :name="$facilityIcons[$idx % count($facilityIcons)]" class="w-5 h-5" />
                                </span>
                                <h3 class="font-headline text-title-md text-on-surface">{{ $facility->name }}</h3>
                                @if ($facility->location)
                                    <span class="font-label text-label-sm text-warm-rose-dark">{{ $facility->location }}</span>
                                @endif
                                <p class="font-body text-body-sm text-on-surface-muted text-pretty">{{ $facility->description }}</p>
                            </article>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>
    </section>

    {{-- Berita & Pengumuman --}}
    <section id="berita" class="py-12 md:py-[72px] bg-surface">
        <div class="max-w-[1240px] mx-auto px-4 md:px-6 grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-10">
            {{-- Berita --}}
            <div class="lg:col-span-7 flex flex-col gap-6 min-w-0">
                <div class="flex flex-wrap items-end justify-between gap-3">
                    <div>
                        <h2 class="font-headline text-headline-lg-mobile md:text-headline-md text-on-surface">Berita Kampus</h2>
                        <p class="font-body text-body-sm text-on-surface-muted">Kabar prestasi, kerja sama, dan kegiatan akademik terbaru.</p>
                    </div>
                    <a href="{{ route('posts.index') }}" class="inline-flex items-center gap-1 font-label text-label-md text-primary hover:text-primary-hover shrink-0">
                        Semua Berita
                        <x-icon name="arrow-right" class="w-4 h-4" />
                    </a>
                </div>

                <div class="flex flex-col gap-4">
                    @forelse ($latestBerita as $post)
                        <a href="{{ route('posts.show', $post) }}" class="group bg-surface-card border border-outline rounded-2xl overflow-hidden shadow-sm hover:border-primary transition-colors duration-200 grid grid-cols-1 sm:grid-cols-12">
                            <div class="sm:col-span-5 aspect-video sm:aspect-auto bg-primary-container overflow-hidden">
                                <x-portal-image
                                    :src="$post->image_path"
                                    :alt="$post->title"
                                    class="w-full h-full object-cover"
                                />
                            </div>
                            <div class="sm:col-span-7 p-5 flex flex-col gap-2 min-w-0">
                                <div class="flex flex-wrap items-center justify-between gap-2">
                                    <span class="px-2.5 py-0.5 rounded-full bg-primary-container text-on-primary-container font-label text-label-sm">
                                        {{ $post->category ?? 'Berita' }}
                                    </span>
                                    <span class="font-body text-label-sm text-on-surface-muted tabular-nums">
                                        {{ $post->published_at?->translatedFormat('d M Y') }}
                                    </span>
                                </div>
                                <h3 class="font-headline text-title-md text-on-surface group-hover:text-primary transition-colors duration-150">
                                    {{ $post->title }}
                                </h3>
                                <p class="font-body text-body-sm text-on-surface-muted text-pretty">
                                    {{ $post->excerpt }}
                                </p>
                            </div>
                        </a>
                    @empty
                        <div class="bg-surface-card border border-outline rounded-2xl p-6 text-body-sm text-on-surface-muted">
                            Belum ada berita terbaru.
                        </div>
                    @endforelse
                </div>
            </div>

            {{-- Pengumuman --}}
            <div class="lg:col-span-5 flex flex-col gap-6 min-w-0">
                <div class="flex flex-wrap items-end justify-between gap-3">
                    <div>
                        <h2 class="font-headline text-headline-lg-mobile md:text-headline-md text-on-surface">Pengumuman</h2>
                        <p class="font-body text-body-sm text-on-surface-muted">Informasi resmi akademik &amp; PMB.</p>
                    </div>
                    <a href="{{ route('announcements.index') }}" class="inline-flex items-center gap-1 font-label text-label-md text-warm-rose-dark hover:underline shrink-0">
                        Semua Pengumuman
                        <x-icon name="arrow-right" class="w-4 h-4" />
                    </a>
                </div>

                <div class="flex flex-col gap-3">
                    @forelse ($latestPengumuman as $announcement)
                        <a href="{{ route('announcements.show', $announcement) }}" class="group bg-surface-card border border-outline rounded-2xl p-5 shadow-sm hover:border-warm-rose transition-colors duration-200 flex flex-col gap-2">
                            <div class="flex flex-wrap items-center justify-between gap-2">
                                <span class="px-2.5 py-0.5 rounded-full bg-warm-rose-container text-on-warm-rose-container font-label text-label-sm">
                                    {{ $announcement->category ?? 'Pengumuman' }}
                                </span>
                                <span class="font-body text-label-sm text-on-surface-muted tabular-nums">
                                    {{ $announcement->published_at?->translatedFormat('d M Y') }}
                                </span>
                            </div>
                            <h3 class="font-headline text-title-md text-on-surface group-hover:text-warm-rose-dark transition-colors duration-150">
                                {{ $announcement->title }}
                            </h3>
                            <p class="font-body text-body-sm text-on-surface-muted text-pretty">
                                {{ $announcement->excerpt }}
                            </p>
                        </a>
                    @empty
                        <div class="bg-surface-card border border-outline rounded-2xl p-6 text-body-sm text-on-surface-muted">
                            Belum ada pengumuman terbaru.
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </section>
@endsection
