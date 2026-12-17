(() => {
    const form = document.querySelector('[data-menu-builder]');
    const list = document.querySelector('[data-menu-list]');
    const empty = document.querySelector('[data-menu-empty]');
    const jsonInput = document.getElementById('menu-items-json');
    if (!form || !list || !jsonInput || typeof Sortable === 'undefined') return;

    const treeData = JSON.parse(document.getElementById('menu-tree-data')?.textContent || '[]');
    let uid = 0;

    function nextId() {
        return `tmp-${Date.now()}-${uid++}`;
    }

    function escapeHtml(value) {
        return String(value ?? '')
            .replaceAll('&', '&amp;')
            .replaceAll('<', '&lt;')
            .replaceAll('>', '&gt;')
            .replaceAll('"', '&quot;')
            .replaceAll("'", '&#039;');
    }

    function createItemEl(data = {}) {
        const el = document.createElement('div');
        el.className = 'menu-item';
        el.dataset.itemId = String(data.id || nextId());
        el.dataset.type = data.type || 'custom';
        el.dataset.pageId = data.page_id != null ? String(data.page_id) : '';
        el.dataset.url = data.url || '';
        el.dataset.target = data.target || '_self';
        el.dataset.title = data.title || 'Menu item';

        el.innerHTML = `
            <div class="menu-item__card">
                <button type="button" class="menu-item__handle" title="Drag" aria-label="Drag">
                    <i class="fa-solid fa-grip-vertical"></i>
                </button>
                <button type="button" class="menu-item__summary" data-toggle-item>
                    <span class="menu-item__title-text">${escapeHtml(data.title || 'Menu item')}</span>
                    <span class="menu-item__type">${escapeHtml((data.type || 'custom') === 'page' ? 'Page' : 'Custom')}</span>
                    <i class="fa-solid fa-chevron-down"></i>
                </button>
                <button type="button" class="menu-item__remove" data-remove-item title="Remove" aria-label="Remove">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>
            <div class="menu-item__settings" hidden>
                <div class="aqua-field">
                    <label>Navigation Label</label>
                    <input type="text" class="aqua-input" data-field-title value="${escapeHtml(data.title || '')}">
                </div>
                <div class="aqua-field" data-url-field ${(data.type || 'custom') === 'page' ? 'hidden' : ''}>
                    <label>URL</label>
                    <input type="text" class="aqua-input" data-field-url value="${escapeHtml(data.url || '')}">
                </div>
                <div class="aqua-field">
                    <label class="menu-item__checkbox">
                        <input type="checkbox" data-field-blank ${(data.target || '_self') === '_blank' ? 'checked' : ''}>
                        <span>Open link in a new tab</span>
                    </label>
                </div>
                <button type="button" class="menu-item__remove-link" data-remove-item>Remove</button>
            </div>
            <div class="menu-item__children" data-children></div>
        `;

        return el;
    }

    function syncEmpty() {
        if (!empty) return;
        empty.hidden = list.children.length > 0;
    }

    function bindItem(el) {
        const titleInput = el.querySelector('[data-field-title]');
        const urlInput = el.querySelector('[data-field-url]');
        const blankInput = el.querySelector('[data-field-blank]');
        const titleText = el.querySelector('.menu-item__title-text');

        el.querySelector('[data-toggle-item]')?.addEventListener('click', () => {
            const settings = el.querySelector('.menu-item__settings');
            if (!settings) return;
            settings.hidden = !settings.hidden;
            el.classList.toggle('is-open', !settings.hidden);
        });

        titleInput?.addEventListener('input', () => {
            el.dataset.title = titleInput.value;
            if (titleText) titleText.textContent = titleInput.value || 'Menu item';
        });

        urlInput?.addEventListener('input', () => {
            el.dataset.url = urlInput.value;
        });

        blankInput?.addEventListener('change', () => {
            el.dataset.target = blankInput.checked ? '_blank' : '_self';
        });
    }

    function initSortable(container) {
        return Sortable.create(container, {
            group: 'menu-items',
            handle: '.menu-item__handle',
            animation: 150,
            fallbackOnBody: true,
            swapThreshold: 0.65,
            emptyInsertThreshold: 12,
            onEnd: syncEmpty,
        });
    }

    function addItem(data, parentChildren = list) {
        const el = createItemEl(data);
        parentChildren.appendChild(el);
        bindItem(el);
        initSortable(el.querySelector('[data-children]'));
        (data.children || []).forEach((child) => addItem(child, el.querySelector('[data-children]')));
        syncEmpty();
        return el;
    }

    function serializeList(container) {
        return Array.from(container.children).map((el) => {
            const title = el.querySelector('[data-field-title]')?.value?.trim() || el.dataset.title || 'Menu item';
            const type = el.dataset.type || 'custom';
            const pageId = el.dataset.pageId ? Number(el.dataset.pageId) : null;
            const url = el.querySelector('[data-field-url]')?.value?.trim() || el.dataset.url || '';
            const target = el.querySelector('[data-field-blank]')?.checked ? '_blank' : '_self';
            const childrenWrap = el.querySelector(':scope > [data-children]');

            return {
                title,
                type,
                page_id: type === 'page' ? pageId : null,
                url: type === 'custom' ? (url || '#') : '',
                target,
                children: childrenWrap ? serializeList(childrenWrap) : [],
            };
        });
    }

    // Accordions
    document.querySelectorAll('[data-menu-accordion]').forEach((box) => {
        const toggle = box.querySelector('[data-accordion-toggle]');
        const body = box.querySelector('[data-accordion-body]');
        if (!toggle || !body) return;
        toggle.addEventListener('click', () => {
            const open = toggle.classList.toggle('is-open');
            body.hidden = !open;
        });
    });

    // Add pages
    document.querySelector('[data-add-pages]')?.addEventListener('click', () => {
        document.querySelectorAll('.menu-pages-list__item input:checked').forEach((input) => {
            addItem({
                title: input.dataset.pageTitle,
                url: input.dataset.pageUrl,
                type: 'page',
                page_id: Number(input.dataset.pageId),
                target: '_self',
                children: [],
            });
            input.checked = false;
        });
    });

    // Add custom link
    document.querySelector('[data-add-custom]')?.addEventListener('click', () => {
        const urlInput = document.querySelector('[data-custom-url]');
        const labelInput = document.querySelector('[data-custom-label]');
        const url = urlInput?.value?.trim() || '';
        const title = labelInput?.value?.trim() || '';
        if (!title) {
            labelInput?.focus();
            return;
        }
        addItem({
            title,
            url: url || '#',
            type: 'custom',
            page_id: null,
            target: '_self',
            children: [],
        });
        if (urlInput) urlInput.value = '';
        if (labelInput) labelInput.value = '';
    });

    // Remove item
    list.addEventListener('click', (event) => {
        const btn = event.target.closest('[data-remove-item]');
        if (!btn) return;
        btn.closest('.menu-item')?.remove();
        syncEmpty();
    });

    function showPageLoader() {
        const loader = document.querySelector('.aqua-loader');
        if (!loader) return;
        loader.classList.remove('is-done');
        loader.setAttribute('aria-hidden', 'false');
    }

    // Delete menu
    document.querySelector('[data-delete-menu]')?.addEventListener('click', () => {
        if (!confirm('Delete this menu?')) return;
        showPageLoader();
        document.getElementById('menu-delete-form')?.submit();
    });

    // Save
    form.addEventListener('submit', () => {
        jsonInput.value = JSON.stringify(serializeList(list));
        showPageLoader();
    });

    // Boot
    initSortable(list);
    (Array.isArray(treeData) ? treeData : []).forEach((item) => addItem(item));
    syncEmpty();
})();
