<?php
require_once 'Tarea.php';

class TareaConFecha extends Tarea
{
    private string $fechaLimite;

    public function __construct(int $id, string $texto, bool $hecha, string $fechaLimite)
    {
        parent::__construct($id, $texto, $hecha);
        $this->fechaLimite = $fechaLimite;
    }

    public function getFechaLimite(): string
    {
        return $this->fechaLimite;
    }

    public function getEtiqueta(): string
    {
        $base = parent::getEtiqueta();
        return "$base (hasta $this->fechaLimite)";
    }

    public function toArray(): array
    {
        $datos = parent::toArray();
        $datos['tipo'] = 'fecha';
        $datos['fechaLimite'] = $this->fechaLimite;
        return $datos;
    }
}
