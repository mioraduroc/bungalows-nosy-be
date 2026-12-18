<?php
declare(strict_types=1);

namespace Bungalows\Model;

use PDO;

final class DisponibiliteRepository
{
    public function __construct(private PDO $db)
    {
    }

    public function compterConflits(
        int $idBungalow,
        string $arrivee,
        string $depart,
        ?int $idReservationIgnoree = null
    ): int {
        $sql = <<<'SQL'
            SELECT
                (
                    SELECT COUNT(*)
                    FROM reservation
                    WHERE id_bungalow = :id_bungalow_reservation
                      AND statut = 'CONFIRMEE'
                      AND arrivee < :depart_reservation
                      AND depart > :arrivee_reservation
                      AND (
                          :id_reservation_ignoree IS NULL
                          OR id <> :id_reservation_ignoree_comparaison
                      )
                )
                +
                (
                    SELECT COUNT(*)
                    FROM fermeture
                    WHERE id_bungalow = :id_bungalow_fermeture
                      AND debut < :depart_fermeture
                      AND fin > :arrivee_fermeture
                ) AS nombre_conflits
            SQL;

        $requete = $this->db->prepare($sql);
        $requete->execute([
            'id_bungalow_reservation' => $idBungalow,
            'depart_reservation' => $depart,
            'arrivee_reservation' => $arrivee,
            'id_reservation_ignoree' => $idReservationIgnoree,
            'id_reservation_ignoree_comparaison' => $idReservationIgnoree,
            'id_bungalow_fermeture' => $idBungalow,
            'depart_fermeture' => $depart,
            'arrivee_fermeture' => $arrivee,
        ]);

        return (int) $requete->fetchColumn();
    }
}