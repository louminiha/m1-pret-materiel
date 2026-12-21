# Journal de la séance 1 : HTML, CSS et Bootstrap

| | |
|---|---|
| **Numéro ETU** | ETU003224 |
| **Nom et prénom** | RAZANAKOTO Miharisoa Hasimanitriniaina |
| **Date** | 21/12/2026 |
| **Durée réelle** | |
| **Dépôt public** | https://github.com/louminiha/m1-pret-materiel.git |
| **Chemin de ce journal** | `journal/seance-01/journal-seance-01.md` |
| **Dernier commit** |`Refactor formulaire.html: restructure HTML for improved layout, add Bootstrap classes for styling, and enhance form accessibility.`|

---

## 1. Avant de commencer (3 min)

Auto-évaluation de départ : cochez le niveau perçu, de 1 (jamais fait) à 4 (je pourrais l'enseigner).

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Structure d'une page HTML | ☐ | ☐ | ☒ | ☐ |
| Formulaire HTML | ☐ | ☐ | ☒ | ☐ |
| CSS (sélecteurs, boîte, priorité) | ☐ | ☒ | ☐ | ☐ |
| Grille Bootstrap | ☐ | ☐ | ☒ | ☐ |
| Tests responsive | ☐ | ☐ | ☒ | ☐ |

---

## 2. Journal des étapes

Une ligne par étape, remplie pendant le travail.

| Heure | Partie | Actions réalisées | Difficulté rencontrée | Solution trouvée |
|---|---|---|---|---|
| 10:15 | 1 | Squelette `liste.html` complété (8 trous), 4 équipements saisis, validateur W3C passé | 2 erreurs au validateur : `<th>` hors `<tr>` et `lang` manquant | Relu le message d'erreur ligne par ligne, corrigé en 5 min |
| 14:30 | 2 | Formulaire formulaire.html complété, champs obligatoires et types (email, date) définis. Tests de validation native effectués (champ vide, e-mail incorrect), association des labels vérifiée | Confusion sur le fonctionnement de la validation native et le format d'un e-mail valide | Testé avec une adresse e-mail invalide puis valide ; constaté les messages d'erreur automatiques du navigateur et le focus au clic sur un label |
| | 3 | | | |
| | 4 | | | |
| | 5 | | | |
| | 6 | | | |

### Questions posées par le TP

**Partie 1 : à quoi sert `meta viewport` ? Pourquoi séparer `thead` et `tbody` ?**

> Réponse : `meta viewport` indique au navigateur mobile d'utiliser la largeur réelle de l'écran. Sans cette balise, le téléphone affiche la page comme sur un ordinateur, puis la réduit : tout devient minuscule. Il est important de séparer thead et thbody afin de distinguer les en-têtes du 
tableau de ses éléments .

**Partie 2 : quelle différence entre `id` et `name` ? Laquelle servira à PHP ?**

> Réponse : la difference entre `id` et `name` c'est que id va servir à identifier un element dans une page HTML tandis que name va servir à transmettre ou envoyer cette valeur au serveur.
`name` est l'attribut qui va servir côté php afin d'obtenir la valeur du champ qui possède ce `name`
 
**Partie 4 : à quelle largeur la navigation se replie-t-elle ? Quelle classe commande ce seuil ?**

> Réponse :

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

---

## 4. Erreurs et corrections

| Symptôme ou message | Cause trouvée | Correction | Comment l'éviter |
|---|---|---|---|
| | | | |

---

## 5. Défi de niveau 3 (si réalisé)

- **Défi choisi** (A, B, C ou D) :
- **Démarche suivie** :
- **Résultat** (captures dans `journal/seance-01/captures/`) :
- **Limites constatées** :

Pour le défi C (Tailwind), complétez la comparaison :

| Critère | Bootstrap | Tailwind |
|---|---|---|
| Nombre de classes sur la page liste | | |
| Lisibilité du HTML | | |
| Rapidité pour obtenir un premier résultat | | |
| Liberté de personnalisation | | |

---

## 6. Auto-évaluation finale (sans IA, de mémoire)

**1. Quatre balises sémantiques de structure et leur rôle**

> 

**2. Pourquoi associer `label` et champ avec `for` et `id` ?**

> 

**3. Effet de `col-md-6` à 500 px, puis à 900 px**

> 

**4. Différence entre `container` et `container-fluid`**

> 

**5. Priorité entre `style.css` et Bootstrap pour une même propriété**

> 

**6. Intérêt et coût d'un framework CSS**

> 

---

## 7. Bilan

- **Une notion maintenant claire** :
- **Une notion encore floue** :
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) :
- **Part du travail assistée par l'IA** (estimation en %) :
- **Question à poser en début de séance 2** :

### Niveau perçu après la séance

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Structure d'une page HTML | ☐ | ☐ | ☐ | ☐ |
| Formulaire HTML | ☐ | ☐ | ☐ | ☐ |
| CSS (sélecteurs, boîte, priorité) | ☐ | ☐ | ☐ | ☐ |
| Grille Bootstrap | ☐ | ☐ | ☐ | ☐ |
| Tests responsive | ☐ | ☐ | ☐ | ☐ |

---

## 8. Liste de contrôle avant rendu

- [ ] Pages validées sans erreur
- [ ] Numéro ETU renseigné en tête de journal
- [ ] Journal placé dans `journal/seance-01/` du dépôt public
- [ ] Captures à 360, 768 et 1280 px dans `journal/seance-01/captures/`
- [ ] Sources placées dans `seance-01/`, commits poussés
- [ ] Tag `seance-01` créé et poussé
