@php
    $matchesMenuUrl = function ($url) {
        if (empty($url)) {
            return false;
        }

        $path = trim((string) parse_url($url, PHP_URL_PATH), '/');

        if ($path === '') {
            return false;
        }

        return request()->is($path) || request()->is($path . '/*');
    };

    $hasActiveChild = function ($items) use (&$hasActiveChild, $matchesMenuUrl) {
        foreach ($items as $item) {
            if (isset($item->url) && $matchesMenuUrl($item->url)) {
                return true;
            }

            if (isset($item->submenu) && $hasActiveChild($item->submenu)) {
                return true;
            }
        }

        return false;
    };
@endphp

<aside id="layout-menu" class="layout-menu menu-vertical menu bg-menu-theme">

    <!-- Navbar Brand -->
    <div class="app-brand demo">
        <a href="{{ url('/dashboard') }}" class="app-brand-link">
            <img src="{{ asset('assets/img/branding/logo-pln-symbol.jpg') }}" alt="Logo PLN"
                style="width: 38px; height: 38px; object-fit: contain;">

            <span class="app-brand-text demo menu-text fw-bold ms-2">
                PLN BBN
            </span>
        </a>

        <a href="javascript:void(0);" class="layout-menu-toggle menu-link text-large ms-auto d-block d-xl-none">
            <i class="icon-base bx bx-chevron-left icon-sm d-flex align-items-center justify-content-center"></i>
        </a>
    </div>

    <div class="menu-divider mt-0"></div>
    <div class="menu-inner-shadow"></div>

    <ul class="menu-inner py-1">

        @foreach ($menuData[0]->menu as $menu)

            @if (isset($menu->menuHeader))

                <li class="menu-header small text-uppercase">
                    <span class="menu-header-text">{{ __($menu->menuHeader) }}</span>
                </li>

            @else

                @php
                    $isCurrentMenu = isset($menu->url)
                        && $matchesMenuUrl($menu->url);

                    $hasCurrentChild = isset($menu->submenu)
                        && $hasActiveChild($menu->submenu);

                    $activeClass = $hasCurrentChild
                        ? 'active open'
                        : ($isCurrentMenu ? 'active' : '');
                @endphp

                <li class="menu-item {{ $activeClass }}">

                    <a href="{{ isset($menu->url) ? url($menu->url) : 'javascript:void(0);' }}"
                        class="{{ isset($menu->submenu) ? 'menu-link menu-toggle' : 'menu-link' }}" @if (isset($menu->target) && !empty($menu->target)) target="_blank" @endif>

                        @isset($menu->icon)
                            <i class="{{ $menu->icon }}"></i>
                        @endisset

                        <div>{{ isset($menu->name) ? __($menu->name) : '' }}</div>

                        @isset($menu->badge)
                            <div class="badge rounded-pill bg-{{ $menu->badge[0] }} text-uppercase ms-auto">
                                {{ $menu->badge[1] }}
                            </div>
                        @endisset

                    </a>

                    @isset($menu->submenu)
                        @include('layouts.sections.menu.submenu', [
                            'menu' => $menu->submenu
                        ])
                    @endisset

                </li>

            @endif

        @endforeach

    </ul>

</aside>