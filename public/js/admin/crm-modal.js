(() => {
    const modal = document.getElementById('crm-form-modal');
    if (!modal) return;

    const titleEl = modal.querySelector('[data-modal-title]');
    const bodyEl = modal.querySelector('[data-modal-body]');
    const focusableSelector = 'button, [href], input, select, textarea, [tabindex]:not([tabindex="-1"])';

    function openShell(title) {
        if (titleEl) titleEl.textContent = title || 'Form';
        bodyEl.innerHTML = '<div class="crm-modal__loading">Loading…</div>';
        modal.hidden = false;
        modal.setAttribute('aria-hidden', 'false');
        document.body.classList.add('crm-modal-open');
    }

    function closeModal() {
        modal.hidden = true;
        modal.setAttribute('aria-hidden', 'true');
        document.body.classList.remove('crm-modal-open');
        bodyEl.innerHTML = '';
    }

    async function loadForm(url, formInit) {
        const separator = url.includes('?') ? '&' : '?';
        const response = await fetch(`${url}${separator}modal=1`, {
            headers: {
                Accept: 'text/html',
                'X-Requested-With': 'XMLHttpRequest',
                'X-CRM-Modal': '1',
            },
            credentials: 'same-origin',
        });

        if (!response.ok) {
            throw new Error('Unable to load form.');
        }

        const html = await response.text();
        bodyEl.innerHTML = html;

        const initName = formInit || bodyEl.querySelector('[data-form-init]')?.dataset.formInit;
        if (initName && window.AquaForms && typeof window.AquaForms[initName] === 'function') {
            window.AquaForms[initName](bodyEl);
        }

        const firstField = bodyEl.querySelector(focusableSelector);
        firstField?.focus();
    }

    document.addEventListener('click', async (event) => {
        const trigger = event.target.closest('[data-crm-modal]');
        if (trigger) {
            event.preventDefault();
            const url = trigger.getAttribute('href') || trigger.dataset.url;
            if (!url) return;

            openShell(trigger.dataset.modalTitle || 'Form');

            try {
                await loadForm(url, trigger.dataset.formInit);
            } catch (_) {
                bodyEl.innerHTML = '<div class="aqua-flash error">Unable to load form. Please try again.</div>';
            }
            return;
        }

        if (event.target.closest('[data-modal-close]')) {
            closeModal();
        }
    });

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && !modal.hidden) {
            closeModal();
        }
    });

    window.CrmModal = {
        close: closeModal,
        open: openShell,
        load: loadForm,
    };
})();
