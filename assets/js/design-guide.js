(() => {
    const guide = document.querySelector('.design-guide');
    if (!guide) return;

    const palette = getComputedStyle(guide);
    guide.querySelectorAll('[data-guide-colour]').forEach((label) => {
        label.textContent = palette.getPropertyValue(label.dataset.guideColour).trim();
    });

    const toast = guide.querySelector('[data-guide-toast-box]');
    const toastTrigger = guide.querySelector('[data-guide-toast]');
    const selectTab = (tab) => {
        tab.closest('[data-guide-tabs]').querySelectorAll('[role="tab"]').forEach((item) => {
            const selected = item === tab;
            item.setAttribute('aria-selected', String(selected));
            item.tabIndex = selected ? 0 : -1;
            document.getElementById(item.getAttribute('aria-controls')).hidden = !selected;
        });
    };

    guide.querySelectorAll('.car-card .favorite-btn').forEach((button) => {
        button.setAttribute('aria-pressed', String(button.classList.contains('active')));
    });

    guide.addEventListener('click', (event) => {
        const button = event.target.closest('button');
        if (!button) return;

        if (button.matches('.car-card .favorite-btn, [data-guide-toggle]')) {
            event.preventDefault();
            event.stopImmediatePropagation();
            const selected = button.getAttribute('aria-pressed') !== 'true';
            button.setAttribute('aria-pressed', String(selected));
            if (button.classList.contains('favorite-btn')) {
                button.classList.toggle('active', selected);
                button.title = selected ? 'Remove from favourites' : 'Add to favourites';
                const icon = button.querySelector('i');
                if (icon) {
                    icon.classList.toggle('fas', selected);
                    icon.classList.toggle('far', !selected);
                }
            }
        } else if (button.dataset.guideDialog) {
            document.getElementById(button.dataset.guideDialog)?.showModal();
        } else if (button.matches('[data-guide-password]')) {
            const field = document.getElementById(button.getAttribute('aria-controls'));
            const visible = field.type === 'password';
            field.type = visible ? 'text' : 'password';
            button.textContent = visible ? 'Hide password' : 'Show password';
            button.setAttribute('aria-pressed', String(visible));
        } else if (button.matches('[role="tab"]')) {
            selectTab(button);
        } else if (button === toastTrigger) {
            toast.hidden = false;
        } else if (button.matches('[data-guide-dismiss]')) {
            toast.hidden = true;
            toastTrigger.focus();
        }
    }, true);

    guide.addEventListener('keydown', (event) => {
        const tooltip = event.target.closest('.design-guide__tooltip');
        if (event.key === 'Escape' && tooltip) {
            tooltip.dataset.dismissed = '';
        }

        const tab = event.target.closest('[role="tab"]');
        if (!tab || !['ArrowLeft', 'ArrowRight', 'Home', 'End'].includes(event.key)) return;

        event.preventDefault();
        const tabs = Array.from(tab.parentElement.querySelectorAll('[role="tab"]'));
        const index = tabs.indexOf(tab);
        let next = (index + (event.key === 'ArrowLeft' ? -1 : 1) + tabs.length) % tabs.length;
        if (event.key === 'Home') next = 0;
        if (event.key === 'End') next = tabs.length - 1;
        selectTab(tabs[next]);
        tabs[next].focus();
    });

    guide.querySelectorAll('.design-guide__tooltip').forEach((tooltip) => {
        tooltip.addEventListener('focusout', () => delete tooltip.dataset.dismissed);
        tooltip.addEventListener('pointerleave', () => delete tooltip.dataset.dismissed);
    });

    const fileInput = guide.querySelector('[data-guide-files]');
    fileInput.addEventListener('change', () => {
        const fileCount = fileInput.files.length;
        const status = document.getElementById(fileInput.getAttribute('aria-describedby'));
        status.textContent = fileCount === 1 ? fileInput.files[0].name : `${fileCount} photos selected.`;
    });
})();
