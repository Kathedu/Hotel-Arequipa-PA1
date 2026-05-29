<?php
declare(strict_types=1);
session_start();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hotel Arequipa | Hotel boutique de lujo</title>
    <meta name="description" content="Hotel Arequipa, una experiencia boutique de lujo en el corazón de la Ciudad Blanca.">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/styles.css">
</head>
<body>
    <header>
        <div class="topbar py-2">
            <div class="container d-flex flex-column flex-md-row justify-content-between gap-2 small">
                <span>Calle Mercaderes 123, Centro Histórico, Arequipa</span>
                <span>+51 54 123456 | reservas@hotelarequipa.com</span>
            </div>
        </div>
        <nav class="navbar navbar-expand-lg navbar-luxury">
            <div class="container">
                <a class="navbar-brand fw-bold" href="#inicio">Hotel Arequipa</a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menuPrincipal">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="menuPrincipal">
                    <ul class="navbar-nav ms-auto align-items-lg-center">
                        <li class="nav-item"><a class="nav-link" href="#habitaciones">Habitaciones</a></li>
                        <li class="nav-item"><a class="nav-link" href="#servicios">Servicios</a></li>
                        <li class="nav-item"><a class="nav-link" href="#galeria">Galería</a></li>
                        <li class="nav-item"><a class="nav-link" href="#testimonios">Testimonios</a></li>
                        <li class="nav-item ms-lg-3">
                            <?php if (isset($_SESSION['usuario_rol'])): ?>
                                <a class="btn btn-primary btn-sm" href="dashboard/<?php echo $_SESSION['usuario_rol'] === 'admin' ? 'admin.php' : 'huesped.php'; ?>">Mi panel</a>
                            <?php else: ?>
                                <a class="btn btn-primary btn-sm" href="auth/login.php">Acceder</a>
                            <?php endif; ?>
                        </li>
                    </ul>
                </div>
            </div>
        </nav>
    </header>

    <main id="inicio">
        <section class="hero">
            <div class="container">
                <span class="eyebrow">Hotel boutique en Arequipa</span>
                <h1>Descanso de lujo frente al encanto de la Ciudad Blanca</h1>
                <p class="mt-4">Habitaciones elegantes, gastronomía local de autor y una atención cálida para viajeros que desean vivir Arequipa con calma, belleza y confort.</p>
                <div class="d-flex flex-column flex-sm-row gap-3 mt-4">
                    <a href="auth/login.php" class="btn btn-primary btn-lg px-4">Reservar ahora</a>
                    <a href="pages/habitaciones.html" class="btn btn-light btn-lg px-4">Ver habitaciones</a>
                </div>
                <form class="booking-strip row g-3 align-items-end">
                    <div class="col-md-3">
                        <label class="form-label">Llegada</label>
                        <input type="date" class="form-control">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Salida</label>
                        <input type="date" class="form-control">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Personas</label>
                        <input type="number" class="form-control" value="2" min="1">
                    </div>
                    <div class="col-md-3">
                        <a href="auth/login.php" class="btn btn-primary w-100">Consultar disponibilidad</a>
                    </div>
                </form>
            </div>
        </section>

        <section class="section-pad bg-white">
            <div class="container">
                <div class="row align-items-center g-5">
                    <div class="col-lg-6">
                        <span class="eyebrow">Bienvenido</span>
                        <h2 class="display-5 fw-bold mt-2">Un refugio contemporáneo inspirado en la arquitectura arequipeña</h2>
                        <p class="text-muted fs-5 mt-3">Creamos una experiencia de hospitalidad serena, con materiales nobles, vistas luminosas y servicios pensados para que cada estadía se sienta impecable.</p>
                        <div class="row g-3 mt-4">
                            <div class="col-sm-6"><div class="about-stat"><strong>24/7</strong><span>Concierge y recepción</span></div></div>
                            <div class="col-sm-6"><div class="about-stat"><strong>4.9/5</strong><span>Valoración promedio</span></div></div>
                            <div class="col-sm-6"><div class="about-stat"><strong>32</strong><span>Habitaciones premium</span></div></div>
                            <div class="col-sm-6"><div class="about-stat"><strong>8 min</strong><span>A la Plaza de Armas</span></div></div>
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <img src="img/about-courtyard.jpg" class="intro-image" alt="Patio interior del Hotel Arequipa" onerror="this.style.display='none'">
                    </div>
                </div>
            </div>
        </section>

        <section class="section-pad" id="habitaciones">
            <div class="container">
                <div class="section-title">
                    <span class="eyebrow">Habitaciones</span>
                    <h2>Suites y habitaciones listas para desconectar</h2>
                    <p class="text-muted fs-5">Ambientes cálidos, detalles premium y disponibilidad actualizada para planear tu próxima estadía.</p>
                </div>
                <div class="row row-cols-1 row-cols-md-2 row-cols-xl-3 g-4" id="grid-habitaciones"></div>
            </div>
        </section>

        <section class="section-pad bg-white" id="servicios">
            <div class="container">
                <div class="section-title">
                    <span class="eyebrow">Servicios</span>
                    <h2>Todo diseñado para una estadía sin fricciones</h2>
                </div>
                <div class="row row-cols-1 row-cols-md-2 row-cols-xl-4 g-4">
                    <div class="col"><article class="service-card"><div class="service-icon">01</div><h3 class="h5 mt-4">Restaurante de autor</h3><p class="text-muted">Cocina arequipeña con ingredientes locales y carta de vinos.</p></article></div>
                    <div class="col"><article class="service-card"><div class="service-icon">02</div><h3 class="h5 mt-4">Spa volcánico</h3><p class="text-muted">Tratamientos corporales, sauna seco y circuito de relajación.</p></article></div>
                    <div class="col"><article class="service-card"><div class="service-icon">03</div><h3 class="h5 mt-4">Piscina climatizada</h3><p class="text-muted">Terraza con solarium y servicio de bebidas durante el día.</p></article></div>
                    <div class="col"><article class="service-card"><div class="service-icon">04</div><h3 class="h5 mt-4">Traslado privado</h3><p class="text-muted">Recojo en aeropuerto y movilidad para experiencias cercanas.</p></article></div>
                    <div class="col"><article class="service-card"><div class="service-icon">05</div><h3 class="h5 mt-4">WiFi premium</h3><p class="text-muted">Conexión estable para trabajar, reunirse o descansar conectado.</p></article></div>
                    <div class="col"><article class="service-card"><div class="service-icon">06</div><h3 class="h5 mt-4">Desayuno buffet</h3><p class="text-muted">Panadería artesanal, café de origen y productos frescos.</p></article></div>
                    <div class="col"><article class="service-card"><div class="service-icon">07</div><h3 class="h5 mt-4">Gimnasio</h3><p class="text-muted">Equipos modernos y zona funcional con luz natural.</p></article></div>
                    <div class="col"><article class="service-card"><div class="service-icon">08</div><h3 class="h5 mt-4">Eventos boutique</h3><p class="text-muted">Salas privadas para reuniones, celebraciones y cenas especiales.</p></article></div>
                </div>
            </div>
        </section>

        <section class="section-pad" id="galeria">
            <div class="container">
                <div class="section-title">
                    <span class="eyebrow">Galería</span>
                    <h2>Rincones luminosos para mirar Arequipa distinto</h2>
                </div>
                <div class="gallery-grid">
                    <figure><img src="img/gallery-lobby.jpg" class="gallery-img" alt="Lobby del hotel" onerror="this.style.display='none'"></figure>
                    <figure><img src="img/gallery-pool.jpg" class="gallery-img" alt="Piscina del hotel" onerror="this.style.display='none'"></figure>
                    <figure><img src="img/gallery-restaurant.jpg" class="gallery-img" alt="Restaurante del hotel" onerror="this.style.display='none'"></figure>
                    <figure><img src="img/gallery-spa.jpg" class="gallery-img" alt="Spa del hotel" onerror="this.style.display='none'"></figure>
                    <figure><img src="img/gallery-terrace.jpg" class="gallery-img" alt="Terraza del hotel" onerror="this.style.display='none'"></figure>
                    <figure><img src="img/gallery-suite.jpg" class="gallery-img" alt="Suite premium" onerror="this.style.display='none'"></figure>
                </div>
            </div>
        </section>

        <section class="section-pad bg-white" id="testimonios">
            <div class="container">
                <div class="section-title">
                    <span class="eyebrow">Testimonios</span>
                    <h2>Huéspedes que vuelven por la experiencia</h2>
                </div>
                <div class="row g-4">
                    <div class="col-md-4"><article class="testimonial-card"><p class="fs-5">“La ubicación, el desayuno y el equipo fueron excepcionales. Todo se sintió cuidado.”</p><strong>María Gonzales</strong><br><span class="text-muted">Lima, Perú</span></article></div>
                    <div class="col-md-4"><article class="testimonial-card"><p class="fs-5">“Perfecto para trabajar unos días y conocer la ciudad. La habitación era silenciosa y amplia.”</p><strong>James Miller</strong><br><span class="text-muted">Austin, EE. UU.</span></article></div>
                    <div class="col-md-4"><article class="testimonial-card"><p class="fs-5">“El spa y la terraza hicieron que la estadía fuera inolvidable. Volvería sin pensarlo.”</p><strong>Sophie Dubois</strong><br><span class="text-muted">Lyon, Francia</span></article></div>
                </div>
            </div>
        </section>

        <section class="section-pad cta-band">
            <div class="container">
                <div class="row align-items-center g-4">
                    <div class="col-lg-8">
                        <span class="eyebrow">Reserva directa</span>
                        <h2 class="display-5 fw-bold mt-2">Tu habitación en Arequipa te espera</h2>
                        <p class="fs-5 mb-0">Accede como huésped para reservar habitaciones disponibles y ver tus reservas.</p>
                    </div>
                    <div class="col-lg-4 text-lg-end">
                        <a href="auth/login.php" class="btn btn-light btn-lg px-4">Ir a reservas</a>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <footer class="site-footer py-5">
        <div class="container">
            <div class="row g-4">
                <div class="col-lg-5">
                    <h2 class="h4 text-white">Hotel Arequipa</h2>
                    <p>Hotel boutique de lujo en el Centro Histórico de Arequipa.</p>
                </div>
                <div class="col-md-4 col-lg-3">
                    <h3 class="h6 text-white">Contacto</h3>
                    <p class="mb-1">Calle Mercaderes 123</p>
                    <p class="mb-1">+51 54 123456</p>
                    <p>reservas@hotelarequipa.com</p>
                </div>
                <div class="col-md-4 col-lg-2">
                    <h3 class="h6 text-white">Explorar</h3>
                    <a href="#habitaciones" class="d-block mb-1">Habitaciones</a>
                    <a href="#servicios" class="d-block mb-1">Servicios</a>
                    <a href="#galeria" class="d-block">Galería</a>
                </div>
                <div class="col-md-4 col-lg-2">
                    <h3 class="h6 text-white">Acceso</h3>
                    <a href="auth/login.php" class="d-block mb-1">Login</a>
                    <a href="pages/habitaciones.html" class="d-block">Catálogo</a>
                </div>
            </div>
            <hr class="border-secondary my-4">
            <div class="d-flex flex-column flex-md-row justify-content-between gap-2 small">
                <span>© 2026 Hotel Arequipa. Todos los derechos reservados.</span>
                <span>PHP + MySQL + Bootstrap 5 + Fetch API</span>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="js/main.js"></script>
</body>
</html>
