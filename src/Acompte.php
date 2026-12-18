<?php
declare(strict_types=1);

namespace Bungalows;

final class Acompte
{
    /**
     * R12 : 30 % du net arrondi au millier supérieur, sans dépasser le net.
     * Si l'arrivée est dans moins de 7 jours, le net entier est exigé.
     */
    public function montant(int $net, string $arrivee, string $jour): int
    {
        if (Dates::ecartJours($jour, $arrivee) < 7) {
            return $net;
        }

        // 30 % puis arrondi au millier supérieur, en entiers : net × 30 / 100 000.
        $acompte = intdiv($net * 30 + 99999, 100000) * 1000;

        return min($acompte, $net);
    }
}
