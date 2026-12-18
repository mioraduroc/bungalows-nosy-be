# Journal de bord individuel

**Nom et prénom :** DUROC Miora
**Numéro étudiant :** ETU4231
**Binôme avec :** NANDRASANA Armando (ETU4196)

## Mode d'emploi

1. Copiez ce modèle sous le nom `journal-ETU` suivi de **votre** numéro, par exemple `journal/journal-ETU1234.md`. Chaque personne du binôme tient **son propre** journal : deux fichiers, aucun conflit à la fusion.
2. Remplissez-le **au fil du travail**, une ligne par commit important (au moins un par tâche, et un par relecture croisée).
3. Le hash s'obtient avec `git log --oneline` : recopiez les 7 premiers caractères du commit qui contient le travail décrit. Il n'est connu qu'après le commit : ajoutez-le au journal, puis validez le journal dans le commit suivant.
4. Validez et poussez le fichier avec le reste (`git push`) : il fait partie du dépôt public.

Messages de commit : une phrase courte en français, à l'infinitif ou au nom. Exemple : `Ajout du contrôle de capacité`.

## Journal

| N° | Date et heure | Niveau | Tâche réalisée | Hash du commit | Jeu d'essai vérifié | Remarque |
|---|---|---|---|---|---|---|
| 1 | 18/12/2026, 11:30 | 1 | Validation des dates (R1) | 3a1ecc0 | Arrivée passée refusée ; départ égal à l’arrivée refusé ; 30 février refusé en arrivée et en départ ; arrivée le jour simulé acceptée | Les essais confirment R1  |
| 2 | 18/12/2026, 12:55 | 1 | Contrôles de capacité R3, adulte et durée R4, architecture MVC | fffefed | Vanille 2 adultes / 5 enfants : refus capacité ; 2 / 4 : accepté ; 0 / 1 : refus adulte ; 31 nuits : refus durée ; bungalow 99 : refus inexistant | Séparation des routes, du contrôleur, des repositories et de la validation ; le contrôleur garde les routes courtes |
| 3 | 18/12/2026, 13:10 | 1 | Correction finale du contrôle adulte R4 | 4c092f5 | Adultes négatifs refusés ; adultes zéro refusés ; syntaxe PHP vérifiée | La validation utilise maintenant `adultes < 1` au lieu de `adultes === 0` |
| 4 | 18/12/2026 | 1 | Disponibilité R2 : réservations confirmées et fermetures | 624abdb | À tester : chevauchement, départ/arrivée le même jour, fermeture et réouverture | Implémentation écrite |

## Relectures croisées

À la fin de chaque niveau, relisez le code de votre binôme et notez ici une remarque.

| Niveau | Hash relu | Remarque faite à l'autre | Suite donnée (hash) |
|---|---|---|---|
| 1 | | | |
| 2 | | | |
| 3 | | | |

## Étiquettes de fin de niveau posées par moi

| Niveau | Étiquette Git | Hash |
|---|---|---|
| 1 | `niveau-1` | |
| 2 | `niveau-2` | |
| 3 | `niveau-3` | |
