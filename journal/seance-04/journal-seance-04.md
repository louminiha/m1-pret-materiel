# Journal de la séance 4 : MVC fait maison

| | |
|---|---|
| **Numéro ETU** | ETU003224 |
| **Nom et prénom** | RAZANAKOTO Miharisoa Hasimanitriniaina |
| **Date** | 28/12/2026 |
| **Durée réelle** | 2h 45 min |
| **Dépôt public** | https://github.com/louminiha/m1-pret-materiel.git |
| **Chemin de ce journal** | `journal/seance-04/journal-seance-04.md` |
| **Dernier commit** |`Add functionality to display overdue loans and update navigation` |
| **Système et version de PHP** |`Windows 11 - PHP 8.4.29`   |

---

## 1. Avant de commencer (3 min)

Auto-évaluation de départ : cochez le niveau perçu, de 1 (jamais fait) à 4 (je pourrais l'enseigner).

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Écrire une classe PHP (méthodes, propriétés, `static`) | ☐ | ☐ | ☒ | ☐ |
| Utiliser les espaces de noms et le chargement automatique | ☐ | ☒ | ☐ | ☐ |
| Séparer modèle, vue et contrôleur | ☐ | ☐ | ☐ | ☒ |
| Écrire un test automatisé simple | ☐ | ☐ | ☒ | ☐ |
| Expliquer une règle de dépendance entre couches | ☐ | ☐ | ☐ | ☒ |

Notez aussi lesquelles des trois limites de la séance 3 la séance 4 doit traiter.

---

## 2. Journal des étapes

| Heure | Partie | Actions réalisées | Difficulté rencontrée | Solution trouvée |
|---|---|---|---|---|
| 18h08 | 1 |Création de la classe Database pour centraliser la connexion à la base SQLite. Mise en place de la propriété statique $pdo pour réutiliser une seule connexion. Création du modèle Equipement avec des méthodes statiques pour récupérer les données depuis la base (trouver(), tous(), disponibles(), etc..) | Compréhension de l'utilisation de static, notamment la différence entre une propriété statique et une propriété d'instance, ainsi que l'utilisation de self:: | Compréhension du fait qu'une méthode statique appartient à la classe et peut être appelée sans créer d'objet. Utilisation de self:: pour accéder aux propriétés et méthodes statiques de la classe |
| 18h20 | 2 | Mise en place du chargement automatique des classes avec l'autoloader. Configuration des espaces de noms et vérification de la correspondance entre les noms des classes et l'organisation des fichiers. Test du chargement automatique en utilisant le modèle Equipement depuis un script temporaire essai.php | Compréhension du fonctionnement de l'autoloader et du lien entre le namespace, le nom de la classe et le chemin du fichier | Vérification de la configuration de l'autoload et respect de la correspondance entre les espaces de noms, les dossiers et les noms des fichiers |
| 18h32 | 3.1 | Création de la classe Request pour centraliser la récupération et le nettoyage des données des requêtes HTTP. Création de la classe de base Controller avec les méthodes communes vue(), rediriger() et erreur() | Compréhension du rôle de la classe Request et de l'intérêt de regrouper les fonctionnalités communes dans un contrôleur de base | Utilisation de l'héritage pour permettre aux contrôleurs spécialisés de réutiliser les méthodes de Controller et centralisation de la lecture des paramètres HTTP dans Request |
| 18h47 | 3.2 | Création du Router pour associer les méthodes HTTP et les chemins aux actions des contrôleurs. Mise en place des routes dynamiques avec {id} et gestion des erreurs 404 et 405 | Erreur de type lors de l'appel de repartir() dans index.php, car les arguments transmis ne correspondaient pas à la signature de la méthode. Difficulté à comprendre la gestion des paramètres capturés et l'instanciation des contrôleurs | Vérification de la signature de repartir() et adaptation de son appel pour transmettre la méthode HTTP, le chemin et la table des routes |
| 19h07 | 3.3 | Création des contrôleurs AccueilController, EquipementController et PretController. Déplacement de la logique de traitement des requêtes vers les contrôleurs et utilisation des modèles pour accéder aux données | | |
| 19h25 | 3.4 | Déplacement des vues dans app/Views/ et adaptation des chemins d'inclusion. Vérification des routes et comparaison du comportement avec celui de la séance 3 | | |
| 19h37 | 4 | Écriture de `tests/modeles.php` pour tester les modèles sans navigateur, sur une base SQLite temporaire créée à partir de `schema.sql`. Ajout de vérifications pour la recherche et la récupération des équipements, leur disponibilité, la validation d'un prêt, son enregistrement et son retour. | La base temporaire restait verrouillée au moment de sa suppression sous Windows | Fermeture du curseur PDO et libération des objets liés à la connexion avant de supprimer le fichier SQLite temporaire |
| 20h02 | 5 | Ajout de la durée maximale de 14 jours dans la validation du modèle `Pret`. Audit des dépendances avec les trois recherches demandées dans les contrôleurs, les vues et les modèles. | Il fallait distinguer une règle métier des traitements HTTP et de l'affichage, et vérifier les couches demandées sans confondre les chemins des vues. | La règle est dans `app/Models/Pret.php`. Les trois recherches ne trouvent aucune occurrence interdite dans leurs répertoires cibles. |
| 20h20 | 6 | Ajout de la liste des prêts en retard avec la méthode `Pret::enRetard()`, la route `GET /prets/retards`, l'action du contrôleur et une vue avec lien dans la navigation | |  |

### Questions posées par le TP

**Partie 1 : que signifie `static` devant une méthode ? Pourquoi la connexion est-elle conservée dans une propriété statique ? Quelle différence entre `self::` et `$this->` ?**

> Réponse : static signifie que la méthode ne change pas, donc ce que retourne la fonction n'est pas générique/variable, donc on n'a pas besoin de créer une instance propre pour appeler la fonction, c'est pour cela qu'on conserve la connexion dans une propriété statique, puisque la fonction qui va se connecter à la bdd ne va pas varier, elle reste la même pour chaque tentative de connexion à la base. La difference entre `self::` et `$this->`: `self::` c'est pour aux propriétés et méthodes statiques, qui ne changent pas, `$this->` c'est pour les variables generiques, qui peuvent changer en fonction de l'instance de l'objet qu'on a defini 

**Partie 2 : quand PHP appelle-t-il la fonction du chargeur ? Que se passe-t-il si le nom du fichier ne correspond pas au nom de la classe ?**

> Réponse : PHP appelle automatiquement la fonction du chargeur lorsqu'il rencontre une classe qui n'a pas encore été déclarée ou chargée. Le chargeur recherche alors le fichier correspondant au nom de la classe pour l'inclure automatiquement. Si le nom du fichier ne correspond pas au nom de la classe ou au chemin attendu par l'autoload, PHP ne trouvera pas le fichier et la classe ne pourra pas être chargée. Cela provoquera généralement une erreur indiquant que la classe est introuvable (Class not found)

**Partie 3 : pourquoi la méthode `erreur()` du contrôleur de base est-elle publique ? Que gagne-t-on à regrouper la validation dans le modèle ?**

> Réponse : La méthode `erreur()` du contrôleur de base est publique afin qu' elle puisse être appelée depuis n'importe quelle partie de l'application. Regrouper la validation dans le modèle évite de répéter les mêmes vérifications dans plusieurs contrôleurs

**Partie 4 : quelles parties de l'application restent impossibles à tester ainsi, et pourquoi ?**

> Réponse : Ce script teste les modèles et leurs échanges avec la base, mais pas le parcours HTTP complet. Il ne vérifie donc pas que le routeur associe correctement une adresse et une méthode à un contrôleur, ni les codes HTTP, les redirections ou les messages de session. Il ne vérifie pas non plus le rendu des vues et les interactions dans le navigateur. Ces comportements dépendent de la requête web et de la réponse envoyée au client ; il faut des tests d'intégration HTTP ou des tests dans un navigateur pour les couvrir.

**Partie 5 : combien de fichiers la règle des 14 jours a-t-elle demandé de modifier, et lesquels ? Comment se compare l'effort avec celui de la séance 2 ?**

> Réponse : Dans la séance 4, la règle a demandé de modifier un seul fichier : `seance-04/app/Models/Pret.php`, où se trouve la validation métier. Dans la séance 2, la validation et le traitement du formulaire sont réunis dans `seance-02/formulaire.php` ; la même règle aurait donc aussi demandé de modifier un seul fichier. Le nombre de fichiers est identique, mais en MVC la règle est isolée dans le modèle au lieu d'être mêlée au traitement de la requête et à l'affichage.

---

## 3. Résultats de `php tests/modeles.php` et audit des dépendances (partie 5)

| Test | Résultat observé | Conforme à l'attendu ? |
|---|---|---|
| Nombre de vérifications écrites et nombre réussies | 10 vérifications écrites réussi | oui |
| `grep -rn "Database" app/Controllers app/Views` | Aucune correspondance dans les dossiers concernes | Oui |
| `grep -rnE "echo|<html|<div" app/Models` | Aucune correspondance, il n'y a pas de HTML ou d'affichage dans les modèles | Oui |
| `grep -rnE "\$_GET|\$_POST" app/Models app/Views` | Aucune correspondance, il n'y a pas de $_GET ou $_POST dans les modèles et les vues | Oui |
| Routes de la séance 3 conservées (codes 200, 404, 405, 302) | toutes les routages sont conformes aux precedents | oui |

---

## 4. Expérience A de la partie 5 : modifier une règle de gestion

- **Règle ajoutée (durée maximale de 14 jours) et fichiers modifiés** : Un prêt dont la date de retour prévue dépasse de plus de 14 jours la date de sortie est refusé. Un fichier modifié pour la règle : `seance-04/app/Models/Pret.php`.
- **Même modification dans la séance 2 : fichiers concernés** : `seance-02/formulaire.php`, qui regroupe la lecture du formulaire, sa validation, les requêtes SQL et l'affichage.
- **Conclusion sur la séparation des responsabilités** : Le nombre de fichiers à modifier reste ici un fichier dans les deux versions, mais le MVC place la règle dans le modèle. Elle est ainsi séparée du contrôleur et de la vue, et plus facile à localiser et à tester indépendamment.

---

## 5. Journal IA

Un bloc par échange. Si aucune IA n'est utilisée, écrivez « aucun usage » et passez à la section suivante.

### Échange n° 1

- **Partie / niveau** : Partie 3 – Niveau 2, semi-guidé : contrôleurs et routeur
- **Essai seul avant le prompt (durée, résultat)** : J'ai remarqué que le routeur appelait directement `erreur()` et que ca fonctionnait sans namespace
- **Prompt envoyé** : Comment le contrôleur peut-il accéder aux helpers ? 
- **Réponse retenue (résumé)** : Les fonctions déclarées dans un fichier inclus sont accessibles globalement. Depuis un namespace, PHP recherche d'abord une fonction dans le namespace courant, puis dans l'espace global si elle n'existe pas. Le préfixe `\` permet de désigner directement une fonction globale.
- **Réponse rejetée ou modifiée, avec la raison** : Aucune réponse rejetée.
- **Vérification effectuée (documentation, test, relecture du code)** : Comparaison des appels `\vue()` dans `Controller.php` et `erreur()` dans `Router.php`.
- **Apprentissage (une phrase, avec vos mots)** : Le namespace permet d'organiser les classes et les fonctions, mais PHP possède une règle de recherche particulière pour les fonctions qui permet de retrouver automatiquement une fonction globale.

### Échange n° 2

- **Partie / niveau** : Partie 3 – Niveau 2, semi-guidé : contrôleurs et routeur
- **Essai seul avant le prompt (durée, résultat)** : J'ai essayé de corriger l'appel de `repartir()` dans `index.php`, puis de stocker le contrôleur dans un attribut du routeur pour pouvoir utiliser sa méthode `erreur()`.
- **Prompt envoyé** : Pourquoi l'attribut `$this->controleur` provoque-t-il une erreur alors qu'une variable `$controleur` est déjà créée ? Peut-on initialiser le contrôleur dans un constructeur ?
- **Réponse retenue (résumé)** : Une variable locale et un attribut d'objet sont deux éléments différents. Un attribut typé doit être initialisé avant d'être utilisé. Un constructeur permet d'initialiser les attributs, mais il faut également tenir compte du type de contrôleur créé et de la visibilité de ses méthodes.
- **Réponse rejetée ou modifiée, avec la raison** : La première proposition consistant à instancier directement `Controller` dans le constructeur n'était pas adaptée à mon architecture : la méthode `erreur()` est `protected` et ne peut donc pas être appelée directement depuis le routeur. J'ai retenu qu'il était préférable de conserver le helper global pour gérer les erreurs du routage.
- **Vérification effectuée (documentation, test, relecture du code)** : Relecture de `Router.php` et `Controller.php`, notamment de la déclaration de l'attribut et de la méthode `erreur()`.
- **Apprentissage (une phrase, avec vos mots)** : Un constructeur permet d'initialiser les attributs d'une classe, mais il faut aussi respecter les relations entre les classes et les règles de visibilité.

### Échange n° 3

- **Partie / niveau** : Partie 4 – Niveau 2, tests des modèles sans navigateur
- **Essai seul avant le prompt (durée, résultat)** : Le test de retour affichait `OK`, mais le script terminait quand même en échec avec un avertissement `unlink(...): Resource temporarily unavailable` sous Windows.
- **Prompt envoyé** : Pourquoi le test affiche-t-il `OK` pour le retour, puis échoue à supprimer la base SQLite temporaire ?
- **Réponse retenue (résumé)** : La connexion PDO avait été fermée, mais un `PDOStatement` était encore référencé. Sous Windows, ce statement pouvait maintenir le fichier SQLite ouvert et empêcher sa suppression.
- **Réponse rejetée ou modifiée, avec la raison** : Aucune réponse rejetée.
- **Vérification effectuée (documentation, test, relecture du code)** : Relecture du bloc `finally` dans `tests/modeles.php` et ajout de `closeCursor()`, puis libération du statement et des objets avant la fermeture de la connexion PDO et la suppression du fichier temporaire. Le test doit être relancé avec `php tests/modeles.php` pour confirmer le résultat.
- **Apprentissage (une phrase, avec vos mots)** : Sur Windows, il faut libérer les statements PDO qui utilisent une base SQLite avant de supprimer son fichier.

*(Dupliquez le bloc autant de fois que nécessaire.)*

---

## 6. Erreurs et corrections

Message d'erreur copié exactement, avec le fichier et la ligne indiqués.

| Message d'erreur exact | Cause trouvée | Correction | Comment l'éviter |
|---|---|---|---|
| `Uncaught TypeError: App\Core\Router::repartir(): Argument #1 ($methode) must be of type string, App\Core\Request given, called in D:\S7\m1-pret-materiel\seance-04\public\index.php on line 10 and defined in D:\S7\m1-pret-materiel\seance-04\app\Core\Router.php:7` | `public/index.php` transmettait un objet `Request`, alors que `Router::repartir()` attendait la méthode HTTP, le chemin et la table des routes. | Charger les routes puis appeler `repartir()` avec la méthode, le chemin et les routes. | Comparer la signature d'une méthode avec les arguments envoyés lors de son appel, puis tester le point d'entrée après un changement de routage. |
| `PHP Warning: unlink(C:\Users\hp\AppData\Local\Temp\pre1E27.tmp): Resource temporarily unavailable in D:\S7\m1-pret-materiel\seance-04\tests\modeles.php on line 135` | Un `PDOStatement` référençait encore la base SQLite temporaire ; sous Windows, le fichier ne pouvait pas être supprimé tant qu'il restait ouvert. | Fermer le curseur et libérer le statement et les objets liés, puis fermer la connexion PDO avant `unlink()`. | Dans un bloc de nettoyage, libérer explicitement les statements et connexions qui utilisent un fichier temporaire avant de le supprimer. |

---

## 7. Défi de niveau 3 (si réalisé)

- **Défi choisi** (A, B, C ou D) : B
- **Démarche suivie** : Ajout de `Pret::enRetard()` pour sélectionner les prêts sans date de retour effective dont la date prévue est antérieure à aujourd'hui. Ajout de la route `GET /prets/retards`, de l'action du contrôleur, de la vue et d'un lien dans la navigation
- **Résultat** (captures dans `journal/seance-04/captures/`) : resultat dans le dossier captures
- **Limites constatées** : 

---

## 8. Auto-évaluation finale (sans IA, de mémoire)

**1. Rôle du modèle, de la vue et du contrôleur, en une phrase chacun**

> Le role du modele c'est pour gèrer les données et les interactions avec la base de données, notamment la persistance des donnees, la vue présente les informations à l'utilisateur à travers l'interface HTML, sans gérer la logique métier, le controlleur reçoit les requêtes de l'utilisateur, traite les données, fait appel aux modèles et choisit la vue à afficher

**2. Deux règles de dépendance entre modèle, vue et contrôleur**

> Le contrôleur peut faire appel au modèle pour récupérer ou modifier les données, puis transmettre les résultats à la vue. La vue ne doit pas accéder directement au modèle ou à la base de données. Le modèle ne doit pas dépendre de la vue ni du contrôleur

**3. Rôle du chargeur automatique et association d'une classe à un fichier**

> Le chargeur automatique permet de charger automatiquement une classe lorsqu'elle est utilisée, sans avoir à faire un require pour chaque fichier. Dans notre projet, le nom de la classe correspond au nom du fichier, par exemple la classe Pret se trouve dans app/Models/Pret.php

**4. Pourquoi tester un modèle sans passer par le navigateur ?**

> Cela permet de vérifier directement le fonctionnement des méthodes du modèle, de détecter rapidement les erreurs et de tester les interactions avec la base de données sans dépendre de l'interface ou des requêtes HTTP

**5. Différence entre une méthode `static` et une méthode d'instance, avec un exemple de chaque dans l'application**

> Une méthode static appartient à la classe et peut être appelée sans créer d'objet, par exemple Database::connexion(). Une méthode d'instance appartient à un objet et nécessite son instanciation, par exemple $pret->historiqueEquipement($id)

**6. Deux limites de ce MVC fait maison**

> - Il ne dispose pas de toutes les fonctionnalités et protections intégrées dans les frameworks MVC comme Laravel ou Symfony
- La gestion des routes, des erreurs et de la sécurité doit être développée manuellement, ce qui peut rendre le projet plus difficile à maintenir lorsqu'il devient complexe

---

## 9. Bilan

- **Une notion maintenant claire** : Le rôle de chaque composant du MVC et la séparation des responsabilités entre le modèle, la vue et le contrôleur
- **Une notion encore floue** : Le fonctionnement du chargeur automatique (autoload) et la manière dont il retrouve automatiquement le fichier correspondant à une classe
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) : spl_autoload_register(...) dans app/Core/autoload.php, notamment le fonctionnement du callback
- **Part du travail assistée par l'IA** (estimation en %) : 30
- **Trois éléments de code écrits à la main qu'une bibliothèque pourrait fournir (pour la séance 5)** :
  1. Le système de routage qui associe les URL aux contrôleurs et à leurs actions
  2. Le chargeur automatique des classes (autoload)
  3. La gestion des messages flash en session
