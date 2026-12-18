<?php
declare(strict_types=1);

namespace Bungalows\Controller;

use Bungalows\Acompte;
use Bungalows\Base;
use Bungalows\Dates;
use Bungalows\Disponibilite;
use Bungalows\Model\BungalowRepository;
use Bungalows\Model\DisponibiliteRepository;
use Bungalows\Model\ReservationRepository;
use Bungalows\Remise;
use Bungalows\Reservation;
use Bungalows\Tarification;
use Bungalows\TaxeSejour;
use Bungalows\ValidationDemande;
use Bungalows\Annulation;
use Flight;

final class DevisController
{
    public function accueil(): void
    {
        $this->afficherPage();
    }

    public function annuler(int $id): void
    {
        $donnees = Flight::request()->data;
        $dateAnnulation = (string) ($donnees->jour ?? date('Y-m-d'));

        $erreurs = [];
        $db = Base::ouvrir();
        $reservations = new ReservationRepository($db);
        $reservation = $reservations->trouver($id);

        if (Dates::lire($dateAnnulation) === null) {
            $erreurs[] = 'La date d’annulation est invalide.';
        } elseif ($reservation === null) {
            $erreurs[] = 'Cette réservation n’existe pas.';
        } elseif ($reservation['statut'] !== 'CONFIRMEE') {
            $erreurs[] = 'Cette réservation est déjà annulée.';
        } elseif ($dateAnnulation >= $reservation['depart']) {
            $erreurs[] = 'Une réservation ne peut pas être annulée le jour du départ ou après.';
        }

        if ($erreurs !== []) {
            $this->afficherPage([
                'jour' => $dateAnnulation,
                'message' => [
                    'type' => 'erreur',
                    'texte' => implode(' ', $erreurs),
                ],
            ]);
            return;
        }

        $resultat = (new Annulation())->calculer(
            $reservation['arrivee'],
            $dateAnnulation,
            (int) $reservation['net'],
            (int) $reservation['verse']
        );

        $miseAJourEffectuee = $reservations->annuler(
            $id,
            $resultat['penalite'],
            $resultat['remboursement'],
            $dateAnnulation
        );

        if (!$miseAJourEffectuee) {
            $this->afficherPage([
                'jour' => $dateAnnulation,
                'message' => [
                    'type' => 'erreur',
                    'texte' => 'La réservation a déjà été annulée.',
                ],
            ]);
            return;
        }

        $texte = sprintf(
            'Annulation effectuée. Pénalité : %s Ar ; remboursement : %s Ar ; reste dû : %s Ar.',
            number_format($resultat['penalite'], 0, ',', ' '),
            number_format($resultat['remboursement'], 0, ',', ' '),
            number_format($resultat['reste_du'], 0, ',', ' ')
        );

        $this->afficherPage([
            'jour' => $dateAnnulation,
            'message' => [
                'type' => 'ok',
                'texte' => $texte,
            ],
        ]);
    }

    public function devis(): void
    {
        $saisie = $this->lireDemande();
        $jour = $this->jourDuFormulaire();

        $this->afficherPage([
            'saisie' => $saisie,
            'jour' => $jour,
            'resultat' => $this->calculer($saisie, $jour),
        ]);
    }

    public function reserver(): void
    {
        $saisie = $this->lireDemande();
        $jour = $this->jourDuFormulaire();

        // On refait tous les contrôles : les champs cachés du formulaire ne font pas foi.
        $resultat = $this->calculer($saisie, $jour);
        $message = null;

        if ($resultat['erreurs'] === [] && ($saisie['nom_client'] === '' || $saisie['email'] === '')) {
            $resultat['erreurs'][] = 'Le nom et l’email sont obligatoires pour réserver.';
        } elseif ($resultat['erreurs'] === []) {
            $id = (new Reservation(Base::ouvrir()))->reserver([
                'id_bungalow' => $saisie['id_bungalow'],
                'nom_client' => $saisie['nom_client'],
                'email' => $saisie['email'],
                'arrivee' => $saisie['arrivee'],
                'depart' => $saisie['depart'],
                'adultes' => $saisie['adultes'],
                'enfants' => $saisie['enfants'],
                'net' => $resultat['net'],
                'taxe' => $resultat['taxe'],
                'verse' => $resultat['acompte'],
                'cree_le' => $jour,
            ]);

            if ($id === null) {
                $resultat['erreurs'][] =
                    'Le bungalow est déjà réservé ou fermé pendant cette période.';
            } else {
                $message = ['type' => 'ok', 'texte' => "Réservation n° {$id} enregistrée."];
                $resultat = null;
            }
        }

        if ($resultat !== null && $resultat['erreurs'] !== []) {
            $resultat['lignes'] = [];
            $resultat['reservable'] = false;
        }

        $this->afficherPage([
            'saisie' => $saisie,
            'jour' => $jour,
            'resultat' => $resultat,
            'message' => $message,
        ]);
    }

    /** Contrôles R1 à R7 puis devis R5, R6 et R8 à R12. */
    private function calculer(array $saisie, string $jour): array
    {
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

        // R2 et R7 : contrôlés seulement si la demande est valide.
        // Les deux refus peuvent s'afficher ensemble.
        $tarification = new Tarification();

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

            $nuitsMinimum = $tarification->nuitsMinimum(
                $saisie['arrivee'],
                $saisie['depart']
            );

            if (Dates::ecartJours($saisie['arrivee'], $saisie['depart']) < $nuitsMinimum) {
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
        $net = $taxe = $acompte = 0;

        if ($erreurs === [] && $bungalow !== null) {
            $nombreNuits = count($detail);
            $aUneNuitHauteSaison = in_array(150, array_column($saisons, 1), true);
            $sejoursTermines = (new ReservationRepository($db))
                ->compterSejoursTermines($saisie['email'], $jour);

            // R8 à R10 : la remise la plus forte.
            $remise = (new Remise())->meilleure(
                $sousTotal,
                $nombreNuits,
                $sejoursTermines,
                $aUneNuitHauteSaison
            );
            $net = $sousTotal - $remise['montant'];

            // R11 et R12.
            $taxe = (new TaxeSejour())->montant($saisie['adultes'], $nombreNuits);
            $acompte = (new Acompte())->montant($net, $saisie['arrivee'], $jour);

            $libelleRemise = $remise['pourcentage'] > 0
                ? "Remise {$remise['type']} ({$remise['pourcentage']} %)"
                : 'Remise';

            $lignes = [
                ['Résultat', 'Demande acceptable'],
                ['Nombre de nuits', (string) $nombreNuits],
                ['Sous-total des nuits', $sousTotal],
                [$libelleRemise, $remise['pourcentage'] > 0 ? $remise['montant'] : 'aucune'],
                ['Net', $net],
                ['Taxe de séjour (à payer sur place)', $taxe],
                ['Total', $net + $taxe],
                ['Acompte à verser', $acompte],
            ];
        }

        return [
            'erreurs' => $erreurs,
            'lignes' => $lignes,
            'detail' => $detail,
            'saison' => $saisons,
            'reservable' => $erreurs === [],
            'net' => $net,
            'taxe' => $taxe,
            'acompte' => $acompte,
        ];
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
