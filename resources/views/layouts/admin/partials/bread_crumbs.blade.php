@php
    $crumbs = $breadcrumbs ?? ['Admin'];
    $isListing = request()->routeIs('admin.*.index');
    $isDashboard = request()->routeIs('admin.dashboard');
@endphp

@unless ($isListing || $isDashboard)
    <div class="aqua-crumbs">
        <div class="aqua-crumbs__trail">
            <a href="{{ Route::has('admin.dashboard') ? route('admin.dashboard') : url('/admin') }}">
                Home
            </a>
            @foreach ($crumbs as $crumb)
                <i class="fa-solid fa-chevron-right"></i>
                <span>{{ $crumb }}</span>
            @endforeach
        </div>
    </div>
@endunless
