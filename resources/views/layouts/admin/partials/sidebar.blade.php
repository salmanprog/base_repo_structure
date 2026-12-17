@php
    $modules = dynamic_sidebar();
    $siteSetting = \App\Models\SiteSetting::current();
    $siteLogo = $siteSetting->logoUrl();
@endphp

<aside class="aqua-sidebar" aria-label="Admin navigation">
    <a href="{{ Route::has('admin.dashboard') ? route('admin.dashboard') : url('/admin') }}" class="aqua-sidebar__brand">
        @if ($siteLogo)
            <span class="aqua-sidebar__mark aqua-sidebar__mark--logo">
                <img src="{{ $siteLogo }}" alt="{{ config('app.name', 'Admin') }}">
            </span>
        @else
            <span class="aqua-sidebar__mark">
                <i class="fa-solid fa-droplet"></i>
            </span>
        @endif
        <span class="aqua-sidebar__brand-text">
            <strong>{{ config('app.name', 'Admin') }}</strong>
            <span>Control Panel</span>
        </span>
    </a>

    <nav class="aqua-sidebar__nav">
        <ul>
            @forelse ($modules as $module)
                @php
                    $hasChildren = $module->children && $module->children->count() > 0;
                    $moduleUrl = $hasChildren
                        ? '#'
                        : (Route::has($module->route_name) ? route($module->route_name) : '#');
                    $isActive = false;
                    if (! $hasChildren && Route::has($module->route_name)) {
                        if (str_ends_with($module->route_name, '.index')) {
                            $group = substr($module->route_name, 0, -strlen('.index'));
                            $isActive = request()->routeIs($group.'.*');
                        } else {
                            $isActive = request()->routeIs($module->route_name, $module->route_name.'.*');
                        }
                    }
                    $childActive = $hasChildren && $module->children->contains(function ($child) {
                        if (! Route::has($child->route_name)) {
                            return false;
                        }
                        if (str_ends_with($child->route_name, '.index')) {
                            $group = substr($child->route_name, 0, -strlen('.index'));

                            return request()->routeIs($group.'.*');
                        }

                        return request()->routeIs($child->route_name, $child->route_name.'.*');
                    });
                @endphp

                <li class="aqua-nav-item {{ $childActive ? 'is-open' : '' }}">
                    <a
                        href="{{ $moduleUrl }}"
                        class="aqua-nav-link {{ $isActive || $childActive ? 'is-active' : '' }}"
                        @if ($hasChildren) data-nav-toggle @endif
                    >
                        <i class="{{ $module->icon }}"></i>
                        <span>{{ $module->name }}</span>
                        @if ($hasChildren)
                            <i class="fa-solid fa-chevron-right aqua-nav-caret"></i>
                        @endif
                    </a>

                    @if ($hasChildren)
                        <ul class="aqua-nav-sub">
                            @foreach ($module->children as $child)
                                @php
                                    $childUrl = Route::has($child->route_name) ? route($child->route_name) : '#';
                                    $isChildActive = false;
                                    if (Route::has($child->route_name)) {
                                        if (str_ends_with($child->route_name, '.index')) {
                                            $childGroup = substr($child->route_name, 0, -strlen('.index'));
                                            $isChildActive = request()->routeIs($childGroup.'.*');
                                        } else {
                                            $isChildActive = request()->routeIs($child->route_name, $child->route_name.'.*');
                                        }
                                    }
                                @endphp
                                <li>
                                    <a href="{{ $childUrl }}" class="{{ $isChildActive ? 'is-active' : '' }}">
                                        {{ $child->name }}
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    @endif
                </li>
            @empty
                <li class="aqua-nav-item">
                    <a href="{{ Route::has('admin.dashboard') ? route('admin.dashboard') : url('/admin') }}" class="aqua-nav-link is-active">
                        <i class="fa-regular fa-house"></i>
                        <span>Dashboard</span>
                    </a>
                </li>
            @endforelse
        </ul>
    </nav>

</aside>
