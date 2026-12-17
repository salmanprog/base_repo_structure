(() => {
    const wrap = document.querySelector('[data-page-sections]');
    const addBtn = document.querySelector('[data-add-page-section]');
    if (!wrap || !addBtn) return;

    const existing = JSON.parse(document.getElementById('page-sections-data')?.textContent || '[]');
    const uploadUrl = document.getElementById('page-sections-upload-url')?.textContent?.trim()
        || '/admin/media/upload';
    const csrf = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
    let sectionIndex = 0;
    let editorSeq = 0;

    const modal = document.getElementById('section-name-modal');
    const nameInput = document.getElementById('section-name-input');
    const nameError = document.getElementById('section-name-error');
    const confirmBtn = document.getElementById('section-name-confirm');

    function escapeHtml(value) {
        return String(value ?? '')
            .replaceAll('&', '&amp;')
            .replaceAll('<', '&lt;')
            .replaceAll('>', '&gt;')
            .replaceAll('"', '&quot;')
            .replaceAll("'", '&#039;');
    }

    function openNameModal() {
        if (!modal || !nameInput) {
            addSection({ name: `Section ${wrap.querySelectorAll('[data-page-section]').length + 1}` });
            reindexKeys();
            return;
        }

        nameInput.value = '';
        if (nameError) {
            nameError.hidden = true;
            nameError.textContent = '';
        }
        modal.hidden = false;
        modal.classList.add('is-open');
        modal.setAttribute('aria-hidden', 'false');
        document.body.style.overflow = 'hidden';
        window.setTimeout(() => nameInput.focus(), 20);
    }

    function closeNameModal() {
        if (!modal) return;
        modal.classList.remove('is-open');
        modal.hidden = true;
        modal.setAttribute('aria-hidden', 'true');
        document.body.style.overflow = '';
    }

    function confirmNameModal() {
        const name = (nameInput?.value || '').trim();
        if (!name) {
            if (nameError) {
                nameError.textContent = 'Please enter a section name.';
                nameError.hidden = false;
            }
            nameInput?.focus();
            return;
        }

        closeNameModal();
        addSection({ name, title: name });
        reindexKeys();
    }

    function initSectionEditor(textarea) {
        if (!textarea || !window.jQuery || !jQuery.fn.summernote) return;
        const $el = jQuery(textarea);
        if ($el.next('.note-editor').length) return;

        $el.summernote({
            placeholder: textarea.getAttribute('placeholder') || 'Section description',
            height: parseInt(textarea.getAttribute('data-height') || '180', 10),
            width: '100%',
            dialogsInBody: true,
            toolbar: [
                ['style', ['bold', 'italic', 'underline', 'clear']],
                ['para', ['ul', 'ol', 'paragraph']],
                ['insert', ['link']],
                ['view', ['codeview']],
            ],
        });
    }

    function destroySectionEditor(textarea) {
        if (!textarea || !window.jQuery || !jQuery.fn.summernote) return;
        const $el = jQuery(textarea);
        if ($el.next('.note-editor').length) {
            try {
                $el.summernote('destroy');
            } catch (_) {
                // ignore
            }
        }
    }

    function setImagePreview(dropzone, url) {
        const preview = dropzone.querySelector('[data-file-preview]');
        const placeholder = dropzone.querySelector('[data-file-placeholder]');
        let img = preview?.querySelector('[data-file-preview-img]');

        if (!preview) return;

        if (!img) {
            img = document.createElement('img');
            img.setAttribute('data-file-preview-img', '');
            img.alt = 'Section image';
            preview.appendChild(img);
        }

        if (url) {
            img.src = url;
            preview.hidden = false;
            preview.removeAttribute('hidden');
            if (placeholder) {
                placeholder.hidden = true;
                placeholder.setAttribute('hidden', 'hidden');
            }
            dropzone.classList.add('has-image');
        } else {
            img.removeAttribute('src');
            preview.hidden = true;
            preview.setAttribute('hidden', 'hidden');
            if (placeholder) {
                placeholder.hidden = false;
                placeholder.removeAttribute('hidden');
            }
            dropzone.classList.remove('has-image');
        }
    }

    async function uploadSectionImage(file, valueInput, dropzone, statusEl) {
        if (!file || !file.type.startsWith('image/')) return;

        if (file.size > 5 * 1024 * 1024) {
            if (statusEl) {
                statusEl.textContent = 'Image must be 5MB or smaller.';
                statusEl.hidden = false;
            }
            return;
        }

        if (statusEl) {
            statusEl.textContent = 'Uploading…';
            statusEl.hidden = false;
        }

        const body = new FormData();
        body.append('image', file);
        body.append('title', file.name.replace(/\.[^.]+$/, '') || 'Section image');

        try {
            const response = await fetch(uploadUrl, {
                method: 'POST',
                headers: {
                    Accept: 'application/json',
                    'X-Requested-With': 'XMLHttpRequest',
                    'X-CSRF-TOKEN': csrf,
                },
                credentials: 'same-origin',
                body,
            });
            const data = await response.json();
            if (!response.ok) {
                const firstError = data.errors ? Object.values(data.errors).flat()[0] : null;
                throw new Error(firstError || data.message || 'Upload failed.');
            }

            const url = data.media?.image_url || '';
            valueInput.value = url;
            setImagePreview(dropzone, url);
            if (statusEl) statusEl.hidden = true;
        } catch (err) {
            if (statusEl) {
                statusEl.textContent = err instanceof Error ? err.message : 'Upload failed.';
                statusEl.hidden = false;
            }
        }
    }

    function bindImageUpload(block) {
        const dropzone = block.querySelector('[data-section-upload]');
        const fileInput = block.querySelector('[data-section-file]');
        const valueInput = block.querySelector('[data-section-image-value]');
        const statusEl = block.querySelector('[data-section-upload-status]');
        if (!dropzone || !fileInput || !valueInput) return;

        dropzone.addEventListener('click', (event) => {
            if (event.target === fileInput) return;
            fileInput.click();
        });

        dropzone.addEventListener('dragover', (event) => {
            event.preventDefault();
            dropzone.classList.add('is-dragover');
        });

        dropzone.addEventListener('dragleave', () => {
            dropzone.classList.remove('is-dragover');
        });

        dropzone.addEventListener('drop', (event) => {
            event.preventDefault();
            dropzone.classList.remove('is-dragover');
            const file = event.dataTransfer?.files?.[0] || null;
            void uploadSectionImage(file, valueInput, dropzone, statusEl);
        });

        fileInput.addEventListener('change', () => {
            const file = fileInput.files?.[0] || null;
            void uploadSectionImage(file, valueInput, dropzone, statusEl);
            fileInput.value = '';
        });
    }

    function addSection(data = {}) {
        const index = sectionIndex++;
        const name = data.name || `Section ${index + 1}`;
        const title = data.title ?? '';
        const image = data.image ?? '';
        const description = data.description ?? '';
        const fieldBase = index * 4;
        const hasImage = Boolean(image);
        const editorId = `section-description-${++editorSeq}`;

        const block = document.createElement('div');
        block.className = 'page-section-block is-open';
        block.dataset.pageSection = String(index);
        block.innerHTML = `
            <div class="page-section-block__head">
                <button type="button" class="page-section-block__toggle" data-toggle-page-section aria-expanded="true">
                    <i class="fa-solid fa-chevron-down page-section-block__chevron" aria-hidden="true"></i>
                    <strong data-section-label>${escapeHtml(name)}</strong>
                </button>
                <button type="button" class="page-section-block__remove" data-remove-page-section aria-label="Remove section">
                    <i class="fa-solid fa-trash"></i>
                    Remove
                </button>
            </div>
            <div class="page-section-block__body" data-section-body>
            <div class="page-section-block__body-inner">
            <div class="aqua-form-grid">
                <div class="aqua-field aqua-field--full" data-section-name-field hidden>
                    <input type="hidden" name="custom_fields[${fieldBase}][key]" value="section_${index + 1}_name">
                    <input type="hidden" name="custom_fields[${fieldBase}][type]" value="text">
                    <input
                        type="hidden"
                        name="custom_fields[${fieldBase}][value]"
                        value="${escapeHtml(name)}"
                        data-section-name
                    >
                </div>
                <div class="aqua-field aqua-field--full" data-section-title-field>
                    <label>Title</label>
                    <input type="hidden" name="custom_fields[${fieldBase + 1}][key]" value="section_${index + 1}_title">
                    <input type="hidden" name="custom_fields[${fieldBase + 1}][type]" value="text">
                    <input
                        type="text"
                        class="aqua-input"
                        name="custom_fields[${fieldBase + 1}][value]"
                        value="${escapeHtml(title)}"
                        placeholder="Section title"
                        data-section-title
                    >
                </div>
                <div class="aqua-field aqua-field--full" data-section-image-field>
                    <label>Image</label>
                    <input type="hidden" name="custom_fields[${fieldBase + 2}][key]" value="section_${index + 1}_image">
                    <input type="hidden" name="custom_fields[${fieldBase + 2}][type]" value="image">
                    <input
                        type="hidden"
                        name="custom_fields[${fieldBase + 2}][value]"
                        value="${escapeHtml(image)}"
                        data-section-image-value
                    >
                    <div class="aqua-dropzone aqua-dropzone--section ${hasImage ? 'has-image' : ''}" data-section-upload>
                        <input type="file" accept="image/*" class="aqua-dropzone__input" data-section-file>
                        <div class="aqua-dropzone__preview" data-file-preview ${hasImage ? '' : 'hidden'}>
                            ${hasImage ? `<img src="${escapeHtml(image)}" alt="Section image" data-file-preview-img>` : ''}
                        </div>
                        <div class="aqua-dropzone__content" data-file-placeholder ${hasImage ? 'hidden' : ''}>
                            <div class="aqua-dropzone__icon"><i class="fa-solid fa-cloud-arrow-up"></i></div>
                            <strong>Drag & drop image here</strong>
                            <span>or click to browse</span>
                            <small>JPG, PNG, WEBP or GIF · max 5MB</small>
                        </div>
                    </div>
                    <p class="aqua-field-hint" data-section-upload-status hidden></p>
                </div>
                <div class="aqua-field aqua-field--full" data-section-description-field>
                    <label for="${editorId}">Description</label>
                    <input type="hidden" name="custom_fields[${fieldBase + 3}][key]" value="section_${index + 1}_description">
                    <input type="hidden" name="custom_fields[${fieldBase + 3}][type]" value="textarea">
                    <textarea
                        id="${editorId}"
                        class="aqua-input"
                        name="custom_fields[${fieldBase + 3}][value]"
                        rows="4"
                        placeholder="Section description"
                        data-section-description
                        data-summernote
                        data-height="180"
                    >${escapeHtml(description)}</textarea>
                </div>
            </div>
            </div>
            </div>
        `;

        wrap.querySelectorAll('[data-page-section].is-open').forEach((openBlock) => {
            setSectionOpen(openBlock, false);
        });

        wrap.appendChild(block);
        bindImageUpload(block);
        initSectionEditor(block.querySelector('[data-section-description]'));
    }

    function setSectionOpen(block, isOpen) {
        if (!block) return;
        block.classList.toggle('is-open', isOpen);
        const toggle = block.querySelector('[data-toggle-page-section]');
        if (toggle) toggle.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
    }

    function reindexKeys() {
        wrap.querySelectorAll('[data-page-section]').forEach((block, i) => {
            const base = i * 4;
            const nameValue = block.querySelector('[data-section-name]');
            const titleInput = block.querySelector('[data-section-title]');
            const imageValue = block.querySelector('[data-section-image-value]');
            const descInput = block.querySelector('[data-section-description]');
            const label = block.querySelector('[data-section-label]');

            if (label && nameValue) {
                label.textContent = nameValue.value || `Section ${i + 1}`;
            }

            const map = [
                { key: `section_${i + 1}_name`, type: 'text', valueEl: nameValue, wrap: block.querySelector('[data-section-name-field]') },
                { key: `section_${i + 1}_title`, type: 'text', valueEl: titleInput, wrap: block.querySelector('[data-section-title-field]') },
                { key: `section_${i + 1}_image`, type: 'image', valueEl: imageValue, wrap: block.querySelector('[data-section-image-field]') },
                { key: `section_${i + 1}_description`, type: 'textarea', valueEl: descInput, wrap: block.querySelector('[data-section-description-field]') },
            ];

            map.forEach((field, offset) => {
                if (!field.wrap) return;
                const hiddens = field.wrap.querySelectorAll('input[type="hidden"]');
                const keyInput = hiddens[0];
                const typeInput = hiddens[1];

                if (keyInput) {
                    keyInput.name = `custom_fields[${base + offset}][key]`;
                    keyInput.value = field.key;
                }
                if (typeInput) {
                    typeInput.name = `custom_fields[${base + offset}][type]`;
                    typeInput.value = field.type;
                }
                if (field.valueEl) {
                    field.valueEl.name = `custom_fields[${base + offset}][value]`;
                }
            });
        });
    }

    wrap.addEventListener('click', (event) => {
        const removeBtn = event.target.closest('[data-remove-page-section]');
        if (removeBtn) {
            const block = removeBtn.closest('[data-page-section]');
            if (!block) return;
            destroySectionEditor(block.querySelector('[data-section-description]'));
            block.remove();
            reindexKeys();
            return;
        }

        const toggleBtn = event.target.closest('[data-toggle-page-section]');
        if (!toggleBtn) return;

        const block = toggleBtn.closest('[data-page-section]');
        if (!block) return;

        const willOpen = !block.classList.contains('is-open');
        if (willOpen) {
            wrap.querySelectorAll('[data-page-section].is-open').forEach((openBlock) => {
                if (openBlock !== block) setSectionOpen(openBlock, false);
            });
        }
        setSectionOpen(block, willOpen);
    });

    addBtn.addEventListener('click', openNameModal);

    if (modal) {
        modal.querySelectorAll('[data-close-section-name]').forEach((el) => {
            el.addEventListener('click', closeNameModal);
        });
        document.addEventListener('keydown', (event) => {
            if (event.key === 'Escape' && modal.classList.contains('is-open')) {
                closeNameModal();
            }
        });
        nameInput?.addEventListener('keydown', (event) => {
            if (event.key === 'Enter') {
                event.preventDefault();
                confirmNameModal();
            }
        });
        confirmBtn?.addEventListener('click', confirmNameModal);
    }

    if (Array.isArray(existing) && existing.length) {
        existing.forEach((section) => addSection(section));
        reindexKeys();
    }
})();
