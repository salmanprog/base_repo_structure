(() => {
    const DEBOUNCE_MS = 300;
    let timer = null;
    let controller = null;
    let activeForm = null;

    function listingRoot(el) {
        return el.closest('.crm-listing');
    }

    function setLoading(form, isLoading) {
        if (!form) return;
        const root = listingRoot(form);
        const search = form.querySelector('.crm-search');
        search?.classList.toggle('is-loading', isLoading);
        root?.querySelector('.crm-listing__table')?.classList.toggle('is-searching', isLoading);
    }

    function buildUrl(form) {
        const action = form.getAttribute('action') || window.location.pathname;
        const params = new URLSearchParams(new FormData(form));
        const query = params.toString();
        return query ? `${action}?${query}` : action;
    }

    async function refreshListing(form) {
        const root = listingRoot(form);
        if (!root) return;

        const tableWrap = root.querySelector('.crm-listing__table');
        if (!tableWrap) return;

        const url = buildUrl(form);

        if (controller) {
            controller.abort();
        }
        controller = new AbortController();
        activeForm = form;
        setLoading(form, true);

        try {
            const response = await fetch(url, {
                headers: {
                    Accept: 'text/html',
                    'X-Requested-With': 'XMLHttpRequest',
                },
                credentials: 'same-origin',
                signal: controller.signal,
            });

            if (!response.ok) {
                throw new Error('Search failed');
            }

            const html = await response.text();
            const doc = new DOMParser().parseFromString(html, 'text/html');
            const nextTable = doc.querySelector('.crm-listing__table');

            if (nextTable) {
                tableWrap.replaceWith(nextTable);
            }

            window.history.replaceState({}, '', url);
        } catch (error) {
            if (error.name !== 'AbortError') {
                console.error(error);
            }
        } finally {
            if (activeForm === form) {
                setLoading(form, false);
                activeForm = null;
            }
        }
    }

    function scheduleSearch(form) {
        clearTimeout(timer);
        setLoading(form, true);
        timer = setTimeout(() => refreshListing(form), DEBOUNCE_MS);
    }

    document.addEventListener('input', (event) => {
        const input = event.target.closest('.crm-listing form[method="get"] input[name="q"]');
        if (!input) return;
        scheduleSearch(input.form);
    });

    document.addEventListener('change', (event) => {
        const field = event.target.closest('.crm-listing form[method="get"] select, .crm-listing form[method="get"] input[type="date"]');
        if (!field || !field.form) return;
        refreshListing(field.form);
    });

    document.addEventListener('submit', (event) => {
        const form = event.target.closest('.crm-listing form[method="get"]');
        if (!form) return;
        event.preventDefault();
        clearTimeout(timer);
        refreshListing(form);
    });
})();
