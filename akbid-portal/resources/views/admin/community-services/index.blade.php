@extends('layouts.portal')

@section('title', 'Kelola Pengabdian Masyarakat')

@section('content')
    <section class="py-10 md:py-12 bg-surface">
        <div class="max-w-[1240px] mx-auto px-4 md:px-6 flex flex-col gap-6">
            @include('admin.partials.nav')

            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div>
                    <h1 class="font-headline text-headline-md text-on-surface">Kelola Pengabdian Masyarakat</h1>
                    <p class="font-body text-body-sm text-on-surface-muted">Tambah, perbarui, dan hapus data kegiatan pengabdian masyarakat beserta dokumentasinya.</p>
                </div>
                <a href="{{ route('admin.community_services.create') }}" class="inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-lg bg-primary text-on-primary font-label text-label-md hover:bg-primary-hover transition-colors shrink-0">
                    Tambah Kegiatan
                </a>
            </div>

            <form method="GET" action="{{ route('admin.community_services.index') }}" class="bg-surface-card border border-outline rounded-2xl p-4 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-3 shadow-sm">
                <div class="lg:col-span-3">
                    <label for="admin-cs-q" class="block font-label text-label-sm text-on-surface-muted mb-1">Kata Kunci</label>
                    <input id="admin-cs-q" type="search" name="q" value="{{ $search }}" placeholder="Cari judul kegiatan..." class="w-full rounded-lg border border-outline-strong bg-surface-card px-3.5 py-2 text-body-sm focus:border-primary focus:ring-2 focus:ring-primary/20 focus:outline-none">
                </div>
                <div class="lg:col-span-3">
                    <label for="admin-cs-lokasi" class="block font-label text-label-sm text-on-surface-muted mb-1">Lokasi Mitra</label>
                    <input id="admin-cs-lokasi" type="text" name="lokasi" value="{{ $location }}" placeholder="Mis. Sukamaju / Puskesmas" class="w-full rounded-lg border border-outline-strong bg-surface-card px-3.5 py-2 text-body-sm focus:border-primary focus:ring-2 focus:ring-primary/20 focus:outline-none">
                </div>
                <div class="lg:col-span-2">
                    <label for="admin-cs-status" class="block font-label text-label-sm text-on-surface-muted mb-1">Status</label>
                    <select id="admin-cs-status" name="status" class="w-full rounded-lg border border-outline-strong bg-surface-card px-3.5 py-2 text-body-sm focus:border-primary focus:ring-2 focus:ring-primary/20 focus:outline-none">
                        <option value="">Semua Status</option>
                        @foreach ($statuses as $value => $label)
                            <option value="{{ $value }}" @selected($status === $value)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="lg:col-span-2">
                    <label for="admin-cs-tahun" class="block font-label text-label-sm text-on-surface-muted mb-1">Tahun</label>
                    <select id="admin-cs-tahun" name="tahun" class="w-full rounded-lg border border-outline-strong bg-surface-card px-3.5 py-2 text-body-sm tabular-nums focus:border-primary focus:ring-2 focus:ring-primary/20 focus:outline-none">
                        <option value="">Semua Tahun</option>
                        @foreach ($years as $y)
                            <option value="{{ $y }}" @selected((string) $year === (string) $y)>{{ $y }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="lg:col-span-2 flex items-end gap-2">
                    <button type="submit" class="w-full inline-flex items-center justify-center gap-1.5 px-4 py-2 rounded-lg bg-primary text-on-primary font-label text-label-md hover:bg-primary-hover transition-colors cursor-pointer">
                        <x-icon name="filter" class="w-4 h-4" />
                        Filter
                    </button>
                </div>
            </form>

            @if ($search !== '' || $location !== '' || $status !== '' || $year !== '')
                <div class="flex flex-wrap items-center gap-2 text-body-sm text-on-surface-muted">
                    <span>Menampilkan <strong class="text-on-surface tabular-nums">{{ $services->total() }}</strong> kegiatan</span>
                    <a href="{{ route('admin.community_services.index') }}" class="font-label text-label-sm text-warm-rose-dark hover:underline">Reset filter</a>
                </div>
            @endif

            <div class="bg-surface-card border border-outline rounded-2xl overflow-hidden shadow-sm">
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-surface-subtle text-on-surface-muted font-label text-label-sm">
                                <th class="px-4 py-3">Foto</th>
                                <th class="px-4 py-3">Judul &amp; Slug</th>
                                <th class="px-4 py-3">Lokasi Mitra</th>
                                <th class="px-4 py-3">Tanggal</th>
                                <th class="px-4 py-3">Status</th>
                                <th class="px-4 py-3 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-outline text-body-sm">
                            @forelse ($services as $service)
                                <tr>
                                    <td class="px-4 py-3 w-24">
                                        <div class="w-20 aspect-video rounded-lg overflow-hidden border border-outline bg-primary-container">
                                            <x-portal-image :src="$service->image_path" :alt="$service->title" class="w-full h-full object-cover" />
                                        </div>
                                    </td>
                                    <td class="px-4 py-3 min-w-[220px]">
                                        <a href="{{ route('community_services.show', $service) }}" class="font-medium text-on-surface hover:text-primary block">{{ $service->title }}</a>
                                        <span class="font-body text-label-sm text-on-surface-muted break-all">{{ $service->slug }}</span>
                                    </td>
                                    <td class="px-4 py-3 text-on-surface-muted">{{ $service->partner_location }}</td>
                                    <td class="px-4 py-3 text-on-surface-muted tabular-nums whitespace-nowrap">{{ $service->activity_date->translatedFormat('d M Y') }}</td>
                                    <td class="px-4 py-3">
                                        <span class="inline-flex px-2.5 py-0.5 rounded-full font-label text-label-sm whitespace-nowrap {{ $service->statusBadgeClasses() }}">
                                            {{ $service->statusLabel() }}
                                        </span>
                                    </td>
                                    <td class="px-4 py-3 text-right whitespace-nowrap">
                                        <div class="inline-flex items-center gap-2">
                                            <a href="{{ route('admin.community_services.edit', $service) }}" class="px-3 py-1 rounded border border-outline-strong text-on-surface font-label text-label-sm hover:border-primary hover:text-primary">
                                                Edit
                                            </a>
                                            <form method="POST" action="{{ route('admin.community_services.destroy', $service) }}" onsubmit="return confirm('Hapus kegiatan ini?');">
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
                                    <td colspan="6" class="px-6 py-8 text-center text-on-surface-muted">Belum ada kegiatan pengabdian masyarakat yang sesuai.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            @if ($services->hasPages())
                <div>{{ $services->links() }}</div>
            @endif
        </div>
    </section>
@endsection
