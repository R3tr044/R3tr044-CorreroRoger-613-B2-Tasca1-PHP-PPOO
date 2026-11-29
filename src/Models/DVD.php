<?php
namespace App\Models;
use App\Interfaces\Reservable;

/** DVD amb durada en minuts i possibilitat de reserva. */
class DVD extends Material implements Reservable
{
    private int $duracio;
    private ?string $usuariReserva = null;
    public function __construct(int $id, string $titol, string $autor, int $anyPublicacio, int $duracio)
    {
        parent::__construct($id, $titol, $autor, $anyPublicacio);
        $this->setDuracio($duracio);
    }
    public function calcularMulta(int $diesRetard): float { return $diesRetard * 1.00; }
    public function getTipus(): string { return 'DVD'; }
    public function getDuracio(): int { return $this->duracio; }
    public function setDuracio(int $minuts): void
    {
        if ($minuts <= 0) throw new \InvalidArgumentException('La duració ha de ser positiva');
        $this->duracio = $minuts;
    }
    /** Converteix els minuts de durada al format d'hores i minuts. */
    public function getDuracioFormatada(): string
    {
        return intdiv($this->duracio, 60) . 'h ' . str_pad((string)($this->duracio % 60), 2, '0', STR_PAD_LEFT) . 'min';
    }
    /** Desa la reserva si el DVD encara no en té cap i n'audita l'acció. */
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
