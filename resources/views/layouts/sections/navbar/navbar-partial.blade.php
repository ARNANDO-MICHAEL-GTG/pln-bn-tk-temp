@php
    $navUser = \Illuminate\Support\Facades\Auth::user();
    $navName = trim((string) ($navUser->name ?? ''));
    $navRole = trim((string) ($navUser->role ?? ''));

    $navRoleLabel = match ($navRole) {
        'admin' => 'Admin',
        'user' => 'Karyawan',
        default => $navRole,
    };

    // Inisial avatar: huruf pertama kata pertama dan kata terakhir (satu kata: satu huruf)
    $navWords = preg_split('/\s+/u', $navName, -1, PREG_SPLIT_NO_EMPTY) ?: [];
    $navInitials = $navWords
        ? mb_strtoupper(mb_substr($navWords[0], 0, 1) . (count($navWords) > 1 ? mb_substr(end($navWords), 0, 1) : ''))
        : '?';
@endphp

<!-- Navbar Brand -->
@if(isset($navbarFull))
    <div class="navbar-brand app-brand demo d-none d-xl-flex py-0 me-4">
        <a href="{{ url('/dashboard') }}" class="app-brand-link gap-2">
            <span class="app-brand-text demo menu-text fw-bold text-heading">
                PLN BBN
            </span>
        </a>
    </div>
@endif

<!-- Menu Toggle -->
@if(!isset($navbarHideToggle))
    <div
        class="layout-menu-toggle navbar-nav align-items-xl-center me-4 me-xl-0 {{ isset($contentNavbar) ? ' d-xl-none ' : '' }}">
        <a class="nav-item nav-link px-0 me-xl-6" href="javascript:void(0)">
            <i class="icon-base bx bx-menu icon-md"></i>
        </a>
    </div>
@endif

<div class="navbar-nav-right d-flex align-items-center" id="navbar-collapse">

    {{-- Breadcrumb opsional: tampil hanya pada halaman yang mengisi @section('breadcrumb')
    dengan item <li class="breadcrumb-item">. Halaman lain tidak menampilkan apa pun di sisi kiri. --}}
        @if (!request()->is('dashboard'))
            @hasSection('breadcrumb')
                <nav aria-label="breadcrumb" class="d-none d-sm-block">
                    <ol class="breadcrumb mb-0">
                        <li class="breadcrumb-item">
                            <a href="{{ url('/dashboard') }}">Beranda</a>
                        </li>
                        @yield('breadcrumb')
                    </ol>
                </nav>
            @endif
        @endif

        {{-- Global Search: pegawai, content plan, list souvenir, operational souvenir --}}
        <div class="gs-wrap" id="globalSearchWrap" data-url="{{ route('global-search') }}"
            data-page="{{ request()->is('dashboard') ? 'all' : (request()->is('employee*') ? 'employee' : (request()->is('content_plan*') ? 'content_plan' : (request()->is('list_souvenir*') ? 'list_souvenir' : (request()->is('operationalsouvenir*') ? 'operational_souvenir' : 'none')))) }}">
            <button type="button" class="gs-toggle" id="globalSearchToggle" aria-label="Buka pencarian">
                <i class="icon-base bx bx-search icon-md"></i>
            </button>

            <div class="gs-input-group">
                <i class="icon-base bx bx-search icon-md"></i>
                <input type="search" class="gs-input" id="globalSearchInput" maxlength="100" placeholder="Cari"
                    aria-label="Pencarian global" autocomplete="off">
            </div>

            <div class="gs-panel" id="globalSearchPanel" hidden></div>
        </div>

        <ul class="navbar-nav flex-row align-items-center ms-auto">

            {{-- Notifikasi untuk Admin dan Karyawan --}}
            @if (in_array($navRole, ['admin', 'user']))
                <li class="nav-item me-3">
                    <button type="button" class="btn btn-icon position-relative" id="accountNotificationButton"
                        aria-label="Notifikasi" data-bs-toggle="modal" data-bs-target="#accountNotificationModal">

                        <i class="bx bx-bell fs-4"></i>

                        <span id="accountNotificationBadge"
                            class="badge bg-danger position-absolute top-0 start-100 translate-middle account-notification-badge"
                            hidden>
                            0
                        </span>
                    </button>
                </li>
            @endif

            <!-- User -->
            <li class="nav-item navbar-dropdown dropdown-user dropdown">

                <a class="nav-link dropdown-toggle hide-arrow p-0 d-flex align-items-center gap-3"
                    href="javascript:void(0);" data-bs-toggle="dropdown" aria-expanded="false"
                    aria-label="Menu pengguna {{ $navName }}">

                    <span class="d-none d-md-flex flex-column text-end lh-sm">
                        <span class="fw-medium text-heading text-truncate"
                            style="max-width: 14rem;">{{ $navName }}</span>
                        @if ($navRoleLabel !== '')
                            <small class="text-body">
                                {{ $navRoleLabel }}
                            </small>
                        @endif
                    </span>

                    <span class="avatar">
                        <span class="avatar-initial rounded-circle bg-label-primary">{{ $navInitials }}</span>
                    </span>

                </a>

                <ul class="dropdown-menu dropdown-menu-end">

                    <!-- Identitas pengguna (bukan tautan) -->
                    <li>
                        <div class="dropdown-item-text d-flex align-items-center gap-3 py-2">

                            <span class="avatar flex-shrink-0">
                                <span class="avatar-initial rounded-circle bg-label-primary">{{ $navInitials }}</span>
                            </span>

                            <div>
                                <h6 class="mb-0">{{ $navName }}</h6>

                                @if ($navRoleLabel !== '')
                                    <small class="text-body">{{ $navRoleLabel }}</small>
                                @endif
                            </div>

                        </div>
                    </li>

                    <li>
                        <div class="dropdown-divider my-1"></div>
                    </li>

                    {{-- "My Profile" disembunyikan sementara karena halaman profil belum tersedia.
                    Route 'pages-account-settings-account' tidak diubah. --}}

                    {{-- Manajemen Akun Admin: khusus Admin --}}
                    @if ($navRole === 'admin')
                        <li>
                            <a class="dropdown-item" href="{{ route('admin.management.index') }}">
                                <i class="icon-base bx bx-group icon-md me-3"></i>
                                <span>Manajemen Akun Admin</span>
                            </a>
                        </li>

                        <li>
                            <div class="dropdown-divider my-1"></div>
                        </li>
                    @endif

                    <!-- Logout -->
                    <li>
                        <form action="{{ route('auth-logout') }}" method="POST">
                            @csrf

                            <button type="submit" class="dropdown-item">
                                <i class="icon-base bx bx-power-off icon-md me-3"></i>
                                <span>Keluar</span>
                            </button>
                        </form>
                    </li>

                </ul>
            </li>
            <!-- /User -->

        </ul>
</div>