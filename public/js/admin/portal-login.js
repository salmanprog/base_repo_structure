(() => {
    const form = document.getElementById('portal-login-form');
    if (!form) return;

    const btn = document.getElementById('portal-login-btn');
    const alertBox = document.getElementById('portal-alert');
    const emailInput = form.querySelector('#email');
    const passwordInput = form.querySelector('#password');
    const emailError = form.querySelector('[data-error="email"]');
    const passwordError = form.querySelector('[data-error="password"]');
    const label = btn?.querySelector('.portal-btn__label');
    const loading = btn?.querySelector('.portal-btn__loading');

    const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

    function setFieldError(input, errorEl, message) {
        if (!errorEl) return;
        if (message) {
            errorEl.textContent = message;
            errorEl.hidden = false;
            input?.classList.add('is-invalid');
        } else {
            errorEl.textContent = '';
            errorEl.hidden = true;
            input?.classList.remove('is-invalid');
        }
    }

    function clearErrors() {
        setFieldError(emailInput, emailError, '');
        setFieldError(passwordInput, passwordError, '');
        if (alertBox) {
            alertBox.hidden = true;
            alertBox.textContent = '';
            alertBox.classList.remove('is-error', 'is-success');
        }
    }

    function showAlert(message, type = 'error') {
        if (!alertBox) return;
        alertBox.textContent = message;
        alertBox.hidden = false;
        alertBox.classList.toggle('is-error', type === 'error');
        alertBox.classList.toggle('is-success', type === 'success');
    }

    function setLoading(isLoading) {
        if (!btn) return;
        btn.disabled = isLoading;
        btn.classList.toggle('is-loading', isLoading);
        if (label) label.hidden = isLoading;
        if (loading) loading.hidden = !isLoading;
    }

    function validate() {
        clearErrors();
        let ok = true;

        const email = (emailInput?.value || '').trim();
        const password = passwordInput?.value || '';

        if (!email) {
            setFieldError(emailInput, emailError, 'Please enter your email address.');
            ok = false;
        } else if (!emailPattern.test(email)) {
            setFieldError(emailInput, emailError, 'Please enter a valid email address.');
            ok = false;
        }

        if (!password) {
            setFieldError(passwordInput, passwordError, 'Please enter your password.');
            ok = false;
        }

        return ok;
    }

    emailInput?.addEventListener('input', () => setFieldError(emailInput, emailError, ''));
    passwordInput?.addEventListener('input', () => setFieldError(passwordInput, passwordError, ''));

    const toggle = document.getElementById('password-toggle');
    const toggleIcon = document.getElementById('password-toggle-icon');
    toggle?.addEventListener('click', () => {
        if (!passwordInput) return;
        const willShow = passwordInput.type === 'password';
        passwordInput.type = willShow ? 'text' : 'password';
        const nextLabel = willShow ? 'Hide password' : 'Show password';
        toggle.setAttribute('aria-pressed', willShow ? 'true' : 'false');
        toggle.setAttribute('aria-label', nextLabel);
        toggle.setAttribute('title', nextLabel);
        if (toggleIcon) {
            toggleIcon.classList.toggle('fa-eye', !willShow);
            toggleIcon.classList.toggle('fa-eye-slash', willShow);
        }
    });

    form.addEventListener('submit', async (event) => {
        event.preventDefault();

        if (!validate()) {
            return;
        }

        setLoading(true);

        const token = form.querySelector('input[name="_token"]')?.value
            || document.querySelector('meta[name="csrf-token"]')?.content
            || '';

        try {
            const response = await fetch(form.action, {
                method: 'POST',
                headers: {
                    Accept: 'application/json',
                    'X-Requested-With': 'XMLHttpRequest',
                    'X-CSRF-TOKEN': token,
                },
                body: new FormData(form),
                credentials: 'same-origin',
            });

            let data = {};
            try {
                data = await response.json();
            } catch (_) {
                data = {};
            }

            if (response.ok) {
                showAlert(data.message || 'Signed in successfully.', 'success');
                window.location.href = data.redirect || '/admin';
                return;
            }

            if (response.status === 422 && data.errors) {
                if (data.errors.email?.[0]) {
                    setFieldError(emailInput, emailError, data.errors.email[0]);
                }
                if (data.errors.password?.[0]) {
                    setFieldError(passwordInput, passwordError, data.errors.password[0]);
                }
                if (!data.errors.email && !data.errors.password && data.message) {
                    showAlert(data.message, 'error');
                }
                return;
            }

            showAlert(data.message || 'Unable to sign in. Please try again.', 'error');
        } catch (_) {
            showAlert('Network error. Check your connection and try again.', 'error');
        } finally {
            setLoading(false);
        }
    });
})();
