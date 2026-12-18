(() => {
    const page = document.querySelector('[data-psb-blog]');
    const filters = page?.querySelector('[data-blog-filters]');
    const cards = Array.from(page?.querySelectorAll('[data-blog-card]') ?? []);
    const emptyState = page?.querySelector('[data-blog-empty]');

    if (!filters || !cards.length || !emptyState) return;

    filters.addEventListener('click', (event) => {
        const button = event.target.closest('[data-blog-filter]');
        if (!button || !filters.contains(button)) return;

        const selectedCategory = button.dataset.blogFilter;
        let visibleCount = 0;

        filters.querySelectorAll('[data-blog-filter]').forEach((filterButton) => {
            const isSelected = filterButton === button;
            filterButton.classList.toggle('is-active', isSelected);
            filterButton.setAttribute('aria-pressed', String(isSelected));
        });

        cards.forEach((card) => {
            const isVisible = selectedCategory === 'all' || card.dataset.blogCategory === selectedCategory;
            card.hidden = !isVisible;
            if (isVisible) visibleCount += 1;
        });

        emptyState.hidden = visibleCount > 0;
    });
})();
