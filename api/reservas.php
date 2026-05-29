<?php
declare(strict_types=1);

session_start();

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
        $clienteId = filter_input(INPUT_GET, 'cliente_id', FILTER_VALIDATE_INT);
        $usuarioClienteId = $_SESSION['cliente_id'] ?? null;

        if (($_SESSION['usuario_rol'] ?? '') === 'huesped' && $usuarioClienteId) {
            $clienteId = (int)$usuarioClienteId;
        }

        $sql = "SELECT r.*, c.nombre AS cliente_nombre, h.tipo AS habitacion_tipo
                FROM reservas r
                LEFT JOIN clientes c ON c.id = r.id_cliente
                LEFT JOIN habitaciones h ON h.id = r.id_habitacion";
        $params = [];

        if ($clienteId) {
            $sql .= ' WHERE r.id_cliente = :cliente_id';
            $params['cliente_id'] = $clienteId;
        }

        $sql .= ' ORDER BY r.id DESC';
        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);

        responder(['success' => true, 'data' => $stmt->fetchAll()]);
    }

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $input = json_decode(file_get_contents('php://input'), true) ?: $_POST;

        $clienteId = (int)($input['cliente_id'] ?? ($_SESSION['cliente_id'] ?? 0));
        $habitacionId = (int)($input['habitacion_id'] ?? 0);
        $fechaInicio = (string)($input['fecha_entrada'] ?? $input['fecha_inicio'] ?? '');
        $fechaFin = (string)($input['fecha_salida'] ?? $input['fecha_fin'] ?? '');

        if ($clienteId <= 0 || $habitacionId <= 0 || $fechaInicio === '' || $fechaFin === '') {
            responder(['success' => false, 'message' => 'Completa cliente, habitación y fechas.'], 422);
        }

        if (strtotime($fechaFin) <= strtotime($fechaInicio)) {
            responder(['success' => false, 'message' => 'La fecha de salida debe ser posterior a la llegada.'], 422);
        }

        $stmt = $pdo->prepare(
            'SELECT COUNT(*) FROM reservas
             WHERE id_habitacion = :habitacion_id
             AND NOT (fecha_fin <= :fecha_inicio OR fecha_inicio >= :fecha_fin)'
        );
        $stmt->execute([
            'habitacion_id' => $habitacionId,
            'fecha_inicio' => $fechaInicio,
            'fecha_fin' => $fechaFin,
        ]);

        if ((int)$stmt->fetchColumn() > 0) {
            responder(['success' => false, 'message' => 'La habitación no está disponible en esas fechas.'], 409);
        }

        $stmt = $pdo->prepare('SELECT precio FROM habitaciones WHERE id = :id LIMIT 1');
        $stmt->execute(['id' => $habitacionId]);
        $precio = (float)$stmt->fetchColumn();
        $noches = max(1, (int)((strtotime($fechaFin) - strtotime($fechaInicio)) / 86400));
        $total = $precio * $noches;

        $stmt = $pdo->prepare(
            'INSERT INTO reservas (id_cliente, id_habitacion, fecha_inicio, fecha_fin, total)
             VALUES (:cliente_id, :habitacion_id, :fecha_inicio, :fecha_fin, :total)'
        );
        $stmt->execute([
            'cliente_id' => $clienteId,
            'habitacion_id' => $habitacionId,
            'fecha_inicio' => $fechaInicio,
            'fecha_fin' => $fechaFin,
            'total' => $total,
        ]);

        responder(['success' => true, 'message' => 'Reserva registrada correctamente.', 'id' => (int)$pdo->lastInsertId()], 201);
    }

    responder(['success' => false, 'message' => 'Método no permitido.'], 405);
} catch (Throwable $e) {
    responder(['success' => false, 'message' => 'Error al procesar reservas.', 'error' => $e->getMessage()], 500);
}
