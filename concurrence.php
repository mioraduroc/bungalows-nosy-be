<?php
declare(strict_types=1);

// Preuve de concurrence (R15). Lancer : php concurrence.php

require __DIR__ . '/vendor/autoload.php';

use Bungalows\Disponibilite;
use Bungalows\Model\DisponibiliteRepository;
use Bungalows\Model\ReservationRepository;
use Bungalows\Reservation;

$fichier = tempnam(sys_get_temp_dir(), 'concurrence');

function connexion(string $fichier): PDO
{
    $db = new PDO('sqlite:' . $fichier);
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $db->setAttribute(PDO::ATTR_TIMEOUT, 1); // on n'attend pas plus d'une seconde le verrou
    return $db;
}

$a = connexion($fichier);
$a->exec(file_get_contents(__DIR__ . '/schema.sql'));
$a->exec(file_get_contents(__DIR__ . '/seed.sql'));
$b = connexion($fichier);

$demande = [
    'id_bungalow' => 2, 'nom_client' => 'Rasoa Miora', 'email' => 'rasoa@exemple.mg',
    'arrivee' => '2027-02-08', 'depart' => '2027-02-11', 'adultes' => 2, 'enfants' => 0,
    'net' => 540000, 'taxe' => 12000, 'verse' => 162000, 'cree_le' => '2026-12-18',
];

function libre(PDO $db, array $d): bool
{
    return (new Disponibilite(new DisponibiliteRepository($db)))
        ->estDisponible($d['id_bungalow'], $d['arrivee'], $d['depart']);
}

function nombre(PDO $db): int
{
    return (int) $db->query("SELECT COUNT(*) FROM reservation WHERE id_bungalow = 2 AND statut = 'CONFIRMEE'")->fetchColumn();
}

echo "(a) Sans verrou\n";
$libreA = libre($a, $demande);
$libreB = libre($b, $demande); // B vérifie avant que A ait inséré
if ($libreA) {
    (new ReservationRepository($a))->inserer($demande);
}
if ($libreB) {
    (new ReservationRepository($b))->inserer($demande);
}
echo '    Réservations pour le même séjour : ' . nombre($a) . " (double réservation)\n\n";

$a->exec('DELETE FROM reservation WHERE id_bungalow = 2');

echo "(b) Avec la méthode protégée\n";
$a->exec('BEGIN IMMEDIATE'); // la demande de A est en cours
try {
    (new Reservation($b))->reserver($demande);
    echo "    ÉCHEC : B a pu réserver pendant la demande de A\n";
} catch (PDOException $e) {
    echo '    B est refusé tant que A est en cours : ' . $e->getMessage() . "\n";
}
(new ReservationRepository($a))->inserer($demande);
$a->exec('COMMIT');

$resultat = (new Reservation($b))->reserver($demande);
echo '    Après le COMMIT de A, B reçoit : ' . ($resultat === null ? 'bungalow occupé' : 'acceptée (ÉCHEC)') . "\n";
echo '    Réservations pour le même séjour : ' . nombre($a) . "\n";

$a = $b = null;
unlink($fichier);
