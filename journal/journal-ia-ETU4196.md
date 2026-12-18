# Journal d'usage de l'IA individuel

**Nom et prénom :** TOJO NY NANDRASANA Joe Armando
**Numéro étudiant :** ETU004196
**Binôme avec :** Duroc Miora (ETU004231)

## Règle

L'usage d'un assistant IA est **autorisé, à condition de le déclarer** dans ce journal. Vous restez responsable du code livré : vous devez pouvoir l'expliquer et le modifier en séance.

À déclarer : chaque échange qui a influencé le code, les jeux d'essai, la table de décision, les notes ou les réponses aux questions. Une ligne par échange important (pas par message). Si vous n'avez pas utilisé d'IA, écrivez-le en une phrase dans la section « Journal ».

## Mode d'emploi

Copiez ce modèle sous le nom `journal-ia-ETU` suivi de **votre** numéro, par exemple `journal/journal-ia-ETU1234.md`. Chaque personne du binôme tient son propre fichier. Validez-le et poussez-le avec le reste (`git push`) : il fait partie du dépôt public.

## Journal

| N° | Heure | Outil et modèle | Demande (résumé en une phrase) | Réponse : gardée, modifiée ou rejetée | Vos modifications | Vérification faite (jeu d'essai, relecture) | Hash du commit |
|---|---|---|---|---|---|---|---|
| 0 | *(exemple)* 11h10 | Assistant X, modèle Y | Condition de chevauchement de deux périodes | Modifiée | `<=` remplacé par `<` après le tableau à la main | Tableau de l'énoncé : 4 cas sur 4 | `a1b2c3d` |
| 1 | 18/12/2026, 14:30 | Claude Code, Claude Sonnet 5.5 | Coder la remise de longue durée R8 | Gardée (code écrit par l'IA dans `src/Remise.php`) | Aucune | Testée par l'IA : 6, 7, 13 et 14 nuits ; exemples B, F et G | `8f2a7e7` |
| 2 | 18/12/2026, 14:46 | Claude Code, Claude Sonnet 5.5 | Coder la remise de fidélité R9 | Gardée (code écrit par l'IA) | Aucune | Testée par l'IA sur les données de démonstration | `af13f31` |
| 3 | 18/12/2026, 14:48 | Claude Code, Claude Sonnet 5.5 | Coder le choix de la remise la plus forte R10 | Gardée (code écrit par l'IA) | Aucune | Testée par l'IA : exemples A à F et D2 | `c7ea24d` |
| 4 | 18/12/2026, 15:40 | Claude Code, Claude Sonnet 5.5 | Coder la taxe de séjour R11 | Gardée (code écrit par l'IA dans `src/TaxeSejour.php`) | Aucune | Testée par l'IA : exemples A, B, D, D2, F, G, H | `3cb0f55` |
| 5 | 18/12/2026, 15:41 | Claude Code, Claude Sonnet 5.5 | Coder l'acompte R12 | Gardée (code écrit par l'IA dans `src/Acompte.php`) | Aucune | Testée par l'IA : exemples du sujet et limite des 7 jours | `19b5423` |
| 6 | 18/12/2026, 15:43 | Claude Code, Claude Sonnet 5.5 | Fusionner les branches du niveau 2 dans `dev` | Gardée (fusion faite par l'IA) | Aucune | Testée par l'IA : syntaxe, sous-totaux, séjour minimal | `936844c` |
| 7 | 18/12/2026, 15:47 | Claude Code, Claude Sonnet 5.5 | Relire le code, corriger R7 et brancher R8 à R12 dans la page | Gardée (bug R7 signalé et contrôleur modifié par l'IA) | Aucune | Testée par l'IA : exemples A à H et D2, refus R2 et R7 ensemble | `d0b51ea` |

## Bilan personnel (trois à cinq lignes)

1. Un cas où l'IA s'est trompée, et comment vous l'avez repéré :
2. Une chose comprise grâce à elle :
3. Une règle (R1 à R15) que vous savez maintenant expliquer sans elle :

## Déclaration

- [ ] Ce journal est complet : tous les usages de l'IA qui ont influencé mon travail y figurent.
- [ ] Je peux expliquer l'ensemble du code livré.
