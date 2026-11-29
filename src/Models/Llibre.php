<?php
namespace App\Models;
use App\Interfaces\Reservable;

/** Llibre amb nombre de pàgines i possibilitat de reserva. */
class Llibre extends Material implements Reservable
{
    private int $numeroPagines;
    private ?string $usuariReserva = null;

    public function __construct(int $id, string $titol, string $autor, int $anyPublicacio, int $numeroPagines)
    {
        parent::__construct($id, $titol, $autor, $anyPublicacio);
        $this->setNumeroPagines($numeroPagines);
    }

    public function calcularMulta(int $diesRetard): float { return $diesRetard * 0.50; }
    public function getTipus(): string { return 'Llibre'; }
    public function getNumeroPagines(): int { return $this->numeroPagines; }
    public function setNumeroPagines(int $pagines): void
    {
        if ($pagines <= 0) throw new \InvalidArgumentException('El nombre de pàgines ha de ser positiu');
        $this->numeroPagines = $pagines;
    }
    /** Desa la reserva si el llibre encara no en té cap i n'audita l'acció. */
    public function reservar(string $nomUsuari): bool
    {
        if ($this->usuariReserva !== null) return false;
        $this->usuariReserva = $nomUsuari;
        $this->registrarAccio('reservat', $nomUsuari);
        return true;
    }
    /** Elimina la reserva actual i registra la cancel·lació. */
    public function cancelarReserva(): bool
    {
        if ($this->usuariReserva === null) return false;
        $this->usuariReserva = null;
        $this->registrarAccio('reserva_cancel·lada');
        return true;
    }
    public function estaReservat(): bool { return $this->usuariReserva !== null; }
    public function getUsuariReserva(): ?string { return $this->usuariReserva; }
}
