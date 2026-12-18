# Journal d'usage de l'IA individuel

**Nom et prénom :** DUROC Miora
**Numéro étudiant :** ETU4231
**Binôme avec :** NANDRASANA Armando (ETU4196)

## Règle

L'usage d'un assistant IA est **autorisé, à condition de le déclarer** dans ce journal. Vous restez responsable du code livré : vous devez pouvoir l'expliquer et le modifier en séance.

À déclarer : chaque échange qui a influencé le code, les jeux d'essai, la table de décision, les notes ou les réponses aux questions. Une ligne par échange important (pas par message). Si vous n'avez pas utilisé d'IA, écrivez-le en une phrase dans la section « Journal ».

## Mode d'emploi

Copiez ce modèle sous le nom `journal-ia-ETU` suivi de **votre** numéro, par exemple `journal/journal-ia-ETU1234.md`. Chaque personne du binôme tient son propre fichier. Validez-le et poussez-le avec le reste (`git push`) : il fait partie du dépôt public.

## Journal

| N° | Heure | Outil et modèle | Demande (résumé en une phrase) | Réponse : gardée, modifiée ou rejetée | Vos modifications | Vérification faite (jeu d'essai, relecture) | Hash du commit |
|---|---|---|---|---|---|---|---|
| 1 | 18/12/2026, 11:30 | Codex, GPT-6 | Comprendre R1, relier la validation au formulaire avec `POST /devis` et préparer les essais des dates | Modifiée : explications reprises et essais exécutés par moi | Création de `ValidationDemande` et branchement de la validation R1 dans `public/index.php` | Arrivée passée refusée ; arrivée impossible refusée ; départ égal à l’arrivée refusé ; arrivée le jour simulé acceptée | 3a1ecc0 |
| 2 | 18/12/2026, 12:55 | GitHub Copilot, MAI Code 2 Flash | Séparer les routes, le contrôleur, les repositories et utiliser la méthode `validerCapacite` pour R3 | Modifiée : architecture reprise, tests et messages adaptés au projet | Implémentation de `DevisController`, des repositories bungalow/réservation et ajout des validations adulte/capacité/durée | Acceptation Vanille 2 / 4 ; refus 2 / 5, 0 adulte, 31 nuits et bungalow 99 ; syntaxe PHP vérifiée | fffefed |
| 3 | 18/12/2026, 13:10 | GitHub Copilot, MAI Code 2 Flash | Corriger le contrôle R4 pour inclure les adultes négatifs et corriger les fautes du journal IA | Gardée : `adultes < 1` ; garde les messages existants | Modification de `validerDuree()` et correction de frappe | `php -l` réussi ; test `curl` avec adultes négatifs refusé | 4c092f5 |
| 4 | 18/12/2026 | Codex, GPT-6 | Séparer le contrôle R2 entre service, repository SQL | Modifiée : structure et explications reprises | Ajout de `Disponibilite`, `DisponibiliteRepository`, appel depuis `DevisController`, mise à jour des notes | Essais R2 pas encore exécutés ; ne pas considérer R2 vérifié avant les tests | 624abdb |
| 5 | 18/12/2026, 14:45 | Codex, GPT-6 | Comprendre puis brancher R5 pour calculer et afficher le coefficient saisonnier de chaque nuit | Modifiée : service et affichage ajustés au projet | Création de `Tarification`, calcul des coefficients dans `DevisController` et affichage dans `accueil.php` ; mise à jour des notes | Toutes les dates de transition R5 testées avec `curl` à 14:47 ; coefficients attendus affichés | b3c75f7 |
| 6 | 18/12/2026, 14:47 | Codex, GPT-6 | Préparer la consignation des essais R5 dans les fichiers Markdown sans modifier leurs lignes existantes | Gardée : ajout d'une entrée de journal et d'une note datée | Ajout de la vérification R5 avec l'heure locale de Madagascar | Tests `curl` des transitions de saison : coefficients attendus affichés | ec57c38 |
| 7 | 18/12/2026, 15:15 | Codex, GPT-6 | Expliquer et consigner R6 à partir des prix du jeu de données et des essais `curl` | Modifiée : exemples calculés à partir du prix de base de Vanille dans `seed.sql` | Ajout d'exemples de calcul et de trois cas R6 aux notes ; consignation dans le journal | Jeudi 4 février : 180 000 Ar ; vendredi 5 et samedi 6 février : 216 000 Ar, coefficients vérifiés à l'écran | 60c2aea |
| 8 | 18/12/2026, 15:32 | Codex, GPT-6 | Brancher R7 dans `DevisController` et vérifier les durées minimales selon les nuits du séjour | Modifiée : méthode R7 ajoutée au service de tarification et appelée après les contrôles R1–R4 | Ajout du refus sous la durée minimale dans `Tarification`, puis documentation des résultats | Cinq essais `curl` : courts séjours de fêtes/haute saison refusés ; limites exactes et basse saison acceptées | f41bf9d |
| 9 | 18/12/2026, 16:18 | Codex, GPT-6 | Expliquer les règles R13/R14 et accompagner les essais d'annulation | Modifiée : application des paliers expliquée et confrontée aux résultats du sujet | Ajout de `Annulation`, de la route et des méthodes du repository ; consignation des résultats et de la table de décision | Trois paliers hors saison, quatre seuils haute saison, contraste du 14 juillet, double annulation et départ refusés | À compléter après commit |

## Bilan personnel (trois à cinq lignes)

1. Un cas où l'IA s'est trompée, et comment vous l'avez repéré : à compléter avec un exemple réel après relecture et vérification des réponses proposées.
2. Une chose comprise grâce à elle : l'architecture sépare les routes, les contrôleurs, les repositories et les règles métier sans mélanger SQL et affichage.
3. Une règle (R1 à R15) que vous savez maintenant expliquer sans elle : R3 calcule les places occupées par `adultes + ceil(enfants/2)` ; R4 exige au moins un adulte et refuse plus de 30 nuits.

## Déclaration

- [ ] Ce journal est complet : tous les usages de l'IA qui ont influencé mon travail y figurent.
- [ ] Je peux expliquer l'ensemble du code livré.
