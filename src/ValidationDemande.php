<?php
declare(strict_types=1);

namespace Bungalows;

use DateTimeImmutable;

final class ValidationDemande
{
    public function validerDateDemande(string $arrivee, string $depart, string $jour): array
    {
        $erreurs = [];

        if (Dates::lire($jour) === null) {
            $erreurs[] = 'La date du jour du formulaire n’est pas valide.';
        }

        if (Dates::lire($arrivee) === null) {
            $erreurs[] = "La date d'arrivée n'est pas valide.";
        }
        if (Dates::lire($depart) === null) {
            $erreurs[] = "La date de départ n'est pas valide.";
        }

        if (Dates::lire($arrivee) !== null && Dates::lire($depart) !== null && Dates::ecartJours($arrivee, $depart) <= 0) {
            $erreurs[] = "La date d'arrivée doit être avant la date de départ.";
        }

        if (Dates::lire($arrivee) !== null && Dates::lire($jour) !== null && Dates::ecartJours($jour, $arrivee) < 0) {
            $erreurs[] = "La date d'arrivée doit être après le jour du formulaire.";
        }

        return $erreurs;
    }
}
