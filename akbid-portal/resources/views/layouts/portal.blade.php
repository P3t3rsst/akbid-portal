<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="{{ $description ?? 'Portal resmi Akademi Kebidanan Bhakti Husada — informasi akademik, berita, pengumuman, dan kegiatan pengabdian masyarakat.' }}">
    <title>@yield('title', 'Akbid Bhakti Husada') — Akademi Kebidanan Bhakti Husada</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-surface text-on-surface font-body antialiased min-h-screen flex flex-col" x-data="{ mobileMenu: false }">
    <header class="sticky top-0 z-40 bg-surface-card border-b border-outline shadow-[0_4px_20px_-2px_rgba(15,23,42,0.05)]">
        <div class="max-w-[1240px] mx-auto px-4 md:px-6 h-20 flex items-center justify-between gap-3">
            <a href="{{ route('home') }}" class="flex items-center gap-2 min-w-0 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary rounded" aria-label="Akbid Bhakti Husada — Beranda">
                <span class="w-10 h-10 rounded bg-primary text-on-primary flex items-center justify-center shrink-0">
                    <x-icon name="hospital" class="w-[22px] h-[22px]" />
                </span>
                <span class="flex flex-col min-w-0">
                    <span class="font-headline text-title-md text-on-surface leading-tight truncate">Akbid Bhakti Husada</span>
                    <span class="font-body text-label-sm text-on-surface-muted">Akademi Kebidanan</span>
                </span>
            </a>

            <nav aria-label="Navigasi Utama" class="hidden lg:flex items-center gap-6">
                @php
                    $navItems = [
                        ['label' => 'Beranda', 'url' => route('home'), 'active' => request()->routeIs('home')],
                        ['label' => 'Profil', 'url' => route('home') . '#profil', 'active' => false],
                        ['label' => 'Program Studi', 'url' => route('home') . '#program-studi', 'active' => false],
                        ['label' => 'Pengabdian Masyarakat', 'url' => route('community_services.index'), 'active' => request()->routeIs('community_services.*')],
                        ['label' => 'Berita', 'url' => route('posts.index'), 'active' => request()->routeIs('posts.*')],
                        ['label' => 'Pengumuman', 'url' => route('announcements.index'), 'active' => request()->routeIs('announcements.*')],
                        ['label' => 'Fasilitas', 'url' => route('home') . '#fasilitas', 'active' => false],
                    ];
                @endphp
                @foreach ($navItems as $item)
                    <a href="{{ $item['url'] }}"
                       @class([
                           'font-label text-label-md whitespace-nowrap transition-colors duration-150',
                           'text-primary' => $item['active'],
                           'text-on-surface-muted hover:text-primary' => ! $item['active'],
                       ])
                       @if ($item['active']) aria-current="page" @endif>{{ $item['label'] }}</a>
                @endforeach
            </nav>

            <div class="flex items-center gap-2 shrink-0">
                @auth
                    <a href="{{ route('admin.dashboard') }}" class="hidden sm:inline-flex items-center justify-center px-4 py-2 rounded border border-outline-strong bg-surface-card text-on-surface font-label text-label-md hover:border-primary hover:text-primary focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary focus-visible:ring-offset-2 transition-colors duration-150">
                        Dashboard
                    </a>
                @else
                    <a href="{{ route('login') }}" class="hidden sm:inline-flex items-center justify-center px-4 py-2 rounded border border-outline-strong bg-surface-card text-on-surface font-label text-label-md hover:border-primary hover:text-primary focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary focus-visible:ring-offset-2 transition-colors duration-150">
                        Login Admin
                    </a>
                @endauth

                <button
                    type="button"
                    id="mobile-menu-btn"
                    @click="mobileMenu = !mobileMenu"
                    :aria-expanded="mobileMenu ? 'true' : 'false'"
                    aria-controls="mobile-menu"
                    aria-label="Buka menu navigasi"
                    class="lg:hidden inline-flex items-center justify-center w-10 h-10 rounded border border-outline bg-surface-card text-on-surface hover:bg-surface-subtle focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary transition-colors duration-150 cursor-pointer"
                >
                    <x-icon name="menu" x-show="!mobileMenu" class="w-[22px] h-[22px]" />
                    <x-icon name="close" x-show="mobileMenu" x-cloak class="w-[22px] h-[22px]" />
                </button>
            </div>
        </div>

        <div id="mobile-menu" x-show="mobileMenu" x-cloak x-transition.opacity class="lg:hidden border-t border-outline bg-surface-card px-4 py-4">
            <nav aria-label="Navigasi Seluler" class="flex flex-col gap-1">
                @foreach ($navItems as $item)
                    <a href="{{ $item['url'] }}"
                       @click="mobileMenu = false"
                       @class([
                           'px-3 py-2.5 rounded font-label text-label-md',
                           'text-primary bg-primary-container' => $item['active'],
                           'text-on-surface-muted hover:bg-surface-subtle' => ! $item['active'],
                       ])
                       @if ($item['active']) aria-current="page" @endif>{{ $item['label'] }}</a>
                @endforeach
                <a href="{{ auth()->check() ? route('admin.dashboard') : route('login') }}"
                   @click="mobileMenu = false"
                   class="mt-2 inline-flex items-center justify-center px-4 py-2.5 rounded border border-outline-strong bg-surface-card text-on-surface font-label text-label-md">
                    {{ auth()->check() ? 'Dashboard' : 'Login Admin' }}
                </a>
            </nav>
        </div>
    </header>

    @if (session('status'))
        <div class="bg-primary-container text-on-primary-container border-b border-primary/20">
            <div class="max-w-[1240px] mx-auto px-4 md:px-6 py-3 text-body-sm">{{ session('status') }}</div>
        </div>
    @endif

    <main class="flex-1 min-w-0">
        @yield('content')
    </main>

    <footer class="bg-on-surface text-surface pt-12 pb-8 mt-auto">
        <div class="max-w-[1240px] mx-auto px-4 md:px-6">
            <div class="grid grid-cols-1 md:grid-cols-12 gap-8 pb-8 border-b border-outline/20">
                <div class="md:col-span-5 flex flex-col gap-4 min-w-0">
                    <div class="flex items-center gap-2">
                        <span class="w-10 h-10 rounded bg-primary text-on-primary flex items-center justify-center shrink-0">
                            <x-icon name="hospital" class="w-[22px] h-[22px]" />
                        </span>
                        <span class="flex flex-col min-w-0">
                            <span class="font-headline text-title-md text-on-primary block truncate">Akbid Bhakti Husada</span>
                            <span class="font-body text-body-sm text-outline-strong block">Akademi Kebidanan Bhakti Husada</span>
                        </span>
                    </div>
                    <p class="font-body text-body-sm text-outline-strong max-w-sm text-pretty">
                        Jl. Kesehatan Raya No. 48, Kec. Sukaraja, Jawa Barat 45112, Indonesia.
                    </p>
                    <div class="inline-flex items-center gap-2 self-start max-w-full px-3 py-1.5 rounded bg-primary-hover text-on-primary border border-primary">
                        <x-icon name="award" class="w-[18px] h-[18px]" />
                        <span class="font-label text-label-sm">Terakreditasi Baik Sekali — LAM-PTKes</span>
                    </div>
                </div>

                <div class="md:col-span-3 flex flex-col gap-3 min-w-0">
                    <h2 class="font-headline text-title-md text-on-primary">Tautan Cepat</h2>
                    <ul class="flex flex-col gap-2 font-body text-body-sm text-outline-strong">
                        <li><a href="{{ route('home') }}#profil" class="hover:text-on-primary transition-colors duration-150">Profil &amp; Sambutan</a></li>
                        <li><a href="{{ route('home') }}#program-studi" class="hover:text-on-primary transition-colors duration-150">Program Studi D3</a></li>
                        <li><a href="{{ route('posts.index') }}" class="hover:text-on-primary transition-colors duration-150">Berita</a></li>
                        <li><a href="{{ route('announcements.index') }}" class="hover:text-on-primary transition-colors duration-150">Pengumuman</a></li>
                        <li><a href="{{ route('community_services.index') }}" class="hover:text-on-primary transition-colors duration-150">Pengabdian Masyarakat</a></li>
                        <li><a href="{{ route('home') }}#fasilitas" class="hover:text-on-primary transition-colors duration-150">Fasilitas Kampus</a></li>
                        <li><a href="{{ auth()->check() ? route('admin.dashboard') : route('login') }}" class="hover:text-on-primary transition-colors duration-150">{{ auth()->check() ? 'Dashboard' : 'Login Admin' }}</a></li>
                    </ul>
                </div>

                <div class="md:col-span-4 flex flex-col gap-3 min-w-0">
                    <h2 class="font-headline text-title-md text-on-primary">Kontak Resmi</h2>
                    <ul class="flex flex-col gap-3 font-body text-body-sm text-outline-strong">
                        <li class="flex items-start gap-2 min-w-0">
                            <x-icon name="phone" class="w-[18px] h-[18px] text-primary-container mt-0.5" />
                            <span class="tabular-nums break-words">(0231) 482-910 / +62 812-3456-7890</span>
                        </li>
                        <li class="flex items-start gap-2 min-w-0">
                            <x-icon name="mail" class="w-[18px] h-[18px] text-primary-container mt-0.5" />
                            <span class="break-all">info@akbidbhaktihusada.ac.id</span>
                        </li>
                        <li class="flex items-start gap-2 min-w-0">
                            <x-icon name="clock" class="w-[18px] h-[18px] text-primary-container mt-0.5" />
                            <span>Senin – Jumat, 08.00 – 16.00 WIB</span>
                        </li>
                    </ul>
                </div>
            </div>

            <div class="pt-6 flex flex-col sm:flex-row items-center justify-between gap-2 font-body text-body-sm text-outline-strong text-center sm:text-left">
                <span>© 2026 Akademi Kebidanan Bhakti Husada. Seluruh hak cipta dilindungi.</span>
                <span>Portal Informasi Akademik &amp; Pengabdian Masyarakat</span>
            </div>
        </div>
    </footer>
</body>
</html>
