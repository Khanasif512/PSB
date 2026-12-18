(() => {
    const search = document.querySelector('#psb-videos-search');
    const cards = Array.from(document.querySelectorAll('[data-video-card]'));
    const noResults = document.querySelector('[data-videos-no-results]');
    const visibleCount = document.querySelector('[data-videos-visible-count]');
    const visibleLabel = document.querySelector('[data-videos-visible-label]');

    if (!search || !cards.length || !noResults || !visibleCount || !visibleLabel) return;

    search.addEventListener('input', () => {
        const query = search.value.trim().toLocaleLowerCase();
        let visible = 0;

        cards.forEach((card) => {
            const matches = (card.dataset.search || '').includes(query);
            card.hidden = !matches;
            if (matches) visible += 1;
        });

        visibleCount.textContent = visible.toLocaleString();
        visibleLabel.textContent = visible === 1 ? 'film' : 'films';
        noResults.hidden = visible > 0;
    });
})();
