<?php
// config/db.php — Conexión PDO a MySQL (Auto-detección XAMPP Local vs. InfinityFree)

$isLocal = in_array($_SERVER['HTTP_HOST'] ?? 'localhost', ['localhost', '127.0.0.1'], true)
        || strpos($_SERVER['HTTP_HOST'] ?? '', 'localhost:') === 0;

if ($isLocal) {
    define('DB_HOST', 'localhost');
    define('DB_NAME', 'colapso_salud_publica');
    define('DB_USER', 'root');
    define('DB_PASS', '');
} else {
    // Credenciales de producción (InfinityFree: colapsosaludpublica.wuaze.com)
    define('DB_HOST', 'sql308.infinityfree.com');
    define('DB_NAME', 'if0_43552647_colapso');
    define('DB_USER', 'if0_43552647');
    define('DB_PASS', '5pkSJdL8a8RG');
}

function getDB(): PDO {
    static $pdo = null;
    if ($pdo === null) {
        $dsn = 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4';
        $options = [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ];
        try {
            $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
        } catch (PDOException $e) {
            http_response_code(500);
            if (strpos($_SERVER['REQUEST_URI'] ?? '', '/api/') !== false) {
                header('Content-Type: application/json; charset=utf-8');
                echo json_encode([
                    'ok' => false,
                    'error' => 'No se pudo conectar a la base de datos MySQL.',
                    'detail' => $e->getMessage()
                ]);
                exit;
            }
            die('<div style="font-family:Segoe UI,sans-serif;max-width:600px;margin:60px auto;padding:24px;border:1px solid #fca5a5;background:#fef2f2;border-radius:10px;color:#991b1b;">'
                . '<h3>Error de conexión a MySQL</h3>'
                . '<p>Verifica las credenciales de base de datos en <code>config/db.php</code>.</p>'
                . '<pre style="font-size:12px;color:#7f1d1d;">' . htmlspecialchars($e->getMessage()) . '</pre></div>');
        }
    }
    return $pdo;
}
