<?php
declare(strict_types=1);

session_start();

if (isset($_SESSION['usuario_rol'])) {
    header('Location: ../dashboard/' . ($_SESSION['usuario_rol'] === 'admin' ? 'admin.php' : 'huesped.php'));
    exit;
}

$error = $_SESSION['login_error'] ?? '';
unset($_SESSION['login_error']);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | Hotel Arequipa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../css/styles.css">
</head>
<body class="login-page">
    <main class="login-shell">
        <section class="login-visual">
            <img src="../img/login-hotel.jpg" alt="Lobby del Hotel Arequipa" onerror="this.style.display='none'">
            <div class="login-visual-copy">
                <span class="eyebrow">Hotel Arequipa</span>
                <h1>Hospitalidad premium en la Ciudad Blanca</h1>
            </div>
        </section>
        <section class="login-panel">
            <a href="../index.php" class="brand-link mb-4">Hotel Arequipa</a>
            <h2 class="mb-2">Iniciar sesión</h2>
            <p class="text-muted mb-4">Accede como administrador o huésped.</p>

            <?php if ($error): ?>
                <div class="alert alert-danger"><?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?></div>
            <?php endif; ?>

            <form action="validar.php" method="POST" class="vstack gap-3">
                <div>
                    <label for="email" class="form-label">Email</label>
                    <input type="email" class="form-control form-control-lg" id="email" name="email" required>
                </div>
                <div>
                    <label for="password" class="form-label">Contraseña</label>
                    <input type="password" class="form-control form-control-lg" id="password" name="password" required>
                </div>
                <button type="submit" class="btn btn-primary btn-lg w-100">Entrar</button>
            </form>

            <div class="login-help mt-4">
                <strong>Usuarios de prueba:</strong><br>
                admin@hotelarequipa.com / admin123<br>
                huesped@hotelarequipa.com / huesped123
            </div>
        </section>
    </main>
</body>
</html>
