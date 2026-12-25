@extends('layouts.portal')

@section('title', 'Manajemen Pengguna')

@section('content')
    <section class="py-10 md:py-12 bg-surface">
        <div class="max-w-[1240px] mx-auto px-4 md:px-6 flex flex-col gap-6">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div>
                    <a href="{{ route('admin.dashboard') }}" class="inline-flex items-center gap-1 font-label text-label-sm text-primary hover:underline mb-2">
                        <x-icon name="arrow-left" class="w-4 h-4" />
                        Kembali ke Dashboard
                    </a>
                    <h1 class="font-headline text-headline-md text-on-surface">Manajemen Pengguna</h1>
                    <p class="font-body text-body-sm text-on-surface-muted">Halaman khusus Administrator untuk mengelola akun Admin dan Editor.</p>
                </div>

                <a href="{{ route('admin.users.create') }}" class="inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-lg bg-primary text-on-primary font-label text-label-md hover:bg-primary-hover transition-colors shrink-0">
                    Tambah Pengguna
                </a>
            </div>

            <div class="bg-surface-card border border-outline rounded-2xl overflow-hidden shadow-sm">
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-surface-subtle text-on-surface-muted font-label text-label-sm">
                                <th class="px-6 py-3">Nama</th>
                                <th class="px-6 py-3">Email</th>
                                <th class="px-6 py-3">Peran</th>
                                <th class="px-6 py-3 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-outline text-body-sm">
                            @foreach ($users as $user)
                                <tr>
                                    <td class="px-6 py-4 font-medium text-on-surface">{{ $user->name }}</td>
                                    <td class="px-6 py-4 text-on-surface-muted break-all">{{ $user->email }}</td>
                                    <td class="px-6 py-4">
                                        <span @class([
                                            'inline-flex px-2.5 py-0.5 rounded-full font-label text-label-sm uppercase',
                                            'bg-primary-container text-on-primary-container' => $user->isAdmin(),
                                            'bg-warm-rose-container text-on-warm-rose-container' => ! $user->isAdmin(),
                                        ])>
                                            {{ $user->role }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 text-right whitespace-nowrap">
                                        <div class="inline-flex items-center gap-2">
                                            <a href="{{ route('admin.users.edit', $user) }}" class="px-3 py-1 rounded border border-outline-strong text-on-surface font-label text-label-sm hover:border-primary hover:text-primary">
                                                Edit
                                            </a>
                                            @if (auth()->id() !== $user->id)
                                                <form method="POST" action="{{ route('admin.users.destroy', $user) }}" onsubmit="return confirm('Hapus pengguna ini?');">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="px-3 py-1 rounded border border-error/40 text-error font-label text-label-sm hover:bg-error-container cursor-pointer">
                                                        Hapus
                                                    </button>
                                                </form>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            @if ($users->hasPages())
                <div>{{ $users->links() }}</div>
            @endif
        </div>
    </section>
@endsection
