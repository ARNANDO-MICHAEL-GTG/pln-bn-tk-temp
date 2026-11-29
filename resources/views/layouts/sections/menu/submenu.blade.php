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

<ul class="menu-sub">

  @if (isset($menu))

    @foreach ($menu as $submenu)

      @php
        $isCurrentMenu = isset($submenu->url)
          && $matchesMenuUrl($submenu->url);

        $hasCurrentChild = isset($submenu->submenu)
          && $hasActiveChild($submenu->submenu);

        $activeClass = $hasCurrentChild
          ? 'active open'
          : ($isCurrentMenu ? 'active' : '');
      @endphp

      <li class="menu-item {{ $activeClass }}">

        <a href="{{ isset($submenu->url) ? url($submenu->url) : 'javascript:void(0);' }}"
          class="{{ isset($submenu->submenu) ? 'menu-link menu-toggle' : 'menu-link' }}" @if (isset($submenu->target) && !empty($submenu->target)) target="_blank" @endif>

          @isset($submenu->icon)
            <i class="{{ $submenu->icon }}"></i>
          @endisset

          <div>{{ isset($submenu->name) ? __($submenu->name) : '' }}</div>

          @isset($submenu->badge)
            <div class="badge rounded-pill bg-{{ $submenu->badge[0] }} text-uppercase ms-auto">
              {{ $submenu->badge[1] }}
            </div>
          @endisset

        </a>

        @if (isset($submenu->submenu))
          @include('layouts.sections.menu.submenu', [
            'menu' => $submenu->submenu
          ])
        @endif

      </li>

    @endforeach

  @endif

</ul>