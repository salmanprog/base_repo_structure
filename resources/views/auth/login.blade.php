<x-guest-layout>
    <div class="portal-card__intro">
        <h2>Welcome back</h2>
        <p>Enter your credentials to open the admin control panel.</p>
    </div>

    <div class="portal-alert" id="portal-alert" hidden></div>

    <form id="portal-login-form" method="POST" action="{{ route('login') }}" novalidate>
        @csrf

        <div class="portal-field">
            <label for="email">{{ __('Email') }}</label>
            <input
                id="email"
                type="text"
                name="email"
                value="{{ old('email') }}"
                inputmode="email"
                autocomplete="username"
                autofocus
                placeholder="you@company.com"
            >
            <p class="portal-error" data-error="email" hidden></p>
        </div>

        <div class="portal-field">
            <label for="password">{{ __('Password') }}</label>
            <div class="portal-password">
                <input
                    id="password"
                    type="password"
                    name="password"
                    autocomplete="current-password"
                    placeholder="Enter your password"
                >
                <button
                    type="button"
                    class="portal-password__toggle"
                    id="password-toggle"
                    aria-label="Show password"
                    aria-pressed="false"
                    title="Show password"
                >
                    <i class="fa-solid fa-eye" id="password-toggle-icon"></i>
                </button>
            </div>
            <p class="portal-error" data-error="password" hidden></p>
        </div>

        <div class="portal-row">
            <label for="remember_me" class="portal-check">
                <input id="remember_me" type="checkbox" name="remember">
                <span>{{ __('Remember me') }}</span>
            </label>
        </div>

        <button type="submit" class="portal-btn" id="portal-login-btn">
            <span class="portal-btn__label">{{ __('Sign in to portal') }}</span>
            <span class="portal-btn__loading" hidden>
                <i class="fa-solid fa-circle-notch fa-spin"></i>
                Signing in…
            </span>
        </button>
    </form>
</x-guest-layout>
