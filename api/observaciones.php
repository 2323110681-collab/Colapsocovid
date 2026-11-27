<?php
// api/observaciones.php — Checklist de los 7 puntos de la rúbrica y observaciones del docente
session_start();
header('Content-Type: application/json; charset=utf-8');
require_once __DIR__ . '/../config/db.php';

if (empty($_SESSION['user'])) {
    http_response_code(401);
    echo json_encode(['ok' => false, 'error' => 'Sesión no iniciada.']);
    exit;
}

$method = $_SERVER['REQUEST_METHOD'];
$input = json_decode(file_get_contents('php://input'), true) ?? [];

try {
    $pdo = getDB();

    if ($method === 'GET') {
        $stmt = $pdo->query("
            SELECT o.*, u.nombre_completo AS revisor_nombre
            FROM observaciones_docente o
            LEFT JOIN usuarios u ON u.id = o.actualizado_por
            ORDER BY o.numero_seccion ASC
        ");
        echo json_encode(['ok' => true, 'data' => $stmt->fetchAll()]);
        exit;
    }

    if ($method === 'POST') {
        $num = (int)($input['numero_seccion'] ?? 0);
        $comentario = trim($input['comentario'] ?? '');
        $verificado = !empty($input['verificado']) ? 1 : 0;

        if ($num < 1 || $num > 7) {
            echo json_encode(['ok' => false, 'error' => 'Sección inválida.']);
            exit;
        }

        $stmt = $pdo->prepare("
            UPDATE observaciones_docente
            SET comentario = ?, verificado = ?, actualizado_por = ?
            WHERE numero_seccion = ?
        ");
        $stmt->execute([$comentario, $verificado, $_SESSION['user']['id'], $num]);
        echo json_encode(['ok' => true]);
        exit;
    }

    echo json_encode(['ok' => false, 'error' => 'Método no soportado.']);
} catch (Throwable $e) {
    http_response_code(500);
    echo json_encode(['ok' => false, 'error' => $e->getMessage()]);
}
