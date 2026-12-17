<div class="aqua-flash" id="password-alert" hidden></div>

<form id="profile-password-form" method="post" action="{{ route('password.update') }}" novalidate>
    @csrf
    @method('put')

    <div class="aqua-form-grid">
        <div class="aqua-field aqua-field--full">
            <label for="update_password_current_password">Current password <span>*</span></label>
            <input
                id="update_password_current_password"
                type="password"
                name="current_password"
                class="aqua-input"
                autocomplete="current-password"
            >
            <p class="aqua-field-error" data-error="current_password" hidden></p>
        </div>

        <div class="aqua-field aqua-field--full">
            <label for="update_password_password">New password <span>*</span></label>
            <input
                id="update_password_password"
                type="password"
                name="password"
                class="aqua-input"
                autocomplete="new-password"
            >
            <p class="aqua-field-error" data-error="password" hidden></p>
        </div>

        <div class="aqua-field aqua-field--full">
            <label for="update_password_password_confirmation">Confirm password <span>*</span></label>
            <input
                id="update_password_password_confirmation"
                type="password"
                name="password_confirmation"
                class="aqua-input"
                autocomplete="new-password"
            >
            <p class="aqua-field-error" data-error="password_confirmation" hidden></p>
        </div>
    </div>

    <div class="aqua-form-actions" style="justify-content:flex-end">
        <button type="submit" class="btn-aqua" id="profile-password-btn">
            <span class="btn-label">Save</span>
            <span class="btn-loading" hidden>
                <i class="fa-solid fa-circle-notch fa-spin"></i> Saving…
            </span>
        </button>
    </div>
</form>
