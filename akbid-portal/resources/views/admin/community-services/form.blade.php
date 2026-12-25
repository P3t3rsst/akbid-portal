@extends('layouts.portal')

@php $isEdit = $service->exists; @endphp

@section('title', $isEdit ? 'Edit Pengabdian Masyarakat' : 'Tambah Pengabdian Masyarakat')

@section('content')
    <section class="py-10 md:py-12 bg-surface">
        <div class="max-w-3xl mx-auto px-4 md:px-6 flex flex-col gap-6">
            @include('admin.partials.nav')

            <div>
                <a href="{{ route('admin.community_services.index') }}" class="inline-flex items-center gap-1 font-label text-label-sm text-primary hover:underline mb-2">
                    <x-icon name="arrow-left" class="w-4 h-4" />
                    Kembali ke Daftar Pengabdian
                </a>
                <h1 class="font-headline text-headline-md text-on-surface">
                    {{ $isEdit ? 'Edit Kegiatan Pengabdian' : 'Tambah Kegiatan Pengabdian' }}
                </h1>
                @if ($isEdit)
                    <p class="font-body text-label-sm text-on-surface-muted mt-1">Slug publik: <code class="text-primary">{{ $service->slug }}</code></p>
                @endif
            </div>

            <form
                method="POST"
                action="{{ $isEdit ? route('admin.community_services.update', $service) : route('admin.community_services.store') }}"
                enctype="multipart/form-data"
                class="bg-surface-card border border-outline rounded-2xl p-6 shadow-sm flex flex-col gap-4"
            >
                @csrf
                @if ($isEdit)
                    @method('PUT')
                @endif

                <label class="flex flex-col gap-1.5">
                    <span class="font-label text-label-md text-on-surface">Judul Kegiatan</span>
                    <input type="text" name="title" value="{{ old('title', $service->title) }}" required class="rounded-lg border border-outline-strong px-4 py-2.5 text-body-sm focus:border-primary focus:ring-2 focus:ring-primary/20 focus:outline-none">
                    @error('title') <span class="text-label-sm text-error">{{ $message }}</span> @enderror
                </label>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <label class="flex flex-col gap-1.5">
                        <span class="font-label text-label-md text-on-surface">Lokasi / Mitra</span>
                        <input type="text" name="partner_location" value="{{ old('partner_location', $service->partner_location) }}" required placeholder="Mis. Desa Sukamaju, Kec. Sukaraja" class="rounded-lg border border-outline-strong px-4 py-2.5 text-body-sm focus:border-primary focus:ring-2 focus:ring-primary/20 focus:outline-none">
                        @error('partner_location') <span class="text-label-sm text-error">{{ $message }}</span> @enderror
                    </label>

                    <label class="flex flex-col gap-1.5">
                        <span class="font-label text-label-md text-on-surface">Tanggal Kegiatan</span>
                        <input type="date" name="activity_date" value="{{ old('activity_date', $service->activity_date?->format('Y-m-d')) }}" required class="rounded-lg border border-outline-strong px-4 py-2.5 text-body-sm tabular-nums focus:border-primary focus:ring-2 focus:ring-primary/20 focus:outline-none">
                        @error('activity_date') <span class="text-label-sm text-error">{{ $message }}</span> @enderror
                    </label>
                </div>

                <label class="flex flex-col gap-1.5">
                    <span class="font-label text-label-md text-on-surface">Status Pelaksanaan</span>
                    <select name="status" required class="rounded-lg border border-outline-strong px-4 py-2.5 text-body-sm focus:border-primary focus:ring-2 focus:ring-primary/20 focus:outline-none">
                        @foreach ($statuses as $value => $label)
                            <option value="{{ $value }}" @selected(old('status', $service->status) === $value)>{{ $label }}</option>
                        @endforeach
                    </select>
                    @error('status') <span class="text-label-sm text-error">{{ $message }}</span> @enderror
                </label>

                <label class="flex flex-col gap-1.5">
                    <span class="font-label text-label-md text-on-surface">Ringkasan Singkat</span>
                    <textarea name="summary" rows="3" required class="rounded-lg border border-outline-strong px-4 py-2.5 text-body-sm focus:border-primary focus:ring-2 focus:ring-primary/20 focus:outline-none">{{ old('summary', $service->summary) }}</textarea>
                    @error('summary') <span class="text-label-sm text-error">{{ $message }}</span> @enderror
                </label>

                <label class="flex flex-col gap-1.5">
                    <span class="font-label text-label-md text-on-surface">Uraian Lengkap</span>
                    <textarea name="body" rows="6" required class="rounded-lg border border-outline-strong px-4 py-2.5 text-body-sm focus:border-primary focus:ring-2 focus:ring-primary/20 focus:outline-none">{{ old('body', $service->body) }}</textarea>
                    @error('body') <span class="text-label-sm text-error">{{ $message }}</span> @enderror
                </label>

                <div class="flex flex-col gap-3 pt-2 border-t border-outline">
                    <span class="font-label text-label-md text-on-surface">Foto Dokumentasi (opsional)</span>
                    <div class="w-48 aspect-video rounded-xl overflow-hidden border border-outline bg-primary-container">
                        <x-portal-image :src="$service->image_path" :alt="$service->title ?: 'Pratinjau dokumentasi'" class="w-full h-full object-cover" />
                    </div>
                    <input type="file" name="image" accept="image/jpeg,image/png,image/webp" class="block w-full text-body-sm text-on-surface-muted file:mr-3 file:py-2 file:px-4 file:rounded-lg file:border-0 file:bg-primary-container file:text-on-primary-container file:font-label file:text-label-sm hover:file:bg-primary/20">
                    <span class="font-body text-label-sm text-on-surface-muted">Format JPG/PNG/WebP maksimal 2 MB. Bila kosong, otomatis menampilkan placeholder.svg.</span>
                    @error('image') <span class="text-label-sm text-error">{{ $message }}</span> @enderror

                    @if ($isEdit && filled($service->image_path))
                        <label class="inline-flex items-center gap-2 text-body-sm text-on-surface-muted cursor-pointer">
                            <input type="checkbox" name="remove_image" value="1" class="rounded border-outline-strong text-error focus:ring-error">
                            <span>Hapus gambar saat ini (gunakan placeholder)</span>
                        </label>
                    @endif
                </div>

                <div class="pt-3 flex flex-wrap items-center gap-3">
                    <button type="submit" class="px-6 py-2.5 rounded-lg bg-primary text-on-primary font-label text-label-md hover:bg-primary-hover transition-colors cursor-pointer">
                        {{ $isEdit ? 'Simpan Perubahan' : 'Simpan Kegiatan' }}
                    </button>
                    <a href="{{ route('admin.community_services.index') }}" class="px-4 py-2.5 rounded-lg border border-outline-strong text-on-surface font-label text-label-md hover:bg-surface-subtle">
                        Batal
                    </a>
                </div>
            </form>
        </div>
    </section>
@endsection