- **Question à poser en début de séance 5** : Quels sont les avantages et les inconvénients d'utiliser un framework comme Laravel plutôt que de continuer à développer notre propre architecture MVC

### Niveau perçu après la séance

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Écrire une classe PHP (méthodes, propriétés, `static`) | ☐ | ☐ | ☐ | ☒ |
| Utiliser les espaces de noms et le chargement automatique | ☐ | ☐ | ☒ | ☐ |
| Séparer modèle, vue et contrôleur | ☐ | ☐ | ☐ | ☒ |
| Écrire un test automatisé simple | ☐ | ☐ | ☒ | ☐ |
| Expliquer une règle de dépendance entre couches | ☐ | ☐ | ☐ | ☒ |

---

## 10. Liste de contrôle avant rendu

- [ ] `php init.php`, `php tests/modeles.php` et `php -S localhost:8000 -t public` fonctionnent
- [ ] Aucune requête SQL dans les contrôleurs et les vues, aucun HTML dans les modèles
- [ ] Numéro ETU renseigné en tête de journal
- [ ] Journal placé dans `journal/seance-04/` du dépôt public
- [ ] Captures dans `journal/seance-04/captures/`
- [ ] Sources placées dans `seance-04/`, commits poussés
- [ ] Tag `seance-04` créé et poussé
