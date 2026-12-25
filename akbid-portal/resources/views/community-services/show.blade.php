@extends('layouts.portal')

@section('title', $service->title)

@section('content')
    <article class="bg-surface-card border-b border-outline">
        <div class="max-w-[1240px] mx-auto px-4 md:px-6 py-8 md:py-12">
            <nav aria-label="Breadcrumb" class="flex flex-wrap items-center gap-2 text-body-sm text-on-surface-muted mb-6">
                <a href="{{ route('home') }}" class="hover:text-primary transition-colors">Beranda</a>
                <x-icon name="chevron-right" class="w-4 h-4" />
                <a href="{{ route('community_services.index') }}" class="hover:text-primary transition-colors">Pengabdian Masyarakat</a>
                <x-icon name="chevron-right" class="w-4 h-4" />
                <span class="text-on-surface truncate max-w-[260px] sm:max-w-md">{{ $service->title }}</span>
            </nav>

            <div class="flex flex-col gap-4 mb-8">
                <div class="flex flex-wrap items-center gap-2">
                    <span class="inline-flex items-center px-3 py-1 rounded-full font-label text-label-sm {{ $service->statusBadgeClasses() }}">
                        {{ $service->statusLabel() }}
                    </span>
                    <span class="inline-flex items-center px-3 py-1 rounded-full bg-warm-rose-container text-on-warm-rose-container font-label text-label-sm">
                        Pengabdian Masyarakat
                    </span>
                    <span class="inline-flex items-center px-3 py-1 rounded-full bg-surface-subtle text-on-surface-muted font-label text-label-sm tabular-nums">
                        {{ $service->activity_date->format('Y') }}
                    </span>
                </div>

                <h1 class="font-display text-display-lg-mobile md:text-headline-lg text-on-surface text-balance max-w-4xl">
                    {{ $service->title }}
                </h1>

                <p class="font-body text-body-lg text-on-surface-muted max-w-3xl text-pretty">
                    {{ $service->summary }}
                </p>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-10 items-start">
                <div class="lg:col-span-8 flex flex-col gap-8 min-w-0">
                    <div class="rounded-2xl overflow-hidden border border-outline bg-primary-container shadow-sm">
                        <x-portal-image
                            :src="$service->image_path"
                            :alt="$service->title"
                            loading="eager"
                            class="w-full aspect-video object-cover"
                        />
                    </div>

                    <section class="flex flex-col gap-4">
                        <h2 class="font-headline text-headline-md text-on-surface">Latar Belakang &amp; Tujuan</h2>
                        <div class="flex flex-col gap-4 font-body text-body-md text-on-surface leading-relaxed">
                            @foreach (preg_split('/\R{2,}/', trim($service->body)) ?: [] as $paragraph)
                                <p class="text-pretty">{{ $paragraph }}</p>
                            @endforeach
                        </div>
                    </section>

                    <section class="flex flex-col gap-4 pt-4 border-t border-outline">
                        <h2 class="font-headline text-headline-md text-on-surface">Dokumentasi &amp; Kegiatan Terkait</h2>
                        @if ($relatedServices->isEmpty())
                            <p class="font-body text-body-sm text-on-surface-muted">Belum ada kegiatan terkait lainnya.</p>
                        @else
                            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                                @foreach ($relatedServices as $item)
                                    <a href="{{ route('community_services.show', $item) }}" class="group bg-surface border border-outline rounded-2xl overflow-hidden hover:border-primary transition-colors flex flex-col">
                                        <div class="aspect-video bg-primary-container overflow-hidden">
                                            <x-portal-image
                                                :src="$item->image_path"
                                                :alt="$item->title"
                                                class="w-full h-full object-cover"
                                            />
                                        </div>
                                        <div class="p-3.5 flex flex-col gap-1 flex-1">
                                            <span class="font-body text-label-sm text-on-surface-muted tabular-nums">
                                                {{ $item->activity_date->translatedFormat('d M Y') }}
                                            </span>
                                            <span class="font-headline text-body-sm font-semibold text-on-surface group-hover:text-primary transition-colors">
                                                {{ $item->title }}
                                            </span>
                                        </div>
                                    </a>
                                @endforeach
                            </div>
                        @endif
                    </section>

                    <div class="pt-4 border-t border-outline">
                        <a href="{{ route('community_services.index') }}" class="inline-flex items-center gap-2 font-label text-label-md text-primary hover:text-primary-hover">
                            <x-icon name="arrow-left" class="w-4 h-4" />
                            Kembali ke Daftar Pengabdian Masyarakat
                        </a>
                    </div>
                </div>

                <aside class="lg:col-span-4 flex flex-col gap-6 min-w-0">
                    <div class="bg-surface border border-outline rounded-2xl p-6 shadow-sm flex flex-col gap-5">
                        <h2 class="font-headline text-headline-sm text-on-surface">Informasi Pelaksanaan</h2>

                        <dl class="flex flex-col gap-4">
                            <div class="flex items-start gap-3">
                                <span class="w-9 h-9 rounded-lg bg-primary-container text-primary flex items-center justify-center shrink-0">
                                    <x-icon name="calendar" class="w-4 h-4" />
                                </span>
                                <div class="min-w-0">
                                    <dt class="font-label text-label-sm text-on-surface-muted">Tanggal Kegiatan</dt>
                                    <dd class="font-body text-body-sm font-semibold text-on-surface tabular-nums">
                                        {{ $service->activity_date->translatedFormat('l, d F Y') }}
                                    </dd>
                                </div>
                            </div>

                            <div class="flex items-start gap-3">
                                <span class="w-9 h-9 rounded-lg bg-warm-rose-container text-warm-rose-dark flex items-center justify-center shrink-0">
                                    <x-icon name="location" class="w-4 h-4" />
                                </span>
                                <div class="min-w-0">
                                    <dt class="font-label text-label-sm text-on-surface-muted">Mitra / Lokasi</dt>
                                    <dd class="font-body text-body-sm font-semibold text-on-surface break-words">
                                        {{ $service->partner_location }}
                                    </dd>
                                </div>
                            </div>

                            <div class="flex items-start gap-3">
                                <span class="w-9 h-9 rounded-lg bg-primary-container text-primary flex items-center justify-center shrink-0">
                                    <x-icon name="check-circle" class="w-4 h-4" />
                                </span>
                                <div class="min-w-0">
                                    <dt class="font-label text-label-sm text-on-surface-muted">Status Pelaksanaan</dt>
                                    <dd class="mt-0.5">
                                        <span class="inline-flex px-2.5 py-0.5 rounded-full font-label text-label-sm {{ $service->statusBadgeClasses() }}">
                                            {{ $service->statusLabel() }}
                                        </span>
                                    </dd>
                                </div>
                            </div>

                            @if ($service->author)
                                <div class="flex items-start gap-3">
                                    <span class="w-9 h-9 rounded-lg bg-surface-subtle text-on-surface-muted flex items-center justify-center shrink-0">
                                        <x-icon name="groups" class="w-4 h-4" />
                                    </span>
                                    <div class="min-w-0">
                                        <dt class="font-label text-label-sm text-on-surface-muted">Penanggung Jawab Publikasi</dt>
                                        <dd class="font-body text-body-sm font-semibold text-on-surface">
                                            {{ $service->author->name }}
                                        </dd>
                                    </div>
                                </div>
                            @endif
                        </dl>

                        <div
                            class="pt-4 border-t border-outline"
                            x-data="{
                                copied: false,
                                copyUrl() {
                                    if (navigator.clipboard && navigator.clipboard.writeText) {
                                        navigator.clipboard.writeText(window.location.href).then(() => {
                                            this.copied = true;
                                            setTimeout(() => this.copied = false, 2500);
                                        });
                                    }
                                }
                            }"
                        >
                            <button
                                type="button"
                                @click="copyUrl()"
                                class="w-full inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-lg bg-primary text-on-primary font-label text-label-md hover:bg-primary-hover focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary focus-visible:ring-offset-2 transition-colors cursor-pointer"
                            >
                                <x-icon name="share" class="w-4 h-4" />
                                <span x-text="copied ? 'Tautan Berhasil Disalin' : 'Bagikan Informasi Kegiatan'">Bagikan Informasi Kegiatan</span>
                            </button>
                        </div>
                    </div>
                </aside>
            </div>
        </div>
    </article>
@endsection
