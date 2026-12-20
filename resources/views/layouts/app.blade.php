@php
    $user = auth()->user();
    $sideClass = $user->isCoordinator() ? $user->classesCoordinated()->first() : null;
    $switcherClasses = $switcherClasses ?? collect();
    $canSwitch = $switcherClasses->isNotEmpty() && ($user->isAdmin() || $switcherClasses->count() > 1);
    $currentClassId = optional(request()->route('classRoom'))->id;
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
    <meta name="theme-color" content="#071913">
    <title>@yield('title', 'Dashboard') · KorlasSync</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('assets/css/app.css') }}">
    <script defer src="{{ asset('assets/js/app.js') }}"></script>
</head>
<body class="app-body">
<a class="skip-link" href="#main">Lewati ke konten</a>

<div class="app-shell">
    <aside class="sidebar" id="sidebar" aria-label="Navigasi utama">
        <a href="{{ route('dashboard') }}" class="brand">
            <span class="brand-mark">K</span>
            <span class="brand-text">
                <span class="brand-name">KorlasSync</span>
                <span class="brand-tag">Ruang kelas terpadu</span>
            </span>
        </a>

        <nav class="side-nav">
            <span class="side-label side-dup">Utama</span>
            <a href="{{ route('dashboard') }}" class="side-link side-dup {{ request()->routeIs('dashboard') ? 'is-active' : '' }}">
                <x-icon name="grid" :size="18" />
                <span>Dashboard</span>
            </a>

            <span class="side-label side-dup">Ruang kelas</span>
            @if(! $user->isParent())
                <a href="{{ route('cash.index') }}" class="side-link side-dup {{ request()->routeIs('cash.*') || request()->routeIs('dues.*') || request()->routeIs('payments.*') ? 'is-active' : '' }}">
                    <x-icon name="wallet" :size="18" />
                    <span>Kas kelas</span>
                </a>
            @endif
            <a href="{{ route('agenda.index') }}" class="side-link side-dup {{ request()->routeIs('agenda.*') ? 'is-active' : '' }}">
                <x-icon name="calendar" :size="18" />
                <span>Agenda</span>
            </a>
            <a href="{{ route('announcements.index') }}" class="side-link side-dup {{ request()->routeIs('announcements.*') ? 'is-active' : '' }}">
                <x-icon name="bell" :size="18" />
                <span>Pemberitahuan</span>
                @if(($notificationCount ?? 0) > 0)
                    <span class="side-badge">{{ $notificationCount }}</span>
                @endif
            </a>

            @if($user->isAdmin())
                <span class="side-label">Administrasi</span>
                <a href="{{ route('classes.index') }}" class="side-link {{ request()->routeIs('classes.*') ? 'is-active' : '' }}">
                    <x-icon name="school" :size="18" />
                    <span>Kelas & siswa</span>
                </a>
                <a href="{{ route('users.index') }}" class="side-link {{ request()->routeIs('users.*') ? 'is-active' : '' }}">
                    <x-icon name="users" :size="18" />
                    <span>Pengguna</span>
                </a>
            @endif

            @if($sideClass)
                <span class="side-label">Kelas saya</span>
                <a href="{{ route('classes.show', $sideClass) }}" class="side-class-card {{ request()->routeIs('classes.show') ? 'is-active' : '' }}">
                    <span class="side-class-icon"><x-icon name="school" :size="17" /></span>
                    <span class="side-class-meta">
                        <strong>{{ $sideClass->name }}</strong>
                        <small>{{ $sideClass->academic_year }}</small>
                    </span>
                    <x-icon name="chevron-right" :size="15" />
                </a>
            @endif
        </nav>

        <div class="side-foot">
            <a href="{{ route('profile.edit') }}" class="side-user {{ request()->routeIs('profile.*') ? 'is-active' : '' }}">
                <x-avatar :name="$user->name" size="sm" />
                <span class="side-user-meta">
                    <strong>{{ $user->name }}</strong>
                    <small>{{ $user->roleLabel() }}</small>
                </span>
                <x-icon name="settings" :size="16" />
            </a>
            <form method="POST" action="{{ route('logout') }}" class="side-logout">
                @csrf
                <button type="submit">
                    <x-icon name="logout" :size="16" />
                    <span>Keluar akun</span>
                </button>
            </form>
        </div>
    </aside>

    <div class="sidebar-backdrop" data-sidebar-close></div>

    <nav class="bottom-nav" aria-label="Navigasi cepat">
        <a href="{{ route('dashboard') }}" class="bn-item {{ request()->routeIs('dashboard') ? 'is-active' : '' }}" @if(request()->routeIs('dashboard')) aria-current="page" @endif>
            <x-icon name="grid" :size="21" />
            <span>Beranda</span>
        </a>
        @if(! $user->isParent())
            <a href="{{ route('cash.index') }}" class="bn-item {{ request()->routeIs('cash.*') || request()->routeIs('dues.*') || request()->routeIs('payments.*') ? 'is-active' : '' }}">
                <x-icon name="wallet" :size="21" />
                <span>Kas</span>
            </a>
        @endif
        <a href="{{ route('agenda.index') }}" class="bn-item {{ request()->routeIs('agenda.*') ? 'is-active' : '' }}">
            <x-icon name="calendar" :size="21" />
            <span>Agenda</span>
        </a>
        <a href="{{ route('announcements.index') }}" class="bn-item {{ request()->routeIs('announcements.*') ? 'is-active' : '' }}">
            <span class="bn-icon">
                <x-icon name="bell" :size="21" />
                @if(($notificationCount ?? 0) > 0)
                    <i class="bn-dot">{{ $notificationCount > 9 ? '9+' : $notificationCount }}</i>
                @endif
            </span>
            <span>Info</span>
        </a>
        <button type="button" class="bn-item" data-sidebar-toggle aria-label="Buka menu lengkap">
            <x-icon name="menu" :size="21" />
            <span>Menu</span>
        </button>
    </nav>

    @if($canSwitch)
        <div class="sheet-backdrop" data-sheet-close></div>
        <div class="sheet" id="class-sheet" role="dialog" aria-modal="true" aria-labelledby="class-sheet-title" aria-hidden="true" tabindex="-1">
            <div class="sheet-grab" aria-hidden="true"></div>
            <div class="sheet-head">
                <h2 class="sheet-title" id="class-sheet-title">Pilih kelas</h2>
                <button type="button" class="icon-btn" data-sheet-close aria-label="Tutup">
                    <x-icon name="x" :size="18" />
                </button>
            </div>
            @if($switcherClasses->count() > 5)
                <label class="sheet-search">
                    <x-icon name="search" :size="15" />
                    <input type="search" class="input" placeholder="Cari kelas..." aria-label="Cari kelas" data-sheet-filter autocomplete="off">
                </label>
            @endif
            <div class="sheet-list">
                @foreach($switcherClasses as $switchClass)
                    <a href="{{ route('classes.show', $switchClass) }}" class="sheet-item {{ $currentClassId === $switchClass->id ? 'is-current' : '' }}" data-filter-item data-filter-text="{{ \Illuminate\Support\Str::lower($switchClass->name.' '.$switchClass->academic_year.' '.($switchClass->coordinator?->name ?? '')) }}">
                        <span class="tile tone-{{ $switchClass->id % 6 }}">{{ \Illuminate\Support\Str::of($switchClass->name)->afterLast(' ')->upper()->limit(3, '') }}</span>
                        <span class="sheet-item-meta">
                            <strong>{{ $switchClass->name }}</strong>
                            <small>{{ $switchClass->students_count }} siswa · {{ $switchClass->coordinator?->name ?? 'Belum ada koordinator' }}</small>
                        </span>
                        @if($currentClassId === $switchClass->id)
                            <x-icon name="check" :size="16" />
                        @else
                            <x-icon name="chevron-right" :size="15" />
                        @endif
                    </a>
                @endforeach
                <p class="sheet-empty" data-filter-empty hidden>Kelas tidak ditemukan.</p>
            </div>
            @if($user->isAdmin())
                <a href="{{ route('classes.index') }}" class="btn btn-outline sheet-all">Kelola semua kelas</a>
            @endif
        </div>
    @endif

    <div class="app-main">
        <header class="topbar">
            <div class="topbar-left">
                <button type="button" class="icon-btn menu-btn" data-sidebar-toggle aria-label="Buka menu navigasi">
                    <x-icon name="menu" :size="19" />
                </button>
                <div class="crumbs">
                    <span>Ruang kerja</span>
                    <span class="crumb-sep">/</span>
                    <strong>@yield('title', 'Dashboard')</strong>
                </div>
            </div>
            <div class="topbar-right">
                <span class="date-chip">
                    <x-icon name="calendar" :size="15" />
                    {{ now()->translatedFormat('d M Y') }}
                </span>
                @if($canSwitch)
                    <button type="button" class="icon-btn class-switch-btn" data-sheet-open aria-haspopup="dialog" aria-controls="class-sheet" aria-label="Pilih kelas">
                        <x-icon name="school" :size="18" />
                    </button>
                @endif
                <a href="{{ route('announcements.index') }}" class="icon-btn {{ ($notificationCount ?? 0) > 0 ? 'has-dot' : '' }}" aria-label="Pemberitahuan terbaru">
                    <x-icon name="bell" :size="18" />
                    @if(($notificationCount ?? 0) > 0)
                        <span class="dot">{{ $notificationCount > 9 ? '9+' : $notificationCount }}</span>
                    @endif
                </a>
                <a href="{{ route('profile.edit') }}" class="user-chip">
                    <x-avatar :name="$user->name" size="sm" />
                    <span class="user-chip-meta">
                        <strong>{{ $user->name }}</strong>
                        <small>{{ $user->roleLabel() }}</small>
                    </span>
                </a>
            </div>
        </header>

        <main id="main" class="page">
            @include('partials.flash')
            @yield('content')
        </main>

        <footer class="app-footer">
            <span>KorlasSync © {{ now()->year }} · Ruang kolaborasi kelas</span>
            <span class="footer-dot"></span>
            <span>Transparan, tertata, terhubung.</span>
        </footer>
    </div>
</div>

@stack('scripts')
</body>
</html>
