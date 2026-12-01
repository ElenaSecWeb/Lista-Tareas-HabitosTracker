<?php
require_once 'src/Tarea.php';
require_once 'src/TareaUrgente.php';
require_once 'src/Almacen.php';
require_once 'src/AlmacenJson.php';

$almacen = new AlmacenJson('tareas.json');
$tareas = $almacen->cargar();

// Si se envía el formulario, añadimos una nueva tarea
if ($_POST['accion'] ?? '' === 'nueva') {
 $texto = trim($_POST['texto'] ?? '');

 if ($texto === '') {
 echo '<p><em>Escribe el texto de la tarea.</em></p>';
 } else {
 // Calculamos el nuevo ID recorriendo las tareas
$id = 1;
 foreach ($tareas as $t) {
 if ($t->getId() >= $id) {
 $id = $t->getId() + 1;
 }
 }

 $urgente = isset($_POST['urgente']);

 if ($urgente) {
 $tarea = new TareaUrgente($id, $texto, false);
 } else {
 $tarea = new Tarea($id, $texto, false);
 }

 $tareas[] = $tarea;
 $almacen->guardar($tareas);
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
 <h1>Mis tareas pendientes</h1>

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
