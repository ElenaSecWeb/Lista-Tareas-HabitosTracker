<?php
require_once 'src/Tarea.php';
require_once 'src/TareaUrgente.php';
require_once 'src/TareaConFecha.php';
require_once 'src/Almacen.php';
require_once 'src/AlmacenJson.php';

$almacen = new AlmacenJson('tareas.json');
$tareas = $almacen->cargar();
$mensaje = '';

// Contadores
$total = count($tareas);
$hechas = 0;
foreach ($tareas as $t) {
    if ($t->estaHecha()) $hechas++;
}
$pendientes = $total - $hechas;

// Filtro: 'todas', 'pendientes', 'hechas'
$filtro = $_GET['filtro'] ?? 'todas';

// Filtrar tareas según selección
$visibles = [];
foreach ($tareas as $t) {
    if ($filtro === 'pendientes' && $t->estaHecha()) continue;
    if ($filtro === 'hechas' && !$t->estaHecha()) continue;
    $visibles[] = $t;
}

// Procesar POST
if ($_POST['accion'] ?? '' === 'nueva') {
    $texto = trim($_POST['texto'] ?? '');
    if ($texto === '') {
        $mensaje = 'Escribe el texto de la tarea';
    } else {
        $id = 1;
        foreach ($tareas as $t) {
            if ($t->getId() >= $id) $id = $t->getId() + 1;
        }
        $urgente = isset($_POST['urgente']);
        $fecha = $_POST['fecha'] ?? '';

        if ($urgente) {
            $tarea = new TareaUrgente($id, $texto, false);
        } elseif ($fecha) {
            $tarea = new TareaConFecha($id, $texto, false, $fecha);
        } else {
            $tarea = new Tarea($id, $texto, false);
        }

        $tareas[] = $tarea;
        $almacen->guardar($tareas);
        $mensaje = 'Tarea añadida';
        // Redirigimos a 'todas' para que se vea la tarea nueva
header('Location: ?filtro=todas');
        exit;
    }
}

if (($_POST['accion'] ?? '') === 'completar') {
    $id = (int) $_POST['id'];
    foreach ($tareas as $t) {
        if ($t->getId() === $id) $t->marcarHecha();
    }
    $almacen->guardar($tareas);
    $mensaje = 'Tarea completada';
}

if (($_POST['accion'] ?? '') === 'borrar') {
    $id = (int) $_POST['id'];
    $tareas = array_filter($tareas, fn($t) => $t->getId() !== $id);
    $almacen->guardar($tareas);
    $mensaje = 'Tarea eliminada';
}

