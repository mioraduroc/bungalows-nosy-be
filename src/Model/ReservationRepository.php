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
}
