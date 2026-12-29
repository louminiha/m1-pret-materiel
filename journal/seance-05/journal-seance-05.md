# Journal de la séance 5 : Flight PHP

| | |
|---|---|
| **Numéro ETU** | ETU003224 |
| **Nom et prénom** | RAZANAKOTO Miharisoa Hasimanitriniaina |
| **Date** | 29/12/2026 |
| **Durée réelle** | |
| **Dépôt public** | https://github.com/louminiha/m1-pret-materiel.git |
| **Chemin de ce journal** | `journal/seance-05/journal-seance-05.md` |
| **Dernier commit** |`Refactor controllers to remove dependency on base Controller class, update routing to use Flight framework, and enhance input validation for IDs in PretController and EquipementController` |
| **Système et version de Composer et PHP** | `Windows 11 - PHP 8.2.12 - Composer version 2.9.2`  |

---

## 1. Avant de commencer (3 min)

Auto-évaluation de départ : cochez le niveau perçu, de 1 (jamais fait) à 4 (je pourrais l'enseigner).

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Utiliser Composer (`require`, `install`, `dump-autoload`) | ☐ | ☐ | ☒ | ☐ |
| Déclarer des routes avec contraintes | ☐ | ☐ | ☒ | ☐ |
| Lire et produire une requête et une réponse HTTP avec un framework | ☐ | ☐ | ☒ | ☐ |
| Lire le code source d'une bibliothèque | ☐ | ☒ | ☐ | ☐ |
| Comparer code maison et framework | ☐ | ☐ | ☒ | ☐ |

Rappelez les trois éléments de code écrits à la main que vous aviez notés à la fin de la séance 4. : 
  1. Le système de routage qui associe les URL aux contrôleurs et à leurs actions
  2. Le chargeur automatique des classes (autoload)
  3. La gestion des messages flash en session

---

## 2. Journal des étapes

| Heure | Partie | Actions réalisées | Difficulté rencontrée | Solution trouvée |
|---|---|---|---|---|
| | 1 | Configuration de l'autoload PSR-4 dans composer.json pour associer App\ au dossier app/, régénération du chargeur avec composer dump-autoload, suppression de app/autoload.php, remplacement des inclusions dans public/index.php, init.php et tests/modeles.php, puis exécution de php tests/modeles.php | Comprendre le fonctionnement de PSR-4 et adapter les chemins d'inclusion selon l'emplacement des fichiers | Configuration de psr-4 et utilisation de require __DIR__ . '/../vendor/autoload.php'; pour centraliser le chargement automatique des classes avec Composer |
| | 2 | Remplacement de l'ancien système de routage par les déclarations Flight::route(), configuration du point d'entrée avec Flight::start(), adaptation des contrôleurs pour utiliser les fonctions d'aide globales, récupération du paramètre de recherche avec Flight::request()->query, puis test des différentes routes (/, /equipements, /equipements/2, /equipements/abc) | Erreur HTTP 500 lors de l'accès aux routes, notamment à cause du type de l'identifiant : Flight transmettait les paramètres d'URL sous forme de chaînes alors que certaines méthodes exigeaient un entier | Diagnostic des erreurs, modification des méthodes detail() et retour() pour recevoir les identifiants sous forme de chaînes, validation avec filter_var() puis conversion en entier avant l'appel aux modèles |
| | 3 | | | |
| | 4 | | | |
| | 5 | | | |
| | 6 | | | |

### Questions posées par le TP

**Partie 1 : que contient `composer.lock` et pourquoi le versionne-t-on ? Quelle différence entre `composer install` et `composer update` ?**

> Réponse : Le fichier composer.lock contient la liste exacte des dépendances installées dans le projet, notamment : le nom des packages, leur version exacte, les informations sur leurs dépendances,les références permettant de retrouver les versions précises des packages, l'importance de versionner ce fichier reside dans le fait qu'on pourra travaillé exactement sur les mêmes versions des dépendances (donc on peut le tracer) si on decide de clowner le repo, ce qui permet de ne pas trop surcharger le depot du projet tout en sachant quelles sont les versions de dependances utilises, la difference entre `composer install` et `composer update` se situe notamment par le fait que `composer install` installe les dépendances définies dans composer.lock et `composer update` recherche les versions les plus récentes compatibles avec les contraintes de composer.json, ce qui siginifie notamment que le premier ne met normalement pas à jour les versions verrouillée et respecte les versions exactes du fichier lock et le second peut modifier les versions des dépendances et met à jour composer.lock

**Partie 2 : qui crée l'objet contrôleur : votre code ou Flight ? Que se passe-t-il si une méthode de contrôleur déclare un paramètre `int $id` ? Notez le message d'erreur exact et son explication.**

> Réponse : C'est Flight qui crée et instancie automatiquement l'objet contrôleur lorsqu'une route fait référence à une méthode de celui-ci. Si cette méthode déclare un paramètre int $id, une erreur TypeError peut se produire, car Flight transmet les paramètres d'URL sous forme de chaînes de caractères (par exemple "4") et non d'entiers. Le type reçu ne correspond donc pas au type strictement attendu par la méthode. Pour résoudre ce problème, il faut recevoir l'identifiant sous forme de chaîne (string $id), le valider avec filter_var($id, FILTER_VALIDATE_INT), puis le convertir en entier avant de l'utiliser

**Partie 4 : quelle conclusion tirez-vous du tableau de comparaison : fonctions prises en charge par le micro-framework, et éléments restant à votre charge ?**

> Réponse :

**Partie 5 : quelle différence de comportement avec votre routeur de la séance 4 ? Qu'apporte la lecture du code source par rapport à la documentation ?**

> Réponse :

---

## 3. Vérifications des routes avec Flight

| Test | Résultat observé | Conforme à l'attendu ? |
|---|---|---|
| `GET /` | | |
| `GET /equipements/2` | | |
| `GET /equipements/abc` | | |
| `GET /equipements/999` | | |
| `POST /prets/nouveau` avec des données invalides | | |
| `POST /prets/nouveau` avec des données valides (code de redirection) | | |
| `GET /prets/3/retour` (route déclarée en POST seulement) | | |
| `php tests/modeles.php` | | |

---

## 4. Expérience de la partie 5 : lire le code de Flight

- **Fichier et ligne où `@id:[0-9]+` devient une expression régulière** :
- **Code obtenu pour `GET /prets/3/retour` et endroit du code source qui le décide** :
- **Code de redirection par défaut de Flight, comparé à celui de la séance 4** :

---

## 5. Journal IA

Un bloc par échange. Si aucune IA n'est utilisée, écrivez « aucun usage » et passez à la section suivante.

### Échange n° 1

- **Partie / niveau** : Partie 2 · Niveau 1, guidé : première route Flight 
- **Essai seul avant le prompt (durée, résultat)** : J’ai essayé de comprendre et de corriger l’erreur HTTP 500 rencontrée lors de l’accès aux routes. Malgré plusieurs vérifications, je n’ai pas immédiatement identifié l’origine du problème
- **Prompt envoyé** : Qui crée l'objet contrôleur : votre code ou Flight ? Que se passe-t-il si une méthode de contrôleur déclare un paramètre int $id
- **Réponse retenue (résumé)** : Flight instancie automatiquement le contrôleur et lui transmet les paramètres de la route. Ces paramètres étant des chaînes de caractères, une méthode qui attend directement un entier peut provoquer une erreur TypeError
- **Réponse rejetée ou modifiée, avec la raison** : J’ai adapté la solution proposée à mon code en modifiant les méthodes detail() et retour() pour recevoir un string $id, puis vérifier sa validité avec filter_var() avant de le convertir en entier
- **Vérification effectuée (documentation, test, relecture du code)** : J’ai testé les routes /equipements/4 et /equipements/abc, puis exécuté php -l sur les contrôleurs pour vérifier leur syntaxe. La page de détail s’affiche correctement après la correction
- **Apprentissage (une phrase, avec vos mots)** : J’ai compris que les paramètres récupérés depuis une URL sont transmis sous forme de chaînes de caractères et qu’il faut donc les valider avant de les utiliser comme des entiers

### Échange n° 2

- **Partie / niveau** :
- **Essai seul avant le prompt (durée, résultat)** :
- **Prompt envoyé** :
- **Réponse retenue (résumé)** :
- **Réponse rejetée ou modifiée, avec la raison** :
- **Vérification effectuée (documentation, test, relecture du code)** :
- **Apprentissage (une phrase, avec vos mots)** :

*(Dupliquez le bloc autant de fois que nécessaire.)*

---

## 6. Erreurs et corrections

Message d'erreur copié exactement, avec le fichier et la ligne indiqués.

| Message d'erreur exact | Cause trouvée | Correction | Comment l'éviter |
|---|---|---|---|
| | | | |

---

## 7. Défi de niveau 3 (si réalisé)

- **Défi choisi** (A, B, C ou D) :
- **Démarche suivie** :
- **Résultat** (captures dans `journal/seance-05/captures/`) :
- **Limites constatées** :

---

## 8. Auto-évaluation finale (sans IA, de mémoire)

**1. Apport de Composer à un projet PHP**

> 

**2. Pourquoi versionner `composer.lock` mais pas `vendor/` ?**

> 

**3. Comment Flight associe-t-il une route à une méthode de contrôleur ?**

> 

**4. Un comportement de Flight qui a différé de votre routeur de la séance 4**

> 

**5. Deux éléments que Flight ne fournit pas et que l'application doit toujours écrire**

> 

**6. Une raison d'utiliser un micro-framework et une raison de s'en passer**

> 

---

## 9. Bilan

- **Une notion maintenant claire** :
- **Une notion encore floue** :
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) :
- **Part du travail assistée par l'IA** (estimation en %) :
- **Résultat de l'installation de Docker (pour la séance 6)** :
  1.
  2.
  3.
- **Question à poser en début de séance 6** :

### Niveau perçu après la séance

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Utiliser Composer (`require`, `install`, `dump-autoload`) | ☐ | ☐ | ☐ | ☐ |
| Déclarer des routes avec contraintes | ☐ | ☐ | ☐ | ☐ |
| Lire et produire une requête et une réponse HTTP avec un framework | ☐ | ☐ | ☐ | ☐ |
| Lire le code source d'une bibliothèque | ☐ | ☐ | ☐ | ☐ |
| Comparer code maison et framework | ☐ | ☐ | ☐ | ☐ |

---

## 10. Liste de contrôle avant rendu

- [ ] `composer install`, `php init.php`, `php tests/modeles.php` et `php -S localhost:8000 -t public` fonctionnent
- [ ] `composer.json` et `composer.lock` versionnés, `vendor/` ignoré
- [ ] Numéro ETU renseigné en tête de journal
- [ ] Journal placé dans `journal/seance-05/` du dépôt public
- [ ] Captures dans `journal/seance-05/captures/`
- [ ] Sources placées dans `seance-05/`, commits poussés
- [ ] Tag `seance-05` créé et poussé
