<?php
// api/datos_covid.php — Consulta SQL de los 48 meses reales (MINSA/SUSALUD/INEI) + exportación CSV
session_start();
require_once __DIR__ . '/../config/db.php';

if (empty($_SESSION['user']) || !in_array($_SESSION['user']['rol'] ?? '', ['docente', 'autor'], true)) {
    http_response_code(403);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode(['ok' => false, 'error' => 'Acceso restringido a Docente y Grupo 10.']);
    exit;
}

try {
    $pdo = getDB();
    $anio = isset($_GET['anio']) && $_GET['anio'] !== '' && $_GET['anio'] !== 'all' ? (int)$_GET['anio'] : null;

    if ($anio) {
        $stmt = $pdo->prepare('SELECT * FROM datos_covid_mensual WHERE anio = ? ORDER BY mes_time ASC');
        $stmt->execute([$anio]);
    } else {
        $stmt = $pdo->query('SELECT * FROM datos_covid_mensual ORDER BY mes_time ASC');
    }
    $rows = $stmt->fetchAll();

    if (isset($_GET['export']) && $_GET['export'] === 'csv') {
        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename="datos_covid_peru_2020_2023.csv"');
        $out = fopen('php://output', 'w');
        fprintf($out, chr(0xEF) . chr(0xBB) . chr(0xBF)); // UTF-8 BOM para Excel
        fputcsv($out, ['Time', 'Periodo', 'Año', 'Positivos', 'Fallecidos', 'Letalidad', 'Poblacion_INEI', 'Camas_COVID_Oper', 'Camas_COVID_Ocup', 'UCI_COVID_Oper', 'UCI_COVID_Ocup', 'Ocupacion_UCI_COVID', 'Colapso_UCI', 'Lookup_Estacional']);
        foreach ($rows as $r) {
            fputcsv($out, [
                $r['mes_time'], $r['periodo'], $r['anio'], $r['positivos'], $r['fallecidos'],
                $r['letalidad'], $r['poblacion_inei'], $r['camas_covid_oper'], $r['camas_covid_ocup'],
                $r['uci_covid_oper'], $r['uci_covid_ocup'], $r['ocupacion_uci_covid'], $r['colapso_uci'],
                $r['lookup_estacional']
            ]);
        }
        fclose($out);
        exit;
    }

    header('Content-Type: application/json; charset=utf-8');
    echo json_encode(['ok' => true, 'data' => $rows]);
} catch (Throwable $e) {
    http_response_code(500);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode(['ok' => false, 'error' => $e->getMessage()]);
}
