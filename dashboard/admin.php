<?php
declare(strict_types=1);

session_start();
if (($_SESSION['usuario_rol'] ?? '') !== 'admin') {
    header('Location: ../auth/login.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Administrador | Hotel Arequipa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../css/styles.css">
</head>
<body class="dashboard-page">
    <nav class="navbar navbar-expand-lg bg-white border-bottom">
        <div class="container-fluid px-lg-4">
            <a class="navbar-brand fw-bold" href="../index.php">Hotel Arequipa</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#adminNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="adminNav">
                <span class="navbar-text ms-lg-auto me-lg-3">Hola, <?php echo htmlspecialchars($_SESSION['usuario_nombre'], ENT_QUOTES, 'UTF-8'); ?></span>
                <a href="../auth/logout.php" class="btn btn-outline-dark btn-sm">Cerrar sesión</a>
            </div>
        </div>
    </nav>

    <main class="container-fluid px-lg-4 py-4">
        <div class="dashboard-heading">
            <div>
                <span class="eyebrow text-primary">Panel administrativo</span>
                <h1>Operación del hotel</h1>
            </div>
        </div>

        <section class="row g-3 mb-4" id="admin-stats">
            <div class="col-md-3"><div class="stat-card"><span>Clientes</span><strong id="stat-clientes">0</strong></div></div>
            <div class="col-md-3"><div class="stat-card"><span>Habitaciones</span><strong id="stat-habitaciones">0</strong></div></div>
            <div class="col-md-3"><div class="stat-card"><span>Disponibles</span><strong id="stat-disponibles">0</strong></div></div>
            <div class="col-md-3"><div class="stat-card"><span>Reservas</span><strong id="stat-reservas">0</strong></div></div>
        </section>

        <ul class="nav nav-pills mb-4" id="adminTabs" role="tablist">
            <li class="nav-item"><button class="nav-link active" data-bs-toggle="pill" data-bs-target="#tab-reservas" type="button">Reservas</button></li>
            <li class="nav-item"><button class="nav-link" data-bs-toggle="pill" data-bs-target="#tab-habitaciones" type="button">Habitaciones</button></li>
            <li class="nav-item"><button class="nav-link" data-bs-toggle="pill" data-bs-target="#tab-clientes" type="button">Clientes</button></li>
        </ul>

        <div class="tab-content">
            <section class="tab-pane fade show active" id="tab-reservas">
                <div class="table-shell">
                    <table class="table align-middle">
                        <thead><tr><th>ID</th><th>Cliente</th><th>Habitación</th><th>Llegada</th><th>Salida</th><th>Total</th><th>Estado</th></tr></thead>
                        <tbody id="tabla-reservas"></tbody>
                    </table>
                </div>
            </section>
            <section class="tab-pane fade" id="tab-habitaciones">
                <div class="row g-4" id="admin-habitaciones"></div>
            </section>
            <section class="tab-pane fade" id="tab-clientes">
                <div class="table-shell">
                    <table class="table align-middle">
                        <thead><tr><th>ID</th><th>Nombre</th><th>Email</th><th>Teléfono</th><th>País</th><th>Registro</th></tr></thead>
                        <tbody id="tabla-clientes"></tbody>
                    </table>
                </div>
            </section>
        </div>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="../js/main.js"></script>
</body>
</html>
