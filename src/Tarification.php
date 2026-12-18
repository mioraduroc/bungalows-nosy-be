<?php
declare(strict_types=1);

namespace Bungalows;

use InvalidArgumentException;

final class Tarification
{
    /**
     * Retourne le coefficient de saison pour une nuit :
     * 100 = basse saison, 120 = moyenne saison, 150 = haute saison.
     */
    public function pourcentageSaison(string $nuit): int
    {
        $date = Dates::lire($nuit);

        if ($date === null) {
            throw new InvalidArgumentException('La date de la nuit est invalide.');
        }

        // Le format MM-JJ permet de comparer les périodes qui traversent l'année.
        $moisJour = $date->format('m-d');

        // Haute saison : du 15 juillet au 15 septembre inclus,
        // et du 15 décembre au 5 janvier inclus.
        if (
            ($moisJour >= '07-15' && $moisJour <= '09-15')
            || $moisJour >= '12-15'
            || $moisJour <= '01-05'
        ) {
            return 150;
        }

        // Moyenne saison : du 1er mai au 14 juillet inclus,
        // et du 16 septembre au 30 novembre inclus.
        if (
            ($moisJour >= '05-01' && $moisJour <= '07-14')
            || ($moisJour >= '09-16' && $moisJour <= '11-30')
        ) {
            return 120;
        }

        // Les dates restantes sont en basse saison.
        return 100;
    }
}