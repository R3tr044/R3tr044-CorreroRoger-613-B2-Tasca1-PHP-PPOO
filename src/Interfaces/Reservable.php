<?php
namespace App\Interfaces;

/** Contracte per als materials que admeten reserva. */
interface Reservable
{
    public function reservar(string $nomUsuari): bool;
    public function cancelarReserva(): bool;
    public function estaReservat(): bool;
    public function getUsuariReserva(): ?string;
}
