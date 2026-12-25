@extends('layouts.portal')

@section('title', $meta['heading'])

@section('content')
    <section class="bg-surface-card border-b border-outline">
        <div class="max-w-[1240px] mx-auto px-4 md:px-6 py-10 md:py-12 flex flex-col gap-4">
            <nav aria-label="Breadcrumb" class="flex items-center gap-2 text-body-sm text-on-surface-muted">
                <a href="{{ route('home') }}" class="hover:text-primary transition-colors">Beranda</a>
                <x-icon name="chevron-right" class="w-4 h-4" />
                <span class="text-on-surface font-label">{{ $meta['heading'] }}</span>
            </nav>

            <div class="flex flex-col gap-2">
                <h1 class="font-display text-display-lg-mobile md:text-headline-lg text-on-surface">{{ $meta['heading'] }}</h1>
                <p class="font-body text-body-md text-on-surface-muted max-w-2xl">{{ $meta['subtitle'] }}</p>
            </div>

            <form method="GET" action="{{ route($meta['indexRoute']) }}" class="pt-2 grid grid-cols-1 sm:grid-cols-12 gap-3">
                <div class="sm:col-span-6">
                    <label for="search-post" class="sr-only">Cari {{ strtolower($meta['heading']) }}</label>
                    <input
                        id="search-post"
                        type="search"
                        name="q"
                        value="{{ $search }}"
                        placeholder="Cari judul atau ringkasan..."
                        class="w-full rounded-lg border border-outline-strong bg-surface-card px-4 py-2.5 text-body-sm text-on-surface placeholder:text-on-surface-muted focus:border-primary focus:ring-2 focus:ring-primary/20 focus:outline-none"
                    >
                </div>

                <div class="sm:col-span-4">
                    <label for="filter-kategori" class="sr-only">Kategori</label>
                    <select
                        id="filter-kategori"
                        name="kategori"
                        class="w-full rounded-lg border border-outline-strong bg-surface-card px-4 py-2.5 text-body-sm text-on-surface focus:border-primary focus:ring-2 focus:ring-primary/20 focus:outline-none"
                    >
                        <option value="">Semua Kategori</option>
                        @foreach ($categories as $cat)
                            <option value="{{ $cat }}" @selected($category === $cat)>{{ $cat }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="sm:col-span-2 flex gap-2">
                    <button type="submit" class="flex-1 inline-flex items-center justify-center gap-1.5 px-4 py-2.5 rounded-lg bg-primary text-on-primary font-label text-label-md hover:bg-primary-hover transition-colors cursor-pointer">
                        <x-icon name="filter" class="w-4 h-4" />
                        Filter
                    </button>
                </div>
            </form>

            @if ($search !== '' || $category !== '')
                <div class="flex flex-wrap items-center gap-2 text-body-sm text-on-surface-muted">
                    <span>Menampilkan {{ $posts->total() }} hasil</span>
                    <a href="{{ route($meta['indexRoute']) }}" class="font-label text-label-sm text-warm-rose-dark hover:underline">Reset filter</a>
                </div>
            @endif
        </div>
    </section>

    <section class="py-10 md:py-14 bg-surface">
        <div class="max-w-[1240px] mx-auto px-4 md:px-6 flex flex-col gap-8">
            @if ($posts->isEmpty())
                <div class="bg-surface-card border border-outline rounded-2xl p-10 text-center flex flex-col items-center gap-3">
                    <x-icon :name="$type === 'pengumuman' ? 'megaphone' : 'newspaper'" class="w-10 h-10 text-on-surface-muted" />
                    <p class="font-body text-body-md text-on-surface-muted">{{ $meta['emptyMessage'] }}</p>
                    <a href="{{ route($meta['indexRoute']) }}" class="px-4 py-2 rounded-lg border border-outline-strong text-on-surface font-label text-label-md hover:border-primary hover:text-primary">
                        Tampilkan Semua
                    </a>
                </div>
            @else
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 items-stretch">
                    @foreach ($posts as $post)
                        <article class="bg-surface-card border border-outline rounded-2xl overflow-hidden shadow-sm hover:border-primary transition-colors duration-200 flex flex-col h-full min-w-0">
                            <a href="{{ route($meta['showRoute'], $post) }}" class="aspect-video bg-primary-container overflow-hidden block">
                                <x-portal-image
                                    :src="$post->image_path"
                                    :alt="$post->title"
                                    class="w-full h-full object-cover"
                                />
                            </a>
                            <div class="p-6 flex flex-col gap-3 flex-1 min-w-0">
                                <div class="flex flex-wrap items-center justify-between gap-2">
                                    <span class="px-2.5 py-0.5 rounded-full font-label text-label-sm {{ $meta['badgeClass'] }}">
                                        {{ $post->category ?? $post->typeLabel() }}
                                    </span>
                                    <span class="font-body text-label-sm text-on-surface-muted tabular-nums">
                                        {{ $post->published_at?->translatedFormat('d M Y') }}
                                    </span>
                                </div>
                                <h2 class="font-headline text-title-md text-on-surface">
                                    <a href="{{ route($meta['showRoute'], $post) }}" class="hover:text-primary transition-colors">
                                        {{ $post->title }}
                                    </a>
                                </h2>
                                <p class="font-body text-body-sm text-on-surface-muted flex-1 text-pretty">
                                    {{ $post->excerpt }}
                                </p>
                                <div class="pt-3 mt-auto border-t border-outline">
                                    <a href="{{ route($meta['showRoute'], $post) }}" class="inline-flex items-center gap-1.5 font-label text-label-md text-primary hover:text-primary-hover">
                                        Baca Selengkapnya
                                        <x-icon name="arrow-right" class="w-4 h-4" />
                                    </a>
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>

                @if ($posts->hasPages())
                    <div class="pt-4">
                        {{ $posts->links() }}
                    </div>
                @endif
            @endif
        </div>
    </section>
@endsection
