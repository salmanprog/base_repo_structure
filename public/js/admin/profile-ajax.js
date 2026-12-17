(() => {
    function csrfToken(form) {
        return form.querySelector('input[name="_token"]')?.value
            || document.querySelector('meta[name="csrf-token"]')?.content
            || '';
    }

    function clearErrors(form) {
        form.querySelectorAll('.aqua-field-error').forEach((el) => {
            el.textContent = '';
            el.hidden = true;
        });
        form.querySelectorAll('.aqua-input.is-invalid').forEach((el) => {
            el.classList.remove('is-invalid');
        });
    }

    function setError(form, name, message) {
        const input = form.querySelector(`[name="${name}"]`);
        const errorEl = form.querySelector(`[data-error="${name}"]`);
        if (input) input.classList.add('is-invalid');
        if (errorEl) {
            errorEl.textContent = message;
            errorEl.hidden = false;
        }
    }

    function showAlert(alertEl, message, type = 'success') {
        if (!alertEl) return;
        alertEl.textContent = message;
        alertEl.hidden = false;
        alertEl.classList.toggle('error', type === 'error');
        alertEl.classList.toggle('success', type === 'success');
    }

    function hideAlert(alertEl) {
        if (!alertEl) return;
        alertEl.hidden = true;
        alertEl.textContent = '';
        alertEl.classList.remove('error', 'success');
    }

    function ensureLoader(form) {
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

    function setLoading(form, btn, isLoading) {
        const loader = ensureLoader(form);
        loader.hidden = !isLoading;

        if (!btn) return;
        btn.disabled = isLoading;
        btn.classList.toggle('is-loading', isLoading);
        const label = btn.querySelector('.btn-label');
        const loading = btn.querySelector('.btn-loading');
        if (label) label.hidden = isLoading;
        if (loading) loading.hidden = !isLoading;
    }

    function updateHeaderAvatar(name, avatarUrl) {
        const nameEl = document.querySelector('.aqua-profile__meta strong');
        if (nameEl && name) nameEl.textContent = name;

        const avatar = document.querySelector('.aqua-avatar');
        if (!avatar) return;

        if (avatarUrl) {
            avatar.classList.add('aqua-avatar--image');
            let img = avatar.querySelector('img');
            if (!img) {
                avatar.textContent = '';
                img = document.createElement('img');
                avatar.appendChild(img);
            }
            img.src = avatarUrl;
            img.alt = name || 'Admin';
            return;
        }

        if (name) {
            avatar.classList.remove('aqua-avatar--image');
            avatar.innerHTML = '';
            avatar.textContent = name
                .split(/\s+/)
                .filter(Boolean)
                .slice(0, 2)
                .map((part) => part.charAt(0).toUpperCase())
                .join('');
        }
    }

    function bindAvatarPreview(form) {
        const input = form.querySelector('#avatar');
        const preview = form.querySelector('#avatar-preview');
        const btn = form.querySelector('label[for="avatar"]');
        if (!input || !preview) return;

        const allowedTypes = ['image/jpeg', 'image/jpg', 'image/png', 'image/webp', 'image/gif'];
        const maxBytes = 2 * 1024 * 1024;

        input.addEventListener('change', () => {
            const file = input.files?.[0];
            const errorEl = form.querySelector('[data-error="avatar"]');
            if (errorEl) {
                errorEl.hidden = true;
                errorEl.textContent = '';
            }

            input.blur();
            btn?.blur();
            if (document.activeElement === input || document.activeElement === btn) {
                document.activeElement.blur();
            }

            if (!file) return;

            const typeOk = allowedTypes.includes(file.type)
                || /\.(jpe?g|png|webp|gif)$/i.test(file.name || '');

            if (!typeOk) {
                setError(form, 'avatar', 'Please upload an image file only (JPG, PNG, WEBP or GIF).');
                input.value = '';
                return;
            }

            if (file.size > maxBytes) {
                setError(form, 'avatar', 'Avatar image must not be larger than 2MB.');
                input.value = '';
                return;
            }

            const reader = new FileReader();
            reader.onload = () => {
                let img = preview.querySelector('img');
                const initials = preview.querySelector('#avatar-preview-initials');
                if (initials) initials.remove();

                if (!img) {
                    img = document.createElement('img');
                    img.id = 'avatar-preview-img';
                    img.alt = 'Avatar preview';
                    preview.appendChild(img);
                }
                img.src = reader.result;
                img.hidden = false;

                const deleteBtn = document.getElementById('avatar-delete-btn');
                if (deleteBtn) {
                    deleteBtn.hidden = false;
                    deleteBtn.removeAttribute('hidden');
                    deleteBtn.style.display = '';
                }
            };
            reader.readAsDataURL(file);
        });
    }

    function resetAvatarPreview(form, initials) {
        const preview = form.querySelector('#avatar-preview');
        const input = form.querySelector('#avatar');
        const deleteBtn = document.getElementById('avatar-delete-btn');
        const wrap = document.querySelector('.aqua-avatar-upload');
        if (!preview) return;

        preview.innerHTML = '';
        const span = document.createElement('span');
        span.className = 'aqua-avatar-upload__initials';
        span.id = 'avatar-preview-initials';
        span.textContent = initials || 'A';
        preview.appendChild(span);

        if (input) input.value = '';
        if (deleteBtn) {
            deleteBtn.hidden = true;
            deleteBtn.setAttribute('hidden', 'hidden');
            deleteBtn.style.display = 'none';
        }
        wrap?.setAttribute('data-has-avatar', '0');
    }

    function bindAvatarDelete(form) {
        const deleteBtn = form.querySelector('#avatar-delete-btn');
        const alertEl = document.getElementById('profile-alert');
        const wrap = document.querySelector('.aqua-avatar-upload');
        if (!deleteBtn) return;

        deleteBtn.addEventListener('click', async () => {
            const hasSavedAvatar = wrap?.getAttribute('data-has-avatar') === '1';
            const initials = wrap?.getAttribute('data-initials') || 'A';
            const name = document.querySelector('#name')?.value
                || document.querySelector('.aqua-profile__meta strong')?.textContent
                || 'Admin';

            // Pending local preview only — just clear it.
            if (!hasSavedAvatar) {
                resetAvatarPreview(form, initials);
                hideAlert(alertEl);
                return;
            }

            if (typeof Swal === 'undefined') {
                showAlert(alertEl, 'SweetAlert is not loaded.', 'error');
                return;
            }

            const result = await Swal.fire({
                title: 'Delete avatar?',
                text: 'Are you sure you want to delete your avatar image?',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Yes, delete',
                cancelButtonText: 'Cancel',
                reverseButtons: true,
                focusCancel: true,
                buttonsStyling: false,
                customClass: {
                    popup: 'aqua-swal',
                    confirmButton: 'btn-aqua',
                    cancelButton: 'btn-aqua-outline',
                },
            });

            if (!result.isConfirmed) {
                return;
            }

            setLoading(form, deleteBtn, true);
            hideAlert(alertEl);

            try {
                const body = new FormData();
                body.append('_token', csrfToken(form));
                body.append('_method', 'DELETE');

                const response = await fetch(deleteBtn.dataset.url, {
                    method: 'POST',
                    headers: {
                        Accept: 'application/json',
                        'X-Requested-With': 'XMLHttpRequest',
                        'X-CSRF-TOKEN': csrfToken(form),
                    },
                    body,
                    credentials: 'same-origin',
                });

                let data = {};
                try {
                    data = await response.json();
                } catch (_) {
                    data = {};
                }

                if (!response.ok) {
                    await Swal.fire({
                        title: 'Error',
                        text: data.message || 'Unable to delete avatar.',
                        icon: 'error',
                        buttonsStyling: false,
                        customClass: {
                            popup: 'aqua-swal',
                            confirmButton: 'btn-aqua',
                        },
                    });
                    return;
                }

                resetAvatarPreview(form, initials);
                updateHeaderAvatar(name, null);

                await Swal.fire({
                    title: 'Deleted',
                    text: data.message || 'Avatar deleted successfully.',
                    icon: 'success',
                    timer: 1600,
                    showConfirmButton: false,
                    customClass: {
                        popup: 'aqua-swal',
                    },
                });
            } catch (_) {
                await Swal.fire({
                    title: 'Error',
                    text: 'Network error. Check your connection and try again.',
                    icon: 'error',
                    buttonsStyling: false,
                    customClass: {
                        popup: 'aqua-swal',
                        confirmButton: 'btn-aqua',
                    },
                });
            } finally {
                setLoading(form, deleteBtn, false);
            }
        });
    }

    function bindAjaxForm({ formId, btnId, alertId, onSuccess }) {
        const form = document.getElementById(formId);
        if (!form) return;

        const btn = document.getElementById(btnId);
        const alertEl = document.getElementById(alertId);

        form.querySelectorAll('.aqua-input').forEach((input) => {
            input.addEventListener('input', () => {
                input.classList.remove('is-invalid');
                const errorEl = form.querySelector(`[data-error="${input.name}"]`);
                if (errorEl) {
                    errorEl.hidden = true;
                    errorEl.textContent = '';
                }
            });
        });

        form.addEventListener('submit', async (event) => {
            event.preventDefault();
            clearErrors(form);
            hideAlert(alertEl);
            setLoading(form, btn, true);

            try {
                const response = await fetch(form.action, {
                    method: 'POST',
                    headers: {
                        Accept: 'application/json',
                        'X-Requested-With': 'XMLHttpRequest',
                        'X-CSRF-TOKEN': csrfToken(form),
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
                    showAlert(alertEl, data.message || 'Saved successfully.', 'success');
                    if (typeof onSuccess === 'function') onSuccess(data, form);
                    return;
                }

                if (response.status === 422 && data.errors) {
                    Object.keys(data.errors).forEach((key) => {
                        const name = key.includes('.') ? key.split('.').pop() : key;
                        setError(form, name, data.errors[key][0]);
                    });
                    return;
                }

                showAlert(alertEl, data.message || 'Unable to save. Please try again.', 'error');
            } catch (_) {
                showAlert(alertEl, 'Network error. Check your connection and try again.', 'error');
            } finally {
                setLoading(form, btn, false);
            }
        });
    }

    const profileForm = document.getElementById('profile-info-form');
    if (profileForm) {
        bindAvatarPreview(profileForm);
        bindAvatarDelete(profileForm);
    }

    if (window.jQuery) {
        jQuery('#phone').mask('(000) 000-0000');
    }

    bindAjaxForm({
        formId: 'profile-info-form',
        btnId: 'profile-info-btn',
        alertId: 'profile-alert',
        onSuccess: (data) => {
            updateHeaderAvatar(data.name, data.avatar_url);
            const fileInput = document.getElementById('avatar');
            if (fileInput) fileInput.value = '';

            const wrap = document.querySelector('.aqua-avatar-upload');
            const deleteBtn = document.getElementById('avatar-delete-btn');
            if (data.avatar_url) {
                wrap?.setAttribute('data-has-avatar', '1');
                if (deleteBtn) {
                    deleteBtn.hidden = false;
                    deleteBtn.removeAttribute('hidden');
                    deleteBtn.style.display = '';
                }
            } else if (deleteBtn) {
                wrap?.setAttribute('data-has-avatar', '0');
                deleteBtn.hidden = true;
                deleteBtn.setAttribute('hidden', 'hidden');
                deleteBtn.style.display = 'none';
            }
        },
    });

    bindAjaxForm({
        formId: 'profile-password-form',
        btnId: 'profile-password-btn',
        alertId: 'password-alert',
        onSuccess: (_data, form) => {
            form.reset();
        },
    });
})();
