# Journal de la séance 5 : Flight PHP

| | |
|---|---|
| **Numéro ETU** | ETU003224 |
| **Nom et prénom** | RAZANAKOTO Miharisoa Hasimanitriniaina |
| **Date** | 29/12/2026 |
| **Durée réelle** | 3h |
| **Dépôt public** | https://github.com/louminiha/m1-pret-materiel.git |
| **Chemin de ce journal** | `journal/seance-05/journal-seance-05.md` |
| **Dernier commit** |`Add API response images and update journal with session details` |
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
| 10:00 | 1 | Configuration de l'autoload PSR-4 dans composer.json pour associer App\ au dossier app/, régénération du chargeur avec composer dump-autoload, suppression de app/autoload.php, remplacement des inclusions dans public/index.php, init.php et tests/modeles.php, puis exécution de php tests/modeles.php | Comprendre le fonctionnement de PSR-4 et adapter les chemins d'inclusion selon l'emplacement des fichiers | Configuration de psr-4 et utilisation de require __DIR__ . '/../vendor/autoload.php'; pour centraliser le chargement automatique des classes avec Composer |
| 10h40 | 2 | Remplacement de l'ancien système de routage par les déclarations Flight::route(), configuration du point d'entrée avec Flight::start(), adaptation des contrôleurs pour utiliser les fonctions d'aide globales, récupération du paramètre de recherche avec Flight::request()->query, puis test des différentes routes (/, /equipements, /equipements/2, /equipements/abc) | Erreur HTTP 500 lors de l'accès aux routes, notamment à cause du type de l'identifiant : Flight transmettait les paramètres d'URL sous forme de chaînes alors que certaines méthodes exigeaient un entier | Diagnostic des erreurs, modification des méthodes detail() et retour() pour recevoir les identifiants sous forme de chaînes, validation avec filter_var() puis conversion en entier avant l'appel aux modèles |
| 11h20 | 3 | Migration des contrôleurs vers l'objet Flight::request() (propriétés query et data), rendu via Flight::render() et le helper afficher(), navigation basée sur request()->url, gestion notFound et redirections Flight | Des appels hérités de l'ancien contrôleur et des superglobales restaient dans la migration ; le helper de rendu avait deux noms | Utilisation des fonctions afficher(), erreur() et rediriger() ; mapping notFound centralisé dans config/routes.php ; tests/modeles.php charge maintenant vendor/autoload.php |
| 12h00 | 4 | Completer le tableau comparatif entre le routeur développé à la séance 4 et Flight. Comparaison de la lecture des méthodes et chemins, de la correspondance des routes, des paramètres, des requêtes GET/POST, du rendu des vues, des erreurs HTTP, des redirections et du chargement des classes | dentifier les fonctionnalités désormais prises en charge par Flight et distinguer celles qui étaient auparavant gérées manuellement | Comparaison des deux implémentations en s'appuyant sur le code réalisé précédemment et les nouvelles fonctionnalités de Flight. Estimation des lignes de code supprimées grâce à l'utilisation du micro-framework |
| 12h15 | 5 | Lecture des fichiers Router.php et Route.php dans vendor/flightphp/core/flight/net/. Analyse de la transformation des paramètres @id:[0-9]+ en expressions régulières. Tests avec curl -i pour observer le comportement d'une requête GET sur une route déclarée uniquement en POST et analyse du code HTTP de redirection | Comprendre certains comportements internes de Flight qui ne sont pas directement visibles lors de l'utilisation de ses méthodes | Lecture du code source de Flight pour retrouver les mécanismes de correspondance des routes et de génération des réponses HTTP, puis comparaison avec les résultats des tests |
| 12h35 | 6 | Réalisation du défi A : ajout des routes GET /api/equipements et GET /api/equipements/@id pour exposer les équipements au format JSON avec Flight::json(). Gestion du cas où un équipement n'existe pas avec une réponse HTTP 404 et un message JSON explicatif | Comprendre comment retourner des réponses JSON avec Flight (resaka syntaxe) et gérer correctement les codes HTTP selon le résultat de la recherche | Utilisation de Flight::json() pour générer les réponses JSON et définition du code HTTP 404 lorsqu'un identifiant ne correspond à aucun équipement |

### Questions posées par le TP

**Partie 1 : que contient `composer.lock` et pourquoi le versionne-t-on ? Quelle différence entre `composer install` et `composer update` ?**

