(function () {
    const body = document.body;

    const beep = () => {
        try {
            const context = new (window.AudioContext || window.webkitAudioContext)();
            const oscillator = context.createOscillator();
            const gain = context.createGain();

            oscillator.type = 'sine';
            oscillator.frequency.value = 880;
            gain.gain.value = 0.025;

            oscillator.connect(gain);
            gain.connect(context.destination);
            oscillator.start();
            oscillator.stop(context.currentTime + 0.12);
        } catch (error) {
            // Silent fallback.
        }
    };

    const renderOrder = (order) => {
        const target = document.querySelector('[data-order-stream]');
        if (!target) {
            return;
        }

        const empty = target.querySelector('[data-empty-state]');
        if (empty) {
            empty.remove();
        }

        const card = document.createElement('div');
        card.className = 'panel';
        card.innerHTML = `
            <div class="stat-row">
                <div class="stat">
                    <strong>#${order.order_number}</strong>
                    <span class="muted">${order.customer}</span>
                    <span class="muted">${order.phone_number || 'No phone'}</span>
                </div>
                <span class="badge warning">${order.status}</span>
            </div>
            <div class="item-meta">
                <span class="muted">${order.created_at ? new Date(order.created_at).toLocaleString() : ''}</span>
                <strong>€${Number(order.grand_total).toFixed(2)}</strong>
            </div>
        `;

        target.prepend(card);
        document.body.classList.add('new-order-flash');
        window.setTimeout(() => body.classList.remove('new-order-flash'), 800);
        beep();
    };

    const feedUrl = body.dataset.orderFeedUrl;
    if (!feedUrl) {
        return;
    }

    let lastId = Number(body.dataset.lastOrderId || 0);

    const poll = async () => {
        try {
            const response = await fetch(`${feedUrl}?after_id=${lastId}`, {
                headers: {
                    Accept: 'application/json',
                },
            });

            if (!response.ok) {
                return;
            }

            const data = await response.json();
            if (!data.orders || !data.orders.length) {
                return;
            }

            data.orders.forEach((order) => {
                renderOrder(order);
                lastId = Math.max(lastId, Number(order.id));
            });

            body.dataset.lastOrderId = String(lastId);

            const badge = document.querySelector('[data-order-badge]');
            if (badge) {
                badge.textContent = String(data.orders.length);
            }
        } catch (error) {
            // Ignore polling errors.
        }
    };

    if (window.Echo) {
        window.Echo.private('admin.orders').listen('.NewOrderCreated', (payload) => {
            if (payload?.order) {
                renderOrder(payload.order);
            }
        });
    }

    poll();
    window.setInterval(poll, 7000);
})();

(function () {
    const menuToggle = document.querySelector('.menu-toggle');
    const mobileMenu = document.querySelector('.mobile-menu');

    if (menuToggle && mobileMenu) {
        menuToggle.addEventListener('click', () => {
            const isOpen = menuToggle.getAttribute('aria-expanded') === 'true';
            menuToggle.setAttribute('aria-expanded', String(!isOpen));
            mobileMenu.hidden = isOpen;
        });

        mobileMenu.querySelectorAll('a').forEach((link) => link.addEventListener('click', () => {
            mobileMenu.hidden = true;
            menuToggle.setAttribute('aria-expanded', 'false');
        }));
    }

    document.querySelectorAll('.add-form').forEach((form) => {
        const input = form.querySelector('input[type="number"]');
        if (!input) return;

        form.querySelectorAll('.qty-button').forEach((button) => {
            button.addEventListener('click', () => {
                const next = Number(input.value) + (button.dataset.action === 'plus' ? 1 : -1);
                input.value = String(Math.max(1, Math.min(99, next)));
            });
        });
    });

    const search = document.querySelector('#menu-search');
    const itemCards = Array.from(document.querySelectorAll('[data-menu-item]'));
    const categoryGroups = Array.from(document.querySelectorAll('[data-category-group]'));
    const categoryButtons = Array.from(document.querySelectorAll('.category-card'));
    const resultCount = document.querySelector('.menu-result-count');
    const noResults = document.querySelector('.no-results');
    let activeCategory = 'all';

    const filterMenu = () => {
        const query = (search?.value || '').trim().toLowerCase();
        let visibleCount = 0;

        categoryGroups.forEach((group) => {
            const categoryMatches = activeCategory === 'all' || group.dataset.categoryGroup === activeCategory;
            let groupCount = 0;

            group.querySelectorAll('[data-menu-item]').forEach((card) => {
                const visible = categoryMatches && (!query || card.dataset.name.includes(query));
                card.hidden = !visible;
                if (visible) {
                    groupCount += 1;
                    visibleCount += 1;
                }
            });
            group.hidden = groupCount === 0;
        });

        if (resultCount) resultCount.textContent = `${visibleCount} ${visibleCount === 1 ? 'dish' : 'dishes'}`;
        if (noResults) noResults.hidden = visibleCount !== 0;
    };

    search?.addEventListener('input', filterMenu);
    document.querySelector('.filter-button')?.addEventListener('click', () => {
        activeCategory = 'all';
        if (search) search.value = '';
        categoryButtons.forEach((button) => button.classList.remove('is-active'));
        filterMenu();
        search?.focus();
    });

    document.querySelectorAll('[data-category]').forEach((button) => {
        button.addEventListener('click', () => {
            activeCategory = button.dataset.category;
            categoryButtons.forEach((card) => card.classList.toggle('is-active', card === button));
            filterMenu();
            document.querySelector('#menu')?.scrollIntoView({ behavior: 'smooth' });
        });
    });

    if (document.querySelector('.toast')) {
        window.setTimeout(() => {
            document.querySelectorAll('.toast').forEach((toast) => toast.remove());
        }, 4000);
    }
})();
