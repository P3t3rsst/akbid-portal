@extends('layouts.portal')

@section('title', 'Kelola Berita & Pengumuman')

@section('content')
    <section class="py-10 md:py-12 bg-surface">
        <div class="max-w-[1240px] mx-auto px-4 md:px-6 flex flex-col gap-6">
            @include('admin.partials.nav')

            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div>
                    <h1 class="font-headline text-headline-md text-on-surface">Kelola Berita &amp; Pengumuman</h1>
                    <p class="font-body text-body-sm text-on-surface-muted">Publikasikan artikel berita kampus dan pengumuman resmi dengan slug unik otomatis.</p>
                </div>
                <a href="{{ route('admin.posts.create') }}" class="inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-lg bg-primary text-on-primary font-label text-label-md hover:bg-primary-hover transition-colors shrink-0">
                    Tambah Konten
                </a>
            </div>

            <form method="GET" action="{{ route('admin.posts.index') }}" class="bg-surface-card border border-outline rounded-2xl p-4 grid grid-cols-1 sm:grid-cols-12 gap-3 shadow-sm">
                <div class="sm:col-span-6">
                    <label for="admin-post-q" class="block font-label text-label-sm text-on-surface-muted mb-1">Kata Kunci</label>
                    <input id="admin-post-q" type="search" name="q" value="{{ $search }}" placeholder="Cari judul atau kategori..." class="w-full rounded-lg border border-outline-strong bg-surface-card px-3.5 py-2 text-body-sm focus:border-primary focus:ring-2 focus:ring-primary/20 focus:outline-none">
                </div>
                <div class="sm:col-span-4">
                    <label for="admin-post-type" class="block font-label text-label-sm text-on-surface-muted mb-1">Tipe Konten</label>
                    <select id="admin-post-type" name="type" class="w-full rounded-lg border border-outline-strong bg-surface-card px-3.5 py-2 text-body-sm focus:border-primary focus:ring-2 focus:ring-primary/20 focus:outline-none">
                        <option value="">Semua Tipe</option>
                        <option value="berita" @selected($type === 'berita')>Berita</option>
                        <option value="pengumuman" @selected($type === 'pengumuman')>Pengumuman</option>
                    </select>
                </div>
                <div class="sm:col-span-2 flex items-end">
                    <button type="submit" class="w-full inline-flex items-center justify-center gap-1.5 px-4 py-2 rounded-lg bg-primary text-on-primary font-label text-label-md hover:bg-primary-hover transition-colors cursor-pointer">
                        <x-icon name="filter" class="w-4 h-4" />
                        Filter
                    </button>
                </div>
            </form>

            <div class="bg-surface-card border border-outline rounded-2xl overflow-hidden shadow-sm">
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-surface-subtle text-on-surface-muted font-label text-label-sm">
                                <th class="px-4 py-3">Foto</th>
                                <th class="px-4 py-3">Judul &amp; Kategori</th>
                                <th class="px-4 py-3">Tipe</th>
                                <th class="px-4 py-3">Publikasi</th>
                                <th class="px-4 py-3 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-outline text-body-sm">
                            @forelse ($posts as $post)
                                <tr>
                                    <td class="px-4 py-3 w-24">
                                        <div class="w-20 aspect-video rounded-lg overflow-hidden border border-outline bg-primary-container">
                                            <x-portal-image :src="$post->image_path" :alt="$post->title" class="w-full h-full object-cover" />
                                        </div>
                                    </td>
                                    <td class="px-4 py-3 min-w-[220px]">
                                        <a href="{{ route($post->type === 'pengumuman' ? 'announcements.show' : 'posts.show', $post) }}" class="font-medium text-on-surface hover:text-primary block">{{ $post->title }}</a>
                                        <span class="font-body text-label-sm text-on-surface-muted">{{ $post->category ?: 'Tanpa kategori' }}</span>
                                    </td>
                                    <td class="px-4 py-3">
                                        <span @class([
                                            'inline-flex px-2.5 py-0.5 rounded-full font-label text-label-sm whitespace-nowrap',
                                            'bg-primary-container text-on-primary-container' => $post->type === 'berita',
                                            'bg-warm-rose-container text-on-warm-rose-container' => $post->type === 'pengumuman',
                                        ])>
                                            {{ $post->typeLabel() }}
                                        </span>
                                    </td>
                                    <td class="px-4 py-3 text-on-surface-muted tabular-nums whitespace-nowrap">
                                        {{ $post->published_at?->translatedFormat('d M Y') ?: 'Draf' }}
                                    </td>
                                    <td class="px-4 py-3 text-right whitespace-nowrap">
                                        <div class="inline-flex items-center gap-2">
                                            <a href="{{ route('admin.posts.edit', $post) }}" class="px-3 py-1 rounded border border-outline-strong text-on-surface font-label text-label-sm hover:border-primary hover:text-primary">
                                                Edit
                                            </a>
                                            <form method="POST" action="{{ route('admin.posts.destroy', $post) }}" onsubmit="return confirm('Hapus konten ini?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="px-3 py-1 rounded border border-error/40 text-error font-label text-label-sm hover:bg-error-container cursor-pointer">
                                                    Hapus
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-6 py-8 text-center text-on-surface-muted">Belum ada berita atau pengumuman.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            @if ($posts->hasPages())
                <div>{{ $posts->links() }}</div>
            @endif
        </div>
    </section>
@endsection
