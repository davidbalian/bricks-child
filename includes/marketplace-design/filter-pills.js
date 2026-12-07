(() => {
    for (const row of document.querySelectorAll('[data-aag-filter-pills-row]')) {
        const scroller = row.querySelector('[data-aag-filter-pills-scroll]');
        if (!scroller) continue;

        const actions = scroller.querySelector('[data-aag-filter-pills-actions]');
        const pillsRow = scroller.querySelector('[data-aag-filter-pills-row]');

        function updateFade() {
            const remaining = scroller.scrollWidth - scroller.clientWidth - scroller.scrollLeft;
            const pillsLeft = pillsRow
                ? pillsRow.getBoundingClientRect().left - scroller.getBoundingClientRect().left
                : -scroller.scrollLeft;
            row.toggleAttribute('data-overflow-left', pillsLeft < -1);
            row.toggleAttribute('data-overflow-right', remaining > 1);
        }

        actions?.addEventListener('focusin', () => {
            scroller.scrollLeft = 0;
        });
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
