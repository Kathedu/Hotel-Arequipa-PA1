const apiBase = (() => {
    const path = window.location.pathname;
    if (path.includes('/dashboard/') || path.includes('/pages/') || path.includes('/auth/')) {
        return '../api/';
    }
    return 'api/';
})();

const isStaticDeploy = window.location.hostname.includes('netlify.app');

const API_ENDPOINTS = {
    clientes: 'https://carola.alwaysdata.net/clientes.php',
    habitaciones: 'https://carola.alwaysdata.net/habitaciones.php',
    reservas: 'https://carola.alwaysdata.net/reservas.php',
    habitacionesLocal: `${apiBase}habitaciones.php`,
    reservasLocal: `${apiBase}reservas.php`
};

const money = new Intl.NumberFormat('es-PE', {
    style: 'currency',
    currency: 'PEN'
});

async function fetchJson(url, options = {}) {
    const headers = { ...(options.headers || {}) };
    const method = String(options.method || 'GET').toUpperCase();

    if (options.body && method !== 'GET' && !(options.body instanceof FormData)) {
        headers['Content-Type'] = headers['Content-Type'] || 'application/json';
    }

    const response = await fetch(url, {
        ...options,
        headers
    });
    const payload = await response.json();
    if (!response.ok || payload.success === false) {
        throw new Error(payload.message || 'No se pudo completar la solicitud.');
    }
    return payload.data ?? payload;
}

function normalizeCollection(payload) {
    if (Array.isArray(payload)) {
        return payload;
    }
    if (Array.isArray(payload.data)) {
        return payload.data;
    }
    return [];
}

function escapeHtml(value) {
    return String(value ?? '').replace(/[&<>"']/g, (char) => ({
        '&': '&amp;',
        '<': '&lt;',
        '>': '&gt;',
        '"': '&quot;',
        "'": '&#039;'
    })[char]);
}

function imageForRoom(room) {
    const value = room.imagen || room.foto || '';
    if (value.startsWith('../img/')) {
        return value;
    }
    if (value.startsWith('img/')) {
        return `${apiBase === 'api/' ? '' : '../'}${value}`;
    }

    const type = String(room.tipo || '').toLowerCase();
    if (type.includes('presidencial') || type.includes('presidential')) return `${apiBase === 'api/' ? '' : '../'}img/room-presidential.jpg`;
    if (type.includes('suite')) return `${apiBase === 'api/' ? '' : '../'}img/room-suite.jpg`;
    if (type.includes('matrimonial')) return `${apiBase === 'api/' ? '' : '../'}img/room-double.jpg`;
    if (type.includes('doble')) return `${apiBase === 'api/' ? '' : '../'}img/room-double.jpg`;
    if (type.includes('simple')) return `${apiBase === 'api/' ? '' : '../'}img/room-simple.jpg`;
    return `${apiBase === 'api/' ? '' : '../'}img/room-default.jpg`;
}

function statusBadge(status) {
    const normalized = String(status || 'pendiente').toLowerCase();
    return `<span class="status-badge status-${escapeHtml(normalized)}">${escapeHtml(status || 'Pendiente')}</span>`;
}

function roomCard(room, options = {}) {
    const price = Number(room.precio || 0);
    const id = Number(room.id);
    const status = String(room.estado || 'disponible').toLowerCase();
    const rootPrefix = apiBase === 'api/' ? '' : '../';
    const staticCatalogPath = window.location.pathname.includes('/pages/')
        ? '#catalogo-habitaciones'
        : `${rootPrefix}pages/habitaciones.html`;
    const loginPath = isStaticDeploy ? staticCatalogPath : `${rootPrefix}auth/login.php`;
    const button = options.reserve
        ? `<button class="btn btn-primary btn-sm btn-reservar" data-room-id="${id}">Reservar</button>`
        : `<a href="${loginPath}" class="btn btn-primary btn-sm">${isStaticDeploy ? 'Ver disponibilidad' : 'Reservar'}</a>`;

    return `
        <div class="col">
            <article class="room-card card h-100">
                <div class="room-media">
                    <img src="${imageForRoom(room)}" class="card-img-top" alt="${escapeHtml(room.tipo || 'Habitación')}" onerror="this.style.display='none'">
                    <div class="room-number">Hab. ${escapeHtml(room.numero || id)}</div>
                    <div class="room-price">${price > 0 ? money.format(price) : 'Consultar'}</div>
                </div>
                <div class="card-body d-flex flex-column">
                    <div class="d-flex justify-content-between gap-3 mb-2">
                        <h3 class="h5 mb-0">${escapeHtml(room.tipo || 'Habitación')}</h3>
                        ${statusBadge(room.estado || 'disponible')}
                    </div>
                    <p class="text-muted flex-grow-1">${escapeHtml(room.descripcion || 'Ambiente amplio, elegante y equipado para una estadía confortable.')}</p>
                    <div class="room-meta">
                        <span>Capacidad</span>
                        <strong>${escapeHtml(room.capacidad || 2)} personas</strong>
                    </div>
                    <div class="d-flex gap-2 mt-3">
                        ${button}
                        ${options.admin ? `
                            <select class="form-select form-select-sm estado-habitacion" data-room-id="${id}" aria-label="Cambiar estado">
                                ${['disponible', 'ocupada', 'mantenimiento'].map((item) => `<option value="${item}" ${item === status ? 'selected' : ''}>${item}</option>`).join('')}
                            </select>` : ''}
                    </div>
                </div>
            </article>
        </div>`;
}

