(() => {
    const allowedTypes = ['image/jpeg', 'image/jpg', 'image/png', 'image/webp', 'image/gif', 'image/svg+xml', 'image/x-icon', 'image/vnd.microsoft.icon'];
    const maxBytes = 5 * 1024 * 1024;

    function setPreview(wrap, src, fileName) {
        const preview = wrap.querySelector('[data-file-preview]');
        const placeholder = wrap.querySelector('[data-file-placeholder]');
        const nameEl = wrap.querySelector('[data-file-name]');
        const removeBtn = wrap.querySelector('[data-clear-upload]');
        const removeFlag = wrap.querySelector('[data-remove-flag]');

        if (!preview) return;

        let img = preview.querySelector('[data-file-preview-img]');
        if (!img) {
            img = document.createElement('img');
            img.setAttribute('data-file-preview-img', '');
            img.alt = 'Preview';
            preview.appendChild(img);
        }

        img.src = src;
        img.style.width = '100%';
        img.style.height = '100%';
        img.style.objectFit = 'contain';
        img.style.objectPosition = 'center';
        img.style.display = 'block';

        preview.hidden = false;
        preview.removeAttribute('hidden');
        preview.style.display = 'flex';

        if (placeholder) {
            placeholder.hidden = true;
            placeholder.setAttribute('hidden', 'hidden');
        }

        wrap.classList.add('has-image');
        if (nameEl && fileName) nameEl.textContent = fileName;
        if (removeBtn) {
            removeBtn.hidden = false;
            removeBtn.removeAttribute('hidden');
        }
        if (removeFlag) removeFlag.value = '0';
    }

    function clearPreview(wrap) {
        const preview = wrap.querySelector('[data-file-preview]');
        const placeholder = wrap.querySelector('[data-file-placeholder]');
        const nameEl = wrap.querySelector('[data-file-name]');
        const removeBtn = wrap.querySelector('[data-clear-upload]');
        const removeFlag = wrap.querySelector('[data-remove-flag]');
        const input = wrap.querySelector('[data-file-input]');
        const img = preview?.querySelector('[data-file-preview-img]');

        if (input) input.value = '';
        if (img) {
            img.removeAttribute('src');
            img.remove();
        }
        if (preview) {
            preview.hidden = true;
            preview.setAttribute('hidden', 'hidden');
            preview.style.display = '';
        }
        if (placeholder) {
            placeholder.hidden = false;
            placeholder.removeAttribute('hidden');
        }
        if (nameEl && nameEl.dataset.defaultLabel) {
            nameEl.textContent = nameEl.dataset.defaultLabel;
        }
        wrap.classList.remove('has-image', 'is-error');
        if (removeBtn) {
            removeBtn.hidden = true;
            removeBtn.setAttribute('hidden', 'hidden');
        }
        if (removeFlag) removeFlag.value = '1';
    }

    function setError(wrap, message) {
        const nameEl = wrap.querySelector('[data-file-name]');
        if (nameEl) nameEl.textContent = message;
        wrap.classList.add('is-error');
    }

    function clearError(wrap) {
        wrap.classList.remove('is-error');
    }

    function handleFile(wrap, input, file) {
        clearError(wrap);

        if (!file) return;

        const typeOk = allowedTypes.includes(file.type)
            || /\.(jpe?g|png|webp|gif|svg|ico)$/i.test(file.name || '');

        if (!typeOk) {
            input.value = '';
            setError(wrap, 'Please choose a valid image file.');
            return;
        }

        if (file.size > maxBytes) {
            input.value = '';
            setError(wrap, 'Image must be 5MB or smaller.');
            return;
        }

        const reader = new FileReader();
        reader.onload = () => setPreview(wrap, reader.result, file.name);
        reader.readAsDataURL(file);
    }

    document.querySelectorAll('[data-file-upload]').forEach((wrap) => {
        const input = wrap.querySelector('[data-file-input]');
        const removeBtn = wrap.querySelector('[data-clear-upload]');
        if (!input) return;

        const nameEl = wrap.querySelector('[data-file-name]');
        if (nameEl && !nameEl.dataset.defaultLabel) {
            nameEl.dataset.defaultLabel = nameEl.textContent;
        }

        wrap.addEventListener('click', (event) => {
            if (event.target === input) return;
            if (event.target.closest('[data-clear-upload]')) return;
            input.click();
        });

        removeBtn?.addEventListener('click', (event) => {
            event.preventDefault();
            event.stopPropagation();
            clearPreview(wrap);
        });

        input.addEventListener('change', () => {
            handleFile(wrap, input, input.files?.[0]);
        });

        ['dragenter', 'dragover'].forEach((eventName) => {
            wrap.addEventListener(eventName, (event) => {
                event.preventDefault();
                event.stopPropagation();
                wrap.classList.add('is-dragover');
            });
        });

        ['dragleave', 'dragend', 'drop'].forEach((eventName) => {
            wrap.addEventListener(eventName, (event) => {
                event.preventDefault();
                event.stopPropagation();
                wrap.classList.remove('is-dragover');
            });
        });

        wrap.addEventListener('drop', (event) => {
            const file = event.dataTransfer?.files?.[0];
            if (!file) return;

            const transfer = new DataTransfer();
            transfer.items.add(file);
            input.files = transfer.files;
            handleFile(wrap, input, file);
        });
    });
})();
