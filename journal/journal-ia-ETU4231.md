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
| 1 | 18/12/2026, 11:30 | Codex, GPT-6 | Comprendre R1, relier la validation au formulaire avec `POST /devis` et préparer les essais des dates | Modifiée : Adaptée : les règles ont été expliquées et les essais ont été exécutés par moi | Création de `ValidationDemande` et branchement de la validation R1 dans `public/index.php` | Arrivée passée refusée ; arrivée impossible refusée ; départ égal à l’arrivée refusé ; arrivée le jour simulé acceptée | 3a1ecc0 |
| 2 | 18/12/2026, 12:55 | GitHub Copilot, MAI Code 2 Flash | Séparer les routes, le contrôleur, les repositories et utiliser la méthode `validerCapacite` pour R3 | Gardée pour l'architecture ; adaptée pour les tests et les messages | Implémentation de `DevisController`, des repositories bungalow/réservation et ajout des validations adulte/capacité/durée | Acceptation Vanille 2 / 4 ; refus 2 / 5, 0 adulte, 31 nuits et bungalow 99 ; syntaxe PHP vérifiée | fffefed |
| 3 | 18/12/2026, 13:10 | GitHub Copilot, MAI Code 2 Flash | Corriger le contrôle R4 pour inclure les adultes négatifs et corriger les fautes du journal IA | Gardée : `adultes < 1` ; garde les messages existants | Modification de `validerDuree()` et correction de frappe | `php -l` réussi ; test `curl` avec adultes négatifs refusé | 4c092f5 |
| 4 | 18/12/2026 | Codex, GPT-6 | Séparer le contrôle R2 entre service, repository SQL | Modifiée : Adaptée : structure et explications reprises| Ajout de `Disponibilite`, `DisponibiliteRepository`, appel depuis `DevisController`, mise à jour des notes | Essais R2 pas encore exécutés ; ne pas considérer R2 vérifié avant les tests | 624abdb |

## Bilan personnel (trois à cinq lignes)

1. Un cas où l'IA s'est trompée, et comment vous l'avez repéré : à compléter avec un exemple réel après relecture et vérification des réponses proposées.
2. Une chose comprise grâce à elle : l'architecture sépare les routes, les contrôleurs, les repositories et les règles métier sans mélanger SQL et affichage.
3. Une règle (R1 à R15) que vous savez maintenant expliquer sans elle : R3 calcule les places occupées par `adultes + ceil(enfants/2)` ; R4 exige au moins un adulte et refuse plus de 30 nuits.

## Déclaration

- [ ] Ce journal est complet : tous les usages de l'IA qui ont influencé mon travail y figurent.
- [ ] Je peux expliquer l'ensemble du code livré.
