<?php
header('Content-Type: application/json; charset=utf-8');
require_once __DIR__ . '/../config/db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['ok' => false, 'error' => 'Método no permitido']);
    exit;
}

$input = json_decode(file_get_contents('php://input'), true) ?: [];
$nombreNuevoCiclo = trim($input['nombre'] ?? '');

try {
    $pdo->beginTransaction();

    // Desactivar ciclos anteriores y registrar fecha de cierre
    $pdo->exec("UPDATE ciclos_lectura SET activo = 0, fecha_fin = CURDATE() WHERE activo = 1");

    $totalCiclos = (int)$pdo->query("SELECT COUNT(*) FROM ciclos_lectura")->fetchColumn();
    if ($nombreNuevoCiclo === '') {
        $nombreNuevoCiclo = 'Ciclo ' . ($totalCiclos + 1) . ' (' . date('Y') . ')';
    }

    $stmt = $pdo->prepare("INSERT INTO ciclos_lectura (nombre, fecha_inicio, activo) VALUES (:nombre, CURDATE(), 1)");
    $stmt->execute(['nombre' => $nombreNuevoCiclo]);
    $nuevoId = (int)$pdo->lastInsertId();

    $pdo->commit();

    echo json_encode([
        'ok' => true,
        'nuevo_ciclo_id' => $nuevoId,
        'nombre' => $nombreNuevoCiclo
    ], JSON_UNESCAPED_UNICODE);

} catch (Throwable $e) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
    http_response_code(500);
    echo json_encode(['ok' => false, 'error' => $e->getMessage()]);
}