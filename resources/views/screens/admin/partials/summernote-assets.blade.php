@once
    @push('styles')
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/summernote@0.8.20/dist/summernote-lite.min.css">
        <style>
            .summernote-field-head {
                display: flex;
                align-items: center;
                justify-content: space-between;
                gap: 10px;
                margin-bottom: 6px;
            }
            .summernote-field-head label {
                margin-bottom: 0;
            }
            .btn-aqua-media {
                display: inline-flex;
                align-items: center;
                gap: 6px;
                height: 30px;
                padding: 0 12px;
                border: 0;
                border-radius: 8px;
                background: var(--crm-purple);
                color: #fff;
                font: inherit;
                font-size: var(--fs-xs);
                font-weight: 600;
                cursor: pointer;
                transition: background 0.15s;
            }
            .btn-aqua-media:hover {
                background: var(--crm-purple-hover);
            }
            .note-editor.note-frame {
                border: 1px solid var(--crm-border) !important;
                border-radius: 8px;
                background: var(--crm-surface);
                width: 100%;
                overflow: hidden;
            }
            .note-editor.note-frame.is-invalid,
            .aqua-field .is-invalid + .note-editor.note-frame {
                border-color: rgba(225, 29, 72, 0.75) !important;
            }
            .note-toolbar {
                background: var(--crm-surface-2) !important;
                border-bottom: 1px solid var(--crm-border) !important;
                padding: 6px 8px !important;
            }
            .note-editing-area .note-editable {
                background: var(--crm-surface) !important;
                color: var(--crm-text) !important;
                min-height: 160px;
            }
            .note-editing-area .note-editable:focus {
                outline: none;
            }
            .note-placeholder {
                color: var(--crm-muted) !important;
            }
            .note-btn {
                background: transparent !important;
                border-color: transparent !important;
                color: var(--crm-muted) !important;
                border-radius: 6px !important;
            }
            .note-btn:hover,
            .note-btn.active,
            .note-btn:focus {
                background: var(--crm-purple-soft) !important;
                color: var(--crm-text) !important;
            }
            .note-btn-group .note-btn + .note-btn {
                margin-left: 2px;
            }
            .note-dropdown-menu {
                background: var(--crm-surface) !important;
                border: 1px solid var(--crm-border) !important;
                color: var(--crm-text) !important;
            }
            .note-dropdown-menu > li > a,
            .note-dropdown-menu .dropdown-item,
            .note-dropdown-menu label {
                color: var(--crm-text) !important;
            }
            .note-dropdown-menu > li > a:hover,
            .note-dropdown-menu .dropdown-item:hover {
                background: var(--crm-surface-2) !important;
            }
            .note-statusbar {
                background: var(--crm-surface-2) !important;
                border-top: 1px solid var(--crm-border) !important;
                color: var(--crm-muted) !important;
            }
            .note-modal .modal-content {
                background: var(--crm-surface);
                color: var(--crm-text);
                border: 1px solid var(--crm-border);
            }
            .note-modal .form-control {
                background: var(--crm-surface-2);
                color: var(--crm-text);
                border-color: var(--crm-border);
            }

            .media-picker-modal {
                position: fixed;
                inset: 0;
                z-index: 120;
                display: none;
                align-items: center;
                justify-content: center;
                padding: 1rem;
            }
            .media-picker-modal.is-open {
                display: flex;
            }
            .media-picker-modal__backdrop {
                position: absolute;
                inset: 0;
                border: 0;
                background: rgba(0, 0, 0, 0.72);
                cursor: pointer;
            }
            .media-picker-modal__panel {
                position: relative;
                z-index: 1;
                display: flex;
                flex-direction: column;
                width: 100%;
                max-width: 48rem;
                max-height: 85vh;
                overflow: hidden;
                border: 1px solid var(--crm-border);
                border-radius: 12px;
                background: var(--crm-surface);
                box-shadow: 0 24px 60px rgba(0, 0, 0, 0.55);
            }
            .media-picker-modal__header {
                display: flex;
                align-items: center;
                justify-content: space-between;
                gap: 1rem;
                padding: 14px 16px;
                border-bottom: 1px solid var(--crm-border);
            }
            .media-picker-modal__header h2 {
                margin: 0;
                font-size: var(--fs-sm);
                font-weight: 700;
                color: var(--crm-text);
            }
            .media-picker-modal__close {
                display: inline-flex;
                align-items: center;
                justify-content: center;
                width: 32px;
                height: 32px;
                border: 1px solid var(--crm-border);
                border-radius: 8px;
                color: var(--crm-muted);
                background: transparent;
                cursor: pointer;
            }
            .media-picker-modal__close:hover {
                color: var(--crm-text);
                background: var(--crm-surface-2);
            }
            .media-picker-modal__upload {
                padding: 14px 16px;
                border-bottom: 1px solid var(--crm-border);
            }
            .media-picker-modal__drop {
                position: relative;
                display: flex;
                flex-direction: column;
                align-items: center;
                justify-content: center;
                gap: 4px;
                min-height: 7rem;
                padding: 1.25rem;
                text-align: center;
                cursor: pointer;
                border: 1.5px dashed rgba(129, 140, 248, 0.45);
                border-radius: 12px;
                background: var(--crm-surface-2);
                color: var(--crm-text-2);
                transition: border-color 0.15s, box-shadow 0.15s;
            }
            .media-picker-modal__drop.is-dragging,
            .media-picker-modal__drop:hover {
                border-color: rgba(129, 140, 248, 0.9);
                box-shadow: 0 0 0 4px rgba(99, 102, 241, 0.12);
            }
            .media-picker-modal__file {
                position: absolute !important;
                width: 1px !important;
                height: 1px !important;
                opacity: 0 !important;
                pointer-events: none;
            }
            .media-picker-modal__drop-icon {
                width: 42px;
                height: 42px;
                margin-bottom: 4px;
                border-radius: 50%;
                display: grid;
                place-items: center;
                background: rgba(99, 102, 241, 0.16);
                color: #a5b4fc;
            }
            .media-picker-modal__drop p {
                margin: 0;
                font-size: 0.9rem;
            }
            .media-picker-modal__drop strong {
                color: var(--crm-text);
            }
            .media-picker-modal__drop small {
                color: var(--crm-muted);
                font-size: 0.75rem;
            }
            .media-picker-modal__status {
                margin: 8px 0 0;
                color: var(--crm-purple);
                font-size: 0.8rem;
            }
            .media-picker-modal__error {
                margin: 8px 0 0;
                color: #fb7185;
                font-size: 0.85rem;
            }
            .media-picker-modal__grid {
                flex: 1;
                overflow-y: auto;
                padding: 14px 16px 16px;
                min-height: 12rem;
            }
            .media-picker-modal__empty {
                margin: 0;
                padding: 2.5rem 0;
                text-align: center;
                color: var(--crm-muted);
                font-size: 0.9rem;
            }
            .media-picker-modal__cards {
                display: grid;
                grid-template-columns: repeat(2, minmax(0, 1fr));
                gap: 0.75rem;
            }
            @media (min-width: 640px) {
                .media-picker-modal__cards { grid-template-columns: repeat(3, minmax(0, 1fr)); }
            }
            @media (min-width: 768px) {
                .media-picker-modal__cards { grid-template-columns: repeat(4, minmax(0, 1fr)); }
            }
            .media-pick-item {
                display: flex;
                flex-direction: column;
                overflow: hidden;
                border: 1px solid var(--crm-border);
                border-radius: 10px;
                background: var(--crm-surface-2);
                text-align: left;
                color: inherit;
                cursor: pointer;
                transition: border-color 0.15s, transform 0.15s;
            }
            .media-pick-item:hover {
                border-color: rgba(129, 140, 248, 0.7);
                transform: translateY(-1px);
            }
            .media-pick-item:disabled {
                opacity: 0.5;
                cursor: not-allowed;
                transform: none;
            }
            .media-pick-item__thumb {
                aspect-ratio: 4 / 3;
                background: #0b1020;
                overflow: hidden;
            }
            .media-pick-item__thumb img {
                width: 100%;
                height: 100%;
                object-fit: cover;
                display: block;
            }
            .media-pick-item__meta {
                padding: 0.55rem 0.65rem;
                border-top: 1px solid var(--crm-border);
            }
            .media-pick-item__meta p:first-child {
                margin: 0;
                font-size: 0.75rem;
                color: var(--crm-text);
                white-space: nowrap;
                overflow: hidden;
                text-overflow: ellipsis;
            }
            .media-pick-item__meta p:last-child {
                margin: 0.2rem 0 0;
                font-size: 0.62rem;
                letter-spacing: 0.08em;
                text-transform: uppercase;
                color: var(--crm-purple);
            }
        </style>
    @endpush

    @push('modals')
        @include('screens.admin.partials.media-picker-modal')
    @endpush

    @push('scripts')
        <script src="https://cdn.jsdelivr.net/npm/jquery@3.7.1/dist/jquery.min.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/summernote@0.8.20/dist/summernote-lite.min.js"></script>
        <script>
            (function () {
                var activeEditorSelector = '#description';
                var libraryUrl = @json(route('admin.media.library'));
                var uploadUrl = @json(route('admin.media.upload'));

                function plainTextLength(html) {
                    var tmp = document.createElement('div');
                    tmp.innerHTML = html || '';
                    return (tmp.textContent || tmp.innerText || '').replace(/\u00a0/g, ' ').trim().length;
                }

                function updateCharCounter(selector, length, max) {
                    var counter = document.querySelector('[data-char-count][data-for="' + selector.replace(/^#/, '') + '"]');
                    if (!counter) return;
                    var current = counter.querySelector('[data-char-current]');
                    if (current) current.textContent = String(length);
                    counter.classList.toggle('is-limit', max > 0 && length >= max);
                }

                function initSummernoteEditors() {
                    if (!window.jQuery || !jQuery.fn.summernote) {
                        return;
                    }

                    jQuery('textarea[data-summernote]').each(function () {
                        var $el = jQuery(this);
                        if ($el.next('.note-editor').length) {
                            return;
                        }

                        var height = parseInt($el.attr('data-height') || '220', 10);
                        var placeholder = $el.attr('placeholder') || 'Write content…';
                        var maxLength = parseInt($el.attr('data-maxlength') || '0', 10);
                        var selector = '#' + ($el.attr('id') || '');

                        var options = {
                            placeholder: placeholder,
                            height: height,
                            width: '100%',
                            dialogsInBody: true,
                            toolbar: [
                                ['style', ['bold', 'italic', 'underline', 'clear']],
                                ['para', ['ul', 'ol', 'paragraph']],
                                ['insert', ['link']],
                                ['view', ['codeview']],
                            ],
                        };

                        if (maxLength > 0) {
                            options.callbacks = {
                                onKeydown: function (e) {
                                    var length = plainTextLength($el.summernote('code'));
                                    var isPrintable = e.key && e.key.length === 1;
                                    var isControl = e.ctrlKey || e.metaKey || e.altKey;
                                    if (isPrintable && !isControl && length >= maxLength) {
                                        e.preventDefault();
                                    }
                                },
                                onPaste: function (e) {
                                    e.preventDefault();
                                    var clipboard = (e.originalEvent || e).clipboardData;
                                    var text = clipboard ? clipboard.getData('text/plain') : '';
                                    var current = plainTextLength($el.summernote('code'));
                                    var remaining = Math.max(0, maxLength - current);
                                    if (!remaining || !text) return;
                                    document.execCommand('insertText', false, text.slice(0, remaining));
                                },
                                onChange: function (contents) {
                                    updateCharCounter(selector, plainTextLength(contents), maxLength);
                                },
                                onInit: function () {
                                    updateCharCounter(selector, plainTextLength($el.summernote('code')), maxLength);
                                },
                            };
                        }

                        $el.summernote(options);
                    });
                }

                function initMediaPicker() {
                    var modal = document.getElementById('media-picker-modal');
                    if (!modal) return;

                    var grid = document.getElementById('media-picker-grid');
                    var errorEl = document.getElementById('media-picker-error');
                    var drop = document.getElementById('media-picker-drop');
                    var fileInput = document.getElementById('media-picker-file');
                    var uploadStatus = document.getElementById('media-picker-upload-status');
                    var csrf = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';

                    function openModal(editorSelector) {
                        activeEditorSelector = editorSelector || '#description';
                        modal.hidden = false;
                        modal.classList.add('is-open');
                        modal.setAttribute('aria-hidden', 'false');
                        document.body.style.overflow = 'hidden';
                        loadLibrary();
                    }

                    function closeModal() {
                        modal.classList.remove('is-open');
                        modal.hidden = true;
                        modal.setAttribute('aria-hidden', 'true');
                        document.body.style.overflow = '';
                        hideError();
                    }

                    function hideError() {
                        errorEl.hidden = true;
                        errorEl.textContent = '';
                    }

                    function showError(message) {
                        errorEl.textContent = message;
                        errorEl.hidden = false;
                    }

                    function insertIntoEditor(url, title) {
                        if (!url || !window.jQuery || !jQuery.fn.summernote) return;
                        var $el = jQuery(activeEditorSelector);
                        if (!$el.length || !$el.next('.note-editor').length) return;

                        $el.summernote('focus');
                        $el.summernote('insertImage', url, function ($image) {
                            $image.css({ maxWidth: '100%', height: 'auto' });
                            if (title) $image.attr('alt', title);
                        });
                        closeModal();
                    }

                    function escapeHtml(value) {
                        return String(value || '')
                            .replace(/&/g, '&amp;')
                            .replace(/"/g, '&quot;')
                            .replace(/</g, '&lt;')
                            .replace(/>/g, '&gt;');
                    }

                    function renderItems(items) {
                        if (!items.length) {
                            grid.innerHTML = '<p class="media-picker-modal__empty">No media uploaded yet.</p>';
                            return;
                        }

                        grid.innerHTML = `
                            <div class="media-picker-modal__cards">
                                ${items.map(function (item) {
                                    var title = escapeHtml(item.title || 'Untitled');
                                    var url = escapeHtml(item.image_url || '');
                                    return `
                                        <button
                                            type="button"
                                            class="media-pick-item"
                                            data-url="${url}"
                                            data-title="${title}"
                                            ${item.image_url ? '' : 'disabled'}
                                        >
                                            <div class="media-pick-item__thumb">
                                                ${item.image_url
                                                    ? `<img src="${url}" alt="">`
                                                    : `<div class="media-picker-modal__empty">No image</div>`}
                                            </div>
                                            <div class="media-pick-item__meta">
                                                <p title="${title}">${title}</p>
                                                <p>Insert</p>
                                            </div>
                                        </button>
                                    `;
                                }).join('')}
                            </div>
                        `;

                        grid.querySelectorAll('.media-pick-item').forEach(function (btn) {
                            btn.addEventListener('click', function () {
                                insertIntoEditor(btn.getAttribute('data-url'), btn.getAttribute('data-title'));
                            });
                        });
                    }

                    async function loadLibrary() {
                        grid.innerHTML = '<p class="media-picker-modal__empty">Loading media…</p>';
                        hideError();
                        try {
                            var response = await fetch(libraryUrl, {
                                headers: {
                                    Accept: 'application/json',
                                    'X-Requested-With': 'XMLHttpRequest',
                                },
                                credentials: 'same-origin',
                            });
                            if (!response.ok) throw new Error('Failed to load media.');
                            var data = await response.json();
                            renderItems(data.media || []);
                        } catch (_) {
                            grid.innerHTML = '';
                            showError('Could not load media library.');
                        }
                    }

                    async function uploadFile(file) {
                        if (!file || !file.type.startsWith('image/')) return;
                        hideError();
                        uploadStatus.textContent = 'Uploading…';
                        uploadStatus.hidden = false;

                        var body = new FormData();
                        body.append('image', file);
                        body.append('title', file.name.replace(/\.[^.]+$/, '') || 'Untitled media');

                        try {
                            var response = await fetch(uploadUrl, {
                                method: 'POST',
                                headers: {
                                    Accept: 'application/json',
                                    'X-Requested-With': 'XMLHttpRequest',
                                    'X-CSRF-TOKEN': csrf,
                                },
                                credentials: 'same-origin',
                                body: body,
                            });
                            var data = await response.json();
                            if (!response.ok) {
                                var firstError = data.errors ? Object.values(data.errors).flat()[0] : null;
                                throw new Error(firstError || data.message || 'Upload failed.');
                            }
                            await loadLibrary();
                            if (data.media && data.media.image_url) {
                                insertIntoEditor(data.media.image_url, data.media.title);
                            }
                        } catch (err) {
                            showError(err instanceof Error ? err.message : 'Upload failed.');
                        } finally {
                            uploadStatus.hidden = true;
                            uploadStatus.textContent = '';
                            fileInput.value = '';
                        }
                    }

                    document.querySelectorAll('[data-open-media-picker]').forEach(function (btn) {
                        btn.addEventListener('click', function () {
                            openModal(btn.getAttribute('data-editor') || '#description');
                        });
                    });
                    document.querySelectorAll('[data-close-media-picker]').forEach(function (btn) {
                        btn.addEventListener('click', closeModal);
                    });
                    document.addEventListener('keydown', function (e) {
                        if (e.key === 'Escape' && modal.classList.contains('is-open')) closeModal();
                    });

                    drop.addEventListener('click', function () { fileInput.click(); });
                    drop.addEventListener('keydown', function (e) {
                        if (e.key === 'Enter' || e.key === ' ') {
                            e.preventDefault();
                            fileInput.click();
                        }
                    });
                    drop.addEventListener('dragover', function (e) {
                        e.preventDefault();
                        drop.classList.add('is-dragging');
                    });
                    drop.addEventListener('dragleave', function () {
                        drop.classList.remove('is-dragging');
                    });
                    drop.addEventListener('drop', function (e) {
                        e.preventDefault();
                        drop.classList.remove('is-dragging');
                        uploadFile(e.dataTransfer.files && e.dataTransfer.files[0] ? e.dataTransfer.files[0] : null);
                    });
                    fileInput.addEventListener('change', function () {
                        uploadFile(fileInput.files && fileInput.files[0] ? fileInput.files[0] : null);
                    });
                }

                document.addEventListener('DOMContentLoaded', function () {
                    initSummernoteEditors();
                    initMediaPicker();
                });

                document.addEventListener('submit', function (event) {
                    var form = event.target;
                    if (!form || !form.querySelector) {
                        return;
                    }
                    if (!window.jQuery || !jQuery.fn.summernote) {
                        return;
                    }
                    jQuery(form).find('textarea[data-summernote]').each(function () {
                        var $el = jQuery(this);
                        if ($el.next('.note-editor').length) {
                            $el.val($el.summernote('code'));
                        }
                    });
                }, true);
            })();
        </script>
    @endpush
@endonce
