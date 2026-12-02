<?php
require_once 'src/Tarea.php';
require_once 'src/TareaUrgente.php';
require_once 'src/Almacen.php';
require_once 'src/AlmacenJson.php';

$almacen = new AlmacenJson('tareas.json');
$tareas = $almacen->cargar();
$mensaje = '';

// Procesar acciones POST
if ($_POST['accion'] ?? '' === 'nueva') {
    $texto = trim($_POST['texto'] ?? '');

    if ($texto === '') {
        $mensaje = 'Escribe el texto de la tarea';
    } else {
        $id = 1;
        foreach ($tareas as $t) {
            if ($t->getId() >= $id) {
                $id = $t->getId() + 1;
            }
        }

        $urgente = isset($_POST['urgente']);
        $tarea = $urgente ? new TareaUrgente($id, $texto, false) : new Tarea($id, $texto, false);
        $tareas[] = $tarea;
        $almacen->guardar($tareas);
        $mensaje = 'Tarea añadida';
    }
}

if (($_POST['accion'] ?? '') === 'completar') {
    $id = (int) $_POST['id'];
    foreach ($tareas as $tarea) {
        if ($tarea->getId() === $id) {
            $tarea->marcarHecha();
            break;
        }
    }
    $almacen->guardar($tareas);
    $mensaje = 'Tarea completada';
}

if (($_POST['accion'] ?? '') === 'borrar') {
    $id = (int) $_POST['id'];
    $tareas = array_filter($tareas, function ($t) use ($id) {
        return $t->getId() !== $id;
    });
    $almacen->guardar($tareas);
    $mensaje = 'Tarea eliminada';
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Mis tareas</title>
    <style>
        .urgente { color: #d32f2f; font-weight: bold; }
.hecha { text-decoration: line-through; color: #757575; }
</style>
</head>
<body>
    <h1>Lista de tareas</h1>

    <?php if ($mensaje): ?>
<p><em><?= htmlspecialchars($mensaje) ?></em></p>
    <?php endif; ?>
<!-- Formulario para añadir -->
    <form method="post">
        <input type="hidden" name="accion" value="nueva">
        <input type="text" name="texto" placeholder="Escribe una tarea" required>
        <label><input type="checkbox" name="urgente"> ¿Urgente?</label>
        <button type="submit">Añadir</button>
    </form>

    <ul>
        <?php foreach ($tareas as $tarea): ?>
<li class="<?= $tarea->estaHecha() ? 'hecha' : '' ?> <?= $tarea->getTipo() === 'urgente' ? 'urgente' : '' ?>">
                <?= htmlspecialchars($tarea->getEtiqueta()) ?>

                <!-- Botón Completar (solo si no está hecha) -->
                <?php if (!$tarea->estaHecha()): ?>
                    <form method="post" style="display:inline;">
                        <input type="hidden" name="accion" value="completar">
                        <input type="hidden" name="id" value="<?= $tarea->getId() ?>">
                        <button type="submit">Hecha</button>
                    </form>
                <?php endif; ?>

                <!-- Botón Borrar -->
                <form method="post" style="display:inline;">
                    <input type="hidden" name="accion" value="borrar">
                    <input type="hidden" name="id" value="<?= $tarea->getId() ?>">
                    <button type="submit" style="color:red;">Borrar</button>
                </form>
            </li>
        <?php endforeach; ?>
    </ul>
</body>
</html>
