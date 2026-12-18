<?php
declare(strict_types=1);

namespace Bungalows;

final class Annulation
{
    public function calculer(
        string $arrivee,
        string $dateAnnulation,
        int $net,
        int $verse
    ): array {
        $tarification = new Tarification();

        // R14 : seule la saison de la nuit d'arrivée compte.
        $hauteSaison = $tarification->pourcentageSaison($arrivee) === 150;

        // Peut être négatif si le client annule après son arrivée.
        $joursAvant = Dates::ecartJours($dateAnnulation, $arrivee);

        if ($hauteSaison) {
            // R14 : seuils doublés pour une arrivée en haute saison.
            $pourcentage = match (true) {
                $joursAvant >= 28 => 0,
                $joursAvant >= 14 => 30,
                $joursAvant >= 4 => 70,
                default => 100,
            };
        } else {
            $pourcentage = match (true) {
                $joursAvant >= 14 => 0,
                $joursAvant >= 7 => 30,
                $joursAvant >= 2 => 70,
                default => 100,
            };
        }

        // Arrondi à l'ariary le plus proche, avec 0,5 arrondi vers le haut.
        $penalite = intdiv($net * $pourcentage + 50, 100);

        return [
            'jours_avant' => $joursAvant,
            'haute_saison' => $hauteSaison,
            'pourcentage' => $pourcentage,
            'penalite' => $penalite,
            'remboursement' => max(0, $verse - $penalite),
            'reste_du' => max(0, $penalite - $verse),
        ];
    }
}