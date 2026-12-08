const products = [
    { id: 1, name: 'A5 Dot Notebook', in_stock: 1, price: 18 },
    { id: 2, name: 'Aluminum Pen', in_stock: 0, price: 29 },
    { id: 3, name: 'Canvas Desk Mat', in_stock: 1, price: 42 },
    { id: 4, name: 'Daily Planner', in_stock: 1, price: 26 },
    { id: 5, name: 'Felt Cable Organizer', in_stock: 0, price: 12 },
    { id: 6, name: 'Hardcover Notebook', in_stock: 0, price: 24 },
    { id: 7, name: 'Oak Pencil Tray', in_stock: 1, price: 30 },
    { id: 8, name: 'Pocket Notebook', in_stock: 1, price: 10 },
    { id: 9, name: 'Travel Pen Case', in_stock: 1, price: 21 },
];

const search = document.querySelector('#grid-search');
const filter = document.querySelector('#grid-filter');
const sort = document.querySelector('#grid-sort');
const results = document.querySelector('#grid-results');
const pager = document.querySelector('#grid-page');
const previous = document.querySelector('#grid-prev');
const next = document.querySelector('#grid-next');
const json = document.querySelector('#grid-json');
const currency = new Intl.NumberFormat('en', { style: 'currency', currency: 'USD' });
const perPage = 4;
let page = 1;

function render() {
    const term = search.value.trim();
    const filtered = products.filter(product => product.name.toLowerCase().includes(term.toLowerCase()) &&
        (filter.value === '' || product.in_stock === Number(filter.value)));
    filtered.sort((a, b) => (sort.value === 'asc' ? 1 : -1) * a.name.localeCompare(b.name));
    const offset = (page - 1) * perPage;
    const rows = filtered.slice(offset, offset + perPage);
    const pageCount = Math.max(1, Math.ceil(filtered.length / perPage));

    results.replaceChildren();
    for (const product of rows) {
        const row = results.insertRow();
        for (const value of [product.name, product.in_stock ? 'In stock' : 'Sold out', currency.format(product.price)]) {
            row.insertCell().textContent = value;
        }
    }
    if (!rows.length) {
        const cell = results.insertRow().insertCell();
        cell.colSpan = 3;
        cell.textContent = 'No matching products.';
    }

    pager.textContent = filtered.length ? 'Page ' + page + ' of ' + pageCount : 'No results';
    previous.disabled = page <= 1;
    next.disabled = page >= pageCount;
    json.textContent = JSON.stringify({
        request: {
            search: term,
            page,
            perPage,
            sort: { type: 'normal', column: 'name', sortDir: sort.value },
            select: filter.value === '' ? [] : [{ type: 'normal', searchColumn: 'in_stock', value: Number(filter.value) }],
        },
        response: {
            collection: {
                current_page: page, data: rows, total: filtered.length, per_page: perPage,
                last_page: pageCount, from: rows.length ? offset + 1 : null, to: rows.length ? offset + rows.length : null,
                prev_page_url: page > 1 ? '/products/grid?page=' + (page - 1) : null,
                next_page_url: page < pageCount ? '/products/grid?page=' + (page + 1) : null,
            },
        },
    }, null, 2);
}

function resetPage() {
    page = 1;
    render();
}

search.addEventListener('input', resetPage);
filter.addEventListener('change', resetPage);
sort.addEventListener('change', resetPage);
previous.addEventListener('click', () => { page--; render(); });
next.addEventListener('click', () => { page++; render(); });
render();
