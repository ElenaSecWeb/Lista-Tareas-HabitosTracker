<?php
require_once 'Almacen.php';
require_once 'Tarea.php';
require_once 'TareaUrgente.php';
require_once 'TareaConFecha.php';

class AlmacenCsv implements Almacen
{
 private string $archivo;

 public function __construct(string $archivo)
 {
 $this->archivo = $archivo;
 }

 public function guardar(array $tareas): void
 {
 $f = fopen($this->archivo, 'w');
 if (!$f) {
 throw new RuntimeException("No se pudo abrir el archivo para escritura: {$this->archivo}");
 }

 foreach ($tareas as $tarea) {
 $fila = [
 (string) $tarea->getId(),
 $tarea->getTexto(),
 $tarea->estaHecha() ? '1' : '0',
 $tarea->getTipo(),
 $tarea instanceof TareaConFecha ? $tarea->getFechaLimite() : ''
];

 fputcsv($f, $fila, ',', '"', '\\'); // ✅ Ahora sí: con escape definido
}

 fclose($f);
 }

 public function cargar(): array
 {
 if (!file_exists($this->archivo)) {
 return [];
 }

 $f = fopen($this->archivo, 'r');
 if (!$f) {
 return [];
 }

 $tareas = [];

 while (($fila = fgetcsv($f, null, ',', '"', '\\')) !== false) { // ✅ Mismo escape aquí
if (count($fila) < 4) continue;

 [$id, $texto, $hecha, $tipo] = array_slice($fila, 0, 4);
 $id = (int) $id;
 $hecha = $hecha === '1';

 if ($tipo === 'urgente') {
 $tareas[] = new TareaUrgente($id, $texto, $hecha);
 } elseif ($tipo === 'fecha' && isset($fila[4]) && $fila[4] !== '') {
 $tareas[] = new TareaConFecha($id, $texto, $hecha, $fila[4]);
 } else {
 $tareas[] = new Tarea($id, $texto, $hecha);
 }
 }

 fclose($f);
 return $tareas;
 }
}