> Réponse : Le fichier composer.lock contient la liste exacte des dépendances installées dans le projet, notamment : le nom des packages, leur version exacte, les informations sur leurs dépendances,les références permettant de retrouver les versions précises des packages, l'importance de versionner ce fichier reside dans le fait qu'on pourra travaillé exactement sur les mêmes versions des dépendances (donc on peut le tracer) si on decide de clowner le repo, ce qui permet de ne pas trop surcharger le depot du projet tout en sachant quelles sont les versions de dependances utilises, la difference entre `composer install` et `composer update` se situe notamment par le fait que `composer install` installe les dépendances définies dans composer.lock et `composer update` recherche les versions les plus récentes compatibles avec les contraintes de composer.json, ce qui siginifie notamment que le premier ne met normalement pas à jour les versions verrouillée et respecte les versions exactes du fichier lock et le second peut modifier les versions des dépendances et met à jour composer.lock

**Partie 2 : qui crée l'objet contrôleur : votre code ou Flight ? Que se passe-t-il si une méthode de contrôleur déclare un paramètre `int $id` ? Notez le message d'erreur exact et son explication.**

> Réponse : C'est Flight qui crée et instancie automatiquement l'objet contrôleur lorsqu'une route fait référence à une méthode de celui-ci. Si cette méthode déclare un paramètre int $id, une erreur TypeError peut se produire, car Flight transmet les paramètres d'URL sous forme de chaînes de caractères (par exemple "4") et non d'entiers. Le type reçu ne correspond donc pas au type strictement attendu par la méthode. Pour résoudre ce problème, il faut recevoir l'identifiant sous forme de chaîne (string $id), le valider avec filter_var($id, FILTER_VALIDATE_INT), puis le convertir en entier avant de l'utiliser

**Partie 4 · Niveau 2 : tableau de comparaison (15 min)**

| Fonction | Séance 4 (code écrit par vous) | Séance 5 (Flight) | Lignes de code supprimées (estimation) |
|---|---|---|---:|
| Lecture de la méthode et du chemin | `App\Core\Request` lit `REQUEST_METHOD` et extrait le chemin de `REQUEST_URI` | `Flight::request()->method` et `Flight::request()->url` | ~15 |
| Correspondance des routes | `App\Core\Router` parcourt le tableau, construit les motifs et teste l'URL | `Flight::route()` déclare les routes ; le routeur Flight les fait correspondre | ~30 |
| Paramètres d'URL | Le routeur récupère les captures et les convertit | Flight fournit les valeurs comme chaînes ; le contrôleur valide puis convertit avec `filter_var()` | ~5 |
| Lecture de GET et POST | `App\Core\Request::get()` et `post()` lisent les valeurs | `Flight::request()->query` et `Flight::request()->data` | ~10 |
| Rendu des vues | Le helper utilise `extract()`, `ob_start()` et `require` pour rendre la vue et le layout | `Flight::render()` place le contenu dans `contenu`, puis rend `layout.php` | ~5 |
| Réponses 404 et 405 | Le routeur maison distingue un chemin inconnu d'une méthode interdite | `Flight::map('notFound', ...)` personnalise le 404 ; Flight gère le 405 | ~15 |
| Redirection | `header('Location: ...', true, 303)` puis `exit` | `Flight::redirect()` (303 par défaut) | ~2 |
| Chargement des classes | Chargeur PSR-4 écrit à la main dans `app/autoload.php` | Autoload PSR-4 de Composer, chargé par `vendor/autoload.php` | ~10 |

> Les nombres sont des estimations des lignes d'infrastructure remplacées, et non un décompte automatique du diff.

> **Conclusion :** Flight prend en charge le routage, la lecture de la requête, le rendu des vues, les réponses 404/405 et les redirections. L'application doit toujours écrire ses contrôleurs, modèles et requêtes SQL, validations, gabarits et règles de gestion. Le micro-framework réduit le code d'infrastructure, mais ne remplace pas le code propre à l'application.


**Partie 5 : quelle différence de comportement avec votre routeur de la séance 4 ? Qu'apporte la lecture du code source par rapport à la documentation ?**

> Réponse : Flight renvoie 405 lorsqu'une URL correspond à une route déclarée avec une autre méthode HTTP ; le routeur de la séance 4 avait également une branche explicite 405 pour un chemin connu. Flight transmet les identifiants comme chaînes, il faut donc les convertir dans le contrôleur. La documentation explique l'usage de l'API ; le code source permet de confirmer précisément comment la contrainte devient une expression régulière et comment Flight choisit entre 404 et 405.

