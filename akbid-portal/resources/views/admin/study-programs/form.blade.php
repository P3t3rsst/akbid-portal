@extends('layouts.portal')

@php $isEdit = $program->exists; @endphp

@section('title', $isEdit ? 'Edit Program Studi' : 'Tambah Program Studi')

@section('content')
    <section class="py-10 md:py-12 bg-surface">
        <div class="max-w-2xl mx-auto px-4 md:px-6 flex flex-col gap-6">
            @include('admin.partials.nav')

            <div>
                <a href="{{ route('admin.study_programs.index') }}" class="inline-flex items-center gap-1 font-label text-label-sm text-primary hover:underline mb-2">
                    <x-icon name="arrow-left" class="w-4 h-4" />
                    Kembali ke Daftar Program Studi
                </a>
                <h1 class="font-headline text-headline-md text-on-surface">
                    {{ $isEdit ? 'Edit Program Studi' : 'Tambah Program Studi' }}
                </h1>
            </div>

            <form
                method="POST"
                action="{{ $isEdit ? route('admin.study_programs.update', $program) : route('admin.study_programs.store') }}"
                class="bg-surface-card border border-outline rounded-2xl p-6 shadow-sm flex flex-col gap-4"
            >
                @csrf
                @if ($isEdit)
                    @method('PUT')
                @endif

                <label class="flex flex-col gap-1.5">
                    <span class="font-label text-label-md text-on-surface">Nama Program Studi</span>
                    <input type="text" name="name" value="{{ old('name', $program->name) }}" required class="rounded-lg border border-outline-strong px-4 py-2.5 text-body-sm focus:border-primary focus:ring-2 focus:ring-primary/20 focus:outline-none">
                    @error('name') <span class="text-label-sm text-error">{{ $message }}</span> @enderror
                </label>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <label class="flex flex-col gap-1.5">
                        <span class="font-label text-label-md text-on-surface">Jenjang / Gelar</span>
                        <input type="text" name="degree" value="{{ old('degree', $program->degree) }}" required placeholder="Mis. D3 Kebidanan" class="rounded-lg border border-outline-strong px-4 py-2.5 text-body-sm focus:border-primary focus:ring-2 focus:ring-primary/20 focus:outline-none">
                        @error('degree') <span class="text-label-sm text-error">{{ $message }}</span> @enderror
                    </label>

                    <label class="flex flex-col gap-1.5">
                        <span class="font-label text-label-md text-on-surface">Akreditasi (opsional)</span>
                        <input type="text" name="accreditation" value="{{ old('accreditation', $program->accreditation) }}" placeholder="Mis. Baik Sekali — LAM-PTKes" class="rounded-lg border border-outline-strong px-4 py-2.5 text-body-sm focus:border-primary focus:ring-2 focus:ring-primary/20 focus:outline-none">
                        @error('accreditation') <span class="text-label-sm text-error">{{ $message }}</span> @enderror
                    </label>
                </div>

                <label class="flex flex-col gap-1.5">
                    <span class="font-label text-label-md text-on-surface">Deskripsi</span>
                    <textarea name="description" rows="4" required class="rounded-lg border border-outline-strong px-4 py-2.5 text-body-sm focus:border-primary focus:ring-2 focus:ring-primary/20 focus:outline-none">{{ old('description', $program->description) }}</textarea>
                    @error('description') <span class="text-label-sm text-error">{{ $message }}</span> @enderror
                </label>

                <div class="pt-3 flex flex-wrap items-center gap-3">
                    <button type="submit" class="px-6 py-2.5 rounded-lg bg-primary text-on-primary font-label text-label-md hover:bg-primary-hover transition-colors cursor-pointer">
                        {{ $isEdit ? 'Simpan Perubahan' : 'Simpan Program Studi' }}
                    </button>
                    <a href="{{ route('admin.study_programs.index') }}" class="px-4 py-2.5 rounded-lg border border-outline-strong text-on-surface font-label text-label-md hover:bg-surface-subtle">
                        Batal
                    </a>
                </div>
            </form>
        </div>
    </section>
@endsection
