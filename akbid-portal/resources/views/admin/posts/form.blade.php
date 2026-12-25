@extends('layouts.portal')

@php $isEdit = $post->exists; @endphp

@section('title', $isEdit ? 'Edit Berita / Pengumuman' : 'Tambah Berita / Pengumuman')

@section('content')
    <section class="py-10 md:py-12 bg-surface">
        <div class="max-w-3xl mx-auto px-4 md:px-6 flex flex-col gap-6">
            @include('admin.partials.nav')

            <div>
                <a href="{{ route('admin.posts.index') }}" class="inline-flex items-center gap-1 font-label text-label-sm text-primary hover:underline mb-2">
                    <x-icon name="arrow-left" class="w-4 h-4" />
                    Kembali ke Daftar Berita &amp; Pengumuman
                </a>
                <h1 class="font-headline text-headline-md text-on-surface">
                    {{ $isEdit ? 'Edit Berita / Pengumuman' : 'Tambah Berita / Pengumuman' }}
                </h1>
                @if ($isEdit)
                    <p class="font-body text-label-sm text-on-surface-muted mt-1">Slug publik: <code class="text-primary">{{ $post->slug }}</code></p>
                @endif
            </div>

            <form
                method="POST"
                action="{{ $isEdit ? route('admin.posts.update', $post) : route('admin.posts.store') }}"
                enctype="multipart/form-data"
                class="bg-surface-card border border-outline rounded-2xl p-6 shadow-sm flex flex-col gap-4"
            >
                @csrf
                @if ($isEdit)
                    @method('PUT')
                @endif

                <label class="flex flex-col gap-1.5">
                    <span class="font-label text-label-md text-on-surface">Judul</span>
                    <input type="text" name="title" value="{{ old('title', $post->title) }}" required class="rounded-lg border border-outline-strong px-4 py-2.5 text-body-sm focus:border-primary focus:ring-2 focus:ring-primary/20 focus:outline-none">
                    @error('title') <span class="text-label-sm text-error">{{ $message }}</span> @enderror
                </label>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <label class="flex flex-col gap-1.5">
                        <span class="font-label text-label-md text-on-surface">Tipe</span>
                        <select name="type" required class="rounded-lg border border-outline-strong px-4 py-2.5 text-body-sm focus:border-primary focus:ring-2 focus:ring-primary/20 focus:outline-none">
                            <option value="berita" @selected(old('type', $post->type) === 'berita')>Berita</option>
                            <option value="pengumuman" @selected(old('type', $post->type) === 'pengumuman')>Pengumuman</option>
                        </select>
                        @error('type') <span class="text-label-sm text-error">{{ $message }}</span> @enderror
                    </label>

                    <label class="flex flex-col gap-1.5">
                        <span class="font-label text-label-md text-on-surface">Kategori</span>
                        <input type="text" name="category" value="{{ old('category', $post->category) }}" placeholder="Mis. Akademik / Prestasi" class="rounded-lg border border-outline-strong px-4 py-2.5 text-body-sm focus:border-primary focus:ring-2 focus:ring-primary/20 focus:outline-none">
                        @error('category') <span class="text-label-sm text-error">{{ $message }}</span> @enderror
                    </label>

                    <label class="flex flex-col gap-1.5">
                        <span class="font-label text-label-md text-on-surface">Tanggal Publikasi</span>
                        <input type="datetime-local" name="published_at" value="{{ old('published_at', $post->published_at?->format('Y-m-d\TH:i')) }}" class="rounded-lg border border-outline-strong px-3 py-2.5 text-body-sm tabular-nums focus:border-primary focus:ring-2 focus:ring-primary/20 focus:outline-none">
                        @error('published_at') <span class="text-label-sm text-error">{{ $message }}</span> @enderror
                    </label>
                </div>

                <label class="flex flex-col gap-1.5">
                    <span class="font-label text-label-md text-on-surface">Ringkasan</span>
                    <textarea name="excerpt" rows="3" required class="rounded-lg border border-outline-strong px-4 py-2.5 text-body-sm focus:border-primary focus:ring-2 focus:ring-primary/20 focus:outline-none">{{ old('excerpt', $post->excerpt) }}</textarea>
                    @error('excerpt') <span class="text-label-sm text-error">{{ $message }}</span> @enderror
                </label>

                <label class="flex flex-col gap-1.5">
                    <span class="font-label text-label-md text-on-surface">Isi Konten</span>
                    <textarea name="body" rows="6" required class="rounded-lg border border-outline-strong px-4 py-2.5 text-body-sm focus:border-primary focus:ring-2 focus:ring-primary/20 focus:outline-none">{{ old('body', $post->body) }}</textarea>
                    @error('body') <span class="text-label-sm text-error">{{ $message }}</span> @enderror
                </label>

                <div class="flex flex-col gap-3 pt-2 border-t border-outline">
                    <span class="font-label text-label-md text-on-surface">Gambar Utama (opsional)</span>
                    <div class="w-48 aspect-video rounded-xl overflow-hidden border border-outline bg-primary-container">
                        <x-portal-image :src="$post->image_path" :alt="$post->title ?: 'Pratinjau gambar'" class="w-full h-full object-cover" />
                    </div>
                    <input type="file" name="image" accept="image/jpeg,image/png,image/webp" class="block w-full text-body-sm text-on-surface-muted file:mr-3 file:py-2 file:px-4 file:rounded-lg file:border-0 file:bg-primary-container file:text-on-primary-container file:font-label file:text-label-sm hover:file:bg-primary/20">
                    @error('image') <span class="text-label-sm text-error">{{ $message }}</span> @enderror

                    @if ($isEdit && filled($post->image_path))
                        <label class="inline-flex items-center gap-2 text-body-sm text-on-surface-muted cursor-pointer">
                            <input type="checkbox" name="remove_image" value="1" class="rounded border-outline-strong text-error focus:ring-error">
                            <span>Hapus gambar saat ini (gunakan placeholder)</span>
                        </label>
                    @endif
                </div>

                <div class="pt-3 flex flex-wrap items-center gap-3">
                    <button type="submit" class="px-6 py-2.5 rounded-lg bg-primary text-on-primary font-label text-label-md hover:bg-primary-hover transition-colors cursor-pointer">
                        {{ $isEdit ? 'Simpan Perubahan' : 'Simpan Konten' }}
                    </button>
                    <a href="{{ route('admin.posts.index') }}" class="px-4 py-2.5 rounded-lg border border-outline-strong text-on-surface font-label text-label-md hover:bg-surface-subtle">
                        Batal
                    </a>
                </div>
            </form>
        </div>
    </section>
@endsection
