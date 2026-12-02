<?php
header('Content-Type: application/json; charset=utf-8');
require_once __DIR__ . '/../config/db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['ok' => false, 'error' => 'Método no permitido']);
    exit;
}

$input = json_decode(file_get_contents('php://input'), true) ?: [];

try {
    $stmtCiclo = $pdo->query("SELECT id FROM ciclos_lectura WHERE activo = 1 ORDER BY id DESC LIMIT 1");
    $cicloId = (int)$stmtCiclo->fetchColumn();
    if (!$cicloId) {
        throw new Exception('No hay un ciclo activo.');
    }

    // Modo lote: {"items": [{"libro_id": 1, "capitulo": 1}, ...], "marcar": true}
    if (!empty($input['items']) && is_array($input['items'])) {
        $marcar = isset($input['marcar']) ? (bool)$input['marcar'] : true;

        $pdo->beginTransaction();
        if ($marcar) {
            $sqlIns = "INSERT INTO progreso_capitulos (ciclo_id, libro_id, capitulo, veces_leido)
                       VALUES (:ciclo_id, :libro_id, :capitulo, 1)
                       ON DUPLICATE KEY UPDATE veces_leido = veces_leido, ultima_lectura = CURRENT_TIMESTAMP";
            $stmtIns = $pdo->prepare($sqlIns);
            foreach ($input['items'] as $it) {
                $stmtIns->execute([
                    'ciclo_id' => $cicloId,
                    'libro_id' => (int)$it['libro_id'],
                    'capitulo' => (int)$it['capitulo']
                ]);
            }
        } else {
            $sqlDel = "DELETE FROM progreso_capitulos WHERE ciclo_id = :ciclo_id AND libro_id = :libro_id AND capitulo = :capitulo";
            $stmtDel = $pdo->prepare($sqlDel);
            foreach ($input['items'] as $it) {
                $stmtDel->execute([
                    'ciclo_id' => $cicloId,
                    'libro_id' => (int)$it['libro_id'],
                    'capitulo' => (int)$it['capitulo']
                ]);
            }
        }
        $pdo->commit();

        echo json_encode(['ok' => true, 'modo' => 'lote', 'marcado' => $marcar]);
        exit;
    }

    // Modo capítulo individual: {"libro_id": 1, "capitulo": 3}
    $libroId  = isset($input['libro_id']) ? (int)$input['libro_id'] : 0;
    $capitulo = isset($input['capitulo']) ? (int)$input['capitulo'] : 0;

    if ($libroId <= 0 || $capitulo <= 0) {
        http_response_code(400);
        echo json_encode(['ok' => false, 'error' => 'Parámetros libro_id y capitulo requeridos']);
        exit;
    }

    $stmtCheck = $pdo->prepare("SELECT id FROM progreso_capitulos WHERE ciclo_id = :ciclo_id AND libro_id = :libro_id AND capitulo = :capitulo");
    $stmtCheck->execute([
        'ciclo_id' => $cicloId,
        'libro_id' => $libroId,
        'capitulo' => $capitulo
    ]);
    $existe = $stmtCheck->fetchColumn();

    if ($existe) {
        $stmtDel = $pdo->prepare("DELETE FROM progreso_capitulos WHERE id = :id");
        $stmtDel->execute(['id' => $existe]);
        $nuevoEstado = false;
    } else {
        $stmtIns = $pdo->prepare("INSERT INTO progreso_capitulos (ciclo_id, libro_id, capitulo, veces_leido) VALUES (:ciclo_id, :libro_id, :capitulo, 1)");
        $stmtIns->execute([
            'ciclo_id' => $cicloId,
            'libro_id' => $libroId,
            'capitulo' => $capitulo
        ]);
        $nuevoEstado = true;
    }

    echo json_encode([
        'ok' => true,
        'libro_id' => $libroId,
        'capitulo' => $capitulo,
        'leido' => $nuevoEstado
    ]);

} catch (Throwable $e) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
    http_response_code(500);
    echo json_encode(['ok' => false, 'error' => $e->getMessage()]);
}