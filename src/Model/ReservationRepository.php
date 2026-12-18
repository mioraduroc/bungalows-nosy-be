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

    /** Enregistre une réservation confirmée et retourne son numéro. */
    public function inserer(array $reservation): int
    {
        $requete = $this->db->prepare(
            'INSERT INTO reservation
                (id_bungalow, nom_client, email, arrivee, depart, adultes, enfants, net, taxe, verse, cree_le)
             VALUES
                (:id_bungalow, :nom_client, :email, :arrivee, :depart, :adultes, :enfants, :net, :taxe, :verse, :cree_le)'
        );
        $requete->execute($reservation);

        return (int) $this->db->lastInsertId();
    }
}
