@extends('layouts.portal')

@section('title', 'Kegiatan Pengabdian Masyarakat')

@section('content')
    <section class="bg-surface-card border-b border-outline">
        <div class="max-w-[1240px] mx-auto px-4 md:px-6 py-10 md:py-12 flex flex-col gap-4">
            <nav aria-label="Breadcrumb" class="flex items-center gap-2 text-body-sm text-on-surface-muted">
                <a href="{{ route('home') }}" class="hover:text-primary transition-colors">Beranda</a>
                <x-icon name="chevron-right" class="w-4 h-4" />
                <span class="text-on-surface font-label">Pengabdian Masyarakat</span>
            </nav>

            <div class="flex flex-col gap-2">
                <span class="inline-flex self-start px-3 py-1 rounded-full bg-warm-rose-container text-on-warm-rose-container font-label text-label-sm">
                    Modul Khusus LPPM
                </span>
                <h1 class="font-display text-display-lg-mobile md:text-headline-lg text-on-surface">
                    Kegiatan Pengabdian Masyarakat
                </h1>
                <p class="font-body text-body-md text-on-surface-muted max-w-2xl">
                    Dokumentasi program kemitraan Akbid Bhakti Husada bersama Puskesmas, sekolah, dan desa binaan dalam peningkatan derajat kesehatan ibu dan anak.
                </p>
            </div>

            <form method="GET" action="{{ route('community_services.index') }}" class="pt-2 bg-surface border border-outline rounded-2xl p-4 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-3">
                <div class="lg:col-span-3">
                    <label for="filter-q" class="block font-label text-label-sm text-on-surface-muted mb-1">Kata Kunci</label>
                    <input
                        id="filter-q"
                        type="search"
                        name="q"
                        value="{{ $search }}"
                        placeholder="Cari judul atau ringkasan..."
                        class="w-full rounded-lg border border-outline-strong bg-surface-card px-3.5 py-2 text-body-sm text-on-surface placeholder:text-on-surface-muted focus:border-primary focus:ring-2 focus:ring-primary/20 focus:outline-none"
                    >
                </div>

                <div class="lg:col-span-3">
                    <label for="filter-lokasi" class="block font-label text-label-sm text-on-surface-muted mb-1">Lokasi Mitra</label>
                    <input
                        id="filter-lokasi"
                        type="text"
                        name="lokasi"
                        value="{{ $location }}"
                        placeholder="Mis. Sukamaju / Puskesmas"
                        class="w-full rounded-lg border border-outline-strong bg-surface-card px-3.5 py-2 text-body-sm text-on-surface placeholder:text-on-surface-muted focus:border-primary focus:ring-2 focus:ring-primary/20 focus:outline-none"
                    >
                </div>

                <div class="lg:col-span-2">
                    <label for="filter-status" class="block font-label text-label-sm text-on-surface-muted mb-1">Status</label>
                    <select
                        id="filter-status"
                        name="status"
                        class="w-full rounded-lg border border-outline-strong bg-surface-card px-3.5 py-2 text-body-sm text-on-surface focus:border-primary focus:ring-2 focus:ring-primary/20 focus:outline-none"
                    >
                        <option value="">Semua Status</option>
                        @foreach ($statuses as $value => $label)
                            <option value="{{ $value }}" @selected($status === $value)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="lg:col-span-2">
                    <label for="filter-tahun" class="block font-label text-label-sm text-on-surface-muted mb-1">Tahun</label>
                    <select
                        id="filter-tahun"
                        name="tahun"
                        class="w-full rounded-lg border border-outline-strong bg-surface-card px-3 py-2 text-body-sm text-on-surface tabular-nums focus:border-primary focus:ring-2 focus:ring-primary/20 focus:outline-none"
                    >
                        <option value="">Semua</option>
                        @foreach ($years as $y)
                            <option value="{{ $y }}" @selected((string) $year === (string) $y)>{{ $y }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="lg:col-span-2 flex items-end gap-2">
                    <button type="submit" class="w-full inline-flex items-center justify-center gap-1.5 px-4 py-2 rounded-lg bg-primary text-on-primary font-label text-label-md hover:bg-primary-hover transition-colors cursor-pointer">
                        <x-icon name="filter" class="w-4 h-4" />
                        Terapkan
                    </button>
                </div>
            </form>

            @if ($search !== '' || $location !== '' || $status !== '' || $year !== '')
                <div class="flex flex-wrap items-center gap-2 text-body-sm text-on-surface-muted">
                    <span>Ditemukan <strong class="text-on-surface tabular-nums">{{ $services->total() }}</strong> kegiatan</span>
                    <a href="{{ route('community_services.index') }}" class="font-label text-label-sm text-warm-rose-dark hover:underline">Reset semua filter</a>
                </div>
            @endif
        </div>
    </section>

    <section class="py-10 md:py-14 bg-surface">
        <div class="max-w-[1240px] mx-auto px-4 md:px-6 flex flex-col gap-8">
            @if ($services->isEmpty())
                <div class="bg-surface-card border border-outline rounded-2xl p-10 text-center flex flex-col items-center gap-3">
                    <x-icon name="groups" class="w-10 h-10 text-on-surface-muted" />
                    <p class="font-body text-body-md text-on-surface-muted">Tidak ada kegiatan pengabdian masyarakat yang cocok dengan filter yang dipilih.</p>
                    <a href="{{ route('community_services.index') }}" class="px-4 py-2 rounded-lg border border-outline-strong text-on-surface font-label text-label-md hover:border-primary hover:text-primary">
                        Tampilkan Semua Kegiatan
                    </a>
                </div>
            @else
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 items-stretch">
                    @foreach ($services as $service)
                        <article class="bg-surface-card border border-outline rounded-2xl overflow-hidden shadow-sm hover:border-primary transition-colors duration-200 flex flex-col h-full min-w-0">
                            <a href="{{ route('community_services.show', $service) }}" class="aspect-video bg-primary-container overflow-hidden block">
                                <x-portal-image
                                    :src="$service->image_path"
                                    :alt="$service->title"
                                    class="w-full h-full object-cover"
                                />
                            </a>
                            <div class="p-6 flex flex-col gap-3 flex-1 min-w-0">
                                <div class="flex flex-wrap items-center justify-between gap-2">
                                    <div class="flex flex-wrap items-center gap-1.5">
                                        <span class="px-2.5 py-0.5 rounded-full font-label text-label-sm {{ $service->statusBadgeClasses() }}">
                                            {{ $service->statusLabel() }}
                                        </span>
                                        <span class="px-2 py-0.5 rounded-full bg-surface-subtle text-on-surface-muted font-label text-label-sm tabular-nums">
                                            {{ $service->activity_date->format('Y') }}
                                        </span>
                                    </div>
                                    <span class="font-body text-label-sm text-on-surface-muted tabular-nums">
                                        {{ $service->activity_date->translatedFormat('d M Y') }}
                                    </span>
                                </div>

                                <h2 class="font-headline text-title-md text-on-surface">
                                    <a href="{{ route('community_services.show', $service) }}" class="hover:text-primary transition-colors">
                                        {{ $service->title }}
                                    </a>
                                </h2>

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

                @if ($services->hasPages())
                    <div class="pt-4">
                        {{ $services->links() }}
                    </div>
                @endif
            @endif
        </div>
    </section>
@endsection
