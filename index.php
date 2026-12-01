<?php
require_once 'src/Tarea.php';
require_once 'src/TareaUrgente.php';
require_once 'src/Almacen.php';
require_once 'src/AlmacenJson.php';

$almacen = new AlmacenJson('tareas.json');
$tareas = $almacen->cargar();
$mensaje = '';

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
?>
<!DOCTYPE html>
<html lang="es">
<head>
 <meta charset="UTF-8">
 <title>Mis tareas</title>
</head>
<body>
 <h1>Lista de tareas</h1>

 <?php if ($mensaje): ?>
<p><em><?= htmlspecialchars($mensaje) ?></em></p>
 <?php endif; ?>
<form method="post">
 <input type="hidden" name="accion" value="nueva">
 <input type="text" name="texto" placeholder="Escribe una tarea" required>
 <label>
 <input type="checkbox" name="urgente"> ¿Urgente?
 </label>
 <button type="submit">Añadir</button>
 </form>

 <ul>
 <?php foreach ($tareas as $tarea): ?>
<li><?= htmlspecialchars($tarea->getEtiqueta()) ?></li>
 <?php endforeach; ?>
</ul>
</body>
</html>
