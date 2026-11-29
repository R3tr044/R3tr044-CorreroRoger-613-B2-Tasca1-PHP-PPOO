<?php
namespace App\Traits;

/** Afegeix als materials un historial d'accions amb data i detalls. */
trait Auditoria
{
    private array $historial = [];

    /** Desa una acció amb la data i hora actuals. */
    public function registrarAccio(string $accio, string $detalls = ''): void
    {
        $this->historial[] = [
            'data' => date('Y-m-d H:i:s'),
            'accio' => $accio,
            'detalls' => $detalls,
        ];
    }

    public function obtenirHistorial(): array { return $this->historial; }
    /** Retorna l'última acció registrada, o null si l'historial és buit. */
    public function obtenirUltimaAccio(): ?array { return $this->historial ? end($this->historial) : null; }
    public function netejarHistorial(): void { $this->historial = []; }
}
