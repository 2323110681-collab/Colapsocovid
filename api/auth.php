<?php
// api/auth.php — Autenticación con RBAC (docente, autor, registrado, invitado)
session_start();
header('Content-Type: application/json; charset=utf-8');
require_once __DIR__ . '/../config/db.php';

$method = $_SERVER['REQUEST_METHOD'];
$input = json_decode(file_get_contents('php://input'), true) ?? $_POST;
$action = $input['action'] ?? ($_GET['action'] ?? '');

try {
    if ($action === 'guest' && $method === 'POST') {
        $_SESSION['user'] = [
            'id' => 0,
            'nombre' => 'Visitante',
            'codigo' => null,
            'email' => 'invitado',
            'rol' => 'invitado'
        ];
        echo json_encode(['ok' => true, 'user' => $_SESSION['user'], 'redirect' => 'simulador.php']);
        exit;
    }

    $pdo = getDB();

    if ($action === 'login' && $method === 'POST') {
        $email = trim($input['email'] ?? '');
        $password = $input['password'] ?? '';

        if ($email === '' || $password === '') {
            echo json_encode(['ok' => false, 'error' => 'Completa tu correo y contraseña.']);
            exit;
        }

        $stmt = $pdo->prepare('SELECT id, nombre_completo, codigo_universitario, email, password_hash, rol FROM usuarios WHERE email = ? LIMIT 1');
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        if (!$user || !password_verify($password, $user['password_hash'])) {
            echo json_encode(['ok' => false, 'error' => 'Correo o contraseña incorrectos.']);
            exit;
        }

        $_SESSION['user'] = [
            'id' => (int)$user['id'],
            'nombre' => $user['nombre_completo'],
            'codigo' => $user['codigo_universitario'],
            'email' => $user['email'],
            'rol' => $user['rol']
        ];
        $redirect = in_array($user['rol'], ['docente', 'autor'], true) ? 'index.php' : 'simulador.php';
        echo json_encode(['ok' => true, 'user' => $_SESSION['user'], 'redirect' => $redirect]);
        exit;
    }

    if ($action === 'register' && $method === 'POST') {
        $nombre = trim($input['nombre'] ?? '');
        $codigo = trim($input['codigo'] ?? '');
        $email = trim($input['email'] ?? '');
        $password = $input['password'] ?? '';

        if ($nombre === '' || $email === '' || strlen($password) < 6) {
            echo json_encode(['ok' => false, 'error' => 'Ingresa nombre, correo válido y una contraseña de al menos 6 caracteres.']);
            exit;
        }

        $check = $pdo->prepare('SELECT id FROM usuarios WHERE email = ?');
        $check->execute([$email]);
        if ($check->fetch()) {
            echo json_encode(['ok' => false, 'error' => 'Ese correo ya está registrado.']);
            exit;
        }

        $hash = password_hash($password, PASSWORD_BCRYPT);
        $stmt = $pdo->prepare('INSERT INTO usuarios (nombre_completo, codigo_universitario, email, password_hash, rol) VALUES (?, ?, ?, ?, ?)');
        $stmt->execute([$nombre, $codigo ?: null, $email, $hash, 'registrado']);
        $newId = (int)$pdo->lastInsertId();

        $_SESSION['user'] = [
            'id' => $newId,
            'nombre' => $nombre,
            'codigo' => $codigo,
            'email' => $email,
            'rol' => 'registrado'
        ];
        echo json_encode(['ok' => true, 'user' => $_SESSION['user'], 'redirect' => 'simulador.php']);
        exit;
    }

    echo json_encode(['ok' => false, 'error' => 'Acción no válida.']);
} catch (Throwable $e) {
    http_response_code(500);
    echo json_encode(['ok' => false, 'error' => 'Error interno: ' . $e->getMessage()]);
}