---

## 3. Vérifications des routes avec Flight

| Test | Résultat observé | Conforme à l'attendu ? |
|---|---|---|
| `GET /` | code HTTP 200 | oui |
| `GET /equipements/2` | code HTTP 200 | oui |
| `GET /equipements/abc` | erreur 404 | oui |
| `GET /equipements/999` | erreur 404 | oui |
| `POST /prets/nouveau` avec des données invalides | renvoi l'erreur et l'affiche sur le formulaire | oui |
| `POST /prets/nouveau` avec des données valides (code de redirection) | code de redirection 303, redirige vers le detail de l'equipement | oui |
| `GET /prets/3/retour` (route déclarée en POST seulement) | HTTP/1.1 405 Method Not Allowed | oui |
| `php tests/modeles.php` | tous les test passent avec OK | oui |

---

## 4. Expérience de la partie 5 : lire le code de Flight

- **Fichier et ligne où `@id:[0-9]+` devient une expression régulière** : `vendor/flightphp/core/flight/net/Route.php`, lignes 151-160. `Route::matchUrl()` repère `@nom:contrainte` avec `preg_replace_callback()` et construit un groupe nommé contenant la contrainte.
- **Code obtenu pour `GET /prets/3/retour` et endroit du code source qui le décide** : 405 Method Not Allowed. `Engine::_start()` distingue une URL reconnue avec une mauvaise méthode (ligne 702), puis appelle `_methodNotFound()` ; cette méthode envoie le code 405 (lignes 912-922).
- **Code de redirection par défaut de Flight, comparé à celui de la séance 4** : 303. `Engine::_redirect()` déclare `$code = 303` par défaut (ligne 928). Le helper de la séance 4 envoyait également une redirection 303.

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

- **Partie / niveau** : Partie 3 · Niveau 2, semi-guidé : migration des contrôleurs et des vues
- **Essai seul avant le prompt (durée, résultat)** : Le contrôleur de prêt et le contrôleur d'équipement avaient commencé à utiliser Flight, mais certains appels hérités (`$this->vue`, `$this->requete`, `$this->erreur`) ne correspondaient plus à leur structure sans classe de base.
- **Prompt envoyé** : « [PretController.php] tu peux corriger ? » puis demande de vérifier le cahier des charges de migration et de compléter le journal.
- **Réponse retenue (résumé)** : Lire les données avec `Flight::request()->query` et `->data`, utiliser les helpers d'affichage/redirection, rendre les vues avec Flight et obtenir le chemin de navigation depuis l'objet request.
- **Réponse rejetée ou modifiée, avec la raison** : J'ai précisé que les contrôleurs ne devaient ni recevoir `Request()` ni hériter de `Controller`; les routes utilisent donc des contrôleurs autonomes.
- **Vérification effectuée (documentation, test, relecture du code)** : Relecture des contrôleurs, helpers, routes et du code Flight. La recherche statique ne trouve plus de lecture de `$_GET`, `$_POST` ou `$_SERVER` dans les contrôleurs. Les tests PHP et les requêtes HTTP n'ont pas été relancés pendant cette vérification.
- **Apprentissage (une phrase, avec vos mots)** : Flight fournit l'objet de requête et le rendu, mais les helpers de l'application doivent toujours organiser les données et le layout.


*(Dupliquez le bloc autant de fois que nécessaire.)*

---

## 6. Erreurs et corrections

Message d'erreur copié exactement, avec le fichier et la ligne indiqués.

| Message d'erreur exact | Cause trouvée | Correction | Comment l'éviter |
|---|---|---|---|
| `App\Core\Controller::__construct(): Argument #1 ($requete) must be of type App\Core\Request, flight\Engine given, called in D:\S7\m1-pret-materiel\seance-05\vendor\flightphp\core\flight\core\Dispatcher.php on line 341 (0)` | Flight instancie le contrôleur et lui passe son moteur ; l'ancien constructeur attendait un `App\Core\Request` | Contrôleurs autonomes et lecture via `Flight::request()` | Respecter le mode d'instanciation des contrôleurs par Flight |
| `App\Controllers\EquipementController::detail(): Argument #1 ($id) must be of type int, string given, called in D:\S7\m1-pret-materiel\seance-05\vendor\flightphp\core\flight\core\Dispatcher.php on line 344 (0)` | Les paramètres d'URL sont transmis sous forme de chaînes | Recevoir `string $id`, le valider avec `filter_var()` puis le transmettre comme entier au modèle | Convertir et valider à la frontière contrôleur/modèle |

