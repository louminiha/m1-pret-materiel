# Journal de la séance 6 : Docker

| | |
|---|---|
| **Numéro ETU** | ETU003224 |
| **Nom et prénom** | RAZANAKOTO Miharisoa Hasimanitriniaina |
| **Date** | 30/12/2026 |
| **Durée réelle** | 2h45 |
| **Dépôt public** | https://github.com/louminiha/m1-pret-materiel.git |
| **Chemin de ce journal** | `journal/seance-06/journal-seance-06.md` |
| **Dernier commit** | `Refactor Docker setup: optimize multi-stage build, update entrypoint script, and correct port mapping in docker-compose` |
| **Système et version de Docker** |`Windows 11 - Docker version 28.3.3`  |

---

## 1. Avant de commencer (3 min)

Auto-évaluation de départ : cochez le niveau perçu, de 1 (jamais fait) à 4 (je pourrais l'enseigner).

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Lancer et arrêter un conteneur | ☐ | ☐ | ☒ | ☐ |
| Lire un `Dockerfile` | ☐ | ☒ | ☐ | ☐ |
| Écrire un fichier Docker Compose | ☐ | ☒ | ☐ | ☐ |
| Utiliser un volume pour conserver des données | ☐ | ☒ | ☐ | ☐ |
| Configurer une application par variables d'environnement | ☐ | ☐ | ☒ | ☐ |

Notez le résultat de `docker --version` et de `docker run hello-world`, ou le message d'erreur exact en cas d'échec.
> resultat de `docker --version` : `Docker version 28.3.3`
> resultat de `docker run hello-world` : Unable to find image 'hello-world:latest' locally
latest: Pulling from library/hello-world
---

## 2. Journal des étapes

| Heure | Partie | Actions réalisées | Difficulté rencontrée | Solution trouvée |
|---|---|---|---|---|
| 19 h 30 | 1 | Exécution de docker run --rm hello-world pour vérifier le bon fonctionnement de Docker, puis téléchargement et exécution de l'image php:8.3-cli avec les commandes php -v et php -m afin de vérifier la version de PHP et les extensions disponibles. Consultation des images avec docker images et des conteneurs avec docker ps -a. Installation des dépendances avec Composer via Docker, puis exécution des tests des modèles avec php tests/modeles.php | Erreur docker: invalid reference format lors de l'utilisation de $(pwd) dans les commandes Docker sous PowerShell | Remplacement de $(pwd) par ${PWD} pour adapter la syntaxe au terminal PowerShell. Compréhension de la différence entre la suppression du conteneur avec --rm et la conservation de l'image Docker téléchargée |
| 19 h 50 | 2 | Création des fichiers docker/apache.conf et docker/entrypoint.sh, puis complétion du Dockerfile en définissant l'image de base PHP 8.3 avec Apache, le répertoire racine d'Apache, l'installation des dépendances système et la copie de Composer. Installation des dépendances PHP avec Composer, copie du code source, génération de l'autoloader optimisé et préparation du dossier data avec les permissions appropriées. Création du fichier .dockerignore pour exclure les fichiers et dossiers inutiles de l'image. Construction de l'image avec docker build -t pret-materiel ., puis lancement du conteneur avec docker run --rm -p 8080:80 pret-materiel et vérification de l'application sur http://localhost:8080 | | |
| 20 h 15 | 3 | Création du fichier docker-compose.yml avec un service web construit à partir du Dockerfile, publication du port 8080 vers le port 80 et définition de la variable d'environnement DB_FILE. Déclaration d'un volume Docker nommé donnees pour assurer la persistance de la base de données. Modification de config/config.php pour récupérer le chemin de la base avec getenv('DB_FILE'), tout en conservant le chemin par défaut utilisé à la séance 5 pour permettre l'exécution sans Docker. Démarrage de l'application avec docker compose up --build, création d'un prêt, puis arrêt et redémarrage avec docker compose down et docker compose up afin de vérifier la persistance des données. Consultation des logs avec docker compose logs web pour vérifier que la base est initialisée uniquement au premier démarrage | par rapport au chemin DB_FILE, y avait eu une mini-incomprehension | efa resolu |
| 20 h 55 | 4 | Réalisation de l'expérience de persistance avec le volume nommé : après `docker compose down` puis le redémarrage, le prêt est toujours présent. Après `docker compose down -v` puis le redémarrage, le prêt n'est plus présent |  |  |
| 21 h 15 | 5 | Mesure du cache de construction : durée notée de environ 6 s pour la première construction et de environ 2 s pour la deuxième sans modification. Après modification d'une vue, les couches précédant `COPY . .`, dont l'installation de Composer, sont réutilisées ; les couches de copie du code et suivantes sont recalculées. Après modification de `composer.json`, la copie des fichiers Composer, `composer install` et les couches suivantes sont recalculées. `docker images` indique une image de 775 MB ; `docker history` indique une couche de 365 MB pour l'installation système. | | |
| 21 h 30 | 6 | Réalisation des défis A et C : séparation de la construction et de l'image finale en deux stages, puis configuration de l'application et d'Apache pour s'exécuter sous `www-data`. | |  |

### Résultats et interprétations – Partie 1

**1 :** `docker run --rm hello-world`

> Hello from Docker!  
> This message shows that your installation appears to be working correctly.

**2 :** `docker run --rm php:8.3-cli php -v`

> Unable to find image 'php:8.3-cli' locally 8.3-cli: Pulling from library/php
> ca a download automatiquement l'image vu que ca l'a pas trouvé
>Digest: sha256:19b402dd653a148ab6f93d2d7e001d17dab084563d6236c357539e105947e6be
Status: Downloaded newer image for php:8.3-cli
PHP 8.3.38 (cli) (built: Dec 19 2026 02:27:54) (NTS)
Copyright (c) The PHP Group
Zend Engine v4.3.38, Copyright (c) Zend Technologies
    with Zend OPcache v8.3.38, Copyright (c), by Zend Technologies
> Après avoir affiché la version de PHP, Docker supprime automatiquement le conteneur grâce à l'option --rm. L'image PHP téléchargée est conservée localement et pourra être réutilisée lors des prochaines exécutions

**3 :** `docker run --rm php:8.3-cli php -m`

> Cette commande affiche la liste des extensions PHP installées et activées dans l'environnement PHP du conteneur.
Comme l'image php:8.3-cli a déjà été téléchargée lors de l'exécution précédente, Docker la réutilise sans la télécharger à nouveau.
La commande php -m affiche les modules disponibles, par exemple :
- Core
- date
- filter
- hash
- json
- PDO
- Reflection
- SPL
Une fois la commande exécutée, le conteneur est automatiquement supprimé grâce à l'option --rm. L'image Docker reste toutefois stockée localement.


**4 :** `docker images`

> cela va afficher toutes les images telecharges, notamment avec les proprietes : REPOSITORY                                      TAG                  IMAGE ID       CREATED         SIZE

**5 :** `docker ps -a`

> cela va afficher les conteneurs acifs notamment avec les proprietes : CONTAINER ID   IMAGE                                        COMMAND                  CREATED          STATUS  


### Questions posées par le TP

**Partie 1 : que signifie l'option `--rm` ? Que fait l'option `-v` ? Pourquoi la version de PHP du conteneur peut-elle différer de celle de votre machine sans que cela pose problème ?**

> Réponse : --rm permet de supprimer automatiquement le conteneur après l'exécution de la commande. Ca évite de conserver des conteneurs inutilisés
> -v permet de monter un dossier de la machine hôte dans le conteneur. Cela permet au conteneur d'accéder aux fichiers du projet et de conserver directement sur la machine les fichiers qu'il génère ou modifie
> La version de PHP du conteneur peut différer de celle de la machine parce que Docker utilise un environnement isolé, avec sa propre version de PHP et ses propres dépendances. Cela ne pose pas nécessairement de problème puisque l'exécution dans le conteneur ne dépend pas de la version de PHP installée localement. Il faut simplement s'assurer que la version utilisée dans le conteneur est compatible avec le projet

**Partie 2 : pourquoi copier `composer.json` et `composer.lock` avant le reste du code ? Que se passe-t-il à la deuxième construction sans modification ? Pourquoi Apache sert-il `public/` et pas la racine du projet ?**

> Réponse : On copie composer.json et composer.lock avant le reste du code afin d'optimiser la mise en cache des couches Docker. Ainsi, les dépendances sont installées indépendamment du code source. Lors de la deuxième construction, si ces deux fichiers n'ont pas été modifiés, Docker réutilise la couche contenant les dépendances sans relancer leur installation, ce qui permet de gagner du temps.
> Apache sert le dossier public/ plutôt que la racine du projet pour des raisons de sécurité. Ce dossier contient les fichiers accessibles depuis le navigateur, notamment le point d'entrée index.php. Les autres fichiers du projet, comme les configurations, les dépendances et les fichiers internes, ne sont donc pas directement accessibles aux visiteurs

**Partie 3 : pourquoi la configuration vient-elle de l'environnement plutôt que du code ? Quelle différence entre `docker compose down` et `docker compose down -v` ?**

> Réponse : La configuration vient de l'environnement afin de séparer le code de la configuration. Cela permet d'utiliser la même application dans différents environnements sans modifier le code source. Par exemple, le chemin de la base de données peut être défini avec DB_FILE selon l'environnement.
> La commande docker compose down arrête et supprime les conteneurs ainsi que le réseau créé par Docker Compose, mais conserve les volumes nommés et donc les données de la base. En revanche, docker compose down -v supprime également les volumes nommés, ce qui entraîne la suppression des données qu'ils contiennent

**Partie 4 : où Docker stocke-t-il le volume sur votre machine (`docker volume inspect`) ? Quelles données de votre application méritent-elles un volume ?**

> Réponse : Docker stocke le volume nommé donnees dans son espace de stockage interne. La commande `docker volume inspect donnees` permet de consulter ses informations, notamment son emplacement physique sur la machine grâce au champ Mountpoint. Sous Windows avec Docker Desktop, cet emplacement se trouve généralement dans l'environnement Linux géré par Docker et n'est pas directement accessible comme un dossier Windows classique.
> Les données qui méritent d'être conservées dans un volume sont principalement la base de données SQLite (pret.sqlite), car elle contient les informations importantes de l'application, notamment les équipements et les prêts enregistrés. Un volume permet de conserver ces données même lorsque le conteneur est supprimé ou recréé.

**Partie 5 : que se passerait-il à chaque modification de code si `COPY composer...` et `RUN composer install` venaient après `COPY . .` ?**

> Réponse : Si COPY composer.json composer.lock et RUN composer install étaient placés après COPY . ., chaque modification du code source invaliderait la couche COPY . . et entraînerait la réexécution de composer install, même si les fichiers de dépendances n'ont pas changé. Cela augmenterait inutilement le temps de construction de l'image. En copiant les fichiers Composer avant le reste du code, Docker peut réutiliser la couche des dépendances tant que composer.json et composer.lock restent inchangés.

---

## 3. Vérifications de l'application conteneurisée

| Test | Résultat observé | Conforme à l'attendu ? |
|---|---|---|
| `docker compose up --build` : application accessible sur `http://localhost:8080` | l'appli est bien accessible sur ce port | ouii |
| Logs du premier démarrage : création de la base | `Première exécution : création de la base`, suivi des messages de création de la base SQLite par init.php | |
| Logs d'un second démarrage : pas de recréation | Aucun message, l'application démarre directement, car le fichier de base de données existe déjà.| |
| Prêt créé, puis `docker compose down` et `docker compose up` : prêt présent ? | le pret est toujours là | oui, vu que l'on a pas decidé de supprimer le volume |
| `docker compose down -v` puis `docker compose up` : état de la base | le pret n'est plus là | oui, vu qu'on a supprimé le volu,e|
| Application lancée sans Docker (`php -S localhost:8000 -t public`) | cela affiche l'appli lancé en local | oui, vu que les ports ne se chevauchent pas |
| `php tests/modeles.php` sur la machine hôte | Tous les tests sont réussis  | ouii |

---

## 4. Expériences A et B (parties 4 et 5)

- **Expérience A : résultat avec volume, avec `down -v`, sans volume** :  avec volume, le pret reste present, avec `down -v`, non
- **Expérience B : durée de la 2e construction sans modification** : duree de la premiere 6 secondes (835 ms), la deuxieme 2 secondes (428)
- **Expérience B : couches recalculées après modification d'une vue, puis de `composer.json`** : apres modification d'une vue : Docker réutilise les couches précédentes, notamment celle de composer install. Il recalcule les couches à partir de la copie du code (COPY . .) et les instructions suivantes 
- **Expérience B : taille de l'image et couche la plus lourde** : après modification de composer.json : Docker recalcule la couche de copie de composer.json et composer.lock, puis celle de composer install et les couches suivantes
- **Expérience B : taille de l'image et couche la plus lourde** : La taille de l'image `pret-materiel` est de 775MB (d'après `docker images`). La couche la plus lourde correspond à   l'installation des dépendances système de l'image PHP/Apache de base : `RUN /bin/sh -c set -eux;  apt-get update;  a…` , avec une taille de 365MB (d'après `docker history`). 
---

## 5. Journal IA

Un bloc par échange. Si aucune IA n'est utilisée, écrivez « aucun usage » et passez à la section suivante.

  ### Échange n° 1

  - **Partie / niveau** : Partie 3 —  Docker Compose et configuration 
  - **Essai seul avant le prompt (durée, résultat)** : J'ai ouvert `http://localhost:8080/equipements` avec Docker et obtenu une erreur 500. Durée non chronométrée.
  - **Prompt envoyé** : « Quand je lance le chemin sur http://localhost:8080/equipements avec Docker, ça affiche erreur 500. »
  - **Réponse retenue (résumé)** : `DB_FILE` était défini comme chemin relatif (`data/pret.sqlite`). Lors de la requête Apache, ce chemin pouvait être résolu depuis `public/`, où le fichier de base n'existe pas. J'ai remplacé sa valeur dans `docker-compose.yml` par le chemin absolu `/var/www/html/data/pret.sqlite`.
  - **Réponse rejetée ou modifiée, avec la raison** : Aucune autre solution n'a été retenue. Le correctif a été limité au chemin de la base défini pour Docker, sans modifier le comportement hors Docker.
  - **Vérification effectuée (documentation, test, relecture du code)** : Les logs Docker confirmaient le 500 sur `/equipements`. En reproduisant l'exécution depuis `public/`, j'ai obtenu `SQLSTATE[HY000] [14] unable to open database file`, ce qui confirme le problème de chemin relatif. La reconstruction et le test HTTP après correction restent à faire : l'autorisation de lancer la commande Docker a été refusée.
  - **Apprentissage (une phrase, avec vos mots)** : Un chemin relatif vers la base dépend du répertoire courant du processus ; dans Docker, un chemin absolu évite cette ambiguïté.


*(Dupliquez le bloc autant de fois que nécessaire.)*

---

## 6. Erreurs et corrections

Message d'erreur copié exactement, avec le fichier et la ligne indiqués.

| Message d'erreur exact | Cause trouvée | Correction | Comment l'éviter |
|---|---|---|---|
| `SQLSTATE[HY000] [14] unable to open database file` (`app/Core/Database.php:13`) | `DB_FILE` était un chemin relatif (`data/pret.sqlite`), résolu depuis le répertoire courant `public/` lors de la requête Apache. | Définir dans `docker-compose.yml` le chemin absolu du conteneur : `/var/www/html/data/pret.sqlite`. | Utiliser un chemin absolu dans la configuration Docker et vérifier que le dossier de destination existe et est accessible par le processus PHP. |
| | | | |

---

## 7. Défi de niveau 3 (si réalisé)

- **Défi choisi** (A, B, C ou D) : A et C.
- **Démarche suivie** : Le Dockerfile utilise un premier stage `build` qui installe Git et Composer, installe les dépendances PHP et génère l'autoloader. Le stage final repart de `php:8.3-apache` et ne copie que les fichiers nécessaires à l'exécution (`app/`, `config/`, `public/`, `vendor/`, `init.php` et `schema.sql`). L'application tourne ensuite avec l'utilisateur `www-data` ; Apache écoute sur le port non privilégié 8080, le port publié reste `8080:8080`, et l'entrypoint initialise directement la base avec cet utilisateur.
- **Résultat** (captures dans `journal/seance-06/captures/`) : Implémentation réalisée dans le Dockerfile, Compose et l'entrypoint. La reconstruction et la vérification dans un conteneur restent à effectuer.
- **Limites constatées** : L'utilisateur non privilégié ne peut pas écouter sur un port inférieur à 1024, d'où le port 8080 dans le conteneur. Le dossier de la base, le répertoire temporaire, les journaux et les répertoires PID/verrou doivent être accessibles en écriture à `www-data`. Composer et Git ne sont disponibles que dans le stage de construction.

---

## 8. Auto-évaluation finale (sans IA, de mémoire)

**1. Différence entre une image et un conteneur**

> une image c'est ce qui contient tout ce qui est nécessaire pour exécuter une application (code, dépendances, configuration). Un conteneur est une instance de cette image

**2. Rôle d'un volume et exemple de donnée à y placer**

> Un volume permet de conserver les données d'un conteneur même lorsque celui-ci est arrêté ou supprimé. Par exemple, on peut y stocker la base de données SQLite pour eviter de perdre les donnees recemment créée

**3. Pourquoi l'ordre des instructions d'un `Dockerfile` influence-t-il la durée de construction ?**

> L'ordre des instructions influence la durée de construction parce que Docker utilise un système de cache pour réutiliser les couches déjà construites. Si une instruction est modifiée, les couches suivantes doivent être reconstruites. En plaçant les instructions qui changent rarement, comme l'installation des dépendances, avant la copie du code source, on évite de refaire inutilement certaines étapes et on réduit le temps de construction

**4. Pourquoi lire la configuration dans les variables d'environnement ?**

> Lire la configuration dans les variables d'environnement permet de séparer le code de la configuration. Ainsi, on peut utiliser la même application dans différents environnements en changeant simplement les variables (comme le chemin de la base de données), sans avoir à modifier le code source

**5. À quoi sert un fichier `.dockerignore` ?**

> Le fichier .dockerignore sert à exclure certains fichiers et dossiers du contexte de construction Docker

**6. Un avantage et une limite de Docker pour un projet d'étudiant**

> l'avantage c'est que Docker permet de disposer d'un environnement de développement identique sur différentes machines, ce qui facilite l'installation et le partage du projet sans avoir à configurer manuellement toutes les dépendances, l'inconvenient c'est que ce dernier demande un temps d'apprentissage et une configuration supplémentaire, notamment pour gérer les ports, les volumes et les permissions

---

## 9. Bilan

- **Une notion maintenant claire** : La différence entre une image et un conteneur, ainsi que le rôle des volumes pour conserver les données même après la suppression d'un conteneur
- **Une notion encore floue** : Le fonctionnement des permissions Linux dans Docker, notamment la différence entre l'utilisateur root et www-data et leur influence sur les ports et les fichiers.
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) : `exec "$@"` dans `docker/entrypoint.sh`. Je comprends qu'elle permet de lancer la commande principale du conteneur, mais je ne maîtrise pas encore précisément son fonctionnement.
- **Part du travail assistée par l'IA** (estimation en %) : 25
- **Trois différences imaginées entre SQLite et un serveur de base de données (pour la séance 7)** :
  1. SQLite stocke les données dans un fichier, tandis qu'un serveur de base de données utilise généralement un service dédié.
  2. SQLite ne nécessite pas de serveur à installer et à démarrer, contrairement à un SGBD serveur.
  3. Un serveur de base de données semble mieux adapté à la gestion de plusieurs utilisateurs et de nombreuses connexions simultanées.

- **Question à poser en début de séance 7** : Dans quels cas est-il préférable de passer de SQLite à un SGBD serveur comme MySQL ou PostgreSQL ?

### Niveau perçu après la séance

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Lancer et arrêter un conteneur | ☐ | ☐ | ☐ | ☒ |
| Lire un `Dockerfile` | ☐ | ☐ | ☒ | ☐ |
| Écrire un fichier Docker Compose | ☐ | ☐ | ☒ | ☐ |
| Utiliser un volume pour conserver des données | ☐ | ☐ | ☒ | ☐ |
| Configurer une application par variables d'environnement | ☐ | ☐ | ☒ | ☐ |

---

## 10. Liste de contrôle avant rendu

- [ ] `docker compose up --build` démarre l'application sur `http://localhost:8080`
- [ ] Données conservées après `docker compose down`, supprimées par `docker compose down -v`
- [ ] Numéro ETU renseigné en tête de journal
- [ ] Journal placé dans `journal/seance-06/` du dépôt public
- [ ] Captures dans `journal/seance-06/captures/`
- [ ] Sources placées dans `seance-06/`, commits poussés
- [ ] Tag `seance-06` créé et poussé
