document.addEventListener('DOMContentLoaded', async () => {
    const grid = document.getElementById('catalogo-habitaciones');
    if (!grid) return;

    try {
        const rooms = normalizeCollection(await fetchJson(API_ENDPOINTS.habitaciones));
        grid.innerHTML = rooms.map((room) => roomCard(room)).join('');
    } catch (error) {
        grid.innerHTML = `<div class="col-12"><div class="alert alert-danger">${escapeHtml(error.message)}</div></div>`;
    }
});
