<?php
header('Content-Type: application/json; charset=utf-8');
require_once __DIR__ . '/../config/db.php';

try {
    // Ciclo activo
    $stmtCiclo = $pdo->query("SELECT * FROM ciclos_lectura WHERE activo = 1 ORDER BY id DESC LIMIT 1");
    $ciclo = $stmtCiclo->fetch();

    if (!$ciclo) {
        $pdo->exec("INSERT INTO ciclos_lectura (nombre, fecha_inicio, activo) VALUES ('Ciclo Principal', CURDATE(), 1)");
        $ciclo = $pdo->query("SELECT * FROM ciclos_lectura WHERE activo = 1 ORDER BY id DESC LIMIT 1")->fetch();
    }

    $cicloId = (int)$ciclo['id'];

    // Historial de ciclos
    $ciclos = $pdo->query("SELECT id, nombre, fecha_inicio, fecha_fin, activo FROM ciclos_lectura ORDER BY id DESC")->fetchAll();

    // Libros + capítulos leídos en ciclo activo
    $sqlLibros = "
        SELECT 
            b.id,
            b.testamento,
            b.nombre,
            b.codigo_usfm,
            b.total_capitulos,
            COUNT(p.capitulo) AS caps_leidos,
            GROUP_CONCAT(p.capitulo ORDER BY p.capitulo ASC) AS lista_caps_leidos
        FROM libros_biblia b
        LEFT JOIN progreso_capitulos p 
            ON p.libro_id = b.id AND p.ciclo_id = :ciclo_id
        GROUP BY b.id
        ORDER BY b.id ASC
    ";
    $stmtLibros = $pdo->prepare($sqlLibros);
    $stmtLibros->execute(['ciclo_id' => $cicloId]);
    $librosRaw = $stmtLibros->fetchAll();

    $totalCapitulosBiblia = 0;
    $totalCapitulosLeidos = 0;
    $librosFormateados = [];

    foreach ($librosRaw as $lib) {
        $totalCap = (int)$lib['total_capitulos'];
        $leidos   = (int)$lib['caps_leidos'];
        $porcentaje = $totalCap > 0 ? round(($leidos / $totalCap) * 100, 1) : 0;

        if ($leidos === 0) {
            $semaforo = 'rojo';
        } elseif ($leidos >= $totalCap) {
            $semaforo = 'verde';
            $porcentaje = 100;
        } else {
            $semaforo = 'amarillo';
        }

        $capsArray = [];
        if (!empty($lib['lista_caps_leidos'])) {
            $capsArray = array_map('intval', explode(',', $lib['lista_caps_leidos']));
        }

        $totalCapitulosBiblia += $totalCap;
        $totalCapitulosLeidos += $leidos;

        $librosFormateados[] = [
            'id'              => (int)$lib['id'],
            'testamento'      => $lib['testamento'],
            'nombre'          => $lib['nombre'],
            'codigo_usfm'     => $lib['codigo_usfm'],
            'total_capitulos' => $totalCap,
            'caps_leidos'     => $leidos,
            'porcentaje'      => $porcentaje,
            'semaforo'        => $semaforo,
            'caps_marcados'   => $capsArray
        ];
    }

    $porcentajeGlobal = $totalCapitulosBiblia > 0
        ? round(($totalCapitulosLeidos / $totalCapitulosBiblia) * 100, 1)
        : 0;

    // Día del plan M'Cheyne (1 a 365)
    $dia = isset($_GET['dia']) ? (int)$_GET['dia'] : (int)date('z') + 1;
    if ($dia < 1) $dia = 1;
    if ($dia > 365) $dia = 365;

    $stmtPlan = $pdo->prepare("SELECT * FROM plan_mcheyne WHERE dia = :dia LIMIT 1");
    $stmtPlan->execute(['dia' => $dia]);
    $planDia = $stmtPlan->fetch() ?: null;

    echo json_encode([
        'ok' => true,
        'ciclo' => $ciclo,
        'ciclos' => $ciclos,
        'global' => [
            'caps_leidos' => $totalCapitulosLeidos,
            'total_caps'  => $totalCapitulosBiblia,
            'porcentaje'  => $porcentajeGlobal
        ],
        'dia_actual' => $dia,
        'plan_dia'   => $planDia,
        'libros'     => $librosFormateados
    ], JSON_UNESCAPED_UNICODE);

} catch (Throwable $e) {
    http_response_code(500);
    echo json_encode(['ok' => false, 'error' => $e->getMessage()]);
}