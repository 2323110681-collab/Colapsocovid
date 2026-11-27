<?php
// api/escenarios.php — CRUD de Escenarios con aislamiento por rol (RBAC)
session_start();
header('Content-Type: application/json; charset=utf-8');
require_once __DIR__ . '/../config/db.php';

if (empty($_SESSION['user'])) {
    http_response_code(401);
    echo json_encode(['ok' => false, 'error' => 'Sesión no iniciada.']);
    exit;
}

$user = $_SESSION['user'];
$rol = $user['rol'] ?? 'invitado';
$isFullAccess = in_array($rol, ['docente', 'autor'], true);
$method = $_SERVER['REQUEST_METHOD'];
$input = json_decode(file_get_contents('php://input'), true) ?? [];

try {
    $pdo = getDB();

    if ($method === 'GET') {
        if ($rol === 'invitado') {
            echo json_encode(['ok' => true, 'data' => []]);
            exit;
        }
        if ($isFullAccess) {
            $stmt = $pdo->query("
                SELECT e.*, u.nombre_completo AS autor_nombre, u.rol AS autor_rol
                FROM escenarios_simulacion e
                JOIN usuarios u ON u.id = e.user_id
                ORDER BY e.created_at DESC, e.id DESC
            ");
            echo json_encode(['ok' => true, 'data' => $stmt->fetchAll()]);
            exit;
        }
        // Usuario registrado: solo ve sus propios escenarios
        $stmt = $pdo->prepare("
            SELECT e.*, u.nombre_completo AS autor_nombre, u.rol AS autor_rol
            FROM escenarios_simulacion e
            JOIN usuarios u ON u.id = e.user_id
            WHERE e.user_id = ?
            ORDER BY e.created_at DESC, e.id DESC
        ");
        $stmt->execute([$user['id']]);
        echo json_encode(['ok' => true, 'data' => $stmt->fetchAll()]);
        exit;
    }

    if ($rol === 'invitado') {
        http_response_code(403);
        echo json_encode(['ok' => false, 'error' => 'Crea una cuenta gratuita para guardar o administrar escenarios.']);
        exit;
    }

    if ($method === 'POST') {
        $nombre = trim($input['nombre_escenario'] ?? '');
        if ($nombre === '') {
            echo json_encode(['ok' => false, 'error' => 'Ingresa un nombre para el escenario.']);
            exit;
        }
        $stmt = $pdo->prepare("
            INSERT INTO escenarios_simulacion
            (user_id, nombre_escenario, descripcion, horizonte_meses, contratacion_mensual, presupuesto_estatal, gasto_prevencion, porcentaje_inversion, camas_base, factor_riesgo, demanda_pico, personal_minimo, confianza_minima)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
        ");
        $stmt->execute([
            $user['id'],
            $nombre,
            trim($input['descripcion'] ?? ''),
            (int)($input['horizonte_meses'] ?? 48),
            (float)($input['contratacion_mensual'] ?? 2.0),
            (float)($input['presupuesto_estatal'] ?? 500000.0),
            (float)($input['gasto_prevencion'] ?? 0.05),
            (float)($input['porcentaje_inversion'] ?? 0.12),
            (int)($input['camas_base'] ?? 210),
            (float)($input['factor_riesgo'] ?? 0.193),
            (float)($input['demanda_pico'] ?? 0),
            (float)($input['personal_minimo'] ?? 0),
            (float)($input['confianza_minima'] ?? 0)
        ]);
        echo json_encode(['ok' => true, 'id' => (int)$pdo->lastInsertId()]);
        exit;
    }

    if ($method === 'DELETE') {
        $id = (int)($_GET['id'] ?? ($input['id'] ?? 0));
        if ($id <= 1 && $isFullAccess) {
            echo json_encode(['ok' => false, 'error' => 'El Escenario Base Calibrado no se puede eliminar.']);
            exit;
        }
        if ($isFullAccess) {
            $stmt = $pdo->prepare('DELETE FROM escenarios_simulacion WHERE id = ?');
            $stmt->execute([$id]);
        } else {
            // Usuario registrado solo puede eliminar sus propios escenarios
            $stmt = $pdo->prepare('DELETE FROM escenarios_simulacion WHERE id = ? AND user_id = ?');
            $stmt->execute([$id, $user['id']]);
        }
        echo json_encode(['ok' => true]);
        exit;
    }

    echo json_encode(['ok' => false, 'error' => 'Método no soportado.']);
} catch (Throwable $e) {
    http_response_code(500);
    echo json_encode(['ok' => false, 'error' => $e->getMessage()]);
}
