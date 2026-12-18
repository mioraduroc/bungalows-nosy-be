<?php
declare(strict_types=1);

namespace Bungalows;

use Bungalows\Model\DisponibiliteRepository;

final class Disponibilite
{
    public function __construct(private DisponibiliteRepository $repository) {
    }

    public function estDisponible( int $idBungalow,string $arrivee,string $depart,?int $idReservationIgnoree = null ): bool {
        return $this->repository->compterConflits(
            $idBungalow,
            $arrivee,
            $depart,
            $idReservationIgnoree
        ) === 0;
    }
}