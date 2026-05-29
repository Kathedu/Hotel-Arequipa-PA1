<?php
declare(strict_types=1);

header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, OPTIONS');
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
        $soloDisponibles = filter_input(INPUT_GET, 'disponibles', FILTER_VALIDATE_BOOLEAN);
        $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

        if ($id) {
            $stmt = $pdo->prepare('SELECT * FROM habitaciones WHERE id = :id LIMIT 1');
            $stmt->execute(['id' => $id]);
            responder(['success' => true, 'data' => $stmt->fetch()]);
        }

        if ($soloDisponibles) {
            $stmt = $pdo->prepare("SELECT * FROM habitaciones WHERE estado = 'disponible' ORDER BY precio ASC");
        } else {
            $stmt = $pdo->prepare('SELECT * FROM habitaciones ORDER BY id DESC');
        }

        $stmt->execute();
        responder(['success' => true, 'data' => $stmt->fetchAll()]);
    }

    if ($_SERVER['REQUEST_METHOD'] === 'PUT' || $_SERVER['REQUEST_METHOD'] === 'POST') {
        $input = json_decode(file_get_contents('php://input'), true) ?: $_POST;
        $accion = (string)($input['accion'] ?? '');

        if ($accion === 'cambiar_estado') {
            $id = (int)($input['id'] ?? 0);
            $estado = strtolower(trim((string)($input['estado'] ?? '')));
            $estadosPermitidos = ['disponible', 'ocupada', 'mantenimiento'];

            if ($id <= 0 || !in_array($estado, $estadosPermitidos, true)) {
                responder(['success' => false, 'message' => 'Datos de estado inválidos.'], 422);
            }

            $stmt = $pdo->prepare('UPDATE habitaciones SET estado = :estado WHERE id = :id');
            $stmt->execute(['estado' => $estado, 'id' => $id]);

            responder(['success' => true, 'message' => 'Estado actualizado correctamente.']);
        }
    }

    responder(['success' => false, 'message' => 'Método no permitido.'], 405);
} catch (Throwable $e) {
    responder(['success' => false, 'message' => 'Error al procesar habitaciones.', 'error' => $e->getMessage()], 500);
}
