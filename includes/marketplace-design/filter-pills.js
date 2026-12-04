(() => {
    for (const row of document.querySelectorAll('[data-aag-filter-pills-row]')) {
        const scroller = row.querySelector('[data-aag-filter-pills-scroll]');
        if (!scroller) continue;

        function updateFade() {
            const remaining = scroller.scrollWidth - scroller.clientWidth - scroller.scrollLeft;
            row.toggleAttribute('data-overflow-left', scroller.scrollLeft > 1);
            row.toggleAttribute('data-overflow-right', remaining > 1);
        }

        scroller.addEventListener('scroll', updateFade, { passive: true });
        window.addEventListener('resize', updateFade, { passive: true });
        if (window.ResizeObserver) {
            const observer = new ResizeObserver(updateFade);
            observer.observe(scroller);
            for (const pill of scroller.children) observer.observe(pill);
        }
        updateFade();
    }
})();
