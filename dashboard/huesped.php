<?php
declare(strict_types=1);

session_start();
if (($_SESSION['usuario_rol'] ?? '') !== 'huesped') {
    header('Location: ../auth/login.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Huésped | Hotel Arequipa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../css/styles.css">
</head>
<body class="dashboard-page">
    <nav class="navbar navbar-expand-lg bg-white border-bottom">
        <div class="container-fluid px-lg-4">
            <a class="navbar-brand fw-bold" href="../index.php">Hotel Arequipa</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#guestNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="guestNav">
                <span class="navbar-text ms-lg-auto me-lg-3">Bienvenido, <?php echo htmlspecialchars($_SESSION['usuario_nombre'], ENT_QUOTES, 'UTF-8'); ?></span>
                <a href="../auth/logout.php" class="btn btn-outline-dark btn-sm">Cerrar sesión</a>
            </div>
        </div>
    </nav>

    <main class="container-fluid px-lg-4 py-4">
        <div class="dashboard-heading">
            <div>
                <span class="eyebrow text-primary">Área de huésped</span>
                <h1>Habitaciones y reservas</h1>
            </div>
            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalReserva">Nueva reserva</button>
        </div>

        <section class="mb-5">
            <div class="d-flex align-items-center justify-content-between mb-3">
                <h2 class="h4 mb-0">Habitaciones disponibles</h2>
                <button class="btn btn-outline-primary btn-sm" id="btn-ver-disponibles">Actualizar</button>
            </div>
            <div class="row g-4" id="guest-habitaciones"></div>
        </section>

        <section>
            <h2 class="h4 mb-3">Mis reservas</h2>
            <div class="table-shell">
                <table class="table align-middle">
                    <thead><tr><th>ID</th><th>Habitación</th><th>Llegada</th><th>Salida</th><th>Total</th><th>Estado</th></tr></thead>
                    <tbody id="guest-reservas"></tbody>
                </table>
            </div>
        </section>
    </main>

    <div class="modal fade" id="modalReserva" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <form class="modal-content" id="form-reserva">
                <div class="modal-header">
                    <h5 class="modal-title">Reservar habitación</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
                </div>
                <div class="modal-body vstack gap-3">
                    <input type="hidden" id="reserva-habitacion-id" name="habitacion_id">
                    <div>
                        <label class="form-label" for="select-habitacion">Habitación</label>
                        <select class="form-select" id="select-habitacion" name="habitacion_id_select" required></select>
                    </div>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label" for="fecha-entrada">Llegada</label>
                            <input type="date" class="form-control" id="fecha-entrada" name="fecha_entrada" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="fecha-salida">Salida</label>
                            <input type="date" class="form-control" id="fecha-salida" name="fecha_salida" required>
                        </div>
                    </div>
                    <div>
                        <label class="form-label" for="personas">Personas</label>
                        <input type="number" class="form-control" id="personas" name="personas" min="1" max="6" value="1" required>
                    </div>
                    <div class="alert d-none" id="reserva-alerta"></div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-primary">Confirmar reserva</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        window.HOTEL_CLIENTE_ID = <?php echo json_encode($_SESSION['cliente_id'] ?? null); ?>;
    </script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="../js/main.js"></script>
</body>
</html>
