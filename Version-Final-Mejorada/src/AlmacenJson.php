<?php
require_once 'Almacen.php';
require_once 'Tarea.php';
require_once 'TareaUrgente.php';
require_once 'TareaConFecha.php';

class AlmacenJson implements Almacen
{
    private string $archivo;

    public function __construct(string $archivo)
    {
        $this->archivo = $archivo;
    }

    public function guardar(array $tareas): void
    {
        $datos = [];
        foreach ($tareas as $tarea) {
            $datos[] = $tarea->toArray();
        }
        $json = json_encode($datos, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
        file_put_contents($this->archivo, $json);
    }

    public function cargar(): array
    {
        if (!file_exists($this->archivo)) {
            return [];
        }

        $texto = file_get_contents($this->archivo);
        $datos = json_decode($texto, true);

        $tareas = [];
        foreach ($datos as $item) {
            if ($item['tipo'] === 'urgente') {
                $tareas[] = new TareaUrgente($item['id'], $item['texto'], $item['hecha']);
            } elseif ($item['tipo'] === 'fecha') {
                $tareas[] = new TareaConFecha($item['id'], $item['texto'], $item['hecha'], $item['fechaLimite']);
            } else {
                $tareas[] = new Tarea($item['id'], $item['texto'], $item['hecha']);
            }
        }

        return $tareas;
    }
}
