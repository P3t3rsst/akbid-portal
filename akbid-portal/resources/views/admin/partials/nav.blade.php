@php
    $adminNav = [
        ['label' => 'Dashboard', 'route' => 'admin.dashboard', 'active' => request()->routeIs('admin.dashboard')],
        ['label' => 'Pengabdian Masyarakat', 'route' => 'admin.community_services.index', 'active' => request()->routeIs('admin.community_services.*')],
        ['label' => 'Berita & Pengumuman', 'route' => 'admin.posts.index', 'active' => request()->routeIs('admin.posts.*')],
        ['label' => 'Program Studi', 'route' => 'admin.study_programs.index', 'active' => request()->routeIs('admin.study_programs.*')],
        ['label' => 'Fasilitas', 'route' => 'admin.facilities.index', 'active' => request()->routeIs('admin.facilities.*')],
    ];

    if (auth()->user()?->isAdmin()) {
        $adminNav[] = ['label' => 'Pengguna', 'route' => 'admin.users.index', 'active' => request()->routeIs('admin.users.*')];
    }
@endphp

<nav aria-label="Menu Pengelolaan Admin" class="flex flex-wrap items-center gap-2 pb-2">
    @foreach ($adminNav as $item)
        <a
            href="{{ route($item['route']) }}"
            @class([
                'px-3.5 py-2 rounded-lg font-label text-label-sm border transition-colors duration-150 whitespace-nowrap',
                'bg-primary text-on-primary border-primary' => $item['active'],
                'bg-surface-card text-on-surface-muted border-outline hover:border-primary hover:text-primary' => ! $item['active'],
            ])
            @if ($item['active']) aria-current="page" @endif
        >
            {{ $item['label'] }}
        </a>
    @endforeach
</nav>
