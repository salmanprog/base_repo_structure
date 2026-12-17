<!DOCTYPE html>
<html lang="en">
<head>
    @include('layouts.admin.partials.head')
</head>
<body class="aqua-admin">
    <div class="aqua-loader" aria-hidden="true">
        <div class="aqua-loader__scene">
            <div class="aqua-loader__spinner" role="status">
                <span class="aqua-loader__ring aqua-loader__ring--outer"></span>
                <span class="aqua-loader__ring aqua-loader__ring--inner"></span>
                <span class="aqua-loader__core"></span>
            </div>
            <p class="aqua-loader__text">Loading…</p>
        </div>
    </div>

    <div class="aqua-ambient" aria-hidden="true">
        <div class="aqua-ambient__glow aqua-ambient__glow--1"></div>
        <div class="aqua-ambient__glow aqua-ambient__glow--2"></div>
        <div class="aqua-ambient__glow aqua-ambient__glow--3"></div>
        <div class="aqua-ambient__mark"></div>
    </div>

    <div class="aqua-overlay" data-aqua-overlay></div>

    <div class="aqua-shell">
        @include('layouts.admin.partials.sidebar')

        <div class="aqua-main">
            @include('layouts.admin.partials.header')

            <main class="aqua-content">
                @include('layouts.admin.partials.bread_crumbs')
                @yield('content')
            </main>
        </div>
    </div>

    @include('layouts.admin.partials.crm_modal')
    @stack('modals')
    @include('layouts.admin.partials.scripts')
</body>
</html>
