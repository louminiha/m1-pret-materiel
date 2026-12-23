# Journal de la séance 3 : point d'entrée unique et routage

| | |
|---|---|
| **Numéro ETU** | ETU003224 |
| **Nom et prénom** | RAZANAKOTO Miharisoa Hasimanitriniaina |
| **Date** | 23/12/2026 |
| **Durée réelle** | 2h 45 min |
| **Dépôt public** | https://github.com/louminiha/m1-pret-materiel.git |
| **Chemin de ce journal** | `journal/seance-03/journal-seance-03.md` |
| **Dernier commit** |`Complete and refine session 3 journal` |
| **Système et version de PHP** |`Windows 11 - PHP 8.4.29`   |

---

## 1. Avant de commencer (3 min)

Auto-évaluation de départ : cochez le niveau perçu, de 1 (jamais fait) à 4 (je pourrais l'enseigner).

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Lire une requête HTTP (méthode, chemin) | ☐ | ☐ | ☒ | ☐ |
| Écrire une expression régulière simple | ☐ | ☐ | ☒ | ☐ |
| Organiser du code en plusieurs fichiers | ☐ | ☐ | ☒ | ☐ |
| Utiliser les fonctions de mise en tampon (`ob_start`) | ☐ | ☒ | ☐ | ☐ |
| Notions de sécurité d'un serveur web | ☐ | ☐ | ☒ | ☐ |

Notez aussi, en trois lignes, les trois défauts de la séance 2 que vous avez repérés à la fin du TP précédent.
  1. Chaque page PHP mélange encore le SQL, le traitement POST/GET, les validations et le HTML. Cette organisation rend les fichiers plus longs et leurs responsabilités difficiles à tester séparément.
  2. Les requêtes préparées et les valeurs d'état comme `Disponible` et `Prêté` sont répétées dans plusieurs pages. Ces règles pourraient être centralisées dans des fonctions ou une petite couche d'accès aux données.
  3. Les en-têtes HTML, les scripts et les liens importants restent répétés ou codés en dur dans plusieurs fichiers. 
---

## 2. Journal des étapes

| Heure | Partie | Actions réalisées | Difficulté rencontrée | Solution trouvée |
|---|---|---|---|---|
| 08:45| 1 | Création du point d'entrée unique public/index.php, observation des informations de la requête HTTP, création de chemin_courant() dans src/helpers.php, centralisation des constantes dans src/config.php et déplacement de la connexion PDO vers src/db.php | Compréhension de la différence entre le chemin avec et sans slash final, ainsi que de la gestion d'une connexion PDO unique | Utilisation de rtrim() pour supprimer le slash final, de parse_url() pour isoler le chemin et de static $pdo pour réutiliser la même connexion. Configuration de public/ comme racine du serveur |
| 09:10 | 2 | Création de la table des routes dans src/routes.php, création du routeur repartir() dans src/router.php et ajout des actions provisoires dans src/actions.php. Test des routes / et /equipements, /equipements/3, /equipements/abc, /prets/nouveau | Erreur fatale Call to undefined function action_liste() lors de l'accès à /equipements, car le fichier contenant les actions n'était pas inclus | Ajout de require_once pour charger actions.php dans public/index.php. Vérification du fonctionnement des routes et distinction entre les erreurs 404 et 405 |
| 09:30 | 3.1 | 	Création des fonctions utilitaires dans src/helpers.php (e(), classe_etat(), url(), vue(), rediriger(), erreur()) | Compréhension du mécanisme de capture du contenu d'un gabarit et de son intégration dans la mise en page commune | Utilisation de extract(), ob_start() et ob_get_clean() pour récupérer le contenu dans $contenu avant de l'insérer dans layout.php |
| 10:10 | 3.2 | Création des six fonctions d'action dans src/actions.php et migration des traitements des pages vers ces fonctions | Séparation du traitement PHP et de l'affichage HTML |Déplacement des traitements dans les fonctions d'action et transmission des données aux gabarits |
| 10:23 | 3.3 | Création de templates/layout.php et des gabarits correspondant aux différentes pages. Migration des elements des pages de liste et de detail | Adaptation des liens et des variables à la nouvelle organisation des fichiers | Utilisation de url() pour construire les liens et de vue() pour afficher les pages dans la mise en page commune |
| 10:30 | 3.4 | Migration du formulaire de prêt et de son traitement, puis mise en place de la route POST pour le retour d'un prêt | Conservation des validations et réaffichage des valeurs saisies en cas d'erreur | Transmission des valeurs et des messages d'erreur au gabarit, puis redirection après une opération réussie |
| 10:40 | 3.5 | Centralisation de la gestion des erreurs HTTP et vérification des routes, notamment lorsque l'on essaie de voir un equipement qui n'existe pas | Gestion des erreurs 404 et affichage des messages dans la mise en page commune | affichage des messages dans la mise en page commune.	Utilisation de erreur($code, $message) pour définir le code HTTP et afficher templates/erreur.php |
| 10:45 | 3.6 | Modification de init.php pour utiliser le config et le db  et du dossier inc/. Vérification finale de l'application | | |
| 10:50 | 4 | Réalisation des tests du routeur avec curl.exe -i pour vérifier les méthodes HTTP, les routes dynamiques, les paramètres GET et les codes de réponse. Vérification des cas d'erreur (équipement inexistant, identifiant invalide et route non autorisée) | | |
| 11:15 | 5 | Réalisation de l'expérience d'exposition de la base de données SQLite en déplaçant temporairement data/pret.sqlite dans public/, puis test de son accès depuis le navigateur. Vérification de l'inaccessibilité des fichiers internes (src/, templates) lorsqu'ils sont situés en dehors de la racine publique. | Compréhension de la différence entre les fichiers accessibles directement depuis le navigateur et ceux protégés par leur emplacement en dehors de public/ | Constatation que les fichiers placés dans public/ peuvent être téléchargés directement, même sans déclaration dans les routes. Adoption de la règle consistant à réserver public/ aux seuls fichiers destinés à être exposés publiquement comme les fichiers js ou css |
| 11:30 | 6 (Defi B) | Mise en place d'un système de messages flash avec les sessions PHP pour afficher une confirmation après l'enregistrement d'un prêt ou le retour d'un équipement. Création des fonctions definir_message() et recuperer_message() dans src/helpers.php, puis affichage du message dans templates/layout.php | Erreur session_start(): Session cannot be started after headers have already been sent due au démarrage tardif de la session. Le message restait également visible à l'écran jusqu'à l'actualisation de la page | Déplacement de session_start() au début de public/index.php, avant toute sortie. Utilisation de unset() pour supprimer le message après sa récupération et ajout d'un JavaScript pour le faire disparaître automatiquement après 3 secondes |

### Questions posées par le TP

**Partie 1 : quelle différence de comportement entre `/equipements` et `/equipements/` avant et après `rtrim` ? Pourquoi `public/` est-il passé en racine du serveur plutôt que `seance-03/` ?**

> Réponse : Avant l'utilisation de rtrim, `/equipements` et `/equipements/` étaient considérés comme deux chemins différents, car le second contenait un / supplémentaire à la fin. Avec rtrim, ce slash final est supprimé, ce qui permet de traiter les deux URL de la même manière. `public` est passé en racine du serveur plutôt que `seance-03/` pour qu'il soit le point d'entrée accessible depuis le navigateur

**Partie 2 : que signifie l'opérateur `...` dans `$action(...)` ? Pourquoi distinguer 404 et 405 ? Quel est l'intérêt de convertir les paramètres en entiers à cet endroit ?**

> Réponse : L'opérateur `...` permet de décomposer un tableau en plusieurs arguments lors de l'appel d'une fonction. Dans $action(...array_map('intval', $trouve)), il permet donc de transmettre les paramètres trouvés dans l'URL à l'action. La différence entre 404 et 405 est que :
- 404 (Not Found) : aucune route ne correspond au chemin demandé.
- 405 (Method Not Allowed) : le chemin existe, mais la méthode HTTP utilisée (GET, POST...) n'est pas autorisée pour cette route. La conversion avec intval permet de transformer les paramètres récupérés depuis l'URL en entiers avant de les transmettre aux fonctions. Cela évite de manipuler directement des chaînes de caractères et garantit que les identifiants sont bien traités comme des nombres.

**Partie 3 : combien de fichiers PHP sont accessibles directement depuis le navigateur ? Que contenait chaque ancienne page que vous avez désormais écrit une seule fois ?**

> Réponse : actuellement seul le fichier index.php (dans le dossier /public) qui va être accessible depuis le navigateur, ca va servir de point d'entrée unique . Les anciennes pages repetaient la structure HTML, la navigation, les layouts et les scripts, maintenant ces elements sont tous dans layout.php, la connexion a la bdd et les fonctions d'affichage sont centralises dans src/db.php et src/helpers.php, tandis que les fonctions de traitement et de validation sont separes dans des gabarits dans src/actions.php

**Partie 5 : quelle règle d'architecture déduisez-vous pour les fichiers de configuration, les mots de passe et les bases de données ?**

> Réponse : Les fichiers sensibles, tels que les fichiers de configuration, les mots de passe et les bases de données, doivent être stockés en dehors du dossier public/ afin d'empêcher leur accès direct depuis le navigateur. Le dossier public/ doit uniquement contenir les fichiers destinés à être accessibles publiquement.

---

## 3. Tests du routeur (partie 4)

| Test | Résultat observé | Conforme à l'attendu ? |
|---|---|---|
| `GET /` | `code http : 200 - Content-type: text/html` | oui |
| `GET /equipements/` | `HTTP/1.1 200 OK - Content-type: text/html; charset=UTF-8` | oui |
| `GET /equipements/3?q=x` | `HTTP/1.1 200 OK - Content-type: text/html` | oui, le parametre q=x est ignoré et seul le parametre qu'on utilise est 3|
| `GET /equipements/999` | `HTTP/1.1 404 Not Found - Content-type: text/html` | oui, le produit est introuvable donc ca fait erreur 404 et ca affiche la page d'erreur |
| `GET /equipements/abc` | `HTTP/1.1 404 Not Found - Content-type: text/html` | oui, vu que ce n'est meme pas un identifiant ca affiche une erreur 404 (introuvable) |
| `POST /equipements` | `HTTP/1.1 405 Method Not Allowed` | oui, vu que l'endpoint qui pointe sur cet url est enregistré en tant que methode GET et non POST|
| `GET /prets/3/retour` | `HTTP/1.1 405 Method Not Allowed` |oui, vu que l'endpoint qui pointe sur cet url est enregistré en tant que methode GET et non POST |
| `POST /prets/3/retour` (prêt déjà rendu) | `HTTP/1.1 303 See Other - Location: /equipements/3` donc redirection après traitement du POST vers `/equipements/3` | oui vu que le retour a ete deja enregistre|
| `GET /index.php` | `HTTP/1.1 404 Not Found` | oui, c normal vu que la route n'a pas ete déclaré|

---

## 4. Expérience de la partie 5 : exposer la base

- **Adresse testée et code obtenu pour `/pret.sqlite` avec la base dans `public/`** : adresse introuvable, vu que de 1 on ne l'a pas declaré dans les routes et que de 2 le fichier est dans le dossier `data`
- **Codes obtenus pour `/src/db.php`, `/templates/layout.php`, `/data/pret.sqlite` avec la base remise dans `data/`** :  pour `/src/db.php` et `/templates/layout.php` les 2 affichent toutes erreur 404 vu que ici le dossier exposé est le dossier `public` donc rien à voir avec `src` et `templates` pour le `/data/pret.sqlite` : le fichier pret.sqlite a été téléchargé directement depuis le navigateur. 
- **Explication du risque** : Cela montre que les fichiers placés dans le dossier public/ sont accessibles publiquement. Cette organisation présente un risque de sécurité, car un utilisateur pourrait télécharger directement la base de données et accéder à son contenu.
- **Règle d'architecture retenue** : Le dossier public/ doit uniquement contenir les fichiers destinés à être accessibles depuis le navigateur, notamment le point d'entrée index.php, les fichiers CSS, JavaScript et les images. Les fichiers sensibles ou internes à l'application, comme la bdd, les fichiers de configuration, les fonctions PHP et les gabarits, doivent rester en dehors de ce dossier afin d'empecher leur accès direct depuis le navigateur.

---

## 5. Journal IA

Un bloc par échange. Si aucune IA n'est utilisée, écrivez « aucun usage » et passez à la section suivante.

### Échange n° 1

- **Partie / niveau** : Partie 2 · Niveau 1, guidé : le routeur
- **Essai seul avant le prompt (durée, résultat)** : Environ 5 minutes. J'ai testé la route /equipements, mais une erreur fatale est apparue : PHP ne trouvait pas la fonction action_liste()
- **Prompt envoyé** :Pourquoi ai-je une erreur Call to undefined function action_liste() alors que la route /equipements est bien reconnue
- **Réponse retenue (résumé)** : Le fichier actions.php contenant les fonctions provisoires n'était pas inclus dans public/index.php. Il fallait ajouter un require_once avant l'appel à repartir()
- **Réponse rejetée ou modifiée, avec la raison** : Aucune réponse rejetée. J'ai adapté le code proposé en fonction de l'organisation réelle de mon projet.
- **Vérification effectuée (documentation, test, relecture du code)** : Vérification de la présence de action_liste() dans src/actions.php, puis ajout de son inclusion et nouveau test de /equipements.
- **Apprentissage (une phrase, avec vos mots)** : Une fonction doit être déclarée et son fichier inclus avant de pouvoir être appelée ; reconnaître une route ne signifie pas que son action est automatiquement disponible.

### Échange n° 2

- **Partie / niveau** : Partie 3 – Niveau 2 (migration de l'application)
- **Essai seul avant le prompt (durée, résultat)** : Tentative de création de la fonction vue(), avec des difficultés concernant la capture du contenu et son intégration dans le layout
- **Prompt envoyé** : vue($gabarit, $donnees, $titre) exécute le gabarit avec les données reçues, capture son affichage, puis l'insère dans layout.php. Elle utilise extract, ob_start et ob_get_clean
- **Réponse retenue (résumé)** : Proposition d'une implémentation de vue() utilisant extract(), ob_start(), ob_get_clean() et require
- **Réponse rejetée ou modifiée, avec la raison** : Aucune
- **Vérification effectuée (documentation, test, relecture du code)** : Adaptation de la signature et du chemin des gabarits pour correspondre à l'organisation réelle du projet, relecture du code pour vérifier le rôle des fonctions et l'ordre d'exécution
- **Apprentissage (une phrase, avec vos mots)** : J'ai compris comment séparer le traitement PHP de l'affichage HTML et intégrer plusieurs gabarits dans une mise en page commune

*(Dupliquez le bloc autant de fois que nécessaire.)*

---

## 6. Erreurs et corrections

Message d'erreur copié exactement, avec le fichier et la ligne indiqués.

| Message d'erreur exact | Cause trouvée | Correction | Comment l'éviter |
|---|---|---|---|
|Warning: preg_match(): No ending delimiter '/' found in ...\src\router.php on line 9 | Les routes ont été écrites sous forme /equipements/{id}, mais le routeur attendait des motifs réguliers avec des délimiteurs (#...#) | Transformation automatique de {id} en ([0-9]+) et ajout des délimiteurs # lors de la construction du motif régulier | Vérifier que chaque expression régulière possède un délimiteur ouvrant et fermant |
| Warning: session_start(): Session cannot be started after headers have already been sent in ...\public\index.php on line 15 | session_start() a été placé après le chargement de routes.php, qui produisait déjà une sortie ou après un autre envoi de contenu | Déplacement de session_start() au tout début de public/index.php, immédiatement après <?php et avant les inclusions et tout affichage | Toujours démarrer la session avant toute sortie HTML ou PHP et vérifier l'absence d'espaces avant <?php

---

## 7. Défi de niveau 3 (si réalisé)

- **Défi choisi** (A, B, C ou D) : B : message de confirmation 
- **Démarche suivie** : 
> definition des 2 fonctions dans le `helpers.php` definir_message() pour initialiser la session et recuperer_message() pour recuperer le message pour ensuite detruire la session, on le met ensuite dans la vue du layout (après redirection) puis on utilise un code js afin de faire en sorte que le message s'efface apres 3 seconde
- **Résultat** (captures dans `journal/seance-03/captures/`) : Après l'enregistrement d'un prêt ou le retour d'un équipement, un message de confirmation s'affiche sur la page de destination. Il disparaît automatiquement après 3 secondes et ne réapparaît pas lors d'une nouvelle requête.
- **Limites constatées** : Le mécanisme nécessite une session PHP active et doit être exécuté avant tout envoi de contenu HTML. Le message est supprimé côté serveur dès sa récupération, mais sa disparition visuelle nécessite JavaScript. Sans JavaScript, il reste affiché jusqu'à l'actualisation ou au changement de page.

---

## 8. Auto-évaluation finale (sans IA, de mémoire)

**1. Définissez le point d'entrée unique et indiquez le problème de la séance 2 qu'il résout**

> Le point d'entrée unique est un seul fichier, ici public/index.php, par lequel passent toutes les requêtes de l'application. Il permet de centraliser le chargement des fichiers nécessaires et la gestion des routes. Il résout le problème de la séance 2 où chaque page PHP était accessible directement et gérait elle-même ses traitements, ce qui entraînait une duplication du code et rendait l'application plus difficile à maintenir.

**2. Pourquoi `public/` est-il le seul dossier exposé par le serveur ?**

> Le dossier public/ est le seul exposé par le serveur pour des raisons de sécurité. Il contient uniquement les fichiers qui doivent être accessibles depuis le navigateur, comme index.php, les fichiers CSS et js. Les autres dossiers restent en dehors de l'accès direct afin de protéger le code source, la configuration et la base de données, les mdp ou autres contre les accès non autorisés

**3. Que contient `$_SERVER['REQUEST_URI']` et comment isole-t-on le chemin ?**

> $_SERVER['REQUEST_URI'] contient l'URI demandée par le navigateur, c'est-à-dire le chemin de la page avec éventuellement ses paramètres GET (exemple : /equipements/detail?id=5). Pour isoler uniquement le chemin, on utilise parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH), ce qui permet de récupérer /equipements/detail sans les paramètres de l'URL

**4. Quelle différence entre une erreur 404 et une erreur 405 ?**

> 404 : page introuvable donc aucun chemin definit dans la route n'est associé à l'url demandé, et 405 : methode non autorisée, l'url est définit dans la route mais la méthode HTTP n'est pas valide

**5. Quel est le rôle de `ob_start()` et `ob_get_clean()` dans la fonction `vue()` ?**

> ob_start() démarre la mise en mémoire tampon de sortie : le HTML généré par le fichier de vue est stocké au lieu d'être affiché directement. ob_get_clean() récupère ce contenu sous forme de chaîne de caractères, puis vide et ferme le tampon. Cela permet à la fonction vue() de récupérer le HTML de la vue pour l'afficher au bon endroit dans le layout

**6. Deux défauts de l'organisation actuelle (fonctions globales, SQL dans les actions...)**

> 1. Les fonctions globales peuvent créer des conflits de noms et rendre le code difficile à organiser et à maintenir.
2. Le SQL directement dans les actions mélange la logique métier et l'accès aux données, ce qui rend le code moins réutilisable et plus difficile à tester.

---

## 9. Bilan

- **Une notion maintenant claire** : Le fonctionnement du routeur et la séparation entre les URL, les actions et les vues.
- **Une notion encore floue** :Le fonctionnement du tampon de sortie avec ob_start() et ob_get_clean()
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) :
- **Part du travail assistée par l'IA** (estimation en %) : 30 
- **Trois limites de mon code actuel (pour la séance 4)** :
  1. Les fonctions sont globales et peuvent entraîner des conflits de noms.
  2. Les requêtes SQL sont directement écrites dans les actions, ce qui mélange les responsabilités.
  3. La séparation entre la logique métier et l'accès aux données peut encore être améliorée.
- **Question à poser en début de séance 4** :Comment organiser le code pour mieux séparer les responsabilités entre les actions, les fonctions et l'accès à la base de données ?

### Niveau perçu après la séance

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Lire une requête HTTP (méthode, chemin) | ☐ | ☐ | ☐ | ☒ |
| Écrire une expression régulière simple | ☐ | ☐ | ☒ | ☐ |
| Organiser du code en plusieurs fichiers | ☐ | ☐ | ☐ | ☒ |
| Utiliser les fonctions de mise en tampon (`ob_start`) | ☐ | ☐ | ☒ | ☐ |
| Notions de sécurité d'un serveur web | ☐ | ☐ | ☒ | ☐ |

---

## 10. Liste de contrôle avant rendu

- [ ] `php init.php` recrée la base et `php -S localhost:8000 -t public` démarre l'application
- [ ] Aucun fichier PHP hors de `public/index.php` n'est accessible directement
- [ ] Numéro ETU renseigné en tête de journal
- [ ] Journal placé dans `journal/seance-03/` du dépôt public
- [ ] Captures dans `journal/seance-03/captures/`
- [ ] Sources placées dans `seance-03/`, commits poussés
- [ ] Tag `seance-03` créé et poussé
