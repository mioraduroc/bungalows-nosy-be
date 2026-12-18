# Journal de bord individuel

**Nom et prénom :** TOJO NY NANDRASANA Joe Armando
**Numéro étudiant :** ETU004196
**Binôme avec :** DUROC Miora (ETU4231)

## Mode d'emploi

1. Copiez ce modèle sous le nom `journal-ETU` suivi de **votre** numéro, par exemple `journal/journal-ETU1234.md`. Chaque personne du binôme tient **son propre** journal : deux fichiers, aucun conflit à la fusion.
2. Remplissez-le **au fil du travail**, une ligne par commit important (au moins un par tâche, et un par relecture croisée).
3. Le hash s'obtient avec `git log --oneline` : recopiez les 7 premiers caractères du commit qui contient le travail décrit. Il n'est connu qu'après le commit : ajoutez-le au journal, puis validez le journal dans le commit suivant.
4. Validez et poussez le fichier avec le reste (`git push`) : il fait partie du dépôt public.

Messages de commit : une phrase courte en français, à l'infinitif ou au nom. Exemple : `Ajout du contrôle de capacité`.

## Journal

| N° | Date et heure | Niveau | Tâche réalisée | Hash du commit | Jeu d'essai vérifié | Remarque |
|---|---|---|---|---|---|---|
| 0 | *(exemple)* 18/12 10h50 | 1 | Contrôle de capacité (R3) | `a1b2c3d` | Vanille 2/5 : refus | Oubli de l'arrondi supérieur, corrigé |
| 1 | 18/12/2026, 14:44 | 2 | Remise de longue durée (R8) | `8f2a7e7` | Seuils 6, 7, 13, 14 nuits ; montants des exemples B, F et G (essais lancés par l'IA) | Code écrit avec l'IA ; pas encore branché à la page |
| 2 | 18/12/2026, 14:46 | 2 | Remise de fidélité (R9) | `af13f31` | Données de démonstration : faly 8 %, rakoto 5 %, inconnu 0 % (essais lancés par l'IA) | Code écrit avec l'IA ; la haute saison est reçue en paramètre (R5) |
| 3 | 18/12/2026, 14:48 | 2 | Choix de la remise la plus forte (R10) | `c7ea24d` | Exemples A, B, C, D, D2, E et F (essais lancés par l'IA) | Code écrit avec l'IA ; le message du commit indique « R1 » au lieu de « R10 » |
| 4 | 18/12/2026, 15:40 | 2 | Taxe de séjour (R11) | `3cb0f55` | Exemples A, B, D, D2, F, G et H (essais lancés par l'IA) | Code écrit avec l'IA |
| 5 | 18/12/2026, 15:41 | 2 | Acompte (R12) | `19b5423` | Exemples A, B, D, D2, E, F, G, H ; limite 6 et 7 jours (essais lancés par l'IA) | Code écrit avec l'IA |
| 6 | 18/12/2026, 15:43 | 2 | Fusion des branches R5 à R12 dans `dev` | `936844c` | Sous-totaux A, B, E, F, H et séjour minimal (essais lancés par l'IA) | Fusion faite avec l'IA, sans conflit ; dernier des deux commits de fusion |
| 7 | 18/12/2026, 15:47 | 2 | Correction de R7 et affichage du devis complet (R8 à R12) | `d0b51ea` | Exemples A à H et D2, séjour minimal, refus R2 et R7 ensemble (essais lancés par l'IA) | Code écrit avec l'IA ; contrôleur commun avec Miora |
| 8 | 18/12/2026, 16:41 | 3 | Seuils d'annulation en haute saison (R14) | `a4b74e5` | 16 cas aux limites des seuils (essais lancés par l'IA) | Code écrit avec l'IA ; non gardé à la fusion, la version de Miora (R13, R14) est utilisée |
| 9 | 18/12/2026, 16:42 | 3 | Réservation sûre (R15), route `POST /reserver` et `concurrence.php` | `8f65db7` | `concurrence.php`, doublon refusé, six demandes simultanées pour une seule réservation (essais lancés par l'IA) | Code écrit avec l'IA |
| 10 | 18/12/2026, 16:43 | 3 | Fusion du niveau 3 dans `dev` | `4e0266b` | Annulations du sujet, `concurrence.php`, exemples des niveaux 1 et 2 (essais lancés par l'IA) | Fusion et conflits réglés avec l'IA |

## Relectures croisées

À la fin de chaque niveau, relisez le code de votre binôme et notez ici une remarque.

| Niveau | Hash relu | Remarque faite à l'autre | Suite donnée (hash) |
|---|---|---|---|
| 1 | `7868804` | À transmettre (relevée avec l'IA) : le message d'une arrivée passée dit « après le jour du formulaire », alors que le jour même est accepté | Pas encore corrigé |
| 2 | `c8b916b` | À transmettre (relevée avec l'IA) : le séjour minimal (R7) n'était pas contrôlé quand le bungalow était occupé | `d0b51ea` |
| 3 | `7b35c46` | À transmettre (relevée avec l'IA) : R14 a été codé deux fois ; convenir de la répartition avant de coder | Version de Miora gardée (`4e0266b`) |

## Étiquettes de fin de niveau posées par moi

| Niveau | Étiquette Git | Hash |
|---|---|---|
| 1 | `niveau-1` |`7868804` |
| 2 | `niveau-2` | `b1de1f5` |
| 3 | `niveau-3` | `4e0266b` |