---

## 7. Défi de niveau 3 (si réalisé)

- **Défi choisi** (A, B, C ou D) : A
- **Démarche suivie** : implementation de la methode qui retoune une reponse json pour les endpoints respectifs `/api/equipements` et `/api/equipements/@id:[0-9]+`, utilisation de `Flight::json` et mapping de ces methodes + endpoints dans `routes.php`
- **Résultat** (captures dans `journal/seance-05/captures/`) : dans le dossier captures, pour afficher les resultats respectifs cote navigateur 
- **Limites constatées** :

---

## 8. Auto-évaluation finale (sans IA, de mémoire)

**1. Apport de Composer à un projet PHP**

> Composer permet de gérer les dépendances du projet, d'installer les bibliothèques externes et de charger automatiquement les classes grâce à l'autoloading

**2. Pourquoi versionner `composer.lock` mais pas `vendor/` ?**

> composer.lock garantit que les mêmes versions des dépendances seront installées sur les différents environnements. Le dossier vendor/ n'est pas versionné, car il peut être recréé avec composer install (en plus il est tres lourd)

**3. Comment Flight associe-t-il une route à une méthode de contrôleur ?**

> Flight compare l'URL et la méthode HTTP de la requête avec les routes déclarées. Lorsqu'une route correspond, il exécute la méthode du contrôleur associée, en lui transmettant éventuellement les paramètres de l'URL

**4. Un comportement de Flight qui a différé de votre routeur de la séance 4**

> Contrairement à mon routeur de la séance 4, où je devais parcourir les routes et vérifier manuellement les correspondances, Flight prend directement en charge cette association. Il gère également les paramètres des routes

**5. Deux éléments que Flight ne fournit pas et que l'application doit toujours écrire**

> Flight ne fournit pas la logique métier de l'application ni les modèles permettant d'accéder aux données. Je dois toujours développer ces éléments, notamment les opérations sur les équipements et les prêts 

**6. Une raison d'utiliser un micro-framework et une raison de s'en passer**

> Un micro-framework comme Flight permet de gagner du temps en simplifiant la gestion des routes et des requêtes, tout en restant léger. En revanche, il peut être préférable de s'en passer pour un petit projet très simple ou pour apprendre à comprendre et construire soi-même le fonctionnement d'un routeur MVC

---

## 9. Bilan

- **Une notion maintenant claire** : Le rôle de Composer dans la gestion des dépendances d'un projet PHP. Je comprends également l'intérêt du fichier composer.lock pour conserver les mêmes versions des dépendances lors de l'installation du projet dans un autre environnement
- **Une notion encore floue** : Le fonctionnement interne de Flight, notamment la manière dont il associe les routes aux méthodes des contrôleurs et gère les paramètres transmis dans les URL
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) :  
- **Part du travail assistée par l'IA** (estimation en %) :35
- **Résultat de l'installation de Docker (pour la séance 6)** :
  1.Docker Desktop téléchargé et installé
  2.Docker Desktop démarre correctement
  3. Vérification de l'installation avec docker --version : Docker version 28.3.3, build 980b856
- **Question à poser en début de séance 6** : Quelle est la différence entre une image Docker et un conteneur, et comment les utiliser pour exécuter notre application PHP avec ses dépendances sans devoir configurer manuellement l'environnement sur chaque machine ?

### Niveau perçu après la séance

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Utiliser Composer (`require`, `install`, `dump-autoload`) | ☐ | ☐ | ☐ | ☒ |
| Déclarer des routes avec contraintes | ☐ | ☐ | ☐ | ☒ |
| Lire et produire une requête et une réponse HTTP avec un framework | ☐ | ☐ | ☐ | ☒ |
| Lire le code source d'une bibliothèque | ☐ | ☐ | ☐ | ☒ |
| Comparer code maison et framework | ☐ | ☐ | ☐ | ☒ |

---

## 10. Liste de contrôle avant rendu

- [ ] `composer install`, `php init.php`, `php tests/modeles.php` et `php -S localhost:8000 -t public` fonctionnent
- [ ] `composer.json` et `composer.lock` versionnés, `vendor/` ignoré
- [ ] Numéro ETU renseigné en tête de journal
- [ ] Journal placé dans `journal/seance-05/` du dépôt public
- [ ] Captures dans `journal/seance-05/captures/`
- [ ] Sources placées dans `seance-05/`, commits poussés
- [ ] Tag `seance-05` créé et poussé
