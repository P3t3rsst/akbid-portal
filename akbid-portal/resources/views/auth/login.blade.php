<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login Admin — Akademi Kebidanan Bhakti Husada</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-surface text-on-surface font-body antialiased min-h-screen flex flex-col justify-between">
    <header class="max-w-[1240px] w-full mx-auto px-4 md:px-6 pt-6 flex items-center justify-between">
        <a href="{{ route('home') }}" class="inline-flex items-center gap-1.5 font-label text-label-md text-on-surface-muted hover:text-primary transition-colors duration-150">
            <x-icon name="arrow-left" class="w-[18px] h-[18px]" />
            <span>Kembali ke Beranda</span>
        </a>
    </header>

    <main class="flex-1 flex items-center justify-center px-4 py-8">
        <div class="w-full max-w-md bg-surface-card border border-outline rounded-2xl p-6 md:p-8 shadow-sm flex flex-col gap-6">
            <div class="flex flex-col items-center text-center gap-3">
                <div class="w-12 h-12 rounded-lg bg-primary text-on-primary flex items-center justify-center">
                    <x-icon name="hospital" class="w-6 h-6" />
                </div>
                <div>
                    <h1 class="font-headline text-headline-md text-on-surface">Login Admin Portal</h1>
                    <p class="font-body text-body-sm text-on-surface-muted mt-1">
                        Akademi Kebidanan Bhakti Husada
                    </p>
                </div>
            </div>

            @if ($errors->any())
                <div role="alert" class="rounded-lg border border-error/30 bg-error-container text-on-error-container px-4 py-3 text-body-sm">
                    {{ $errors->first() }}
                </div>
            @endif

            <form action="{{ route('login.store') }}" method="POST" class="flex flex-col gap-4" x-data="{ showPassword: false }">
                @csrf

                <label class="flex flex-col gap-1.5">
                    <span class="font-label text-label-md text-on-surface">Email Institusi</span>
                    <div class="relative flex items-center">
                        <span class="absolute left-3 text-on-surface-muted pointer-events-none">
                            <x-icon name="mail" class="w-5 h-5" />
                        </span>
                        <input
                            type="email"
                            name="email"
                            value="{{ old('email') }}"
                            required
                            autofocus
                            autocomplete="email"
                            inputmode="email"
                            placeholder="admin@akbidbhaktihusada.ac.id"
                            class="w-full rounded-lg border border-outline-strong bg-surface-card pl-10 pr-4 py-2.5 font-body text-body-md text-on-surface placeholder:text-on-surface-muted focus:border-primary focus:ring-2 focus:ring-primary/20 focus:outline-none transition-colors duration-150"
                        >
                    </div>
                    @error('email')
                        <span class="font-body text-label-sm text-error">{{ $message }}</span>
                    @enderror
                </label>

                <label class="flex flex-col gap-1.5">
                    <span class="font-label text-label-md text-on-surface">Kata Sandi</span>
                    <div class="relative flex items-center">
                        <span class="absolute left-3 text-on-surface-muted pointer-events-none">
                            <x-icon name="lock" class="w-5 h-5" />
                        </span>
                        <input
                            id="admin-password"
                            name="password"
                            :type="showPassword ? 'text' : 'password'"
                            type="password"
                            required
                            autocomplete="current-password"
                            placeholder="Masukkan kata sandi"
                            class="w-full rounded-lg border border-outline-strong bg-surface-card pl-10 pr-11 py-2.5 font-body text-body-md text-on-surface placeholder:text-on-surface-muted focus:border-primary focus:ring-2 focus:ring-primary/20 focus:outline-none transition-colors duration-150"
                        >
                        <button
                            type="button"
                            @click="showPassword = !showPassword"
                            :aria-label="showPassword ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi'"
                            aria-label="Tampilkan kata sandi"
                            class="absolute right-2.5 p-1 rounded text-on-surface-muted hover:text-on-surface focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary cursor-pointer"
                        >
                            <x-icon name="visibility" x-show="!showPassword" class="w-5 h-5" />
                            <x-icon name="visibility-off" x-show="showPassword" x-cloak class="w-5 h-5" />
                        </button>
                    </div>
                    @error('password')
                        <span class="font-body text-label-sm text-error">{{ $message }}</span>
                    @enderror
                </label>

                <div class="flex items-center justify-between gap-2">
                    <label class="inline-flex items-center gap-2 cursor-pointer">
                        <input type="checkbox" name="remember" value="1" @checked(old('remember')) class="rounded border-outline-strong text-primary focus:ring-primary">
                        <span class="font-body text-body-sm text-on-surface-muted">Ingat perangkat ini</span>
                    </label>
                </div>

                <button
                    type="submit"
                    class="mt-1 w-full inline-flex items-center justify-center gap-2 px-6 py-3 rounded-lg bg-primary text-on-primary font-label text-label-lg hover:bg-primary-hover focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary focus-visible:ring-offset-2 transition-colors duration-150 cursor-pointer"
                >
                    Masuk ke Portal
                </button>
            </form>

            <div class="pt-4 border-t border-outline text-center">
                <p class="font-body text-body-sm text-on-surface-muted">
                    Akses khusus pengelola konten berita, pengumuman, dan kegiatan LPPM Akbid Bhakti Husada.
                </p>
            </div>
        </div>
    </main>

    <footer class="py-6 px-4 text-center font-body text-body-sm text-on-surface-muted">
        © 2026 Akademi Kebidanan Bhakti Husada. Terakreditasi Baik Sekali — LAM-PTKes.
    </footer>
</body>
</html>
