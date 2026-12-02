function iniciarCatalogo(): void {
    const search = document.querySelector<HTMLInputElement>('#book-search');
    const cards = [...document.querySelectorAll<HTMLElement>('.book-card')];
    const chips = [...document.querySelectorAll<HTMLElement>('.filter-chip')];
    const resultCount = document.getElementById('result-count');
    const emptyFilter = document.getElementById('empty-filter');
    if (!search || !resultCount || !emptyFilter) return;
    let activeCategory = 'todos';

    function normalize(value: string = '') {
        return value.normalize('NFD').replace(/[\u0300-\u036f]/g, '').toLowerCase();
    }

    const filterBooks = () => {
        const term = normalize(search.value.trim());
        let visible = 0;
        cards.forEach((card) => {
            const matchesText = normalize(card.dataset.title).includes(term);
            const matchesCategory = activeCategory === 'todos' || normalize(card.dataset.category) === normalize(activeCategory);
            const show = matchesText && matchesCategory;
            card.hidden = !show;
            if (show) visible += 1;
        });
        resultCount.textContent = `${visible} ${visible === 1 ? 'livro' : 'livros'}`;
        emptyFilter.hidden = visible !== 0;
    };

    search.addEventListener('input', filterBooks);
    chips.forEach((chip) => chip.addEventListener('click', () => {
        chips.forEach((item) => item.classList.remove('is-active'));
        chip.classList.add('is-active');
        activeCategory = chip.dataset.category ?? 'todos';
        filterBooks();
    }));
}

iniciarCatalogo();
