<?php
namespace App\Exceptions;
use Exception;

/** Excepció amb l'identificador del material que no es pot utilitzar. */
class MaterialNoDisponibleException extends Exception
{
    private int $materialId;

    public function __construct(int $materialId, string $message = 'Material no disponible')
    {
        $this->materialId = $materialId;
        parent::__construct($message);
    }

    public function getMaterialId(): int { return $this->materialId; }

    /** Afegeix l'identificador del material al missatge de l'excepció. */
    public function __toString(): string
    {
        return "Error: el material amb ID {$this->materialId} no està disponible. {$this->getMessage()}";
    }
}
