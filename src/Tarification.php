<?php
declare(strict_types=1);

namespace Bungalows;

use InvalidArgumentException;

final class Tarification
{
    /**
     * R5 : coefficient de saison d'une nuit.
     * Retourne 100, 120 ou 150.
     */
    public function pourcentageSaison(string $nuit): int
    {
        $date = Dates::lire($nuit);

        if ($date === null) {
            throw new InvalidArgumentException('La date de la nuit est invalide.');
        }

        $moisJour = $date->format('m-d');

        // Haute saison : 15 juillet–15 septembre et 15 décembre–5 janvier.
        if (
            ($moisJour >= '07-15' && $moisJour <= '09-15')
            || $moisJour >= '12-15'
            || $moisJour <= '01-05'
        ) {
            return 150;
        }

        // Moyenne saison : 1er mai–14 juillet et 16 septembre–30 novembre.
        if (
            ($moisJour >= '05-01' && $moisJour <= '07-14')
            || ($moisJour >= '09-16' && $moisJour <= '11-30')
        ) {
            return 120;
        }

        return 100;
    }

    /**
     * R6 : retourne 120( majorée 20% ) le vendredi/samedi, sinon 100.
     */
    public function pourcentageWeekend(string $nuit): int
    {
        $date = Dates::lire($nuit);

        if ($date === null) {
            throw new InvalidArgumentException('La date de la nuit est invalide.');
        }

        // ISO : lundi = 1, vendredi = 5, samedi = 6, dimanche = 7.
        $jourSemaine = (int) $date->format('N');

        return in_array($jourSemaine, [5, 6], true) ? 120 : 100;
    }

/**
 * R6 : prix d'une nuit selon le prix de base, la saison et le week-end.
 * Arrondi à l'ariary le plus proche.
 */
    public function prixNuit(int $prixBase, string $nuit): int
    {
        if ($prixBase < 0) {
            throw new InvalidArgumentException('Le prix de base ne peut pas être négatif.');
        }

        $saison = $this->pourcentageSaison($nuit);
        $weekend = $this->pourcentageWeekend($nuit);

        return intdiv(
            $prixBase * $saison * $weekend + 5000,
            10000
        );
    }

    /**
     * R7 : retourne le nombre minimal de nuits pour ce séjour.
     */
    public function nuitsMinimum(string $arrivee, string $depart): int
    {
        $nuits = Dates::nuits($arrivee, $depart);

        // La période du 24 décembre au 1er janvier inclus
        // comprend les nuits du 24 au 31 décembre et celle du 1er janvier.
        foreach ($nuits as $nuit) {
            $moisJour = Dates::lire($nuit)->format('m-d');

            if ($moisJour >= '12-24' || $moisJour <= '01-01') {
                return 5;
            }
        }

        // Sans nuit de fête, au moins une nuit de haute saison impose 3 nuits.
        foreach ($nuits as $nuit) {
            if ($this->pourcentageSaison($nuit) === 150) {
                return 3;
            }
        }

        // Toutes les autres périodes permettent un séjour d'une nuit.
        return 1;
    }
}