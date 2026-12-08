(() => {
    const inventory = document.querySelector('[data-dealer-inventory]');
    const grid = inventory?.querySelector('[data-inventory-grid]');
    const pagination = inventory?.querySelector('[data-inventory-pagination]');
    const heading = inventory?.querySelector('#dealership-inventory-heading');
    const count = inventory?.querySelector('[data-inventory-count]');
    const status = inventory?.querySelector('[data-inventory-status]');
    if (!grid || !pagination || !heading || !count || !status || !window.fetch || !window.AbortController) return;

    const archive = new URL(window.location.href);
    const cache = new Map();
    const cacheLifetime = 30000;
    const initialExpiry = Date.now() + cacheLifetime;
    let displayedUrl = pageKey(archive);
    let initialPage = true;
    let favoriteChanged = false;
    let prefetch;
    let active;

    const observer = window.IntersectionObserver && new IntersectionObserver((entries) => {
        if (entries.some((entry) => entry.isIntersecting)) prefetchNext();
    }, { rootMargin: '600px 0px' });
    watchForNextPage();

    function pageKey(url) {
        const query = new URLSearchParams(url.search);
        query.sort();
        return url.pathname + '?' + query;
    }

    function getPage(url) {
        if (url.origin !== archive.origin || url.pathname !== archive.pathname || url.searchParams.has('inventory-view')) return 0;
        const page = Number(url.searchParams.get('inventory-page') ?? 1);
        return Number.isSafeInteger(page) && page > 0 ? page : 0;
    }

    function cachedPage(key) {
        const entry = cache.get(key);
        cache.delete(key);
        if (!entry || entry.expires <= Date.now()) return null;

        cache.set(key, entry);
        return entry.data;
    }

    function rememberPage(key, data, expires = Date.now() + cacheLifetime) {
        if (favoriteChanged || document.visibilityState === 'hidden' || expires <= Date.now()) return;
        cache.delete(key);
        cache.set(key, { data, expires });
        if (cache.size > 4) cache.delete(cache.keys().next().value);
    }

    function requestPage(url, page) {
        const feed = new URL(url);
        feed.hash = '';
        feed.searchParams.set('inventory-view', 'results');
        const controller = new AbortController();
        const timeout = window.setTimeout(() => controller.abort(), 12000);
        const promise = fetch(feed, {
            cache: 'no-store',
            credentials: 'same-origin',
            signal: controller.signal,
            headers: { Accept: 'application/json' },
        }).then(async (response) => {
            if (!response.ok) throw new Error('Inventory unavailable');
            const { success, data } = await response.json();
            if (!success || data?.page !== page || typeof data.html !== 'string' ||
                typeof data.pagination !== 'string' || typeof data.countLabel !== 'string') {
                throw new Error('Invalid inventory response');
            }
            return data;
        }).finally(() => window.clearTimeout(timeout));
        return { key: pageKey(url), controller, promise };
    }

    function cancelPrefetch() {
        const pending = prefetch;
        prefetch = null;
        pending?.controller.abort();
    }

    function prefetchNext() {
        const connection = navigator.connection;
        if (active || prefetch || favoriteChanged || document.visibilityState === 'hidden' ||
            (connection && (connection.saveData || ['slow-2g', '2g', '3g'].includes(connection.effectiveType)))) {
            return;
        }

        const next = pagination.querySelector('a.next.page-numbers');
        if (!next) return;
        const url = new URL(next.href);
        const page = getPage(url);
        if (!page || cachedPage(pageKey(url))) return;

        const pending = requestPage(url, page);
        prefetch = pending;
        pending.promise.then((data) => {
            if (prefetch === pending) rememberPage(pending.key, data);
        }).catch(() => {
            // A speculative request must never show an error or change navigation.
        }).finally(() => {
            if (prefetch === pending) prefetch = null;
        });
    }

    function watchForNextPage() {
        observer?.disconnect();
        if (!favoriteChanged && pagination.querySelector('a.next.page-numbers')) observer?.observe(pagination);
    }

    function displayPage(data, url, traversal, keyboard) {
        const template = document.createElement('template');
        template.innerHTML = data.html;
        if (!template.content.querySelector('.car-card[data-post-id]')) throw new Error('Missing inventory cards');

        // Bricks rewrites fragment images. Restore the native responsive sources
        // because its initial scan cannot see the newly inserted inventory cards.
        for (const image of template.content.querySelectorAll('img.bricks-lazy-hidden[data-src]')) {
            if (image.dataset.sizes) image.sizes = image.dataset.sizes;
            if (image.dataset.srcset) image.srcset = image.dataset.srcset;
            image.src = image.dataset.src;
            image.removeAttribute('data-src');
            image.removeAttribute('data-srcset');
            image.removeAttribute('data-sizes');
            image.removeAttribute('data-type');
            image.classList.remove('bricks-lazy-hidden');
        }

        if (initialPage) {
            rememberPage(displayedUrl, {
                html: grid.innerHTML,
                pagination: pagination.innerHTML,
                page: Number(inventory.dataset.inventoryPage),
                countLabel: count.textContent,
            }, initialExpiry);
            initialPage = false;
        }
        if (!traversal) window.history.pushState(null, '', url.href);

        grid.replaceChildren(template.content);
        pagination.innerHTML = data.pagination;
        count.textContent = data.countLabel;
        inventory.dataset.inventoryPage = data.page;
        displayedUrl = pageKey(url);
        watchForNextPage();
        if (!traversal) {
            inventory.scrollIntoView({ block: 'start' });
            if (keyboard) heading.focus({ preventScroll: true });
        }
    }

    function finishLoading(request) {
        if (active !== request) return;
        active = null;
        window.clearTimeout(request.loadingTimer);
        grid.removeAttribute('aria-busy');
        status.textContent = '';
    }

    async function navigate(url, page, traversal = false, keyboard = false) {
        const key = pageKey(url);
        if (active?.key === key) return;
        if (active) {
            const previous = active;
            finishLoading(previous);
            previous.controller.abort();
        }
        const cached = cachedPage(key);
        if (cached) {
            cancelPrefetch();
            try {
                displayPage(cached, url, traversal, keyboard);
            } catch {
                if (traversal) window.location.reload();
                else window.location.assign(url.href);
            }
            return;
        }

        let request;
        if (prefetch?.key === key) {
            request = prefetch;
            prefetch = null;
        } else {
            cancelPrefetch();
            request = requestPage(url, page);
        }
        active = request;
        grid.setAttribute('aria-busy', 'true');
        request.loadingTimer = window.setTimeout(() => {
            status.textContent = status.dataset.loadingLabel;
        }, 180);

        try {
            const data = await request.promise;
            if (active !== request) return;
            displayPage(data, url, traversal, keyboard);
            rememberPage(key, data);
        } catch {
            if (active !== request) return;
            if (traversal) window.location.reload();
            else window.location.assign(url.href);
        } finally {
            finishLoading(request);
        }
    }

    pagination.addEventListener('click', (event) => {
        const link = event.target.closest('a.page-numbers');
        if (!link || event.defaultPrevented || event.button > 0 || event.metaKey ||
            event.ctrlKey || event.shiftKey || event.altKey) return;

        const url = new URL(link.href);
        const page = getPage(url);
        if (!page) return;

        event.preventDefault();
        void navigate(url, page, false, event.detail === 0);
    });

    window.addEventListener('popstate', () => {
        const url = new URL(window.location.href);
        if (pageKey(url) === displayedUrl) {
            if (active) {
                const previous = active;
                finishLoading(previous);
                previous.controller.abort();
            }
            return;
        }
        const page = getPage(url);
        if (page) void navigate(url, page, true);
        else window.location.reload();
    });

    grid.addEventListener('click', (event) => {
        if (!window.favoriteButtonData?.is_user_logged_in || !event.target.closest('.favorite-btn')) return;
        // A pending favorite change can invalidate the saved state of any card in this tab.
        favoriteChanged = true;
        cache.clear();
        cancelPrefetch();
        observer?.disconnect();
    });

    window.addEventListener('pageshow', (event) => {
        if (event.persisted) cache.clear();
    });
})();