async function loadLandingRooms() {
    const grid = document.getElementById('grid-habitaciones');
    if (!grid) return;

    try {
        const rooms = normalizeCollection(await fetchJson(API_ENDPOINTS.habitaciones));
        const availableRooms = rooms.filter((room) => String(room.estado || 'disponible').toLowerCase() === 'disponible');
        grid.innerHTML = availableRooms.slice(0, 6).map((room) => roomCard(room)).join('');
    } catch (error) {
        grid.innerHTML = `<div class="col-12"><div class="alert alert-warning">${escapeHtml(error.message)}</div></div>`;
    }
}

async function loadAdminDashboard() {
    const tableClientes = document.getElementById('tabla-clientes');
    const tableReservas = document.getElementById('tabla-reservas');
    const roomGrid = document.getElementById('admin-habitaciones');
    if (!tableClientes || !tableReservas || !roomGrid) return;

    try {
        const [clientes, habitaciones, reservas] = await Promise.all([
            fetchJson(API_ENDPOINTS.clientes),
            fetchJson(API_ENDPOINTS.habitaciones),
            fetchJson(API_ENDPOINTS.reservas)
        ]);
        const listaClientes = normalizeCollection(clientes);
        const listaHabitaciones = normalizeCollection(habitaciones);
        const listaReservas = normalizeCollection(reservas);
        const clientesPorId = new Map(listaClientes.map((cliente) => [String(cliente.id), cliente]));
        const habitacionesPorId = new Map(listaHabitaciones.map((habitacion) => [String(habitacion.id), habitacion]));

        document.getElementById('stat-clientes').textContent = listaClientes.length;
        document.getElementById('stat-habitaciones').textContent = listaHabitaciones.length;
        document.getElementById('stat-disponibles').textContent = listaHabitaciones.filter((h) => String(h.estado || 'disponible').toLowerCase() === 'disponible').length;
        document.getElementById('stat-reservas').textContent = listaReservas.length;

        tableClientes.innerHTML = listaClientes.map((cliente) => `
            <tr>
                <td>${escapeHtml(cliente.id)}</td>
                <td>${escapeHtml(cliente.nombre)}</td>
                <td>${escapeHtml(cliente.email)}</td>
                <td>${escapeHtml(cliente.telefono)}</td>
                <td>${escapeHtml(cliente.pais || cliente.documento || '-')}</td>
                <td>${escapeHtml(cliente.fecha_registro || '-')}</td>
            </tr>`).join('');

        tableReservas.innerHTML = listaReservas.map((reserva) => `
            <tr>
                <td>${escapeHtml(reserva.id)}</td>
                <td>${escapeHtml(reserva.cliente_nombre || clientesPorId.get(String(reserva.id_cliente || reserva.cliente_id))?.nombre || reserva.id_cliente || reserva.cliente_id)}</td>
                <td>${escapeHtml(reserva.habitacion_tipo || habitacionesPorId.get(String(reserva.id_habitacion || reserva.habitacion_id))?.tipo || reserva.id_habitacion || reserva.habitacion_id)}</td>
                <td>${escapeHtml(reserva.fecha_entrada || reserva.fecha_inicio)}</td>
                <td>${escapeHtml(reserva.fecha_salida || reserva.fecha_fin)}</td>
                <td>${escapeHtml(reserva.total ? money.format(Number(reserva.total)) : '-')}</td>
                <td>${statusBadge(reserva.estado || 'Confirmada')}</td>
            </tr>`).join('');

        roomGrid.innerHTML = listaHabitaciones.map((room) => roomCard(room, { admin: true })).join('');
        roomGrid.querySelectorAll('.estado-habitacion').forEach((select) => {
            select.addEventListener('change', async (event) => {
                await fetchJson(API_ENDPOINTS.habitacionesLocal, {
                    method: 'POST',
                    body: JSON.stringify({
                        accion: 'cambiar_estado',
                        id: event.target.dataset.roomId,
                        estado: event.target.value
                    })
                });
                loadAdminDashboard();
            });
        });
    } catch (error) {
        roomGrid.innerHTML = `<div class="col-12"><div class="alert alert-danger">${escapeHtml(error.message)}</div></div>`;
    }
}

