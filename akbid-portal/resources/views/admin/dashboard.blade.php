@extends('layouts.portal')

@section('title', 'Dashboard Admin')

@section('content')
    <section class="py-10 md:py-12 bg-surface">
        <div class="max-w-[1240px] mx-auto px-4 md:px-6 flex flex-col gap-8">
            @include('admin.partials.nav')

            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 bg-surface-card border border-outline rounded-2xl p-6 shadow-sm">
                <div class="flex flex-col gap-1 min-w-0">
                    <span class="inline-flex self-start px-2.5 py-0.5 rounded-full bg-primary-container text-on-primary-container font-label text-label-sm uppercase">
                        Peran: {{ auth()->user()->role }}
                    </span>
                    <h1 class="font-headline text-headline-md text-on-surface">Halo, {{ auth()->user()->name }}</h1>
                    <p class="font-body text-body-sm text-on-surface-muted">Ringkasan data portal Akademi Kebidanan Bhakti Husada.</p>
                </div>

                <div class="flex flex-wrap items-center gap-2 shrink-0">
                    @if (auth()->user()->isAdmin())
                        <a href="{{ route('admin.users.index') }}" class="inline-flex items-center gap-2 px-4 py-2 rounded-lg bg-primary text-on-primary font-label text-label-md hover:bg-primary-hover transition-colors">
                            <x-icon name="groups" class="w-4 h-4" />
                            Kelola Pengguna
                        </a>
                    @endif

                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="inline-flex items-center gap-2 px-4 py-2 rounded-lg border border-outline-strong bg-surface-card text-on-surface font-label text-label-md hover:border-error hover:text-error transition-colors cursor-pointer">
                            Keluar
                        </button>
                    </form>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                <a href="{{ route('admin.community_services.index') }}" class="bg-surface-card border border-outline rounded-2xl p-6 hover:border-primary transition-colors block">
                    <span class="font-body text-body-sm text-on-surface-muted">Kegiatan Pengabdian</span>
                    <p class="font-headline text-headline-lg text-primary tabular-nums mt-1">{{ $stats['community_services'] }}</p>
                    <span class="inline-flex items-center gap-1 font-label text-label-sm text-primary mt-3">Kelola Pengabdian <x-icon name="arrow-right" class="w-3.5 h-3.5" /></span>
                </a>
                <a href="{{ route('admin.posts.index', ['type' => 'berita']) }}" class="bg-surface-card border border-outline rounded-2xl p-6 hover:border-primary transition-colors block">
                    <span class="font-body text-body-sm text-on-surface-muted">Berita Kampus</span>
                    <p class="font-headline text-headline-lg text-on-surface tabular-nums mt-1">{{ $stats['berita'] }}</p>
                    <span class="inline-flex items-center gap-1 font-label text-label-sm text-primary mt-3">Kelola Berita <x-icon name="arrow-right" class="w-3.5 h-3.5" /></span>
                </a>
                <a href="{{ route('admin.posts.index', ['type' => 'pengumuman']) }}" class="bg-surface-card border border-outline rounded-2xl p-6 hover:border-warm-rose transition-colors block">
                    <span class="font-body text-body-sm text-on-surface-muted">Pengumuman</span>
                    <p class="font-headline text-headline-lg text-warm-rose-dark tabular-nums mt-1">{{ $stats['pengumuman'] }}</p>
                    <span class="inline-flex items-center gap-1 font-label text-label-sm text-warm-rose-dark mt-3">Kelola Pengumuman <x-icon name="arrow-right" class="w-3.5 h-3.5" /></span>
                </a>
                <a href="{{ route('admin.study_programs.index') }}" class="bg-surface-card border border-outline rounded-2xl p-6 hover:border-primary transition-colors block">
                    <span class="font-body text-body-sm text-on-surface-muted">Program Studi</span>
                    <p class="font-headline text-headline-lg text-on-surface tabular-nums mt-1">{{ $stats['study_programs'] }}</p>
                    <span class="inline-flex items-center gap-1 font-label text-label-sm text-primary mt-3">Kelola Program Studi <x-icon name="arrow-right" class="w-3.5 h-3.5" /></span>
                </a>
                <a href="{{ route('admin.facilities.index') }}" class="bg-surface-card border border-outline rounded-2xl p-6 hover:border-primary transition-colors block">
                    <span class="font-body text-body-sm text-on-surface-muted">Fasilitas Kampus</span>
                    <p class="font-headline text-headline-lg text-on-surface tabular-nums mt-1">{{ $stats['facilities'] }}</p>
                    <span class="inline-flex items-center gap-1 font-label text-label-sm text-primary mt-3">Kelola Fasilitas <x-icon name="arrow-right" class="w-3.5 h-3.5" /></span>
                </a>
                @if (isset($stats['users']))
                    <a href="{{ route('admin.users.index') }}" class="bg-surface-card border border-outline rounded-2xl p-6 hover:border-primary transition-colors block">
                        <span class="font-body text-body-sm text-on-surface-muted">Pengguna Terdaftar</span>
                        <p class="font-headline text-headline-lg text-primary tabular-nums mt-1">{{ $stats['users'] }}</p>
                        <span class="inline-flex items-center gap-1 font-label text-label-sm text-primary mt-3">Kelola Pengguna <x-icon name="arrow-right" class="w-3.5 h-3.5" /></span>
                    </a>
                @endif
            </div>

            <div class="bg-surface-card border border-outline rounded-2xl overflow-hidden shadow-sm">
                <div class="p-6 border-b border-outline flex flex-wrap items-center justify-between gap-2">
                    <h2 class="font-headline text-headline-sm text-on-surface">Pengabdian Masyarakat Terbaru</h2>
                    <a href="{{ route('community_services.index') }}" class="font-label text-label-md text-primary hover:underline">Lihat Halaman Publik</a>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-surface-subtle text-on-surface-muted font-label text-label-sm">
                                <th class="px-6 py-3">Kegiatan</th>
                                <th class="px-6 py-3">Lokasi Mitra</th>
                                <th class="px-6 py-3">Tanggal</th>
                                <th class="px-6 py-3">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-outline text-body-sm">
                            @forelse ($recentServices as $service)
                                <tr>
                                    <td class="px-6 py-4 font-medium text-on-surface">
                                        <a href="{{ route('community_services.show', $service) }}" class="hover:text-primary">{{ $service->title }}</a>
                                    </td>
                                    <td class="px-6 py-4 text-on-surface-muted">{{ $service->partner_location }}</td>
                                    <td class="px-6 py-4 text-on-surface-muted tabular-nums whitespace-nowrap">{{ $service->activity_date->translatedFormat('d M Y') }}</td>
                                    <td class="px-6 py-4">
                                        <span class="inline-flex px-2.5 py-0.5 rounded-full font-label text-label-sm {{ $service->statusBadgeClasses() }}">
                                            {{ $service->statusLabel() }}
                                        </span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="px-6 py-6 text-center text-on-surface-muted">Belum ada data kegiatan.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </section>
@endsection
