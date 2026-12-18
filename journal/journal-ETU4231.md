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
| 4 | 18/12/2026, 13:50 | 1 | Disponibilité R2 : réservations confirmées et fermetures | 624abdb | Essais R2 à compléter dans NOTES.md | Une requête SQL paramétrée vérifie les réservations confirmées et les fermetures |
| 5 | 18/12/2026, 13:52 | 1 | Mise à jour du journal après R2 | 7868804 | Essais R2 à compléter dans NOTES.md | Hash du commit de documentation R2 |
| 6 | 18/12/2026, 14:45 | 2 | Calcul des coefficients saisonniers R5 | b3c75f7 | Coefficients aux bornes testés avec `curl` à 14:47 : 100 %, 120 % et 150 % conformes | Chaque nuit est classée ; le jour du départ est exclu |
| 7 | 18/12/2026, 15:15 | 2 | Majoration week-end et calcul du prix par nuit (R6) | 60c2aea | Vanille : jeudi 4 février = 180 000 Ar ; vendredi 5 et samedi 6 février = 216 000 Ar | Le coefficient week-end est 100 % en semaine et 120 % vendredi/samedi ; les essais `curl` correspondent aux résultats attendus |
| 8 | 18/12/2026, 15:32 | 2 | Contrôle du séjour minimal R7 | f41bf9d | Refus : 3 nuits à Noël et 2 nuits avec une nuit haute saison ; acceptation : 3 nuits en basse saison, 5 nuits à Noël et 3 nuits en haute saison | Les cinq essais `curl` ont donné les résultats attendus |
| 9 | 18/12/2026, 16:18 | 3 | Calcul des pénalités d'annulation (R13/R14) | a57d510 | Paliers hors saison, seuils haute saison, arrivée du 14 juillet, double annulation et départ refusés | Essais `curl` confirmés conformes aux résultats attendus |

## Relectures croisées

À la fin de chaque niveau, relisez le code de votre binôme et notez ici une remarque.

| Niveau | Hash relu | Remarque faite à l'autre | Suite donnée (hash) |
|---|---|---|---|
| 1 | | | |
| 2 | `d0b51ea` | Relecture de `Remise.php`, `TaxeSejour.php`, `Acompte.php` et du branchement dans `DevisController` : priorité à la remise de durée en cas d'égalité ; taxe limitée à 7 nuits ; acompte entier si arrivée dans moins de 7 jours, sinon 30 % arrondis au millier et plafonnés au net. Aucun défaut relevé dans ces règles lors de cette lecture. | Aucun changement demandé |
| 3 | | | |

Note de suivi : les relectures croisées des niveaux 1, 2 et 3 restent à effectuer avec le binôme. Les hashes et remarques seront renseignés après la lecture effective de son code.

## Étiquettes de fin de niveau posées par moi

| Niveau | Étiquette Git | Hash |
|---|---|---|
| 1 | `niveau-1` | `7868804` |
| 2 | `niveau-2` | `b1de1f5` |
| 3 | `niveau-3` | `4e0266b` |



tester_r5() {
  arrivee="$1"
  depart=$(date -d "$arrivee + 1 day" +%F)
  echo "Test de la nuit du $arrivee"
  curl -sS -X POST http://localhost:8000/devis \
    -d "id_bungalow=3&nom_client=Test&email=test%40exemple.mg&arrivee=$arrivee&depart=$depart&adultes=2&enfants=0&jour=2026-12-18"
  echo
}
