@extends('layouts.portal')

@php $isEdit = $facility->exists; @endphp

@section('title', $isEdit ? 'Edit Fasilitas Kampus' : 'Tambah Fasilitas Kampus')

@section('content')
    <section class="py-10 md:py-12 bg-surface">
        <div class="max-w-2xl mx-auto px-4 md:px-6 flex flex-col gap-6">
            @include('admin.partials.nav')

            <div>
                <a href="{{ route('admin.facilities.index') }}" class="inline-flex items-center gap-1 font-label text-label-sm text-primary hover:underline mb-2">
                    <x-icon name="arrow-left" class="w-4 h-4" />
                    Kembali ke Daftar Fasilitas
                </a>
                <h1 class="font-headline text-headline-md text-on-surface">
                    {{ $isEdit ? 'Edit Fasilitas Kampus' : 'Tambah Fasilitas Kampus' }}
                </h1>
            </div>

            <form
                method="POST"
                action="{{ $isEdit ? route('admin.facilities.update', $facility) : route('admin.facilities.store') }}"
                enctype="multipart/form-data"
                class="bg-surface-card border border-outline rounded-2xl p-6 shadow-sm flex flex-col gap-4"
            >
                @csrf
                @if ($isEdit)
                    @method('PUT')
                @endif

                <label class="flex flex-col gap-1.5">
                    <span class="font-label text-label-md text-on-surface">Nama Fasilitas</span>
                    <input type="text" name="name" value="{{ old('name', $facility->name) }}" required class="rounded-lg border border-outline-strong px-4 py-2.5 text-body-sm focus:border-primary focus:ring-2 focus:ring-primary/20 focus:outline-none">
                    @error('name') <span class="text-label-sm text-error">{{ $message }}</span> @enderror
                </label>

                <label class="flex flex-col gap-1.5">
                    <span class="font-label text-label-md text-on-surface">Lokasi (opsional)</span>
                    <input type="text" name="location" value="{{ old('location', $facility->location) }}" placeholder="Mis. Gedung B Lantai 2" class="rounded-lg border border-outline-strong px-4 py-2.5 text-body-sm focus:border-primary focus:ring-2 focus:ring-primary/20 focus:outline-none">
                    @error('location') <span class="text-label-sm text-error">{{ $message }}</span> @enderror
                </label>

                <label class="flex flex-col gap-1.5">
                    <span class="font-label text-label-md text-on-surface">Deskripsi</span>
                    <textarea name="description" rows="4" required class="rounded-lg border border-outline-strong px-4 py-2.5 text-body-sm focus:border-primary focus:ring-2 focus:ring-primary/20 focus:outline-none">{{ old('description', $facility->description) }}</textarea>
                    @error('description') <span class="text-label-sm text-error">{{ $message }}</span> @enderror
                </label>

                <div class="flex flex-col gap-3 pt-2 border-t border-outline">
                    <span class="font-label text-label-md text-on-surface">Foto Fasilitas (opsional)</span>
                    <div class="w-48 aspect-video rounded-xl overflow-hidden border border-outline bg-primary-container">
                        <x-portal-image :src="$facility->image_path" :alt="$facility->name ?: 'Pratinjau foto fasilitas'" class="w-full h-full object-cover" />
                    </div>
                    <input type="file" name="image" accept="image/jpeg,image/png,image/webp" class="block w-full text-body-sm text-on-surface-muted file:mr-3 file:py-2 file:px-4 file:rounded-lg file:border-0 file:bg-primary-container file:text-on-primary-container file:font-label file:text-label-sm hover:file:bg-primary/20">
                    @error('image') <span class="text-label-sm text-error">{{ $message }}</span> @enderror

                    @if ($isEdit && filled($facility->image_path))
                        <label class="inline-flex items-center gap-2 text-body-sm text-on-surface-muted cursor-pointer">
                            <input type="checkbox" name="remove_image" value="1" class="rounded border-outline-strong text-error focus:ring-error">
                            <span>Hapus foto saat ini (gunakan placeholder)</span>
                        </label>
                    @endif
                </div>

                <div class="pt-3 flex flex-wrap items-center gap-3">
                    <button type="submit" class="px-6 py-2.5 rounded-lg bg-primary text-on-primary font-label text-label-md hover:bg-primary-hover transition-colors cursor-pointer">
                        {{ $isEdit ? 'Simpan Perubahan' : 'Simpan Fasilitas' }}
                    </button>
                    <a href="{{ route('admin.facilities.index') }}" class="px-4 py-2.5 rounded-lg border border-outline-strong text-on-surface font-label text-label-md hover:bg-surface-subtle">
                        Batal
                    </a>
                </div>
            </form>
        </div>
    </section>
@endsection
