(() => {
    const filters = document.querySelector('[data-dealer-archive-filters]');
    if (filters) {
        const row = filters.parentElement;
        const selected = filters.querySelector('[aria-current="true"]');

        function updateFade() {
            const remaining = filters.scrollWidth - filters.clientWidth - filters.scrollLeft;
            row.toggleAttribute('data-overflow-left', filters.scrollLeft > 1);
            row.toggleAttribute('data-overflow-right', remaining > 1);
        }

        function revealSelected() {
            if (selected) {
                const viewport = filters.getBoundingClientRect();
                const pill = selected.getBoundingClientRect();
                if (pill.right > viewport.right) {
                    filters.scrollLeft += Math.ceil(pill.right - viewport.right);
                } else if (pill.left < viewport.left) {
                    filters.scrollLeft -= Math.ceil(viewport.left - pill.left);
                }
            }
            updateFade();
        }

        filters.addEventListener('scroll', updateFade, { passive: true });
        window.addEventListener('resize', revealSelected, { passive: true });
        revealSelected();
    }

    const grid = document.querySelector('[data-dealer-archive-grid]');
    const tail = document.querySelector('[data-dealer-archive-tail]');
    const trigger = tail?.querySelector('[data-dealer-archive-trigger]');
    const next = tail?.querySelector('[data-dealer-archive-next]');
    const error = tail?.querySelector('[data-dealer-archive-error]');
    const announcement = tail?.querySelector('[data-dealer-archive-announcement]');
    if (!grid || !trigger || !next || !error || !announcement || !window.IntersectionObserver) return;

    const nav = next.closest('nav');
    const hasPrevious = Boolean(nav.querySelector('[data-dealer-archive-previous]'));
    const seen = new Set(Array.from(grid.children, card => card.dataset.dealerId));
    const numbers = new Intl.NumberFormat(document.documentElement.lang || undefined);
    next.hidden = true;
    nav.hidden = !hasPrevious;

    const mobile = window.matchMedia('(max-width: 840px)').matches;
    const distance = mobile ? Math.max(1000, window.innerHeight) : 560;
    const observer = new IntersectionObserver(([entry]) => {
        if (entry.isIntersecting) loadNext();
    }, { rootMargin: `0px 0px ${distance}px 0px` });
    observer.observe(trigger);

    async function loadNext() {
        observer.unobserve(trigger);
        if (grid.hasAttribute('aria-busy')) return;
        grid.setAttribute('aria-busy', 'true');

        const feed = next.dataset.dealerArchiveNext;
        const controller = new AbortController();
        const timeout = window.setTimeout(() => controller.abort(), 12000);
        const progress = window.setTimeout(() => {
            announcement.textContent = tail.dataset.loading;
        }, 250);

        try {
            const response = await fetch(feed, {
                credentials: 'same-origin',
                headers: { Accept: 'application/json' },
                signal: controller.signal,
            });
            if (!response.ok) throw new Error('Directory unavailable');
            const { success, data } = await response.json();
            if (!success || typeof data?.html !== 'string' || typeof data.nextFeed !== 'string'
                || data.nextFeed === feed || typeof data.nextPage !== 'string'
                || Boolean(data.nextFeed) !== Boolean(data.nextPage)) {
                throw new Error('Invalid directory response');
            }

            const template = document.createElement('template');
            template.innerHTML = data.html;
            const batch = document.createDocumentFragment();
            for (const card of template.content.querySelectorAll('li[data-dealer-id]')) {
                if (seen.has(card.dataset.dealerId)) continue;
                seen.add(card.dataset.dealerId);
                batch.append(card);
            }
            const added = batch.childElementCount;
            grid.append(batch);
            announcement.textContent = added ? tail.dataset.loaded.replace('%s', numbers.format(added)) : '';

            if (data.nextFeed) {
                next.dataset.dealerArchiveNext = data.nextFeed;
                next.href = data.nextPage + '#dealership-results';
                observer.observe(trigger);
            } else {
                observer.disconnect();
            }
        } catch {
            observer.disconnect();
            announcement.textContent = '';
            error.textContent = tail.dataset.unavailable;
            error.hidden = false;
            next.hidden = false;
            nav.hidden = false;
        } finally {
            window.clearTimeout(timeout);
            window.clearTimeout(progress);
            grid.removeAttribute('aria-busy');
        }
    }
})();
