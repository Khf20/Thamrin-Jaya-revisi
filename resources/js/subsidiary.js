// Subsidiary carousels remain scrollable without JavaScript and never auto-advance.
document.querySelectorAll('.layout-subsidiary .cms-hero').forEach(hero => {
    const track = hero.querySelector('.cms-hero-track');
    const controls = hero.querySelector('[data-carousel-controls]');
    if (!track || !controls) return;

    const slides = [...track.querySelectorAll('.cms-hero-slide')];
    const previous = controls.querySelector('[data-carousel-prev]');
    const next = controls.querySelector('[data-carousel-next]');
    const status = controls.querySelector('[data-carousel-status]');
    let index = 0;

    const update = () => {
        index = Math.max(0, Math.min(slides.length - 1, Math.round(track.scrollLeft / track.clientWidth)));
        previous.disabled = index === 0;
        next.disabled = index === slides.length - 1;
        status.textContent = `${index + 1} / ${slides.length}`;
    };
    const move = direction => track.scrollTo({
        left: Math.max(0, Math.min(slides.length - 1, index + direction)) * track.clientWidth,
        behavior: matchMedia('(prefers-reduced-motion: reduce)').matches ? 'instant' : 'smooth',
    });

    previous.addEventListener('click', () => move(-1));
    next.addEventListener('click', () => move(1));
    track.addEventListener('scroll', update, { passive: true });
    window.addEventListener('resize', update);
    controls.hidden = false;
    update();
});

document.querySelectorAll('.layout-subsidiary [data-catalog-track]').forEach(track => {
    const catalog = track.closest('[data-catalog]');
    const controls = catalog?.querySelector('[data-catalog-controls]');
    const previous = controls?.querySelector('[data-carousel-prev]');
    const next = controls?.querySelector('[data-carousel-next]');
    const viewToggle = catalog?.querySelector('[data-catalog-view-toggle]');
    const viewLabel = viewToggle?.querySelector('[data-catalog-view-label]');
    const productFilter = catalog?.querySelector('[data-product-filter]');
    const allProductsLabel = viewToggle?.dataset.expandLabel;
    if (!catalog || !controls || !previous || !next) return;

    const update = () => {
        const isExpanded = catalog.classList.contains('is-expanded');
        controls.hidden = isExpanded || track.scrollWidth <= track.clientWidth + 1;
        previous.disabled = track.scrollLeft <= 1;
        next.disabled = track.scrollLeft + track.clientWidth >= track.scrollWidth - 1;
    };
    const updateToggleLabel = () => {
        if (!viewToggle || !viewLabel) return;
        const matchingCount = [...track.querySelectorAll('.cms-card')].filter(card => !card.hidden).length;
        const label = !productFilter || productFilter.value === 'all'
            ? allProductsLabel
            : `Lihat ${matchingCount} hasil dalam grid`;
        viewToggle.dataset.expandLabel = label;
        if (!catalog.classList.contains('is-expanded')) viewLabel.textContent = label;
    };
    const move = direction => {
        const firstCard = [...track.querySelectorAll('.cms-card')].find(card => !card.hidden);
        const gap = Number.parseFloat(getComputedStyle(track).columnGap) || 0;
        const distance = firstCard ? firstCard.getBoundingClientRect().width + gap : track.clientWidth;

        track.scrollBy({
            left: distance * direction,
            behavior: matchMedia('(prefers-reduced-motion: reduce)').matches ? 'instant' : 'smooth',
        });
    };

    previous.addEventListener('click', () => move(-1));
    next.addEventListener('click', () => move(1));
    track.addEventListener('scroll', update, { passive: true });
    window.addEventListener('resize', update);
    productFilter?.addEventListener('change', event => {
        catalog.classList.toggle('is-filtered', event.currentTarget.value !== 'all');
        requestAnimationFrame(() => {
            track.scrollTo({ left: 0, behavior: 'instant' });
            update();
            updateToggleLabel();
        });
    });
    viewToggle?.addEventListener('click', () => {
        const isExpanded = viewToggle.getAttribute('aria-expanded') !== 'true';
        catalog.classList.toggle('is-expanded', isExpanded);
        viewToggle.setAttribute('aria-expanded', String(isExpanded));
        viewLabel.textContent = isExpanded ? viewToggle.dataset.collapseLabel : viewToggle.dataset.expandLabel;
        if (!isExpanded) track.scrollTo({ left: 0, behavior: 'instant' });
        requestAnimationFrame(update);
    });

    if (viewToggle) {
        catalog.classList.add('has-product-view-toggle');
        viewToggle.hidden = false;
        updateToggleLabel();
    }

    update();
});

// A product inquiry must leave the modal before navigating to the contact cluster.
document.querySelectorAll('.layout-subsidiary dialog .preview-content a[href*="#cluster-contact"]').forEach(link => {
    link.addEventListener('click', () => link.closest('dialog').close());
});
