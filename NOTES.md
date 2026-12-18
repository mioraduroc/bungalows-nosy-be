# Notes du binôme

**Binôme :** Miora DUROC (A) et Armando NANDRASANA (B)
**Groupe / classe :** A / S5 et B / S5

## Répartition du travail

| Niveau | Personne A | Personne B |
|---|---|---|
| 1 | R1, R2, R3, R4 |  |
| 2 |R5,R6,R7 | R8,R9,R12 |
| 3 |R13 ,R14 |R9,R15 |

## Architecture choisie

- `public/index.php` : bootstrap Flight PHP et déclaration courte des routes HTTP.
- `src/Controller/DevisController.php` : lit les requêtes, appelle les règles métier et prépare les données de la vue.
- `src/Model/BungalowRepository.php` : accès SQL aux bungalows (`tous`, `trouver`).
- `src/Model/ReservationRepository.php` : accès SQL à la liste des réservations avec le nom du bungalow.
- `src/Model/DisponibiliteRepository.php` : compte en une requête SQL préparée les réservations confirmées et les fermetures qui chevauchent la demande.
- `src/Disponibilite.php` : service qui transforme le nombre de conflits du repository en résultat disponible/indisponible.
- `src/Tarification.php` : service R5 qui attribue à chaque nuit un coefficient de saison (100 %, 120 % ou 150 %).
- `src/ValidationDemande.php` : règles R1, R3 et R4 sur les dates, adultes, enfants, capacité et durée.
- `src/Dates.php` : lecture stricte des dates, écarts et listes de nuits.
- `app/views/accueil.php` : affichage HTML uniquement.

## Cas limites repérés (au moins 5)

