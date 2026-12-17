(() => {
    const body = document.body;
    const loader = document.querySelector('.aqua-loader');
    const menuBtn = document.querySelector('[data-aqua-menu]');
    const overlay = document.querySelector('[data-aqua-overlay]');
    const profile = document.querySelector('[data-aqua-profile]');
    const yearEl = document.querySelector('[data-aqua-year]');
    const bubblesLayer = document.querySelector('[data-aqua-bubbles]');

    function spawnBubbles() {
        if (!bubblesLayer) return;
        if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;

        bubblesLayer.innerHTML = '';
        const count = window.innerWidth < 768 ? 14 : 26;

        for (let i = 0; i < count; i++) {
            const bubble = document.createElement('span');
            bubble.className = 'aqua-bubble';

            const size = 14 + Math.random() * 36;
            const left = Math.random() * 100;
            const duration = 10 + Math.random() * 16;
            const delay = Math.random() * -18;

            bubble.style.width = `${size}px`;
            bubble.style.height = `${size}px`;
            bubble.style.left = `${left}%`;
            bubble.style.animationDuration = `${duration}s`;
            bubble.style.animationDelay = `${delay}s`;
            bubble.style.opacity = String(0.55 + Math.random() * 0.4);

            bubblesLayer.appendChild(bubble);
        }
    }

    spawnBubbles();
    window.addEventListener('resize', () => {
        clearTimeout(window.__aquaBubbleTimer);
        window.__aquaBubbleTimer = setTimeout(spawnBubbles, 250);
    });

    window.addEventListener('load', () => {
        if (loader) {
            setTimeout(() => loader.classList.add('is-done'), 350);
        }

        document.querySelectorAll('[data-counter]').forEach((el) => {
            const target = Number(el.dataset.counter || 0);
            const decimals = Number(el.dataset.decimals || 0);
            const duration = 1100;
            const start = performance.now();

            const tick = (now) => {
                const progress = Math.min((now - start) / duration, 1);
                const eased = 1 - Math.pow(1 - progress, 3);
                const value = target * eased;
                el.textContent = decimals
                    ? value.toFixed(decimals)
                    : Math.round(value).toLocaleString();
                if (progress < 1) requestAnimationFrame(tick);
            };

            requestAnimationFrame(tick);
        });

        document.querySelectorAll('[data-meter]').forEach((el) => {
            el.style.width = `${el.dataset.meter}%`;
        });
    });

    if (yearEl) {
        yearEl.textContent = new Date().getFullYear();
    }

    const timerEl = document.querySelector('[data-aqua-timer]');
    if (timerEl) {
        const startedAt = Date.now();
        const pad = (n) => String(n).padStart(2, '0');
        const tickTimer = () => {
            const elapsed = Math.floor((Date.now() - startedAt) / 1000);
            const hours = Math.floor(elapsed / 3600);
            const minutes = Math.floor((elapsed % 3600) / 60);
            const seconds = elapsed % 60;
            timerEl.textContent = `${pad(hours)}:${pad(minutes)}:${pad(seconds)}`;
        };
        tickTimer();
        setInterval(tickTimer, 1000);
    }

    const closeMobileSidebar = () => {
        body.classList.remove('sidebar-open');
        overlay?.classList.remove('is-visible');
    };

    menuBtn?.addEventListener('click', () => {
        if (window.innerWidth <= 860) {
            const opening = !body.classList.contains('sidebar-open');
            body.classList.toggle('sidebar-open', opening);
            overlay?.classList.toggle('is-visible', opening);
            return;
        }

        body.classList.toggle('sidebar-collapsed');
    });

    overlay?.addEventListener('click', closeMobileSidebar);

    window.addEventListener('resize', () => {
        if (window.innerWidth > 860) {
            closeMobileSidebar();
        }
    });

    document.querySelectorAll('[data-nav-toggle]').forEach((btn) => {
        btn.addEventListener('click', (e) => {
            e.preventDefault();
            const item = btn.closest('.aqua-nav-item');
            if (!item) return;

            document.querySelectorAll('.aqua-nav-item.is-open').forEach((openItem) => {
                if (openItem !== item) openItem.classList.remove('is-open');
            });

            item.classList.toggle('is-open');
        });
    });

    if (profile) {
        const trigger = profile.querySelector('[data-profile-toggle]');
        trigger?.addEventListener('click', (e) => {
            e.stopPropagation();
            profile.classList.toggle('is-open');
        });

        document.addEventListener('click', () => profile.classList.remove('is-open'));
    }
})();
