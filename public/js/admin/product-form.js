(function () {
    'use strict';

    var typeSelect = document.getElementById('product-type');
    var simpleFields = document.getElementById('simple-fields');
    var variableFields = document.getElementById('variable-fields');
    var attributesList = document.getElementById('attributes-list');
    var variationsBody = document.getElementById('variations-body');
    var variationsEmpty = document.getElementById('variations-empty');
    var addAttributeBtn = document.getElementById('add-attribute');
    var generateBtn = document.getElementById('generate-variations');

    var MAX_BYTES = 5 * 1024 * 1024;
    var IMAGE_RE = /\.(jpe?g|png|webp|gif)$/i;

    function escapeHtml(value) {
        return String(value)
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;');
    }

    function notify(message) {
        if (window.Swal && typeof window.Swal.fire === 'function') {
            window.Swal.fire({
                icon: 'info',
                text: message,
                buttonsStyling: false,
                customClass: { popup: 'aqua-swal', confirmButton: 'btn-aqua' },
            });
            return;
        }
        window.alert(message);
    }

    function isValidImage(file) {
        var typeOk = (file.type && file.type.indexOf('image/') === 0) || IMAGE_RE.test(file.name || '');
        return typeOk && file.size <= MAX_BYTES;
    }

    /* ---------- Simple / variable toggle ---------- */

    function toggleType() {
        var isVariable = typeSelect && typeSelect.value === 'variable';
        if (simpleFields) simpleFields.classList.toggle('is-hidden', isVariable);
        if (variableFields) variableFields.classList.toggle('is-hidden', !isVariable);
    }

    /* ---------- Attributes ---------- */

    function reindexAttributes() {
        if (!attributesList) return;
        attributesList.querySelectorAll('.attribute-row').forEach(function (row, i) {
            var name = row.querySelector('.attr-name');
            var opts = row.querySelector('.attr-options');
            if (name) name.name = 'attributes[' + i + '][name]';
            if (opts) opts.name = 'attributes[' + i + '][options]';
        });
    }

    function initAttributes() {
        if (!addAttributeBtn || !attributesList) return;

        addAttributeBtn.addEventListener('click', function () {
            var i = attributesList.querySelectorAll('.attribute-row').length;
            attributesList.insertAdjacentHTML(
                'beforeend',
                '<div class="attribute-row">' +
                    '<input type="text" name="attributes[' + i + '][name]" class="aqua-input attr-name" placeholder="e.g. Size">' +
                    '<input type="text" name="attributes[' + i + '][options]" class="aqua-input attr-options" placeholder="Comma separated: Small, Medium">' +
                    '<button type="button" class="crm-action-btn is-danger remove-attribute" title="Remove attribute" aria-label="Remove attribute">' +
                        '<i class="fa-solid fa-trash"></i>' +
                    '</button>' +
                '</div>'
            );
        });

        attributesList.addEventListener('click', function (e) {
            var btn = e.target.closest('.remove-attribute');
            if (!btn) return;
            var row = btn.closest('.attribute-row');
            if (!row) return;

            if (attributesList.querySelectorAll('.attribute-row').length === 1) {
                row.querySelectorAll('input').forEach(function (el) { el.value = ''; });
                return;
            }

            row.remove();
            reindexAttributes();
        });
    }

    /* ---------- Variations ---------- */

    function cartesian(arrays) {
        return arrays.reduce(function (acc, curr) {
            var next = [];
            acc.forEach(function (a) {
                curr.forEach(function (b) {
                    next.push(a.concat([b]));
                });
            });
            return next;
        }, [[]]);
    }

    function variationRowHtml(i, label, combo) {
        var hidden = combo.map(function (c) {
            return '<input type="hidden" name="variations[' + i + '][options][' + escapeHtml(c.name) + ']" value="' + escapeHtml(c.value) + '">';
        }).join('');

        return (
            '<tr class="variation-row" data-key="' + escapeHtml(label) + '">' +
                '<td>' +
                    '<div class="variation-image">' +
                        '<label class="variation-image__thumb" title="Upload image">' +
                            '<span class="variation-image__placeholder"><i class="fa-solid fa-plus"></i></span>' +
                            '<input type="file" name="variations[' + i + '][image_file]" accept="image/*" class="variation-image__input">' +
                        '</label>' +
                        '<input type="hidden" name="variations[' + i + '][remove_image]" value="0" class="variation-image__remove-flag">' +
                        '<button type="button" class="variation-image__remove" title="Remove image" aria-label="Remove image">' +
                            '<i class="fa-solid fa-trash"></i>' +
                        '</button>' +
                    '</div>' +
                '</td>' +
                '<td>' +
                    '<strong class="variation-label">' + escapeHtml(label) + '</strong>' +
                    hidden +
                    '<input type="hidden" name="variations[' + i + '][image]" value="">' +
                '</td>' +
                '<td><input type="text" name="variations[' + i + '][sku]" class="aqua-input" value=""></td>' +
                '<td><input type="number" step="0.01" min="0" name="variations[' + i + '][price]" class="aqua-input" value=""></td>' +
                '<td><input type="number" min="0" name="variations[' + i + '][stock]" class="aqua-input" value=""></td>' +
                '<td>' +
                    '<input type="hidden" name="variations[' + i + '][is_active]" value="0">' +
                    '<input type="checkbox" name="variations[' + i + '][is_active]" value="1" class="aqua-checkbox" checked>' +
                '</td>' +
            '</tr>'
        );
    }

    function initGenerateVariations() {
        if (!generateBtn || !attributesList || !variationsBody) return;

        generateBtn.addEventListener('click', function () {
            var attrs = [];

            attributesList.querySelectorAll('.attribute-row').forEach(function (row) {
                var name = ((row.querySelector('.attr-name') || {}).value || '').trim();
                var options = ((row.querySelector('.attr-options') || {}).value || '')
                    .split(',')
                    .map(function (v) { return v.trim(); })
                    .filter(Boolean);

                if (name && options.length) {
                    attrs.push({ name: name, options: options });
                }
            });

            if (!attrs.length) {
                notify('Add at least one attribute with options first.');
                return;
            }

            var lists = attrs.map(function (a) {
                return a.options.map(function (opt) {
                    return { name: a.name, value: opt };
                });
            });

            var combos = cartesian(lists);

            var existingRows = {};
            variationsBody.querySelectorAll('.variation-row').forEach(function (row) {
                var key = row.getAttribute('data-key');
                if (key) existingRows[key] = row;
            });
            variationsBody.innerHTML = '';

            combos.forEach(function (combo, i) {
                var label = combo.map(function (c) { return c.name + ': ' + c.value; }).join(' / ');
                var existing = existingRows[label];

                if (existing) {
                    existing.querySelectorAll('[name^="variations["]').forEach(function (el) {
                        el.name = el.name.replace(/^variations\[[^\]]*\]/, 'variations[' + i + ']');
                    });
                    variationsBody.appendChild(existing);
                    return;
                }

                variationsBody.insertAdjacentHTML('beforeend', variationRowHtml(i, label, combo));
            });

            if (variationsEmpty) variationsEmpty.classList.toggle('is-hidden', combos.length > 0);
        });
    }

    /* ---------- Variation images ---------- */

    function setVariationThumb(wrap, url) {
        var thumb = wrap.querySelector('.variation-image__thumb');
        if (!thumb) return;
        var input = thumb.querySelector('.variation-image__input');

        thumb.querySelectorAll('img, .variation-image__placeholder').forEach(function (el) { el.remove(); });

        if (url) {
            var img = document.createElement('img');
            img.src = url;
            img.alt = 'Variation image';
            thumb.insertBefore(img, input);
        } else {
            var ph = document.createElement('span');
            ph.className = 'variation-image__placeholder';
            ph.innerHTML = '<i class="fa-solid fa-plus"></i>';
            thumb.insertBefore(ph, input);
        }

        wrap.classList.toggle('has-image', Boolean(url));
    }

    function initVariationImages() {
        if (!variationsBody) return;

        variationsBody.addEventListener('change', function (e) {
            var input = e.target.closest('.variation-image__input');
            if (!input || !input.files || !input.files.length) return;

            var wrap = input.closest('.variation-image');
            if (!wrap) return;

            var file = input.files[0];
            if (!isValidImage(file)) {
                input.value = '';
                notify('Please choose a valid image (JPG, PNG, WEBP or GIF) up to 5MB.');
                return;
            }

            var flag = wrap.querySelector('.variation-image__remove-flag');
            if (flag) flag.value = '0';
            setVariationThumb(wrap, URL.createObjectURL(file));
        });

        variationsBody.addEventListener('click', function (e) {
            var btn = e.target.closest('.variation-image__remove');
            if (!btn) return;
            e.preventDefault();

            var wrap = btn.closest('.variation-image');
            if (!wrap) return;

            var input = wrap.querySelector('.variation-image__input');
            var flag = wrap.querySelector('.variation-image__remove-flag');
            if (input) input.value = '';
            if (flag) flag.value = '1';
            setVariationThumb(wrap, '');
        });
    }

    /* ---------- Gallery ---------- */

    function initGallery() {
        var wrap = document.getElementById('product-gallery-upload');
        var input = document.getElementById('product-gallery');
        var grid = document.getElementById('product-gallery-previews');
        var removals = document.getElementById('product-gallery-removals');
        var hint = document.getElementById('product-gallery-hint');
        if (!wrap || !input || !grid) return;

        var defaultHint = hint ? hint.textContent : '';
        var selected = new DataTransfer();

        function existingCount() {
            return grid.querySelectorAll('.aqua-gallery-grid__item[data-existing-id]').length;
        }

        function syncMeta() {
            var total = existingCount() + selected.files.length;
            wrap.classList.toggle('has-image', total > 0);
            grid.classList.toggle('is-empty', total === 0);

            if (hint) {
                hint.textContent = total
                    ? total + ' image' + (total === 1 ? '' : 's') + (selected.files.length ? ' (' + selected.files.length + ' new)' : ' in gallery')
                    : defaultHint;
            }
        }

        function rebuildSelectedFromDom() {
            var next = new DataTransfer();
            grid.querySelectorAll('.aqua-gallery-grid__item--new').forEach(function (item) {
                if (item._file) next.items.add(item._file);
            });
            selected = next;
            try { input.files = selected.files; } catch (err) { /* noop */ }
        }

        function markExistingRemoved(id) {
            if (!removals || !id) return;
            var hidden = document.createElement('input');
            hidden.type = 'hidden';
            hidden.name = 'remove_gallery[]';
            hidden.value = String(id);
            removals.appendChild(hidden);
        }

        function addFiles(files) {
            if (!files || !files.length) return;
            var rejected = false;

            Array.prototype.forEach.call(files, function (file) {
                if (!isValidImage(file)) {
                    rejected = true;
                    return;
                }

                selected.items.add(file);

                var item = document.createElement('div');
                item.className = 'aqua-gallery-grid__item aqua-gallery-grid__item--new';
                item._file = file;
                item.innerHTML =
                    '<img src="' + URL.createObjectURL(file) + '" alt="' + escapeHtml(file.name || 'Preview') + '">' +
                    '<button type="button" class="aqua-gallery-grid__remove" title="Remove image" aria-label="Remove image">' +
                        '<i class="fa-solid fa-trash"></i>' +
                    '</button>';
                grid.appendChild(item);
            });

            try { input.files = selected.files; } catch (err) { /* noop */ }
            syncMeta();

            if (rejected) {
                notify('Some files were skipped. Use JPG, PNG, WEBP or GIF images up to 5MB each.');
            }
        }

        grid.addEventListener('click', function (e) {
            var removeBtn = e.target.closest('.aqua-gallery-grid__remove');
            if (!removeBtn) return;
            e.preventDefault();
            e.stopPropagation();

            var item = removeBtn.closest('.aqua-gallery-grid__item');
            if (!item) return;

            var existingId = item.getAttribute('data-existing-id');
            if (existingId) markExistingRemoved(existingId);

            item.remove();
            rebuildSelectedFromDom();
            syncMeta();
        });

        input.addEventListener('change', function () {
            addFiles(Array.prototype.slice.call(input.files || []));
        });

        ['dragenter', 'dragover'].forEach(function (evt) {
            wrap.addEventListener(evt, function (e) {
                e.preventDefault();
                e.stopPropagation();
                wrap.classList.add('is-dragover');
            });
        });

        ['dragleave', 'dragend', 'drop'].forEach(function (evt) {
            wrap.addEventListener(evt, function (e) {
                e.preventDefault();
                e.stopPropagation();
                wrap.classList.remove('is-dragover');
            });
        });

        wrap.addEventListener('drop', function (e) {
            if (e.dataTransfer && e.dataTransfer.files && e.dataTransfer.files.length) {
                addFiles(e.dataTransfer.files);
            }
        });

        syncMeta();
    }

    function initCharCounters() {
        document.querySelectorAll('[data-char-count][data-for]').forEach(function (counter) {
            var input = document.getElementById(counter.getAttribute('data-for'));
            var current = counter.querySelector('[data-char-current]');
            if (!input || !current) return;

            function refresh() {
                var max = parseInt(input.getAttribute('maxlength') || input.dataset.maxlength || '0', 10);
                var length = (input.value || '').length;
                if (max > 0 && length > max) {
                    input.value = input.value.slice(0, max);
                    length = max;
                }
                current.textContent = String(length);
                counter.classList.toggle('is-limit', max > 0 && length >= max);
            }

            input.addEventListener('input', refresh);
            refresh();
        });
    }

    /* ---------- Init ---------- */

    if (typeSelect) {
        typeSelect.addEventListener('change', toggleType);
        toggleType();
    }

    initAttributes();
    initGenerateVariations();
    initVariationImages();
    initGallery();
    initCharCounters();
})();
