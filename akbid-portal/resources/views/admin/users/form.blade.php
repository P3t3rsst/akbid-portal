@extends('layouts.portal')

@php $isEdit = $managedUser->exists; @endphp

@section('title', $isEdit ? 'Edit Pengguna' : 'Tambah Pengguna')

@section('content')
    <section class="py-10 md:py-12 bg-surface">
        <div class="max-w-2xl mx-auto px-4 md:px-6 flex flex-col gap-6">
            <div>
                <a href="{{ route('admin.users.index') }}" class="inline-flex items-center gap-1 font-label text-label-sm text-primary hover:underline mb-2">
                    <x-icon name="arrow-left" class="w-4 h-4" />
                    Kembali ke Manajemen Pengguna
                </a>
                <h1 class="font-headline text-headline-md text-on-surface">{{ $isEdit ? 'Edit Pengguna' : 'Tambah Pengguna Baru' }}</h1>
            </div>

            <form
                method="POST"
                action="{{ $isEdit ? route('admin.users.update', $managedUser) : route('admin.users.store') }}"
                class="bg-surface-card border border-outline rounded-2xl p-6 shadow-sm flex flex-col gap-4"
            >
                @csrf
                @if ($isEdit)
                    @method('PUT')
                @endif

                <label class="flex flex-col gap-1.5">
                    <span class="font-label text-label-md text-on-surface">Nama Lengkap</span>
                    <input type="text" name="name" value="{{ old('name', $managedUser->name) }}" required class="rounded-lg border border-outline-strong px-4 py-2.5 text-body-sm focus:border-primary focus:ring-2 focus:ring-primary/20 focus:outline-none">
                    @error('name') <span class="text-label-sm text-error">{{ $message }}</span> @enderror
                </label>

                <label class="flex flex-col gap-1.5">
                    <span class="font-label text-label-md text-on-surface">Email</span>
                    <input type="email" name="email" value="{{ old('email', $managedUser->email) }}" required class="rounded-lg border border-outline-strong px-4 py-2.5 text-body-sm focus:border-primary focus:ring-2 focus:ring-primary/20 focus:outline-none">
                    @error('email') <span class="text-label-sm text-error">{{ $message }}</span> @enderror
                </label>

                <label class="flex flex-col gap-1.5">
                    <span class="font-label text-label-md text-on-surface">Peran</span>
                    <select name="role" required class="rounded-lg border border-outline-strong px-4 py-2.5 text-body-sm focus:border-primary focus:ring-2 focus:ring-primary/20 focus:outline-none">
                        <option value="editor" @selected(old('role', $managedUser->role) === 'editor')>Editor</option>
                        <option value="admin" @selected(old('role', $managedUser->role) === 'admin')>Admin</option>
                    </select>
                    @error('role') <span class="text-label-sm text-error">{{ $message }}</span> @enderror
                </label>

                <label class="flex flex-col gap-1.5">
                    <span class="font-label text-label-md text-on-surface">
                        Kata Sandi {{ $isEdit ? '(kosongkan jika tidak diubah)' : '' }}
                    </span>
                    <input type="password" name="password" @if (! $isEdit) required @endif class="rounded-lg border border-outline-strong px-4 py-2.5 text-body-sm focus:border-primary focus:ring-2 focus:ring-primary/20 focus:outline-none">
                    @error('password') <span class="text-label-sm text-error">{{ $message }}</span> @enderror
                </label>

                <label class="flex flex-col gap-1.5">
                    <span class="font-label text-label-md text-on-surface">Konfirmasi Kata Sandi</span>
                    <input type="password" name="password_confirmation" @if (! $isEdit) required @endif class="rounded-lg border border-outline-strong px-4 py-2.5 text-body-sm focus:border-primary focus:ring-2 focus:ring-primary/20 focus:outline-none">
                </label>

                <div class="pt-2 flex flex-wrap items-center gap-3">
                    <button type="submit" class="px-6 py-2.5 rounded-lg bg-primary text-on-primary font-label text-label-md hover:bg-primary-hover transition-colors cursor-pointer">
                        {{ $isEdit ? 'Simpan Perubahan' : 'Simpan Pengguna' }}
                    </button>
                    <a href="{{ route('admin.users.index') }}" class="px-4 py-2.5 rounded-lg border border-outline-strong text-on-surface font-label text-label-md hover:bg-surface-subtle">
                        Batal
                    </a>
                </div>
            </form>
        </div>
    </section>
@endsection
