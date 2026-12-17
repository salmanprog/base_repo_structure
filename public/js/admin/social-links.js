(() => {
    const wrap = document.querySelector('[data-social-links]');
    const addBtn = document.querySelector('[data-add-social-link]');
    if (!wrap || !addBtn) return;

    const fieldName = wrap.dataset.socialField || 'social_links';
    const dataSelector = wrap.dataset.socialData || '#social-links-data';
    const existing = JSON.parse(document.querySelector(dataSelector)?.textContent || '[]');
    let index = 0;

    function escapeHtml(value) {
        return String(value ?? '')
            .replaceAll('&', '&amp;')
            .replaceAll('<', '&lt;')
            .replaceAll('>', '&gt;')
            .replaceAll('"', '&quot;')
            .replaceAll("'", '&#039;');
    }

    function addRow(data = {}) {
        const i = index++;
        const url = data.url ?? '';
        const icon = data.icon ?? data.existing_icon ?? '';
        const iconUrl = data.icon_url ?? '';
        const hasIcon = Boolean(iconUrl || icon);

        const row = document.createElement('div');
        row.className = 'social-link-row';
        row.dataset.socialRow = String(i);
        row.innerHTML = `
            <div class="social-link-row__fields">
                <div class="aqua-field social-link-row__icon">
                    <label>Social Icon</label>
                    <input type="hidden" name="${fieldName}[${i}][existing_icon]" value="${escapeHtml(icon)}" data-existing-icon>
                    <input type="hidden" name="${fieldName}[${i}][remove_icon]" value="0" data-remove-icon>
                    <div class="social-icon-upload ${hasIcon ? 'has-image' : ''}" data-social-icon-upload>
                        <input
                            type="file"
                            name="${fieldName}[${i}][icon]"
                            class="social-icon-upload__input"
                            accept=".jpg,.jpeg,.png,.webp,.gif,.svg,image/png,image/jpeg,image/webp,image/gif,image/svg+xml"
                            data-social-icon-input
                        >
                        <div class="social-icon-upload__preview" data-social-icon-preview ${hasIcon ? '' : 'hidden'}>
                            ${hasIcon ? `<img src="${escapeHtml(iconUrl || icon)}" alt="Social icon">` : ''}
                        </div>
                        <div class="social-icon-upload__placeholder" data-social-icon-placeholder ${hasIcon ? 'hidden' : ''}>
                            <i class="fa-solid fa-image"></i>
                            <span>Choose icon</span>
                        </div>
                        <button
                            type="button"
                            class="social-icon-upload__clear"
                            data-clear-social-icon
                            title="Remove icon"
                            aria-label="Remove icon"
                            ${hasIcon ? '' : 'hidden'}
                        >
                            <i class="fa-solid fa-xmark"></i>
                        </button>
                    </div>
                </div>
                <div class="aqua-field social-link-row__url">
                    <label>URL</label>
                    <input
                        type="url"
                        class="aqua-input"
                        name="${fieldName}[${i}][url]"
                        value="${escapeHtml(url)}"
                        placeholder="https://..."
                        data-social-url
                    >
                </div>
            </div>
            <button type="button" class="social-link-row__remove" data-remove-social-row title="Remove" aria-label="Remove">
                <i class="fa-solid fa-trash"></i>
            </button>
        `;

        wrap.appendChild(row);
        bindRow(row);
        reindex();
    }

    function bindRow(row) {
        const upload = row.querySelector('[data-social-icon-upload]');
        const input = row.querySelector('[data-social-icon-input]');
        const preview = row.querySelector('[data-social-icon-preview]');
        const placeholder = row.querySelector('[data-social-icon-placeholder]');
        const clearBtn = row.querySelector('[data-clear-social-icon]');
        const removeIconFlag = row.querySelector('[data-remove-icon]');
        const existingIcon = row.querySelector('[data-existing-icon]');

        upload?.addEventListener('click', (event) => {
            if (event.target.closest('[data-clear-social-icon]')) return;
            input?.click();
        });

        input?.addEventListener('change', () => {
            const file = input.files?.[0];
            if (!file) return;

            const reader = new FileReader();
            reader.onload = () => {
                let img = preview.querySelector('img');
                if (!img) {
                    img = document.createElement('img');
                    img.alt = 'Social icon';
                    preview.appendChild(img);
                }
                img.src = reader.result;
                preview.hidden = false;
                preview.removeAttribute('hidden');
                placeholder.hidden = true;
                placeholder.setAttribute('hidden', 'hidden');
                upload.classList.add('has-image');
                if (clearBtn) {
                    clearBtn.hidden = false;
                    clearBtn.removeAttribute('hidden');
                }
                if (removeIconFlag) removeIconFlag.value = '0';
            };
            reader.readAsDataURL(file);
        });

        clearBtn?.addEventListener('click', (event) => {
            event.preventDefault();
            event.stopPropagation();
            if (input) input.value = '';
            preview.innerHTML = '';
            preview.hidden = true;
            preview.setAttribute('hidden', 'hidden');
            placeholder.hidden = false;
            placeholder.removeAttribute('hidden');
            upload.classList.remove('has-image');
            clearBtn.hidden = true;
            clearBtn.setAttribute('hidden', 'hidden');
            if (removeIconFlag) removeIconFlag.value = '1';
            if (existingIcon) existingIcon.value = '';
        });
    }

    function reindex() {
        const pattern = new RegExp(`${fieldName.replace(/[.*+?^${}()|[\]\\]/g, '\\$&')}\\[\\d+\\]`);
        wrap.querySelectorAll('[data-social-row]').forEach((row, i) => {
            row.querySelectorAll(`[name^="${fieldName}["]`).forEach((el) => {
                el.name = el.name.replace(pattern, `${fieldName}[${i}]`);
            });
        });
    }

    wrap.addEventListener('click', (event) => {
        const btn = event.target.closest('[data-remove-social-row]');
        if (!btn) return;
        btn.closest('[data-social-row]')?.remove();
        reindex();
    });

    addBtn.addEventListener('click', () => addRow());

    if (Array.isArray(existing) && existing.length) {
        existing.forEach((row) => addRow(row));
    }
})();
