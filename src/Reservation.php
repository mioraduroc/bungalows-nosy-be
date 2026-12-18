<?php
declare(strict_types=1);

namespace Bungalows;

use Bungalows\Model\DisponibiliteRepository;
use Bungalows\Model\ReservationRepository;
use PDO;
use Throwable;

final class Reservation
{
    public function __construct(private PDO $db) {}

    /**
     * R15 : vérifie la disponibilité et enregistre dans la même transaction.
     * Retourne le numéro de la réservation, ou null si le bungalow n'est plus libre.
     */
    public function reserver(array $reservation): ?int
    {
        // IMMEDIATE : le verrou d'écriture est pris avant la vérification.
        $this->db->exec('BEGIN IMMEDIATE');

        try {
            $libre = (new Disponibilite(new DisponibiliteRepository($this->db)))->estDisponible(
                $reservation['id_bungalow'],
                $reservation['arrivee'],
                $reservation['depart']
            );

            if (!$libre) {
                $this->db->exec('ROLLBACK');
                return null;
            }

            $id = (new ReservationRepository($this->db))->inserer($reservation);
            $this->db->exec('COMMIT');

            return $id;
        } catch (Throwable $e) {
            $this->db->exec('ROLLBACK');
            throw $e;
        }
    }
}