async function loadGuestDashboard() {
    const roomGrid = document.getElementById('guest-habitaciones');
    const reservasTable = document.getElementById('guest-reservas');
    const selectHabitacion = document.getElementById('select-habitacion');
    if (!roomGrid || !reservasTable || !selectHabitacion) return;

    try {
        const [rooms, reservas] = await Promise.all([
            fetchJson(API_ENDPOINTS.habitaciones),
            fetchJson(API_ENDPOINTS.reservas)
        ]);
        const allRooms = normalizeCollection(rooms);
        const availableRooms = allRooms.filter((room) => String(room.estado || 'disponible').toLowerCase() === 'disponible');
        const habitacionesPorId = new Map(allRooms.map((habitacion) => [String(habitacion.id), habitacion]));
        const guestReservas = normalizeCollection(reservas).filter((reserva) => {
            if (!window.HOTEL_CLIENTE_ID) return true;
            return String(reserva.id_cliente || reserva.cliente_id) === String(window.HOTEL_CLIENTE_ID);
        });

        roomGrid.innerHTML = availableRooms.map((room) => roomCard(room, { reserve: true })).join('');
        selectHabitacion.innerHTML = availableRooms.map((room) => `<option value="${escapeHtml(room.id)}">${escapeHtml(room.tipo)} - ${money.format(Number(room.precio || 0))}</option>`).join('');

        reservasTable.innerHTML = guestReservas.map((reserva) => `
            <tr>
                <td>${escapeHtml(reserva.id)}</td>
                <td>${escapeHtml(reserva.habitacion_tipo || habitacionesPorId.get(String(reserva.id_habitacion || reserva.habitacion_id))?.tipo || reserva.id_habitacion || reserva.habitacion_id)}</td>
                <td>${escapeHtml(reserva.fecha_entrada || reserva.fecha_inicio)}</td>
                <td>${escapeHtml(reserva.fecha_salida || reserva.fecha_fin)}</td>
                <td>${escapeHtml(reserva.total ? money.format(Number(reserva.total)) : '-')}</td>
                <td>${statusBadge(reserva.estado || 'Confirmada')}</td>
            </tr>`).join('');

        roomGrid.querySelectorAll('.btn-reservar').forEach((button) => {
            button.addEventListener('click', () => {
                selectHabitacion.value = button.dataset.roomId;
                bootstrap.Modal.getOrCreateInstance(document.getElementById('modalReserva')).show();
            });
        });
    } catch (error) {
        roomGrid.innerHTML = `<div class="col-12"><div class="alert alert-danger">${escapeHtml(error.message)}</div></div>`;
    }
}

function setupReservationForm() {
    const form = document.getElementById('form-reserva');
    if (!form) return;

    form.addEventListener('submit', async (event) => {
        event.preventDefault();
        const alertBox = document.getElementById('reserva-alerta');
        const data = new FormData(form);
        const payload = {
            cliente_id: window.HOTEL_CLIENTE_ID,
            habitacion_id: data.get('habitacion_id_select'),
            fecha_entrada: data.get('fecha_entrada'),
            fecha_salida: data.get('fecha_salida'),
            personas: data.get('personas')
        };

        try {
            const result = await fetchJson(API_ENDPOINTS.reservasLocal, {
                method: 'POST',
                body: JSON.stringify(payload)
            });
            alertBox.className = 'alert alert-success';
            alertBox.textContent = result.message || 'Reserva registrada.';
            form.reset();
            await loadGuestDashboard();
        } catch (error) {
            alertBox.className = 'alert alert-danger';
            alertBox.textContent = error.message;
        }
    });
}

document.addEventListener('DOMContentLoaded', () => {
    loadLandingRooms();
    loadAdminDashboard();
    loadGuestDashboard();
    setupReservationForm();

    const refreshGuest = document.getElementById('btn-ver-disponibles');
    if (refreshGuest) {
        refreshGuest.addEventListener('click', loadGuestDashboard);
    }
});
