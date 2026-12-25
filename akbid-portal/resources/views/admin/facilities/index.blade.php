@extends('layouts.portal')

@section('title', 'Kelola Fasilitas Kampus')

@section('content')
    <section class="py-10 md:py-12 bg-surface">
        <div class="max-w-[1240px] mx-auto px-4 md:px-6 flex flex-col gap-6">
            @include('admin.partials.nav')

            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div>
                    <h1 class="font-headline text-headline-md text-on-surface">Kelola Fasilitas Kampus</h1>
                    <p class="font-body text-body-sm text-on-surface-muted">Kelola data laboratorium, ruang baca, klinik simulasi, dan asrama mahasiswi.</p>
                </div>
                <a href="{{ route('admin.facilities.create') }}" class="inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-lg bg-primary text-on-primary font-label text-label-md hover:bg-primary-hover transition-colors shrink-0">
                    Tambah Fasilitas
                </a>
            </div>

            <div class="bg-surface-card border border-outline rounded-2xl overflow-hidden shadow-sm">
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-surface-subtle text-on-surface-muted font-label text-label-sm">
                                <th class="px-4 py-3">Foto</th>
                                <th class="px-4 py-3">Nama Fasilitas</th>
                                <th class="px-4 py-3">Lokasi</th>
                                <th class="px-4 py-3 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-outline text-body-sm">
                            @forelse ($facilities as $facility)
                                <tr>
                                    <td class="px-4 py-3 w-24">
                                        <div class="w-20 aspect-video rounded-lg overflow-hidden border border-outline bg-primary-container">
                                            <x-portal-image :src="$facility->image_path" :alt="$facility->name" class="w-full h-full object-cover" />
                                        </div>
                                    </td>
                                    <td class="px-4 py-3 min-w-[200px]">
                                        <span class="font-medium text-on-surface block">{{ $facility->name }}</span>
                                        <span class="font-body text-label-sm text-on-surface-muted">{{ $facility->slug }}</span>
                                    </td>
                                    <td class="px-4 py-3 text-on-surface-muted">{{ $facility->location ?: '—' }}</td>
                                    <td class="px-4 py-3 text-right whitespace-nowrap">
                                        <div class="inline-flex items-center gap-2">
                                            <a href="{{ route('admin.facilities.edit', $facility) }}" class="px-3 py-1 rounded border border-outline-strong text-on-surface font-label text-label-sm hover:border-primary hover:text-primary">
                                                Edit
                                            </a>
                                            <form method="POST" action="{{ route('admin.facilities.destroy', $facility) }}" onsubmit="return confirm('Hapus fasilitas ini?');">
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
                                    <td colspan="4" class="px-6 py-8 text-center text-on-surface-muted">Belum ada fasilitas kampus.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            @if ($facilities->hasPages())
                <div>{{ $facilities->links() }}</div>
            @endif
        </div>
    </section>
@endsection