// Redirección para evitar reenvíos de formularios (solo si hay POST y mensaje)
if ($_POST && $mensaje && !headers_sent()) {
    header('Location: ?filtro=' . $filtro);
    exit;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Mis tareas</title>
    <style>
        html, body {
            height: 100%;
            margin: 0;
            padding: 0;
            background: linear-gradient(135deg, #28344F 0%, #65637A 25%, #C1AC9A 50%, #B0A6A3 75%, #8E939E 100%);
font-family: 'Segoe UI', sans-serif;
            color: #1a1a1a;
}
        .container {
            max-width: 600px;
            margin: 40px auto;
            padding: 0 20px;
        }
        h1 {
            text-align: center;
            font-size: 24px;
            font-weight: 600;
            margin-bottom: 24px;
            color: #1a1a1a;
}
        .mensaje {
            text-align: center;
            padding: 10px;
            background-color: rgba(255, 255, 255, 0.2);
            border-radius: 6px;
            margin-bottom: 20px;
            font-style: italic;
            font-size: 15px;
        }
        .filters {
            display: flex;
            justify-content: center;
            gap: 16px;
            margin-bottom: 20px;
            font-size: 15px;
        }
        .filters a {
            color: #1a1a1a;
text-decoration: none;
            padding: 4px 8px;
            border-radius: 4px;
            font-weight: 500;
        }
        .filters a:hover {
            background-color: rgba(255, 255, 255, 0.1);
        }
        .filters a[href*="filtro=todas"][class=""] {
            background-color: #C1AC9A;
color: #1a1a1a;
}
        form {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            margin-bottom: 16px;
        }
        input[type="text"], input[type="date"] {
            flex: 1;
            padding: 12px;
            border: 1px solid #5a5a5a;
border-radius: 6px;
            font-size: 16px;
            background: white;
            color: #1a1a1a;
}
        label {
            display: flex;
            align-items: center;
            font-size: 15px;
            color: #1a1a1a;
}
        button {
            background-color: #C1AC9A;
color: #1a1a1a;
border: none;
            padding: 10px 16px;
            border-radius: 6px;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.2s;
        }
        button:hover {
            background-color: #b3a089;
transform: scale(1.02);
        }
        .urgente {
            color: #8B2F3B !important;
font-weight: 600;
            background-color: rgba(139, 47, 59, 0.08);
            padding: 2px 6px;
            border-radius: 4px;
        }
        .hecha {
            text-decoration: line-through;
            color: #333;
opacity: 0.7;
        }
        ul {
            list-style: none;
            padding: 0;
        }
        li {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            padding: 14px 16px;
            margin: 8px 0;
            background-color: rgba(255, 255, 255, 0.14);
            border-left: 4px solid #C1AC9A;
border-radius: 4px;
            box-shadow: 0 1px 3px rgba(0,0,0,0.1);
            line-height: 1.5;
        }
        .dot {
            width: 7px;
            height: 7px;
            background-color: #5a5a5a;
border-radius: 50%;
            flex-shrink: 0;
        }
        .task-text {
            flex: 1;
            min-width: 0;
        }
        .actions {
            display: flex;
            gap: 8px;
            margin-left: 16px;
        }
        .actions button {
            padding: 6px 10px;
            font-size: 14px;
        }
        .actions button[style*="color"] {
            color: #8B2F3B !important;
}
        .actions button[style*="color"]:hover {
            background-color: rgba(139, 47, 59, 0.1);
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Lista de tareas</h1>

        <?php if ($mensaje): ?>
<div class="mensaje"><?= htmlspecialchars($mensaje) ?></div>
        <?php endif; ?>

        <!-- Filtros -->
        <div class="filters">
            <a href="?filtro=todas">Todas (<?= $total ?>)</a>
            <a href="?filtro=pendientes">Pendientes (<?= $pendientes ?>)</a>
            <a href="?filtro=hechas">Hechas (<?= $hechas ?>)</a>
        </div>

        <form method="post">
            <input type="hidden" name="accion" value="nueva">
            <input type="text" name="texto" placeholder="Escribe una tarea" required>
            <label><input type="checkbox" name="urgente"> ¿Urgente?</label>
            <input type="date" name="fecha" min="<?= date('Y-m-d') ?>">
            <button type="submit">Añadir</button>
        </form>

        <ul>
            <?php foreach ($visibles as $tarea): ?>
                <li>
                    <span class="dot"></span>
                    <div class="task-text <?= $tarea->estaHecha() ? 'hecha' : '' ?> <?= $tarea->getTipo() === 'urgente' ? 'urgente' : '' ?>">
                        <?= htmlspecialchars($tarea->getEtiqueta()) ?>
                    </div>
                    <div class="actions">
                        <?php if (!$tarea->estaHecha()): ?>
                            <form method="post" style="display:inline;">
                                <input type="hidden" name="accion" value="completar">
                                <input type="hidden" name="id" value="<?= $tarea->getId() ?>">
                                <button type="submit">Hecha</button>
                            </form>
                        <?php endif; ?>
                        <form method="post" style="display:inline;">
                            <input type="hidden" name="accion" value="borrar">
                            <input type="hidden" name="id" value="<?= $tarea->getId() ?>">
                            <button type="submit" style="color:#8B2F3B;">Borrar</button>
                        </form>
                    </div>
                </li>
            <?php endforeach; ?>
        </ul>
    </div>
</body>
</html>
