<?php
declare(strict_types=1);

session_start();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: login.php');
    exit;
}

$email = trim((string)($_POST['email'] ?? ''));
$password = (string)($_POST['password'] ?? '');

if ($email === '' || $password === '') {
    $_SESSION['login_error'] = 'Ingresa email y contraseña.';
    header('Location: login.php');
    exit;
}

function iniciarSesion(array $usuario): void
{
    session_regenerate_id(true);
    $_SESSION['usuario_id'] = (int)$usuario['id'];
    $_SESSION['usuario_nombre'] = $usuario['nombre'];
    $_SESSION['usuario_email'] = $usuario['email'];
    $_SESSION['usuario_rol'] = $usuario['rol'];
    $_SESSION['cliente_id'] = $usuario['cliente_id'] ?? null;

    if ($usuario['rol'] === 'admin') {
        header('Location: ../dashboard/admin.php');
        exit;
    }

    header('Location: ../dashboard/huesped.php');
    exit;
}

function usuarioAcademico(string $email, string $password): ?array
{
    $usuarios = [
        'admin@hotelarequipa.com' => [
            'id' => 1,
            'nombre' => 'Administrador Hotel Arequipa',
            'email' => 'admin@hotelarequipa.com',
            'password' => 'admin123',
            'rol' => 'admin',
            'cliente_id' => null,
        ],
        'huesped@hotelarequipa.com' => [
            'id' => 2,
            'nombre' => 'Lucía Vargas',
            'email' => 'huesped@hotelarequipa.com',
            'password' => 'huesped123',
            'rol' => 'huesped',
            'cliente_id' => 1,
        ],
    ];

    $usuario = $usuarios[$email] ?? null;

    if ($usuario && hash_equals($usuario['password'], $password)) {
        unset($usuario['password']);
        return $usuario;
    }

    return null;
}

try {
    $dsn = 'mysql:host=mysql-carola.alwaysdata.net;dbname=carola_hotel_arequipa;charset=utf8mb4';
    $pdo = new PDO($dsn, 'carola', 'Carola.2026*', [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ]);

    $stmt = $pdo->prepare(
        'SELECT u.*, c.id AS cliente_id
         FROM usuarios u
         LEFT JOIN clientes c ON c.email = u.email
         WHERE u.email = :email AND u.password = :password
         LIMIT 1'
    );
    $stmt->execute([
        'email' => $email,
        'password' => md5($password),
    ]);
    $usuario = $stmt->fetch();

    if ($usuario) {
        iniciarSesion($usuario);
    }
} catch (Throwable $e) {
    $usuario = usuarioAcademico($email, $password);

    if ($usuario) {
        iniciarSesion($usuario);
    }

    $_SESSION['login_error'] = 'No se pudo validar contra la tabla usuarios. Importa database.sql o usa los usuarios de prueba.';
    header('Location: login.php');
    exit;
}

$usuario = usuarioAcademico($email, $password);

if ($usuario) {
    iniciarSesion($usuario);
}

$_SESSION['login_error'] = 'Credenciales incorrectas.';
header('Location: login.php');
exit;
