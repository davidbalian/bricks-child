(() => {
    const inventory = document.querySelector('[data-dealer-inventory]');
    const grid = inventory?.querySelector('[data-inventory-grid]');
    const tail = inventory?.querySelector('[data-inventory-tail]');
    const trigger = tail?.querySelector('[data-inventory-trigger]');
    const next = tail?.querySelector('[data-inventory-next]');
    const status = tail?.querySelector('[data-inventory-status]');
    const announcement = tail?.querySelector('[data-inventory-announcement]');
    if (!grid || !trigger || !next || !status || !announcement || !window.IntersectionObserver) return;

    const nav = next.closest('nav');
    const hasPrevious = Boolean(nav.querySelector('[data-inventory-previous]'));
    const seen = new Set(Array.from(grid.children, (card) => card.dataset.postId));
    const number = new Intl.NumberFormat(document.documentElement.lang || undefined);
    next.hidden = true;
    nav.hidden = !hasPrevious;

    const prefetchDistance = window.matchMedia('(max-width: 840px)').matches
        ? Math.max(1000, window.innerHeight)
        : 560;
    const observer = new IntersectionObserver(([entry]) => {
        if (entry.isIntersecting) load();
    }, { rootMargin: `0px 0px ${prefetchDistance}px 0px` });
    observer.observe(trigger);

    async function load() {
        if (grid.getAttribute('aria-busy') === 'true') return;
        observer.unobserve(trigger);
        grid.setAttribute('aria-busy', 'true');

        const feed = next.dataset.inventoryNext;
        const controller = new AbortController();
        const timeout = window.setTimeout(() => controller.abort(), 12000);
        const announceProgress = window.setTimeout(() => {
            announcement.textContent = tail.dataset.loading;
        }, 250);
        let observeNext = false;

        try {
            const response = await fetch(feed, {
                credentials: 'same-origin',
                signal: controller.signal,
                headers: { Accept: 'application/json' },
            });
            if (!response.ok) throw new Error('Inventory unavailable');
            const { success, data } = await response.json();
            if (!success || typeof data?.html !== 'string' || (data.nextFeed && data.nextFeed === feed)) {
                throw new Error('Invalid inventory response');
            }

            const template = document.createElement('template');
            template.innerHTML = data.html;
            const batch = document.createDocumentFragment();
            for (const card of template.content.querySelectorAll('.car-card[data-post-id]')) {
                if (seen.has(card.dataset.postId)) continue;
                seen.add(card.dataset.postId);
                card.classList.add('dealership-author__new-card');
                batch.append(card);
            }
            grid.append(batch);

            status.hidden = true;
            status.textContent = '';
            announcement.textContent = tail.dataset.loaded.replace('%s', number.format(grid.childElementCount));
            if (data.nextFeed && data.nextPage) {
                next.dataset.inventoryNext = data.nextFeed;
                next.href = data.nextPage;
                observeNext = true;
            } else {
                observer.disconnect();
            }
        } catch {
            observer.disconnect();
            status.textContent = tail.dataset.unavailable;
            status.hidden = false;
            nav.hidden = false;
            next.hidden = false;
        } finally {
            window.clearTimeout(timeout);
            window.clearTimeout(announceProgress);
            grid.removeAttribute('aria-busy');
            if (observeNext) observer.observe(trigger);
        }
    }
})();
