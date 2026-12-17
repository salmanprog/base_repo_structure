@php
    $avatarUrl = $user->avatarUrl();
    $initials = collect(explode(' ', $user->name ?? 'A'))
        ->filter()
        ->take(2)
        ->map(fn ($part) => strtoupper(substr($part, 0, 1)))
        ->implode('') ?: 'A';
@endphp

<div class="aqua-flash" id="profile-alert" hidden></div>

<form id="send-verification" method="post" action="{{ route('verification.send') }}">
    @csrf
</form>

<form id="profile-info-form" method="post" action="{{ route('profile.update') }}" enctype="multipart/form-data" novalidate>
    @csrf
    @method('patch')

    <div class="aqua-avatar-upload" data-has-avatar="{{ $avatarUrl ? '1' : '0' }}" data-initials="{{ $initials }}">
        <div class="aqua-avatar-upload__media">
            <div class="aqua-avatar-upload__preview" id="avatar-preview">
                @if ($avatarUrl)
                    <img src="{{ $avatarUrl }}" alt="{{ $user->name }}" id="avatar-preview-img">
                @else
                    <span class="aqua-avatar-upload__initials" id="avatar-preview-initials">{{ $initials }}</span>
                @endif
            </div>
            <button
                type="button"
                class="btn-aqua-outline tank-btn-danger aqua-avatar-upload__btn aqua-avatar-upload__delete"
                id="avatar-delete-btn"
                data-url="{{ route('profile.avatar.destroy') }}"
                @if (! $avatarUrl) hidden @endif
            >
                <i class="fa-solid fa-trash"></i> Delete avatar
            </button>
        </div>
        <div class="aqua-avatar-upload__meta">
            <label for="avatar" class="btn-aqua-outline aqua-avatar-upload__btn">
                <i class="fa-solid fa-camera"></i> Upload avatar
            </label>
            <input
                id="avatar"
                type="file"
                name="avatar"
                class="aqua-avatar-upload__input"
                accept=".jpg,.jpeg,.png,.webp,.gif,image/png,image/jpeg,image/jpg,image/webp,image/gif"
                tabindex="-1"
            >
            <p class="aqua-field-hint">JPG, PNG, WEBP or GIF · max 2MB</p>
            <p class="aqua-field-error" data-error="avatar" hidden></p>
        </div>
    </div>

    <div class="aqua-form-grid">
        <div class="aqua-field aqua-field--full">
            <label for="name">Name <span>*</span></label>
            <input
                id="name"
                type="text"
                name="name"
                value="{{ old('name', $user->name) }}"
                class="aqua-input"
                required
                autofocus
                autocomplete="name"
            >
            <p class="aqua-field-error" data-error="name" hidden></p>
        </div>

        <div class="aqua-field">
            <label for="email">Email <span>*</span></label>
            <input
                id="email"
                type="email"
                name="email"
                value="{{ old('email', $user->email) }}"
                class="aqua-input"
                required
                autocomplete="username"
            >
            <p class="aqua-field-error" data-error="email" hidden></p>

            @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
                <p class="aqua-field-hint">
                    Your email address is unverified.
                    <button form="send-verification" type="submit" class="btn-aqua-outline" style="margin-left:8px;padding:4px 10px;font-size:0.8rem">
                        Resend verification email
                    </button>
                </p>
            @endif
        </div>

        <div class="aqua-field">
            <label for="phone">Phone</label>
            <input
                id="phone"
                type="text"
                name="phone"
                value="{{ old('phone', $user->phone) }}"
                class="aqua-input"
                placeholder="(000) 000-0000"
                autocomplete="tel"
                inputmode="tel"
            >
            <p class="aqua-field-error" data-error="phone" hidden></p>
        </div>
    </div>

    <div class="aqua-form-actions" style="justify-content:flex-end">
        <button type="submit" class="btn-aqua" id="profile-info-btn">
            <span class="btn-label">Save</span>
            <span class="btn-loading" hidden>
                <i class="fa-solid fa-circle-notch fa-spin"></i> Saving…
            </span>
        </button>
    </div>
</form>
