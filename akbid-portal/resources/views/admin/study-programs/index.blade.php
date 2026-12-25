@extends('layouts.portal')

@section('title', 'Kelola Program Studi')

@section('content')
    <section class="py-10 md:py-12 bg-surface">
        <div class="max-w-[1240px] mx-auto px-4 md:px-6 flex flex-col gap-6">
            @include('admin.partials.nav')

            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div>
                    <h1 class="font-headline text-headline-md text-on-surface">Kelola Program Studi</h1>
                    <p class="font-body text-body-sm text-on-surface-muted">Kelola informasi program studi, jenjang, dan akreditasi yang ditampilkan di beranda.</p>
                </div>
                <a href="{{ route('admin.study_programs.create') }}" class="inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-lg bg-primary text-on-primary font-label text-label-md hover:bg-primary-hover transition-colors shrink-0">
                    Tambah Program Studi
                </a>
            </div>

            <div class="bg-surface-card border border-outline rounded-2xl overflow-hidden shadow-sm">
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-surface-subtle text-on-surface-muted font-label text-label-sm">
                                <th class="px-6 py-3">Nama Program Studi</th>
                                <th class="px-6 py-3">Jenjang</th>
                                <th class="px-6 py-3">Akreditasi</th>
                                <th class="px-6 py-3 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-outline text-body-sm">
                            @forelse ($programs as $program)
                                <tr>
                                    <td class="px-6 py-4">
                                        <span class="font-medium text-on-surface block">{{ $program->name }}</span>
                                        <span class="font-body text-label-sm text-on-surface-muted">{{ $program->slug }}</span>
                                    </td>
                                    <td class="px-6 py-4 text-on-surface-muted">{{ $program->degree }}</td>
                                    <td class="px-6 py-4">
                                        @if ($program->accreditation)
                                            <span class="inline-flex px-2.5 py-0.5 rounded-full bg-success-container text-on-success-container font-label text-label-sm">{{ $program->accreditation }}</span>
                                        @else
                                            <span class="text-on-surface-muted">—</span>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4 text-right whitespace-nowrap">
                                        <div class="inline-flex items-center gap-2">
                                            <a href="{{ route('admin.study_programs.edit', $program) }}" class="px-3 py-1 rounded border border-outline-strong text-on-surface font-label text-label-sm hover:border-primary hover:text-primary">
                                                Edit
                                            </a>
                                            <form method="POST" action="{{ route('admin.study_programs.destroy', $program) }}" onsubmit="return confirm('Hapus program studi ini?');">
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
                                    <td colspan="4" class="px-6 py-8 text-center text-on-surface-muted">Belum ada program studi.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            @if ($programs->hasPages())
                <div>{{ $programs->links() }}</div>
            @endif
        </div>
    </section>
@endsection
