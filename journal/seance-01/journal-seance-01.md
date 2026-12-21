# Journal de la séance 1 : HTML, CSS et Bootstrap

| | |
|---|---|
| **Numéro ETU** | ETU003224 |
| **Nom et prénom** | RAZANAKOTO Miharisoa Hasimanitriniaina |
| **Date** | 21/12/2026 |
| **Durée réelle** | 2h |
| **Dépôt public** | https://github.com/louminiha/m1-pret-materiel.git |
| **Chemin de ce journal** | `journal/seance-01/journal-seance-01.md` |
| **Dernier commit** |`Fix duration entry and improve clarity in journal-seance-01.md; update test description for better understanding`|

---

## 1. Avant de commencer (3 min)

Auto-évaluation de départ : cochez le niveau perçu, de 1 (jamais fait) à 4 (je pourrais l'enseigner).

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Structure d'une page HTML | ☐ | ☐ | ☒ | ☐ |
| Formulaire HTML | ☐ | ☐ | ☒ | ☐ |
| CSS (sélecteurs, boîte, priorité) | ☐ | ☒ | ☐ | ☐ |
| Grille Bootstrap | ☐ | ☒ | ☐ | ☐ |
| Tests responsive | ☐ | ☐ | ☒ | ☐ |

---

## 2. Journal des étapes

Une ligne par étape, remplie pendant le travail.

| Heure | Partie | Actions réalisées | Difficulté rencontrée | Solution trouvée |
|---|---|---|---|---|
| 14:15 | 1 | Squelette `liste.html` complété (8 trous), 4 équipements saisis, validateur W3C passé | 1 erreur au validateur : le `button` est directement dans le `ul` | Relu le message d'erreur ligne par ligne, corrigé en 5 min |
| 14:30 | 2 | Formulaire formulaire.html complété, champs obligatoires et types (email, date) définis. Tests de validation native effectués (champ vide, e-mail incorrect), association des labels vérifiée | Confusion sur le fonctionnement de la validation native et le format d'un e-mail valide | Testé avec une adresse e-mail invalide puis valide ; constaté les messages d'erreur automatiques du navigateur et le focus au clic sur un label |
| 14:45 | 3 | Intégration de Bootstrap 5.3. Mise en forme de la navigation, du tableau et du formulaire. Ajout des styles Bootstrap pour les champs, les boutons et le pied de page. Disposition des deux champs de dates côte à côte à partir de `md` | Difficulté à identifier les classes Bootstrap adaptées aux différents éléments et à comprendre le fonctionnement de la grille | Consulté la documentation Bootstrap 5.3 et utilisé les classes `row`, `col-12`, `col-md-6`, `form-control`, `btn`, `btn-primary`, `text-center` et `text-muted` |
| 15:05 | 4 | Tests des pages avec les outils de développement du navigateur à 360 px, 768 px et 1280 px. Vérification de la navigation et du tableau sur les différentes largeurs | Débordement horizontal éventuel du tableau sur mobile lorsque l'on a réduit la taille | Utilisé la classe `table-responsive` pour permettre le défilement horizontal du tableau sur les petits écrans |
| 15:10 | 5 | Création de `detail.html` à partir de la maquette. Présentation de la référence, de la désignation, de l'état et de l'emplacement de l'équipement. Ajout du bouton « Emprunter » et de l'historique des prêts | Difficulté à organiser les informations de la page détail tout en conservant une présentation cohérente avec les autres pages | Utilisé les composants Bootstrap pour structurer les informations et repris la navigation commune aux différentes pages |
| 15:30 | 6 | Implémentation du thème sombre avec JavaScript et Bootstrap. Ajout du bouton de bascule, modification de l'attribut data-bs-theme de la balise <html> et changement du libellé du bouton selon le thème actif | Difficulté à comprendre comment modifier dynamiquement le thème Bootstrap et synchroniser le texte du bouton avec le thème sélectionné | Utilisé getAttribute() pour récupérer le thème actuel, setAttribute() pour le modifier et une condition ternaire pour adapter le texte du bouton |

### Questions posées par le TP

**Partie 1 : à quoi sert `meta viewport` ? Pourquoi séparer `thead` et `tbody` ?**

> Réponse : `meta viewport` indique au navigateur mobile d'utiliser la largeur réelle de l'écran. Sans cette balise, le téléphone affiche la page comme sur un ordinateur, puis la réduit : tout devient minuscule. Il est important de séparer thead et thbody afin de distinguer les en-têtes du 
tableau de ses éléments .

**Partie 2 : quelle différence entre `id` et `name` ? Laquelle servira à PHP ?**

> Réponse : la difference entre `id` et `name` c'est que id va servir à identifier un element dans une page HTML tandis que name va servir à transmettre ou envoyer cette valeur au serveur.
`name` est l'attribut qui va servir côté php afin d'obtenir la valeur du champ qui possède ce `name`
 
**Partie 4 : à quelle largeur la navigation se replie-t-elle ? Quelle classe commande ce seuil ?**

> Réponse : Avec Bootstrap 5.3, si la navigation utilise la classe navbar-expand-lg, elle se replie en dessous de 992 px. La classe navbar-expand-lg commande ce seuil : le menu reste déployé à partir de 992 px et se replie en dessous.

---

## 3. Journal IA

Un bloc par échange. Si aucune IA n'est utilisée, écrivez « aucun usage » et passez à la section suivante.

### Échange n° 1

- **Partie / niveau** : Partie 3 – Navbar responsive avec Bootstrap.
- **Essai seul avant le prompt** (durée, résultat) : 15 minutes. Création de la structure de navigation avec les liens et le bouton hamburger. Difficulté à comprendre pourquoi le menu ne se repliait pas correctement.
- **Prompt envoyé** :« À quoi sert navbar-expand-lg ? »
- **Réponse retenue** (résumé) : Explication du comportement responsive : menu horizontal sur grand écran et repliable sur petit écran.
- **Réponse rejetée ou modifiée**, avec la raison : Aucune réponse rejetée. Conservation de ma propre structure HTML et ajout des classes Bootstrap nécessaires.
- **Vérification effectuée** (documentation, test dans le navigateur, validateur) :Test du menu en réduisant la largeur du navigateur et vérification du bouton hamburger.
- **Apprentissage** (une phrase, avec vos mots) :J'ai compris que navbar-expand-lg définit le seuil à partir duquel les liens de navigation sont affichés horizontalement.

### Échange n° 2

- **Partie / niveau** : Partie 4 – Tester le responsive / Niveau 2 (semi-guidé).
- **Essai seul avant le prompt** : J'ai testé mes pages avec les outils de développement du navigateur en utilisant les différentes largeurs d'écran (360 px, 768 px et 1280 px). J'ai constaté que le tableau pouvait dépasser la largeur de l'écran sur mobile et rendre la navigation moins confortable.
- **Prompt envoyé** : « Comment corriger le débordement horizontal de mon tableau sur un écran mobile avec Bootstrap 5.3, sans modifier son affichage sur les écrans plus larges ?
- **Réponse retenue** : : Utiliser la classe table-responsive de Bootstrap sur un conteneur entourant le tableau.
- **Réponse rejetée ou modifiée** : Je n'ai pas retenu la proposition consistant à réduire la taille du texte et des colonnes pour faire tenir tout le tableau sur mobile, car cela pouvait nuire à la lisibilité des informations.
- **Vérification effectuée** :J'ai testé le tableau à 360 px, 768 px et 1280 px avec les outils de développement du navigateur. J'ai vérifié que le défilement horizontal apparaissait lorsque nécessaire et que le tableau restait normalement affiché sur les écrans plus larges.
- **Apprentissage** : J'ai appris que Bootstrap propose des classes utilitaires permettant d'adapter les composants aux petits écrans sans devoir écrire du CSS personnalisé. La classe table-responsive permet notamment de conserver la structure et la lisibilité d'un tableau sur mobile.

### Échange n° 3

- **Partie / niveau** : Partie 4 – Tester le responsive / Niveau 2 (semi-guidé).
- **Essai seul avant le prompt** : J'ai essayé de placer les champs « Date de sortie » et « Retour prévu » côte à côte en utilisant des `<div>` imbriquées avec la classe `mb-3`. Cependant, les deux champs restaient l'un en dessous de l'autre.
- **Prompt envoyé** : « Comment placer les champs Date de sortie et Retour prévu côte à côte à partir de la largeur md avec Bootstrap 5.3, tout en les gardant l'un en dessous de l'autre sur mobile ? »
- **Réponse retenue** : Utiliser le système de grille Bootstrap avec les classes `row`, `col-12` et `col-md-6` pour organiser les deux champs. Chaque champ occupe toute la largeur sur mobile et la moitié de la largeur à partir du breakpoint `md` (768 px).
- **Réponse rejetée ou modifiée** : Je n'ai pas conservé la structure initiale avec des `<div>` imbriquées utilisant uniquement `mb-3`, car cette classe ajoute une marge inférieure sans gérer la disposition horizontale des éléments.
- **Vérification effectuée** : J'ai vérifié le rendu avec les outils de développement du navigateur à 360 px, 768 px et 1280 px. Les champs s'affichent verticalement sur mobile et côte à côte à partir de 768 px.
- **Apprentissage** : J'ai appris que le système de grille Bootstrap permet de contrôler la disposition des éléments selon la largeur de l'écran. La classe `col-12` permet d'occuper toute la largeur, tandis que `col-md-6` permet de partager la ligne en deux colonnes égales à partir du breakpoint `md`.
*(Dupliquez le bloc autant de fois que nécessaire.)*

organiser et présenter clairement les informations d'un équipement et son historique.

### Échange n° 4

- **Partie / niveau** : Partie 5 – Niveau 2 (semi-guidé).
- **Essai seul avant le prompt** : Je souhaitais ajouter une flèche orientée vers la gauche devant le texte « Retour à la liste », mais je ne savais pas comment afficher ce symbole en HTML.
- **Prompt envoyé** : « Je souhaite afficher une flèche vers la gauche devant le texte "Retour à la liste". Comment puis-je faire cela en HTML ? »
- **Réponse retenue** : Utiliser l'entité HTML `&larr;`, qui permet d'afficher le symbole ←.
- **Réponse rejetée ou modifiée** : Aucune.
- **Vérification effectuée** : Vérification de l'affichage de la flèche dans le navigateur.
- **Apprentissage** : J'ai découvert les entités HTML et leur utilité pour afficher des caractères spéciaux.

### Échange n° 5

- **Partie / niveau** : Partie 5 – Niveau 2 (semi-guidé).
- **Essai seul avant le prompt** : Je souhaitais afficher le titre de l'équipement à gauche et son badge de disponibilité à droite, sur la même ligne, mais je ne savais pas comment répartir les éléments.
- **Prompt envoyé** : « Comment aligner deux éléments sur une même ligne en plaçant le premier à gauche et le second à droite avec Bootstrap ? »
- **Réponse retenue** : Utiliser `d-flex` pour activer Flexbox, `justify-content-between` pour placer les éléments aux deux extrémités, `align-items-center` pour les aligner verticalement au centre, `flex-wrap` pour autoriser le retour à la ligne si l'espace manque et `gap-2` pour ajouter un espacement entre eux.
- **Réponse rejetée ou modifiée** : Aucune.
- **Vérification effectuée** : Vérification de l'alignement du titre et du badge dans le navigateur, notamment lorsque la largeur de l'écran diminue.
- **Apprentissage** : J'ai appris à utiliser les classes utilitaires Flexbox de Bootstrap pour contrôler l'alignement, la répartition et l'espacement des éléments.

### Échange n° 6

- **Partie / niveau** : Partie 5 – Niveau 2 (semi-guidé).
- **Essai seul avant le prompt** : Je souhaitais regrouper les informations d'un équipement dans un encadré bien présenté, avec un espace intérieur, mais je ne savais pas quel composant Bootstrap utiliser.
- **Prompt envoyé** : « Comment présenter les informations d'un équipement dans un bloc encadré avec Bootstrap, avec un espace intérieur ? »
- **Réponse retenue** : Utiliser `card` pour créer une carte Bootstrap et `card-body` pour organiser son contenu avec un espacement intérieur. La classe `mb-4` ajoute une marge en dessous de la carte.
- **Réponse rejetée ou modifiée** : Aucune.
- **Vérification effectuée** : Vérification de l'affichage de l'encadré et de son espacement dans le navigateur.
- **Apprentissage** : J'ai découvert le composant `card` de Bootstrap, qui permet de regrouper visuellement des informations dans un bloc structuré.

### Échange n° 7

- **Partie / niveau** : Partie 6 · Niveau 3 : défis - theme sombre .
- **Essai seul avant le prompt** : Je souhaitais ajouter un thème sombre à la page, avec la possibilité de basculer entre le mode clair et le mode sombre, mais je ne savais pas quel element html modifié.
- **Prompt envoyé** : « Comment ajouter un thème sombre avec `data-bs-theme="dark"` ? »
- **Réponse retenue** : Utiliser l'attribut `data-bs-theme` de Bootstrap 5.3 sur la balise `<html>` et un bouton associé à un événement `click` en JavaScript pour alterner entre les thèmes `light` et `dark`. Le texte du bouton est également actualisé selon le thème actif.
- **Réponse rejetée ou modifiée** : Aucune.
- **Vérification effectuée** : Vérification du changement de thème et de l'actualisation du texte du bouton dans le navigateur.
- **Apprentissage** : J'ai appris à utiliser `data-bs-theme` pour modifier globalement l'apparence d'une page Bootstrap et à manipuler les attributs HTML avec JavaScript grâce à `getAttribute()` et `setAttribute()`.
---

## 4. Erreurs et corrections

| Symptôme ou message | Cause trouvée | Correction | Comment l'éviter |
|---|---|---|---|
| | | | |

---

## 5. Défi de niveau 3 (si réalisé)

- **Défi choisi** (A, B, C ou D) : A – Thème sombre.
- **Démarche suivie** :
  1. Ajout de l'attribut `data-bs-theme="light"` dans la balise `<html>` pour définir le thème clair par défaut.
  2. Ajout d'un bouton dans la barre de navigation pour permettre à l'utilisateur de changer de thème.
  3. Création d'un script JavaScript utilisant un événement `click` pour détecter l'action de l'utilisateur.
  4. Utilisation de `getAttribute()` et `setAttribute()` pour alterner entre les thèmes `light` et `dark`.
  5. Modification du texte du bouton avec `textContent` pour indiquer le thème sélectionné.
  6. Vérification du fonctionnement des deux modes dans le navigateur.

- **Résultat** (captures dans `journal/seance-01/captures/` avec light-theme.png et dark-theme.png )  : Ajout d'un bouton permettant de basculer entre le thème clair et le thème sombre. L'ensemble de la page s'adapte automatiquement au thème choisi grâce à Bootstrap 5.3.

- **Limites constatées** : Le thème sélectionné n'est pas conservé après le rechargement de la page. À chaque nouvelle ouverture, le thème clair est réinitialisé. Une amélioration possible serait d'utiliser `localStorage` pour mémoriser le dernier thème choisi.

| Critère | Bootstrap | Tailwind |
|---|---|---|
| Nombre de classes sur la page liste | Relativement faible grâce aux composants prédéfinis (`card`, `btn`, `table`, etc.). | Généralement plus élevé, car chaque élément utilise plusieurs classes utilitaires (`flex`, `p-4`, `rounded`, `bg-white`, etc.). |
| Lisibilité du HTML | HTML relativement court et facile à lire grâce aux classes qui représentent des composants. | HTML parfois plus chargé, avec de nombreuses classes directement sur les éléments. |
| Rapidité pour obtenir un premier résultat | Très rapide grâce aux composants prêts à l'emploi et aux styles prédéfinis. | Rapide également, mais nécessite de composer soi-même les éléments avec les classes utilitaires. |
| Liberté de personnalisation | Bonne, mais certaines personnalisations nécessitent de surcharger les styles ou d'utiliser Sass. | Très grande, car les styles sont définis directement à partir des classes utilitaires. |

---

## 6. Auto-évaluation finale (sans IA, de mémoire)

**1. Quatre balises sémantiques de structure et leur rôle**

- `<header>` : définit l'en-tête d'une page ou d'une section (logo, titre, etc.).
- `<nav>` : définit une zone de navigation contenant des liens vers les différentes parties du site.
- `<main>` : représente le contenu principal de la page.
- `<footer>` : définit le pied de page ou d'une section (informations complémentaires, droits d'auteur, etc.).

