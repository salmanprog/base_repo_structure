@php
    $user = auth()->user();
    $initials = collect(explode(' ', $user?->name ?? 'A'))
        ->filter()
        ->take(2)
        ->map(fn ($part) => strtoupper(substr($part, 0, 1)))
        ->implode('');
    $avatarUrl = $user?->avatarUrl();
@endphp

<header class="aqua-header">
    <div class="aqua-header__left">
        <button type="button" class="aqua-menu-btn" data-aqua-menu aria-label="Toggle sidebar">
            <i class="fa-solid fa-bars"></i>
        </button>
        <div class="aqua-header__title">
            <strong>{{ $pageTitle ?? 'Admin Panel' }}</strong>
        </div>
    </div>

    <div class="aqua-header__right">
        <div class="aqua-profile" data-aqua-profile>
            <button type="button" class="aqua-profile__btn" data-profile-toggle>
                @if ($avatarUrl)
                    <span class="aqua-avatar aqua-avatar--image">
                        <img src="{{ $avatarUrl }}" alt="{{ $user?->name ?? 'Admin' }}">
                    </span>
                @else
                    <span class="aqua-avatar">{{ $initials ?: 'A' }}</span>
                @endif
                <span class="aqua-profile__meta">
                    <strong>{{ $user?->name ?? 'Admin' }}</strong>
                </span>
                <i class="fa-solid fa-chevron-down aqua-profile__caret"></i>
            </button>

            <div class="aqua-profile__menu">
                <a href="{{ route('profile.edit') }}">
                    <i class="fa-regular fa-user"></i> Profile
                </a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit">
                        <i class="fa-solid fa-arrow-right-from-bracket"></i> Log out
                    </button>
                </form>
            </div>
        </div>
    </div>
</header>
