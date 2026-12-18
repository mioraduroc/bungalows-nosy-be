<?php
declare(strict_types=1);

namespace Bungalows\Controller;

use Bungalows\Base;
use Bungalows\Dates;
use Bungalows\Disponibilite;
use Bungalows\Model\BungalowRepository;
use Bungalows\Model\DisponibiliteRepository;
use Bungalows\Model\ReservationRepository;
use Bungalows\ValidationDemande;
use Bungalows\Tarification;
use Flight;

final class DevisController
{
    public function accueil(): void
    {
        $this->afficherPage();
    }

    public function devis(): void
    {
        $saisie = $this->lireDemande();
        $jour = $this->jourDuFormulaire();

        $validation = new ValidationDemande();
        $erreurs = $validation->validerDateDemande(
            $saisie['arrivee'],
            $saisie['depart'],
            $jour
        );

        $datesValides = Dates::lire($saisie['arrivee']) !== null
            && Dates::lire($saisie['depart']) !== null
            && Dates::lire($jour) !== null
            && Dates::ecartJours($jour, $saisie['arrivee']) >= 0
            && Dates::ecartJours($saisie['arrivee'], $saisie['depart']) > 0;

        $db = null;
        $bungalow = null;

        if ($datesValides) {
            $db = Base::ouvrir();

            $bungalow = (new BungalowRepository($db))->trouver($saisie['id_bungalow']);

            if ($bungalow === null) {
                $erreurs[] = 'Le numéro du bungalow n’existe pas.';
            } else {
                $erreurs = array_merge(
                    $erreurs,
                    $validation->validerCapacite(
                        $saisie['adultes'],
                        $saisie['enfants'],
                        (int) $bungalow['capacite']
                    ),
                    $validation->validerDuree(
                        $saisie['arrivee'],
                        $saisie['depart'],
                        $saisie['adultes']
                    )
                );
            }
        }

        if ($datesValides && $bungalow !== null && $erreurs === []) {
            $disponibilite = new Disponibilite(
                new DisponibiliteRepository($db)
            );

            $estDisponible = $disponibilite->estDisponible(
                $saisie['id_bungalow'],
                $saisie['arrivee'],
                $saisie['depart']
            );

            if (!$estDisponible) {
                $erreurs[] =
                    'Le bungalow est déjà réservé ou fermé pendant cette période.';
            }
        }

        // R7 : vérifie la durée minimale seulement après les contrôles valides
        // du niveau 1 (dates, bungalow, capacité, durée maximale, disponibilité).
        $tarification = new Tarification();

        if ($erreurs === []) {
            $nombreNuits = Dates::ecartJours(
                $saisie['arrivee'],
                $saisie['depart']
            );

            $nuitsMinimum = $tarification->nuitsMinimum(
                $saisie['arrivee'],
                $saisie['depart']
            );

            if ($nombreNuits < $nuitsMinimum) {
                $erreurs[] = "Ce séjour doit durer au moins {$nuitsMinimum} nuits.";
            }
        }

        // R5 et R6 : calcule les coefficients et le prix de chaque nuit.
        $saisons = [];
        $detail = [];
        $sousTotal = 0;

        if ($erreurs === [] && $bungalow !== null) {
            $prixBase = (int) $bungalow['prix_base'];

            foreach (
                Dates::nuits($saisie['arrivee'], $saisie['depart'])
                as $nuit
            ) {
                $pourcentageSaison = $tarification->pourcentageSaison($nuit);
                $pourcentageWeekend = $tarification->pourcentageWeekend($nuit);
                $prix = $tarification->prixNuit($prixBase, $nuit);

                // Données utilisées par le tableau saisonnier.
                $saisons[] = [
                    $nuit,
                    $pourcentageSaison,
                    $pourcentageWeekend,
                ];

                // Données utilisées par le détail des prix.
                $detail[] = [$nuit, $prix];
                $sousTotal += $prix;
            }
        }


        $lignes = [];

        if ($erreurs === []) {
            $lignes[] = ['Contrôles R1 à R7', 'Demande acceptable'];
            $lignes[] = ['Sous-total des nuits (R5 et R6)', $sousTotal];
        }

        $this->afficherPage([
            'saisie' => $saisie,
            'jour' => $jour,
            'resultat' => [
                'erreurs' => $erreurs,
                'lignes' => $lignes,
                'detail' => $detail,
                'saison' => $saisons,
                'reservable' => false,
            ],
        ]);
    }

    private function lireDemande(): array
    {
        $donnees = Flight::request()->data;
        return [
            'id_bungalow' => (int) ($donnees->id_bungalow ?? 0),
            'nom_client' => trim((string) ($donnees->nom_client ?? '')),
            'email' => trim((string) ($donnees->email ?? '')),
            'arrivee' => (string) ($donnees->arrivee ?? ''),
            'depart' => (string) ($donnees->depart ?? ''),
            'adultes' => (int) ($donnees->adultes ?? 0),
            'enfants' => (int) ($donnees->enfants ?? 0),
        ];
    }

    private function jourDuFormulaire(): string
    {
        $jour = (string) (
            Flight::request()->data->jour
            ?? Flight::request()->query->jour
            ?? ''
        );

        return $jour !== '' ? $jour : date('Y-m-d');
    }

    private function afficherPage(array $extra = []): void
    {
        $db = Base::ouvrir();
        Flight::render('accueil', $extra + [
            'bungalows' => (new BungalowRepository($db))->tous(),
            'reservations' => (new ReservationRepository($db))
                ->toutesAvecBungalow(),
            'jour' => $this->jourDuFormulaire(),
            'saisie' => [],
            'resultat' => null,
            'message' => null,
        ]);
    }
}
