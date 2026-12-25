@extends('layouts.portal')

@section('title', $post->title)

@section('content')
    <article class="bg-surface-card border-b border-outline">
        <div class="max-w-[1240px] mx-auto px-4 md:px-6 py-8 md:py-12">
            <nav aria-label="Breadcrumb" class="flex flex-wrap items-center gap-2 text-body-sm text-on-surface-muted mb-6">
                <a href="{{ route('home') }}" class="hover:text-primary transition-colors">Beranda</a>
                <x-icon name="chevron-right" class="w-4 h-4" />
                <a href="{{ route($meta['indexRoute']) }}" class="hover:text-primary transition-colors">{{ $meta['heading'] }}</a>
                <x-icon name="chevron-right" class="w-4 h-4" />
                <span class="text-on-surface truncate max-w-[260px] sm:max-w-md">{{ $post->title }}</span>
            </nav>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-10 items-start">
                <div class="lg:col-span-8 flex flex-col gap-6 min-w-0">
                    <div class="flex flex-wrap items-center gap-2">
                        <span class="px-3 py-1 rounded-full font-label text-label-sm {{ $meta['badgeClass'] }}">
                            {{ $post->category ?? $post->typeLabel() }}
                        </span>
                        <span class="inline-flex items-center gap-1.5 font-body text-body-sm text-on-surface-muted tabular-nums">
                            <x-icon name="calendar" class="w-4 h-4" />
                            {{ $post->published_at?->translatedFormat('d F Y') }}
                        </span>
                        @if ($post->author)
                            <span class="font-body text-body-sm text-on-surface-muted">
                                · {{ $post->author->name }}
                            </span>
                        @endif
                    </div>

                    <h1 class="font-display text-display-lg-mobile md:text-headline-lg text-on-surface text-balance">
                        {{ $post->title }}
                    </h1>

                    <p class="font-body text-body-lg text-on-surface-muted text-pretty">
                        {{ $post->excerpt }}
                    </p>

                    <div class="rounded-2xl overflow-hidden border border-outline bg-primary-container">
                        <x-portal-image
                            :src="$post->image_path"
                            :alt="$post->title"
                            loading="eager"
                            class="w-full aspect-video object-cover"
                        />
                    </div>

                    <div class="flex flex-col gap-4 font-body text-body-md text-on-surface leading-relaxed">
                        @foreach (preg_split('/\R{2,}/', trim($post->body)) ?: [] as $paragraph)
                            <p class="text-pretty">{{ $paragraph }}</p>
                        @endforeach
                    </div>

                    <div class="pt-6 border-t border-outline">
                        <a href="{{ route($meta['indexRoute']) }}" class="inline-flex items-center gap-2 font-label text-label-md text-primary hover:text-primary-hover">
                            <x-icon name="arrow-left" class="w-4 h-4" />
                            Kembali ke {{ $meta['heading'] }}
                        </a>
                    </div>
                </div>

                <aside class="lg:col-span-4 flex flex-col gap-4 min-w-0">
                    <div class="bg-surface border border-outline rounded-2xl p-6 flex flex-col gap-4">
                        <h2 class="font-headline text-headline-sm text-on-surface">{{ $meta['heading'] }} Terkait</h2>
                        @forelse ($related as $item)
                            <a href="{{ route($meta['showRoute'], $item) }}" class="group pb-4 border-b border-outline last:border-b-0 last:pb-0 flex flex-col gap-1">
                                <span class="font-body text-label-sm text-on-surface-muted tabular-nums">
                                    {{ $item->published_at?->translatedFormat('d M Y') }}
                                </span>
                                <span class="font-headline text-body-md font-semibold text-on-surface group-hover:text-primary transition-colors">
                                    {{ $item->title }}
                                </span>
                            </a>
                        @empty
                            <p class="font-body text-body-sm text-on-surface-muted">Belum ada konten terkait lainnya.</p>
                        @endforelse
                    </div>
                </aside>
            </div>
        </div>
    </article>
@endsection