| N° | Exigence | Cas limite | Décision prise | Comment vérifié |
|---|---|---|---|---|
| 1 | R1 | `2027-02-30` | Refus : seule la date invalide est affichée | Requête `curl` sur les champs arrivée/départ |
| 2 | R1 | Arrivée = départ | Refus : le départ doit être strictement après l'arrivée | Requête `curl` |
| 3 | R3 | Vanille, 2 adultes, 5 enfants | 2 + 3 = 5 places : refus pour une capacité de 4 | Requête `curl` |
| 4 | R3 | Vanille, 2 adultes, 4 enfants | 2 + 2 = 4 places : accepté | Requête `curl` |
| 5 | R4 | 0 adulte | Refus même si des enfants sont présents | Requête `curl` |
| 6 | R4 | Arrivée 10 février, départ 13 mars | Plus de 30 nuits : refus | Requête `curl` |
| 7 | R4 / bungalow | Numéro de bungalow 99 | Refus : numéro inexistant | Requête `curl` |
| 8 | R2 | Séjour Ylang du 13 au 15 janvier 2027, réservation confirmée existante | Refus : une nuit est commune | À vérifier avec le jeu d'essai R2 du sujet |
| 9 | R2 | Séjour Ylang du 16 au 18 janvier 2027, après un départ le 16 | Accepté : aucune nuit commune | À vérifier avec le jeu d'essai R2 du sujet |
| 10 | R2 | Vanille du 2 au 4 mars 2027, pendant la fermeture | Refus : période fermée | À vérifier avec le jeu d'essai R2 du sujet |
| 11 | R2 | Vanille du 8 au 10 mars 2027, à partir du jour de réouverture | Accepté : aucune nuit de fermeture commune | À vérifier avec le jeu d'essai R2 du sujet |
| 12 | R5 | Nuit du 5 janvier 2027 | Coefficient haute saison : 150 % | Requête `curl`, résultat affiché dans « Saison par nuit » |
| 13 | R5 | Nuits aux bornes des saisons : 6 janvier, 30 avril, 1er mai, 14 et 15 juillet, 15 et 16 septembre, 30 novembre, 1er et 14 décembre | Respectivement 100 %, 100 %, 120 %, 120 %, 150 %, 150 %, 120 %, 120 %, 100 %, 100 % | Requêtes `curl`, coefficients affichés par nuit |
| 14 | R5 | Nuit du 15 décembre 2027 | Coefficient haute saison : 150 % | Requête `curl`, résultat affiché dans « Saison par nuit » |
| 15 | R6 | Vanille, nuit du jeudi 4 février 2027 | Basse saison 100 %, semaine 100 %, prix 180 000 Ar | Résultat `curl` affiché : 180 000 Ar |
| 16 | R6 | Vanille, nuit du vendredi 5 février 2027 | Basse saison 100 %, week-end 120 %, prix 216 000 Ar | Résultat `curl` affiché : 216 000 Ar |
| 17 | R6 | Vanille, nuit du samedi 6 février 2027 | Basse saison 100 %, week-end 120 %, prix 216 000 Ar | Résultat `curl` affiché : 216 000 Ar |
| 18 | R7 | Vanille, 24–27 décembre 2027 (3 nuits) | Refus : période de fêtes, minimum 5 nuits | Résultat `curl` : message « au moins 5 nuits » |
| 19 | R7 | Vanille, 14–16 juillet 2027 (2 nuits) | Refus : nuit du 15 juillet en haute saison, minimum 3 nuits | Résultat `curl` : message « au moins 3 nuits » |
| 20 | R7 | Vanille, 20–23 décembre 2027 (3 nuits) | Accepté : basse saison, minimum 1 nuit | Résultat `curl` : demande acceptable |
| 21 | R7 | Vanille, 24–29 décembre 2027 (5 nuits) | Accepté : durée minimale de fêtes atteinte | Résultat `curl` : demande acceptable |
| 22 | R7 | Vanille, 15–18 juillet 2027 (3 nuits) | Accepté : durée minimale de haute saison atteinte | Résultat `curl` : demande acceptable |
| 23 | R13 | Rakoto, annulation le 27 décembre 2026 (14 jours avant) | Pénalité 0 Ar ; remboursement 137 000 Ar ; reste dû 0 Ar | Résultat `curl` conforme |
| 24 | R13 | Rakoto, annulation le 3 janvier 2027 (7 jours avant) | Pénalité 136 800 Ar ; remboursement 200 Ar ; reste dû 0 Ar | Résultat `curl` conforme |
| 25 | R13 | Rakoto, annulation le 5 janvier 2027 (5 jours avant) | Pénalité 319 200 Ar ; remboursement 0 Ar ; reste dû 182 200 Ar | Résultat `curl` conforme |
| 26 | R14 | Vanille, arrivée le 10 août 2027, annulation 28 jours avant | Pénalité 0 Ar ; remboursement 438 000 Ar ; reste dû 0 Ar | Résultat `curl` conforme |
| 27 | R14 | Même arrivée, annulation 13 jours avant | Pénalité 1 020 600 Ar ; remboursement 0 Ar ; reste dû 582 600 Ar | Résultat `curl` conforme |
| 28 | R14 | Même arrivée, annulation 4 jours avant | Pénalité 1 020 600 Ar ; remboursement 0 Ar ; reste dû 582 600 Ar | Résultat `curl` conforme |
| 29 | R14 | Même arrivée, annulation 3 jours avant | Pénalité 1 458 000 Ar ; remboursement 0 Ar ; reste dû 1 020 000 Ar | Résultat `curl` conforme |
| 30 | R13/R14 | Réservation déjà annulée | Deuxième annulation refusée | Résultat `curl` : « déjà annulée » |
| 31 | R13/R14 | Annulation le jour du départ | Refusée ; réservation reste confirmée | Résultat `curl` conforme |
| 32 | R14 | Arrivée le 14 juillet, annulation 13 jours avant | 30 % car la nuit d’arrivée n’est pas haute saison | Résultat `curl` conforme |

### Calcul R6 avec les prix de base du jeu de données

Dans `seed.sql`, Vanille a un prix de base de 180 000 Ar par nuit. Le prix est calculé avec `prix de base × coefficient saison × coefficient week-end / 10 000`, puis arrondi à l'ariary le plus proche. Ainsi, jeudi 4 février : `180 000 × 100 × 100 / 10 000 = 180 000 Ar`. Vendredi 5 février et samedi 6 février : `180 000 × 100 × 120 / 10 000 = 216 000 Ar`. Pour une nuit haute saison un vendredi, comme le 16 juillet : `180 000 × 150 × 120 / 10 000 = 324 000 Ar`.

