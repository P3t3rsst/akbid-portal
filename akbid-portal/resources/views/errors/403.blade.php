@extends('layouts.portal')

@section('title', '403 — Akses Ditolak')

@section('content')
    <section class="py-16 md:py-24 bg-surface">
        <div class="max-w-lg mx-auto px-4 md:px-6 text-center flex flex-col items-center gap-4">
            <span class="inline-flex items-center justify-center w-16 h-16 rounded-2xl bg-error-container text-error font-headline text-headline-md">
                403
            </span>
            <h1 class="font-headline text-headline-lg-mobile md:text-headline-md text-on-surface">Akses Ditolak</h1>
            <p class="font-body text-body-md text-on-surface-muted text-pretty">
                {{ $exception->getMessage() ?: 'Anda tidak memiliki hak akses untuk membuka halaman manajemen ini.' }}
            </p>
            <div class="flex flex-wrap items-center justify-center gap-3 pt-2">
                <a href="{{ route('home') }}" class="px-5 py-2.5 rounded-lg bg-primary text-on-primary font-label text-label-md hover:bg-primary-hover transition-colors">
                    Kembali ke Beranda
                </a>
                @auth
                    <a href="{{ route('admin.dashboard') }}" class="px-5 py-2.5 rounded-lg border border-outline-strong bg-surface-card text-on-surface font-label text-label-md hover:border-primary hover:text-primary transition-colors">
                        Ke Dashboard
                    </a>
                @endauth
            </div>
        </div>
    </section>
@endsection
