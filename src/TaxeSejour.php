<?php
declare(strict_types=1);

namespace Bungalows;

final class TaxeSejour
{
    private const PAR_ADULTE_ET_PAR_NUIT = 2000;
    private const NUITS_TAXEES_MAX = 7;

    /** R11 : taxe en ariary, payée sur place. Les enfants sont exonérés. */
    public function montant(int $adultes, int $nuits): int
    {
        return $adultes * min($nuits, self::NUITS_TAXEES_MAX) * self::PAR_ADULTE_ET_PAR_NUIT;
    }
}