**2. Pourquoi associer `label` et champ avec `for` et `id` ?**

> On associe `label` et le champ avec `for` et `id` pour lier le texte au champ, afin de faciliter le focus au clic, donc le focus sur le champ correspondant

**3. Effet de `col-md-6` à 500 px, puis à 900 px**

> À 500 px, le breakpoint `md` n'est pas atteint : la colonne occupe toute la largeur. À 900 px, elle occupe la moitié de la largeur (6 colonnes sur 12).

**4. Différence entre `container` et `container-fluid`**

> `container` utilise une largeur maximale qui varie selon la taille de l'écran, tandis que `container-fluid` occupe toujours 100 % de la largeur disponible.

**5. Priorité entre `style.css` et Bootstrap pour une même propriété**

> Si les deux fichiers définissent la même propriété, c'est généralement la règle du fichier chargé en dernier qui est appliquée.

**6. Intérêt et coût d'un framework CSS**

> Un framework CSS permet de créer plus rapidement des pages web avec des styles et des composants déjà prêts. Mais il peut alourdir le chargement de la page et limiter certaines personnalisations.
---

## 7. Bilan

- **Une notion maintenant claire** : L'utilisation de la grille Bootstrap (`container`, `row`, `col-md-6`) pour organiser les éléments et adapter leur disposition selon la taille de l'écran.
- **Une notion encore floue** : Le fonctionnement de Flexbox, notamment la différence entre `justify-content` et `align-items`.
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) :
- **Part du travail assistée par l'IA** (estimation en %) : 25 %.
- **Question à poser en début de séance 2** : Comment PHP fonctionne-t-il et comment peut-on l'utiliser pour traiter les données d'un formulaire HTML ?

### Niveau perçu après la séance

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Structure d'une page HTML | ☐ | ☐ | ☐ | ☒ |
| Formulaire HTML | ☐ | ☐ | ☐ | ☒ |
| CSS (sélecteurs, boîte, priorité) | ☐ | ☐ | ☒ | ☐ |
| Grille Bootstrap | ☐ | ☐ | ☒ | ☐ |
| Tests responsive | ☐ | ☐ | ☐ | ☒ |

---

## 8. Liste de contrôle avant rendu

- [ ] Pages validées sans erreur
- [ ] Numéro ETU renseigné en tête de journal
- [ ] Journal placé dans `journal/seance-01/` du dépôt public
- [ ] Captures à 360, 768 et 1280 px dans `journal/seance-01/captures/`
- [ ] Sources placées dans `seance-01/`, commits poussés
- [ ] Tag `seance-01` créé et poussé
