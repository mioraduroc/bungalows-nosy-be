<?php
declare(strict_types=1);

namespace Bungalows;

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

    public function validerCapacite(int $adultes, int $enfants, int $capacite): array
    {
        $erreurs = [];

        if ($adultes < 0 || $enfants < 0) {
            $erreurs[] = 'Les nombres d’adultes et d’enfants ne peuvent pas être négatifs.';
            return $erreurs;
        }

        $placesEnfants = intdiv($enfants + 1, 2);
        $placesOccupees = $adultes + $placesEnfants;

        if ($placesOccupees > $capacite) {
            $erreurs[] = "La capacité maximale du bungalow est de {$capacite} places.";
        }

        return $erreurs;
    }

    public function validerDuree(string $arrivee, string $depart, int $adultes): array
    {
        $erreurs = [];

        if ($adultes === 0) {
            $erreurs[] = 'Il faut au moins un adulte.';
        }

        if (Dates::lire($arrivee) !== null && Dates::lire($depart) !== null
            && Dates::ecartJours($arrivee, $depart) > 30) {
            $erreurs[] = 'Le séjour ne peut pas dépasser 30 nuits.';
        }

        return $erreurs;
    }
}
