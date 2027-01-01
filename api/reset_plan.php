<?php
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
header('Pragma: no-cache');

require_once __DIR__ . '/../config/db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['ok' => false, 'error' => 'Método no permitido'], JSON_UNESCAPED_UNICODE);
    exit;
}

try {
    $stmtCiclo =$pdo->query("SELECT id FROM ciclos_lectura WHERE activo = 1 ORDER BY id DESC LIMIT 1");
    $cicloId = (int)$stmtCiclo->fetchColumn();

    if ($cicloId > 0) {
        $stmt =$pdo->prepare("DELETE FROM progreso_capitulos WHERE ciclo_id = :ciclo_id");
        $stmt->execute(['ciclo_id' =>$cicloId]);
    } else {
        $pdo->exec("DELETE FROM progreso_capitulos");
    }

    echo json_encode(['ok' => true, 'reset' => 'zero'], JSON_UNESCAPED_UNICODE);
} catch (Throwable $e) {
    error_log('reset_plan error: ' . $e->getMessage());
    http_response_code(500);
    echo json_encode(['ok' => false, 'error' => $e->getMessage()], JSON_UNESCAPED_UNICODE);
}