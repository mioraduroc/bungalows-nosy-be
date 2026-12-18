<?php
declare(strict_types=1);

namespace Bungalows\Model;

use PDO;

final class ReservationRepository
{
    public function __construct(private PDO $db) {}

    public function toutesAvecBungalow(): array
    {
        return $this->db
            ->query('SELECT r.*, b.nom AS bungalow FROM reservation r JOIN bungalow b ON b.id = r.id_bungalow ORDER BY r.arrivee, r.id')
            ->fetchAll();
    }

    /** R9 : réservations confirmées du client dont le départ est à la date du jour ou avant. */
    public function compterSejoursTermines(string $email, string $jour): int
    {
        $requete = $this->db->prepare(
            "SELECT COUNT(*) FROM reservation
             WHERE lower(trim(email)) = lower(trim(:email))
               AND statut = 'CONFIRMEE'
               AND depart <= :jour"
        );
        $requete->execute(['email' => $email, 'jour' => $jour]);

        return (int) $requete->fetchColumn();
    }
}
