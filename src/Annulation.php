<?php
declare(strict_types=1);

namespace Bungalows;

final class Annulation
{
    /**
     * Pourcentage de pénalité selon le nombre de jours avant l'arrivée.
     * R14 : si la nuit d'arrivée est en haute saison, les seuils de jours sont doublés.
     */
    public function pourcentagePenalite(string $dateAnnulation, string $arrivee): int
    {
        $jours = Dates::ecartJours($dateAnnulation, $arrivee);

        // Seule la nuit d'arrivée compte, pas le reste du séjour.
        $hauteSaison = (new Tarification())->pourcentageSaison($arrivee) === 150;
        $facteur = $hauteSaison ? 2 : 1;

        if ($jours >= 14 * $facteur) {
            return 0;
        }
        if ($jours >= 7 * $facteur) {
            return 30;
        }
        if ($jours >= 2 * $facteur) {
            return 70;
        }
        return 100;
    }
}
