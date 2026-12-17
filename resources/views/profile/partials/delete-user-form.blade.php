<p style="margin:0 0 14px;color:var(--muted);font-size:0.9rem">
    Once your account is deleted, all of its resources and data will be permanently deleted.
</p>

<form method="post" action="{{ route('profile.destroy') }}" onsubmit="return confirm('Are you sure you want to delete your account? This cannot be undone.');">
    @csrf
    @method('delete')

    <div class="aqua-form-grid">
        <div class="aqua-field aqua-field--full">
            <label for="password">Confirm with password <span>*</span></label>
            <input
                id="password"
                type="password"
                name="password"
                class="aqua-input {{ $errors->userDeletion->has('password') ? 'is-invalid' : '' }}"
                placeholder="Enter your password"
            >
            @foreach ($errors->userDeletion->get('password') as $message)
                <p class="aqua-field-error">{{ $message }}</p>
            @endforeach
        </div>
    </div>

    <div class="aqua-form-actions">
        <button type="submit" class="btn-aqua-outline tank-btn-danger">Delete account</button>
    </div>
</form>
