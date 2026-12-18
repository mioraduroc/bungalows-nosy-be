<?php
declare(strict_types=1);

// Lancer : php -S localhost:8000 -t public   (depuis le dossier du projet)
require __DIR__ . '/../vendor/autoload.php';

use Bungalows\Controller\DevisController;

Flight::set('flight.views.path', __DIR__ . '/../app/views');

Flight::route('GET /', function (): void {
    (new DevisController())->accueil();
});

Flight::route('POST /devis', function (): void {
    (new DevisController())->devis();
});

Flight::route('POST /reserver', function (): void {
    (new DevisController())->reserver();
});

// À AJOUTER PLUS TARD :
//   POST /annuler/@id    annule une réservation

Flight::start();