## Réponses aux questions

1. Deux périodes se chevauchent si `arrivée1 < départ2` et `arrivée2 < départ1`. Cette condition accepte le départ puis l'arrivée le même jour et refuse une nuit commune. La même condition est appliquée aux réservations confirmées et aux fermetures par la requête du repository R2.
2. Une arrivée le jour d'un départ est acceptée, car le bungalow devient disponible dès que le client précédent est parti. Exemple : le premier quitte le 16 janvier et le suivant arrive le 16 janvier après son départ.
3. « Non cumulable » (R10) : le client a droit à la remise, mais on ne les additionne pas, on garde la plus forte. Dans l'exemple C, la fidélité (8 %) est écartée au profit de la longue durée (10 %). « Non applicable » (R9) : en haute saison, la remise de fidélité n'existe pas, même si aucune autre remise ne s'applique (exemple E).
4. La taxe de séjour n'est comptée que sur les 7 premières nuits et pour les adultes seulement : 2 adultes × 7 nuits × 2 000 Ar = 28 000 Ar, même pour 14 nuits.
5. Le 14 juillet est en saison moyenne : 13 jours avant, la pénalité est de 30 %. Le 15 juillet est en haute saison : le même délai tombe dans le palier de 70 %, car R14 double les seuils. Seule la nuit d'arrivée détermine le barème.
6. Avec `DELETE`, la gérante perdrait la trace de la réservation et de son annulation. Deux informations perdues, par exemple : la pénalité retenue et la somme remboursée (on perdrait aussi l'identité du client et la date d'annulation).
7. Sans verrou, deux clients peuvent se croiser :

   | Étape | Client A | Client B |
   |---|---|---|
   | 1 | vérifie : bungalow libre | |
   | 2 | | vérifie : bungalow libre |
   | 3 | insère sa réservation | |
   | 4 | | insère sa réservation : double réservation |

   `BEGIN IMMEDIATE` prend le verrou d'écriture avant la vérification. B ne peut pas commencer sa propre transaction tant que A n'a pas fait `COMMIT` ou `ROLLBACK` : il attend, ou reçoit « database is locked » si l'attente est trop longue. Quand il vérifie enfin, il voit la réservation de A et il est refusé.

## Table de décision des pénalités d'annulation (R13/R14)

| Délai avant arrivée | Hors haute saison | Haute saison |
|---|---:|---:|
| 14 jours ou plus / 28 jours ou plus | 0 % | 0 % |
| 7 à 13 jours / 14 à 27 jours | 30 % | 30 % |
| 2 à 6 jours / 4 à 13 jours | 70 % | 70 % |
| 0 à 1 jour, arrivée dépassée / 0 à 3 jours, arrivée dépassée | 100 % | 100 % |

## Bogue le plus instructif

**Symptôme :** le serveur affichait une ancienne erreur ou ne prenait pas en compte les nouvelles classes.
**Cause :** l'ancien serveur PHP tournait sur le port 8000 ou le dossier public lancé n'était pas celui du projet.
**Correction :** arrêter les anciens processus, lancer `php -S localhost:8000 -t public` depuis la racine du projet et vérifier avec `curl`.
**Leçon :** redémarrer le serveur après une modification d'architecture évite de confondre erreur réelle et ancien processus.

### Vérification de R5 — 18/12/2026 à 14:47 (heure de Madagascar)

Les commandes `curl` ont vérifié les coefficients aux limites des saisons : 5 janvier et 15 décembre à 150 % ; 6 janvier, 30 avril, 1er et 14 décembre à 100 % ; 1er mai, 14 juillet, 16 septembre et 30 novembre à 120 % ; 15 juillet et 15 septembre à 150 %. Les coefficients par nuit se sont affichés comme attendu. La date de départ n'est pas comptée comme une nuit.
