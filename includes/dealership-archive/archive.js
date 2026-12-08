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

    const directory = document.getElementById('dealership-results');
    const grid = directory?.querySelector('[data-dealer-archive-grid]');
    const pagination = directory?.querySelector('[data-dealer-archive-pagination]');
    const heading = directory?.querySelector('#dealership-results-title');
    const count = directory?.querySelector('[data-dealer-archive-count]');
    const status = directory?.querySelector('[data-dealer-archive-status]');
    if (!grid || !pagination || !heading || !count || !status || !window.fetch || !window.AbortController) return;

    const archive = new URL(window.location.href);
    const cache = new Map();
    const cacheLifetime = 30000;
    const initialExpiry = Date.now() + cacheLifetime;
    const city = directory.dataset.directoryCity;
    let displayedPage = Number(directory.dataset.directoryPage);
    let initialPage = true;
    let prefetch;
    let active;

    const observer = window.IntersectionObserver && new IntersectionObserver((entries) => {
        if (entries.some((entry) => entry.isIntersecting)) prefetchNext();
    }, { rootMargin: '600px 0px' });
    watchForNextPage();

    function getPage(url) {
        if (url.origin !== archive.origin || url.pathname !== archive.pathname || url.searchParams.has('dealer-feed') ||
            (url.searchParams.get('city') || '') !== city) {
            return 0;
        }
        const page = Number(url.searchParams.get('dealer-page') ?? 1);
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
        if (document.visibilityState === 'hidden' || expires <= Date.now()) return;
        cache.delete(key);
        cache.set(key, { data, expires });
        if (cache.size > 4) cache.delete(cache.keys().next().value);
    }

    function requestPage(url, page) {
        const feed = new URL(url);
        feed.hash = '';
        feed.searchParams.set('dealer-feed', '1');
        const controller = new AbortController();
        const timeout = window.setTimeout(() => controller.abort(), 12000);
        const promise = fetch(feed, {
            cache: 'no-store',
            credentials: 'same-origin',
            signal: controller.signal,
            headers: { Accept: 'application/json' },
        }).then(async (response) => {
            if (!response.ok) throw new Error('Directory unavailable');
            const { success, data } = await response.json();
            if (!success || data?.page !== page || typeof data.html !== 'string' ||
                typeof data.pagination !== 'string' || typeof data.countLabel !== 'string') {
                throw new Error('Invalid directory response');
            }
            return data;
        }).finally(() => window.clearTimeout(timeout));
        return { page, controller, promise };
    }

    function cancelPrefetch() {
        const pending = prefetch;
        prefetch = null;
        pending?.controller.abort();
    }

    function prefetchNext() {
        const connection = navigator.connection;
        if (active || prefetch || document.visibilityState === 'hidden' ||
            (connection && (connection.saveData || ['slow-2g', '2g', '3g'].includes(connection.effectiveType)))) {
            return;
        }

        const next = pagination.querySelector('a.next.page-numbers');
        if (!next) return;
        const url = new URL(next.href);
        const page = getPage(url);
        if (!page || cachedPage(page)) return;

        const pending = requestPage(url, page);
        prefetch = pending;
        pending.promise.then((data) => {
            if (prefetch === pending) rememberPage(page, data);
        }).catch(() => {
            // A speculative request must never show an error or change navigation.
        }).finally(() => {
            if (prefetch === pending) prefetch = null;
        });
    }

    function watchForNextPage() {
        observer?.disconnect();
        if (pagination.querySelector('a.next.page-numbers')) observer?.observe(pagination);
    }

    function displayPage(data, url, traversal, keyboard) {
        const template = document.createElement('template');
        template.innerHTML = data.html;
        if (!template.content.querySelector('li[data-dealer-id]')) throw new Error('Missing dealership cards');

        // Bricks rewrites fragment images. Restore the native responsive sources
        // because its initial scan cannot see the newly inserted dealership cards.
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
            rememberPage(displayedPage, {
                html: grid.innerHTML,
                pagination: pagination.innerHTML,
                page: displayedPage,
                countLabel: count.textContent,
            }, initialExpiry);
            initialPage = false;
        }
        if (!traversal) window.history.pushState(null, '', url.href);

        grid.replaceChildren(template.content);
        pagination.innerHTML = data.pagination;
        count.textContent = data.countLabel;
        directory.dataset.directoryPage = data.page;
        displayedPage = data.page;
        watchForNextPage();
        if (!traversal) {
            directory.scrollIntoView({ block: 'start' });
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
        if (active?.page === page) return;
        if (active) {
            const previous = active;
            finishLoading(previous);
            previous.controller.abort();
        }
        const cached = cachedPage(page);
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
        if (prefetch?.page === page) {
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
            rememberPage(page, data);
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
        const page = getPage(url);
        if (page === displayedPage) {
            if (active) {
                const previous = active;
                finishLoading(previous);
                previous.controller.abort();
            }
            return;
        }
        if (page) void navigate(url, page, true);
        else window.location.reload();
    });

    window.addEventListener('pageshow', (event) => {
        if (event.persisted) cache.clear();
    });
})();
