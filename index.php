<?php
require_once 'src/Tarea.php';
require_once 'src/TareaUrgente.php';
require_once 'src/Almacen.php';
require_once 'src/AlmacenJson.php';

$almacen = new AlmacenJson('tareas.json');
$tareas = $almacen->cargar();
?>
<!DOCTYPE html>
<html lang="es">
<head>
 <meta charset="UTF-8">
 <title>Tareas</title>
</head>
<body>
 <h1>Mis tareas pendientes</h1>
 <ul>
 <?php foreach ($tareas as $tarea): ?>
<li><?= htmlspecialchars($tarea->getEtiqueta()) ?></li>
 <?php endforeach; ?>
</ul>
</body>
</html>
