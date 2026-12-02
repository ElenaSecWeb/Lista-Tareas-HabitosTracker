<?php
require_once 'src/Tarea.php';
require_once 'src/TareaUrgente.php';
require_once 'src/Almacen.php';
require_once 'src/AlmacenJson.php';

// Crear una tarea normal
$tarea1 = new Tarea(1, 'Comprar pan', false);
$tarea1->marcarHecha();

// Crear una tarea urgente
$tarea2 = new TareaUrgente(2, 'Pagar la luz', false);

// Guardar ambas en un archivo JSON
$almacen = new AlmacenJson('tareas.json');
$almacen->guardar([$tarea1, $tarea2]);

// Cargarlas de nuevo (como si reiniciáramos)
$tareas = $almacen->cargar();

// Mostrar cada una
foreach ($tareas as $tarea) {
 $estado = $tarea->estaHecha() ? 'hecha' : 'pendiente';
 echo $tarea->getId() . ' - ' . $tarea->getEtiqueta() . ' (' . $estado . ')' . "\n";
}
