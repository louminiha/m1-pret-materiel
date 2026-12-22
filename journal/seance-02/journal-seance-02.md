# Journal de la séance 2 : PHP à l'ancienne et SQLite

| | |
|---|---|
| **Numéro ETU** | ETU003224 |
| **Nom et prénom** | RAZANAKOTO Miharisoa Hasimanitriniaina |
| **Date** | 22/12/2026 |
| **Durée réelle** | 2h 15  |
| **Dépôt public** | https://github.com/louminiha/m1-pret-materiel.git |
| **Chemin de ce journal** | `journal/seance-02/journal-seance-02.md` |
| **Dernier commit** |`Verification : Fix state checks for equipment and loan return date in detail view
---

## 1. Avant de commencer (3 min)

Auto-évaluation de départ : cochez le niveau perçu, de 1 (jamais fait) à 4 (je pourrais l'enseigner).

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Écrire du SQL (CREATE, INSERT, SELECT) | ☐ | ☐ | ☐ | ☒ |
| Connexion et requêtes avec PDO | ☐ | ☐ | ☒ | ☐ |
| Requêtes préparées | ☐ | ☐ | ☒ | ☐ |
| Traitement d'un formulaire POST | ☐ | ☐ | ☒ | ☐ |
| Échappement et failles XSS | ☐ | ☒ | ☐ | ☐ |

---

## 2. Journal des étapes

| Heure | Partie | Actions réalisées | Difficulté rencontrée | Solution trouvée |
|---|---|---|---|---|
| 10:26 | 1 | Completer les fichiers d'executions du schema.sql et initialisation de la bdd avec sqlite |  | |
| 10:38 | 2 | Dynamiser l'affichage des elemenents dans la liste des equipements en gettant les donnees de la base | erreur de syntaxe pour ajouter les conditions par rapport aux états | consultation documentation |
| 11:03 | 3 | Modifier le contenu de formulaire.php pour dynamiser la liste deroulante en gettant les valeurs dans la bdd et gerer l'envoi d'une requete POST avec verifications des donnees avant insertion | Le fait d'effectuer GET et POST dans une meme page php (par rapport à la syntaxe) et la gestion des donnees apres erreur | consultation documentation par rapport aux syntaxes à appliquer|
| 11:20 | 4 | Modifier la page de detail pour le rendre dynamique en gettant l'id obtenu en parametre via l'url et en gettant l'equipement avec cet Id, gestion des erreurs et des exceptions au cas où l'objet n'existe pas | | |
| 11:30 | 5 | factoriser le code en utilisant 'include' pour l'inclusion du header et footer | non connaissance de la syntaxe pour recuperer la page actuelle où l'on inclus le header | utilisation de `basename($_SERVER['PHP_SELF']);` |
| 11:37 | 6 | tester le code avec des failles xss et injection sql | | |
| 11:50 | 7 | Ajouter, dans l'historique, un bouton « Enregistrer le retour » pour les prêts en cours. L'action passe par retour.php, n'accepte que POST, renseigne la date de retour effective et remet l'équipement à l'état « Disponible » dans une transaction | par rapport a la condition de verification `$pret["date_retour_effective"] !== null` | en fait c'etait vide du coup on devait ajouter une deuxieme condition $pret["date_retour_effective"] !== null || $pret["date_retour_effective"] !== "" |

### Questions posées par le TP

**Partie 1 : quelle différence de comportement entre `php init.php` lancé une première fois et une seconde fois ? Quel rôle joue `PDO::ERRMODE_EXCEPTION` ? Pourquoi le fichier `.sqlite` n'est-il pas versionné ?**

> Réponse : en fait il n'y a aucune différence à lancer le script une premiere ou une deuxieme fois vu que ca supprime les donnees si ça a existé et ca re-crée de nouveau sans que les anciennes sont là. `PDO::ERRMODE_EXCEPTION` va servir à remonter l' exception, s'il y en a, obtenu par la bdd

**Partie 2 : quelle différence entre `<?= ... ?>` et `<?php echo ... ?>` ? Pourquoi `(int)` devant `$eq['id']` ?**

> Réponse : la différence entre `<?= ... ?>` et `<?php echo ... ?>` c'est que ceci : `<?= ... ?>` va servir principalement à afficher une valeur obtenue par un élément php, et `<?php echo ... ?>` peut être utilisé pour le même principe mais `<?php ... ?>` va surtout servir à inserer les instructions php tel que une boucle, une condition etc.. 

**Partie 3 : que se passe-t-il à l'actualisation (F5) après un enregistrement ? Le résultat serait-il le même sans redirection ?**

> Réponse : sans redirection vers la page liste.php, ca va renvoyer la requete POST, donc cela va enregistrer 2 fois 

**Partie 5 : combien de lignes étaient identiques entre vos pages avant la factorisation ? Quelle différence entre `include` et `require` ? Qu'y a-t-il de fragile dans le partage de variables entre fichiers ?**

> Réponse : Navigation (header, nav, marque, bouton menu, liens) : 23 , pied de page : 3 , script js : 13 : au total on a 39 lignes 
> `include` et `require` permettent d'intégrer le contenu d'un fichier PHP dans un autre fichier. La différence est leur comportement en cas de fichier introuvable :
- `include` génère un avertissement, mais le script continue son exécution.
- `require` provoque une erreur fatale et interrompt l'exécution du script.
> Le partage de variables peut être fragile parce que le fichier inclus dépend parfois des variables définies dans le fichier qui l'appelle. Si une variable est absente, mal nommée ou définie trop tard, cela peut provoquer des erreurs ou des comportements inattendus. Il est donc important de bien identifier les variables nécessaires a chaque fichier inclus et de ne pas dépendre de variables implicites.


**Partie 6 : une requête préparée suffit-elle à elle seule à protéger l'application ? L'échappement HTML et la requête préparée sont-ils interchangeables ?**

> Réponse : Non, une requête préparée ne suffit pas à elle seule à protéger l'application. Elle protège principalement contre les injections SQL en séparant les instructions SQL des données fournies par l'utilisateur. Cependant, elle ne protège pas contre toutes les autres vulnérabilités, comme les attaques XSS.
>L'échappement HTML et la requête préparée ne sont pas interchangeables, car ils ont des rôles différents :
- La requête préparée protège les requêtes SQL contre les injections SQL.
- L'échappement HTML (avec htmlspecialchars() en PHP) empêche l'exécution de code HTML ou JavaScript malveillant lors de l'affichage des données dans une page web.Donc on utilise les deux selon le contexte : les requêtes préparées pour accéder à la base de données et l'échappement HTML pour afficher les données en toute sécurité.
---

## 3. Tests du formulaire (partie 3)

| Test | Résultat observé | Conforme au cahier des charges ? |
|---|---|---|
| Formulaire vide |erreur : nom de l'emprunteur/e-mail/date sortie et date prevue en required |  oui |
| E-mail invalide | erreur : e-mail non valide| oui |
| Retour antérieur à la sortie | erreur : date de retour anterieur a la sortie |oui |
| Prêt valide : prêt enregistré, état de l'équipement modifié | modification de l'etat de l'equipement et ajout d'un nouveau pret | oui |
| Actualisation (F5) après enregistrement | renvoie de la requete POST d'avant | non, on doit rediriger la requete apres validation |
| Équipement déjà prêté, valeur du champ modifiée dans les outils de développement | Le serveur refuse l'enregistrement du prêt car l'équipement n'est plus disponible.| Oui, si cette vérification est bien effectuée côté PHP.|

---

## 4. Expériences de sécurité (partie 6)

### Expérience A : injection SQL

- **Requête avec concaténation** (copiez la ligne de code) : $search = trim($_GET['search'] ?? '');

    $sql = "SELECT * FROM equipements
        WHERE reference LIKE '%" . $search . "%'
        OR designation LIKE '%" . $search . "%'
        ORDER BY reference";
    $stmt = $pdo->query($sql);
    $equipements = $stmt->fetchAll();
- **Recherche normale** (valeur saisie et résultat) : cam -> resultat : 1 resultat - caméra 
- **Recherche `' OR '1'='1`** : requête obtenue, résultat affiché, explication :
> SELECT * FROM equipements
WHERE reference LIKE '%' OR '1'='1' --%'
OR designation LIKE '%' OR '1'='1' --%'
ORDER BY reference
> le resultat affiché est 4 resultat (toutes les elements donc)
> ce resultat s'explique par le fait que la requete est devenue toujours vraie
- **Correction appliquée** (copiez la ligne de code) :  $search = $_GET['search'];
    $search = trim($search);
    $stmt = $pdo->prepare('SELECT * FROM equipements WHERE reference LIKE :search OR designation LIKE :search ORDER BY reference');
    $stmt->execute(['search' => "%$search%"]);
    $equipements = $stmt->fetchAll();
- **Résultat après correction** : Aucun équipement disponible.

### Expérience B : faille XSS

- **Ligne de code sans échappement** : ` <li class="list-group-item">
                       <?= $pret['emprunteur'] ?> · <?= e($pret['date_sortie']) ?> →
                        <?= e($pret['date_retour_prevue']) ?>
                    </li> `
- **Valeur enregistrée** : emprunteur = `<script>alert('XSS')</script>`
- **Comportement observé dans la page** : il y a une alerte automatique "XSS" qui s'affiche
- **Explication** : le code a executé automatiquement le script js : `<section>
            <h3 class="mb-3">Historique des prêts</h3>
            <ul class="list-group">
                                    <li class="list-group-item">
                        <script>alert('XSS')</script> · 2026-12-01 →
                        2026-12-22                    </li>
                            </ul>
        </section>`
- **Correction appliquée et résultat** : utilisation de l'echappement pour afficher correctement le contenu dans l'attribut 'emprunteur'

---

## 5. Journal IA

Un bloc par échange. Si aucune IA n'est utilisée, écrivez « aucun usage » et passez à la section suivante.
- POST et GET dans une meme page, syntaxe a appliquer
- verification e-mail correct
- faire en sorte que les values ne disparaissent pas apres envoi en cas d'erreur
- validation du formulaire , suggestion avec card-body pour un rendu pluis harmonieux
### Échange n° 1

- **Partie / niveau** : Partie 3 - niveau 2 : Traitement du formulaire PHP.
- **Essai seul avant le prompt** (durée, résultat) : je ne savais pas le syntaxe à appliquer pour savoir si la requête envoyée est un POST ou un GET dans une même page php
- **Prompt envoyé** : Quelle syntaxe faut-il utiliser pour afficher le formulaire en GET et traiter son envoi en POST ?
- **Réponse retenue** (résumé) : Utiliser $_SERVER['REQUEST_METHOD'] === 'POST' pour exécuter le traitement uniquement lorsque le formulaire est envoyé avec la méthode POST. Lorsque la page est consultée normalement, la requête GET permet simplement d'afficher le formulaire.
- **Réponse rejetée ou modifiée**, avec la raison : Aucune rejetée
- **Vérification effectuée** : Relecture du code et test de l'affichage du formulaire ainsi que de son envoi dans le navigateur.
- **Apprentissage** (une phrase, avec vos mots) : : J'ai appris qu'une même page PHP peut afficher un formulaire lors d'une requête GET et traiter les données lors d'une requête POST grâce à $_SERVER['REQUEST_METHOD']

### Échange n° 2

- **Partie / niveau** : Partie 3 - niveau 2 : validation des données du formulaire, notamment l'email 
- **Essai seul avant le prompt** : J'avais utilisé un champ HTML de type email, mais je voulais également vérifier que l'adresse saisie était réellement valide côté PHP.
- **Prompt envoyé** :Comment vérifier en PHP qu'une adresse e-mail possède un format correct avant de l'enregistrer dans la base de données  ? 
- **Réponse retenue** :  Utiliser filter_var($email, FILTER_VALIDATE_EMAIL) pour vérifier le format de l'adresse e-mail. Si la fonction retourne false, afficher un message d'erreur.
- **Réponse rejetée ou modifiée** : Aucune
- **Vérification effectuée** : Tests avec une adresse e-mail correcte et plusieurs formats incorrects dans le navigateur.
- **Apprentissage** : J'ai appris à utiliser filter_var() et FILTER_VALIDATE_EMAIL pour renforcer la validation des données côté serveur.

### Échange n° 3

- **Partie / niveau** : Partie 3 - niveau 2 : conservation des erreurs après une erreur
- **Essai seul avant le prompt** : J'avais remarqué que les champs du formulaire devenaient vides après son envoi lorsqu'une erreur de validation survenait. Je cherchais un moyen de conserver les informations déjà saisies.
- **Prompt envoyé** : Comment faire pour que les valeurs des champs ne disparaissent pas après l'envoi du formulaire lorsqu'une erreur survient  ? 
- **Réponse retenue** :   Réutiliser les données de $_POST dans les champs HTML avec $_POST['nom_du_champ'] ?? ''. Pour les listes déroulantes, utiliser une condition avec selected, et pour les zones de texte, replacer la valeur entre les balises `<textarea>`.
- **Réponse rejetée ou modifiée** : Aucune
- **Vérification effectuée** : Envoi du formulaire avec un champ incorrect ou manquant, puis vérification que les autres valeurs saisies restent affichées.
- **Apprentissage** :  J'ai appris à réutiliser $_POST pour conserver les données saisies et éviter à l'utilisateur de remplir à nouveau tous les champs après une erreur.

### Échange n° 4

- **Partie / niveau** : Partie 5 · Niveau 2 - factoriser avec include
- **Essai seul avant le prompt** : J'avais remarqué que la classe `active` était définie manuellement sur le lien « Équipements ». Je cherchais comment faire pour que le menu actif change automatiquement selon la page consultée lorsque l'on "inclut" le header.
- **Prompt envoyé** : Comment faire varier le menu actif en fonction de la page cliquée ? Est-ce qu'on peut utiliser un attribut pour gérer cela automatiquement ?
- **Réponse retenue** : Utiliser `basename($_SERVER['PHP_SELF'])` pour récupérer le nom de la page actuelle, puis ajouter dynamiquement la classe `active` avec une condition PHP. Pour la page `detail.php`, qui correspond à la rubrique « Équipements », ajouter également une condition pour garder ce menu actif.
- **Réponse rejetée ou modifiée** : Aucune. 
- **Vérification effectuée** : Navigation entre `index.php`, `liste.php`, `detail.php` et `formulaire.php`, puis vérification que le bon élément du menu reste actif sur chaque page.
- **Apprentissage** : J'ai appris la syntaxe permettant de recuperer la page active pour l'inclure dans le menu de navigation
---

## 6. Erreurs et corrections

Message d'erreur PHP ou SQL copié exactement, avec le fichier et la ligne indiqués.

| Message d'erreur ou symptôme observé | Cause trouvée | Correction appliquée | Comment l'éviter |
|---|---|---|---|
| Erreur de syntaxe lors de l'ajout des conditions sur les états des équipements. | Mauvaise syntaxe dans la construction de la condition SQL. | Correction de la syntaxe de la requête et vérification des valeurs d'état utilisées. | Vérifier la syntaxe SQL et tester les requêtes progressivement. |
| Les données saisies dans le formulaire disparaissent après une erreur de validation. | Les champs du formulaire ne récupéraient pas les anciennes valeurs envoyées en POST. | Réutilisation des valeurs de `$_POST` avec `?? ''` dans les champs du formulaire. | Prévoir la conservation des valeurs saisies en cas d'erreur de validation. |
| Le menu de navigation ne change pas automatiquement d'élément actif selon la page consultée. | La classe `active` était définie manuellement dans le menu. | Utilisation de `basename($_SERVER['PHP_SELF'])` pour identifier la page actuelle et appliquer dynamiquement la classe `active`. | Centraliser la navigation et gérer dynamiquement la page active. |
| La condition de vérification de la date de retour ne fonctionnait pas comme prévu. | La date de retour pouvait être une chaîne vide et pas uniquement `null`. | Vérification des deux cas avec `!== null` et `!== ""`. | Vérifier les valeurs réellement retournées par la base de données avant de construire les conditions. |

---

## 7. Défi de niveau 3 (si réalisé)

- **Défi choisi** (A, B, C ou D) : A 
- **Démarche suivie** : creation du boutton "enregistrer" sur l'historique des prets dans la page de detail avec l'affichage de l'etat du pret en cours, c'est retour.php qui va intercepter cette requete, verifier si c'est vraiment une requete $_POST et updater la bdd ensuite 
- **Résultat** (captures dans `journal/seance-02/captures/`) : resultat du avant enregistrement puis apres
- **Limites constatées** : 

---

## 8. Auto-évaluation finale (sans IA, de mémoire)

**1. Différence entre GET et POST, avec un usage de chacun dans l'application**

> les 2 sont tout d'abord deux méthodes HTTP et vont servir à recuperer des donnees entre 2 pages php, sauf que c'est la maniere dont ils transmettent les donnees qui est differente, pour GET les donnees sont envoyees dans l'URL sous forme de paramètres, tandis que pour POST non, les donnees sont transmises dans le corps de la requête et ne sont donc pas directement visibles dans l'URL

**2. Pourquoi une requête préparée plutôt qu'une concaténation ?**

> On utilise une requête préparée plutôt qu'une concaténation parce qu'elle permet de séparer la requête SQL des données fournies par l'utilisateur. Cela évite qu'une donnée saisie soit interprétée comme une partie de la requête SQL, ce qui protège notamment contre les injections SQL. Elle rend également le code plus propre et plus facile à maintenir.

**3. Rôle de `htmlspecialchars`, et faille évitée**

> htmlspecialchars() permet de convertir les caractères spéciaux HTML en entités HTML afin qu'ils soient affichés comme du texte plutôt que d'être interprétés par le navigateur. Cela permet notamment d'éviter les attaques XSS , où un utilisateur malveillant pourrait injecter du code js dans une page web.

**4. Pourquoi rediriger après un POST réussi ?**

> Cela permet d'éviter les doublons, par exemple enregistrer deux fois le même emprunt.

**5. Différence entre `include` et `require`**

> La différence est que si le fichier à inclure est introuvable, include génère un avertissement, mais le script continue de s'exécuter, tandis que require génère une erreur fatale et arrête l'exécution du script

**6. Deux défauts de l'organisation actuelle du code (une page, un fichier)**

> Le premier défaut est la répétition du code dans plusieurs pages, notamment pour la navigation et le pied de page, ce qui rend les modifications plus longues. Le deuxième est que chaque page contient plusieurs responsabilités à la fois (HTML, PHP, traitement des formulaires et accès à la base de données), ce qui rend le code moins lisible, plus difficile à maintenir et à faire évoluer

---

## 9. Bilan

- **Une notion maintenant claire** : comment les éléments/instructions php interagissent entre elles
- **Une notion encore floue** : Aucune (pour le moment)
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) :Aucune (pour le moment)
- **Part du travail assistée par l'IA** (estimation en %) : 18
- **Trois répétitions ou défauts repérés dans mon code actuel** (pour la séance 3) :
  1. Chaque page PHP mélange encore le SQL, le traitement POST/GET, les validations et le HTML. Cette organisation rend les fichiers plus longs et leurs responsabilités difficiles à tester séparément.
  2. Les requêtes préparées et les valeurs d'état comme `Disponible` et `Prêté` sont répétées dans plusieurs pages. Ces règles pourraient être centralisées dans des fonctions ou une petite couche d'accès aux données.
  3. Les en-têtes HTML, les scripts et les liens importants restent répétés ou codés en dur dans plusieurs fichiers. 
- **Question à poser en début de séance 3** : comment faire pour mieux organiser l'application afin d' éviter de répéter le même code et séparer les différentes responsabilités (traitement des données, logique PHP et affichage HTML)

### Niveau perçu après la séance

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Écrire du SQL (CREATE, INSERT, SELECT) | ☐ | ☐ | ☐ | ☒ |
| Connexion et requêtes avec PDO | ☐ | ☐ | ☐ | ☒ |
| Requêtes préparées | ☐ | ☐ | ☐ | ☒ |
| Traitement d'un formulaire POST | ☐ | ☐ | ☐ | ☒ |
| Échappement et failles XSS | ☐ | ☐ | ☒ | ☐ |

---

## 10. Liste de contrôle avant rendu

- [ ] `php init.php` recrée la base sans erreur
- [ ] Numéro ETU renseigné en tête de journal
- [ ] Journal placé dans `journal/seance-02/` du dépôt public
- [ ] Captures dans `journal/seance-02/captures/`
- [ ] Sources placées dans `seance-02/`, fichier `.sqlite` non versionné, commits poussés
- [ ] Tag `seance-02` créé et poussé
