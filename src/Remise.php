<?php
declare(strict_types=1);

namespace Bungalows;

final class Remise
{
    /** R8 : remise de longue durée, en pourcentage, selon le nombre de nuits. */
    public function pourcentageLongueDuree(int $nuits): int
    {
        if ($nuits >= 14) {
            return 15;
        }
        if ($nuits >= 7) {
            return 10;
        }
        return 0;
    }

    /** R9 : remise de fidélité, en pourcentage. Elle ne s'applique pas si une nuit est en haute saison. */
    public function pourcentageFidelite(int $sejoursTermines, bool $aUneNuitHauteSaison): int
    {
        if ($aUneNuitHauteSaison) {
            return 0;
        }
        if ($sejoursTermines >= 5) {
            return 8;
        }
        if ($sejoursTermines >= 2) {
            return 5;
        }
        return 0;
    }

    /**
     * R10 : les remises ne se cumulent pas, on applique la plus forte.
     * À égalité, la remise de longue durée est retenue.
     */
    public function meilleure(int $sousTotal, int $nuits, int $sejoursTermines, bool $aUneNuitHauteSaison): array
    {
        $duree = $this->pourcentageLongueDuree($nuits);
        $fidelite = $this->pourcentageFidelite($sejoursTermines, $aUneNuitHauteSaison);

        $type = 'aucune';
        $pourcentage = 0;
        if ($duree > 0 && $duree >= $fidelite) {
            $type = 'longue durée';
            $pourcentage = $duree;
        } elseif ($fidelite > 0) {
            $type = 'fidélité';
            $pourcentage = $fidelite;
        }

        return [
            'type' => $type,
            'pourcentage' => $pourcentage,
            'montant' => $this->montant($sousTotal, $pourcentage),
        ];
    }

    /** Remise en ariary, arrondie à l'ariary le plus proche (0,5 vers le haut), sans nombre à virgule. */
    public function montant(int $sousTotal, int $pourcentage): int
    {
        return intdiv($sousTotal * $pourcentage + 50, 100);
    }
}
