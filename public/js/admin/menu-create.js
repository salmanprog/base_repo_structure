(() => {
    const form = document.querySelector('[data-menu-create]');
    if (!form) return;

    const btn = document.getElementById('menu-create-btn');
    const input = form.querySelector('[name="new_name"]');
    const errorEl = form.querySelector('[data-error="new_name"]');
    const loader = document.querySelector('.aqua-loader');

    function csrfToken() {
        return form.querySelector('input[name="_token"]')?.value
            || document.querySelector('meta[name="csrf-token"]')?.content
            || '';
    }

    function clearError() {
        input?.classList.remove('is-invalid');
        if (errorEl) {
            errorEl.hidden = true;
            errorEl.textContent = '';
        }
    }

    function setError(message) {
        input?.classList.add('is-invalid');
        if (errorEl) {
            errorEl.textContent = message;
            errorEl.hidden = false;
        }
    }

    function setLoading(isLoading) {
        if (!btn) return;
        btn.disabled = isLoading;
        btn.classList.toggle('is-loading', isLoading);
        const label = btn.querySelector('.btn-label');
        const loading = btn.querySelector('.btn-loading');
        if (label) label.hidden = isLoading;
        if (loading) loading.hidden = !isLoading;
    }

    function showPageLoader() {
        if (!loader) return;
        loader.classList.remove('is-done');
        loader.setAttribute('aria-hidden', 'false');
    }

    input?.addEventListener('input', clearError);

    document.getElementById('menu-select')?.addEventListener('change', () => {
        showPageLoader();
    });

    form.addEventListener('submit', async (event) => {
        event.preventDefault();
        clearError();

        const name = input?.value?.trim() || '';
        if (!name) {
            setError('Please enter a menu name.');
            input?.focus();
            return;
        }

        setLoading(true);

        try {
            const response = await fetch(form.action, {
                method: 'POST',
                headers: {
                    Accept: 'application/json',
                    'X-Requested-With': 'XMLHttpRequest',
                    'X-CSRF-TOKEN': csrfToken(),
                },
                body: new FormData(form),
                credentials: 'same-origin',
            });

            const data = await response.json().catch(() => ({}));

            if (response.status === 422) {
                const first = data.errors?.new_name?.[0] || data.message || 'Please enter a menu name.';
                setError(first);
                setLoading(false);
                return;
            }

            if (!response.ok) {
                setError(data.message || 'Could not create menu.');
                setLoading(false);
                return;
            }

            showPageLoader();
            window.location.href = data.redirect || form.action;
        } catch (_) {
            setError('Could not create menu. Please try again.');
            setLoading(false);
        }
    });
})();
