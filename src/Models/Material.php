<?php
namespace App\Models;
use App\Traits\Auditoria;

/** Base comuna per als materials de la biblioteca i el seu estat de préstec. */
abstract class Material
{
    use Auditoria;
    protected bool $disponible = true;

    public function __construct(
        protected int $id,
        protected string $titol,
        protected string $autor,
        protected int $anyPublicacio
    ) {}

    abstract public function calcularMulta(int $diesRetard): float;
    abstract public function getTipus(): string;

    /** Marca el material com a prestat si està disponible i ho registra a l'auditoria. */
    public function prestar(): bool
    {
        if (!$this->disponible) return false;
        $this->disponible = false;
        $this->registrarAccio('prestat');
        return true;
    }

    public function retornar(): void
    {
        $this->disponible = true;
        $this->registrarAccio('retornat');
    }

    /** Genera el text del material amb el seu tipus i estat actual. */
    public function __toString(): string
    {
        return "[{$this->getTipus()}] #{$this->id} - {$this->titol} ({$this->autor}, {$this->anyPublicacio}) - "
            . ($this->disponible ? 'Disponible' : 'Prestat');
    }

    public function getId(): int { return $this->id; }
    public function getTitol(): string { return $this->titol; }
    public function getAutor(): string { return $this->autor; }
    public function getAnyPublicacio(): int { return $this->anyPublicacio; }
    public function isDisponible(): bool { return $this->disponible; }
}
