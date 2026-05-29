<?php
declare(strict_types=1);

header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    exit;
}

require_once __DIR__ . '/conexion.php';

function responder(array $data, int $status = 200): void
{
    http_response_code($status);
    echo json_encode($data, JSON_UNESCAPED_UNICODE);
    exit;
}

try {
    if ($_SERVER['REQUEST_METHOD'] === 'GET') {
        $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

        if ($id) {
            $stmt = $pdo->prepare('SELECT * FROM clientes WHERE id = :id LIMIT 1');
            $stmt->execute(['id' => $id]);
            responder(['success' => true, 'data' => $stmt->fetch()]);
        }

        $stmt = $pdo->prepare('SELECT * FROM clientes ORDER BY id DESC');
        $stmt->execute();
        responder(['success' => true, 'data' => $stmt->fetchAll()]);
    }

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $input = json_decode(file_get_contents('php://input'), true) ?: $_POST;

        $nombre = trim((string)($input['nombre'] ?? ''));
        $email = trim((string)($input['email'] ?? ''));
        $telefono = trim((string)($input['telefono'] ?? ''));
        $documento = trim((string)($input['documento'] ?? ''));

        if ($nombre === '' || $email === '') {
            responder(['success' => false, 'message' => 'Nombre y email son obligatorios.'], 422);
        }

        $stmt = $pdo->prepare(
            'INSERT INTO clientes (nombre, email, telefono, documento) VALUES (:nombre, :email, :telefono, :documento)'
        );
        $stmt->execute([
            'nombre' => $nombre,
            'email' => $email,
            'telefono' => $telefono,
            'documento' => $documento,
        ]);

        responder(['success' => true, 'message' => 'Cliente registrado correctamente.', 'id' => (int)$pdo->lastInsertId()], 201);
    }

    responder(['success' => false, 'message' => 'Método no permitido.'], 405);
} catch (Throwable $e) {
    responder(['success' => false, 'message' => 'Error al procesar clientes.', 'error' => $e->getMessage()], 500);
}
