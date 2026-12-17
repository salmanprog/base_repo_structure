(() => {
    const form = document.getElementById('media-form');
    if (!form) return;

    const btn = document.getElementById('media-submit-btn');
    const alertEl = document.getElementById('media-alert');

    function csrfToken() {
        return form.querySelector('input[name="_token"]')?.value
            || document.querySelector('meta[name="csrf-token"]')?.content
            || '';
    }

    function clearErrors() {
        form.querySelectorAll('.aqua-field-error').forEach((el) => {
            el.textContent = '';
            el.hidden = true;
        });
        form.querySelectorAll('.aqua-input.is-invalid, .aqua-dropzone.is-error').forEach((el) => {
            el.classList.remove('is-invalid', 'is-error');
        });
    }

    function setError(name, message) {
        const input = form.querySelector(`[name="${name}"]`);
        const errorEl = form.querySelector(`[data-error="${name}"]`);
        if (input) {
            input.classList.add('is-invalid');
            if (name === 'image') {
                form.querySelector('[data-file-upload]')?.classList.add('is-error');
            }
        }
        if (errorEl) {
            errorEl.textContent = message;
            errorEl.hidden = false;
        }
    }

    function showAlert(message, type = 'success') {
        if (!alertEl) return;
        alertEl.textContent = message;
        alertEl.hidden = false;
        alertEl.classList.toggle('error', type === 'error');
        alertEl.classList.toggle('success', type === 'success');
    }

    function hideAlert() {
        if (!alertEl) return;
        alertEl.hidden = true;
        alertEl.textContent = '';
        alertEl.classList.remove('error', 'success');
    }

    function ensureLoader() {
        let loader = form.querySelector('.aqua-form-loader');
        if (loader) return loader;

        loader = document.createElement('div');
        loader.className = 'aqua-form-loader';
        loader.hidden = true;
        loader.innerHTML = '<div class="aqua-form-loader__spinner" aria-hidden="true"></div>';
        form.style.position = 'relative';
        form.appendChild(loader);
        return loader;
    }

    function setLoading(isLoading) {
        const loader = ensureLoader();
        loader.hidden = !isLoading;

        if (!btn) return;
        btn.disabled = isLoading;
        btn.classList.toggle('is-loading', isLoading);
        const label = btn.querySelector('.btn-label');
        const loading = btn.querySelector('.btn-loading');
        if (label) label.hidden = isLoading;
        if (loading) loading.hidden = !isLoading;
    }

    form.querySelectorAll('.aqua-input, [data-file-input]').forEach((input) => {
        input.addEventListener('input', () => {
            input.classList.remove('is-invalid');
            const errorEl = form.querySelector(`[data-error="${input.name}"]`);
            if (errorEl) {
                errorEl.hidden = true;
                errorEl.textContent = '';
            }
            if (input.name === 'image') {
                form.querySelector('[data-file-upload]')?.classList.remove('is-error');
            }
        });
        input.addEventListener('change', () => {
            input.classList.remove('is-invalid');
            const errorEl = form.querySelector(`[data-error="${input.name}"]`);
            if (errorEl) {
                errorEl.hidden = true;
                errorEl.textContent = '';
            }
            if (input.name === 'image') {
                form.querySelector('[data-file-upload]')?.classList.remove('is-error');
            }
        });
    });

    form.addEventListener('submit', async (event) => {
        event.preventDefault();
        clearErrors();
        hideAlert();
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

            let data = {};
            try {
                data = await response.json();
            } catch (_) {
                data = {};
            }

            if (response.ok) {
                if (typeof Swal !== 'undefined') {
                    await Swal.fire({
                        title: 'Saved',
                        text: data.message || 'Media saved successfully.',
                        icon: 'success',
                        timer: 1400,
                        showConfirmButton: false,
                        customClass: { popup: 'aqua-swal' },
                    });
                }

                const nextUrl = data.redirect || '';
                const currentUrl = window.location.href.split('#')[0];
                const isSamePage = nextUrl
                    && new URL(nextUrl, window.location.origin).href.split('#')[0] === currentUrl;

                if (nextUrl && !isSamePage) {
                    window.location.href = nextUrl;
                } else {
                    showAlert(data.message || 'Media saved successfully.', 'success');
                }
                return;
            }

            if (response.status === 422 && data.errors) {
                Object.keys(data.errors).forEach((key) => {
                    setError(key, data.errors[key][0]);
                });
                return;
            }

            showAlert(data.message || 'Unable to save media. Please try again.', 'error');
        } catch (_) {
            showAlert('Network error. Check your connection and try again.', 'error');
        } finally {
            setLoading(false);
        }
    });
})();
