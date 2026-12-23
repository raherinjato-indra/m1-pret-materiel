# Journal de la séance 1 : HTML, CSS et Bootstrap

| | |
|---|---|
| **Numéro ETU** | ETU000075 |
| **Nom et prénom** | RAHERINJATO Indra |
| **Date** | 23/12/2026 |
| **Durée réelle** | |
| **Dépôt public** | https://github.com/raherinjato-indra/m1-pret-materiel.git |
| **Chemin de ce journal** | `journal/seance-01/journal-seance-01.md` |
| **Dernier commit** | |

---

## 1. Avant de commencer (3 min)

Auto-évaluation de départ : cochez le niveau perçu, de 1 (jamais fait) à 4 (je pourrais l'enseigner).

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Structure d'une page HTML | X | ☐ | ☐ | ☐ |
| Formulaire HTML | x | ☐ | ☐ | ☐ |
| CSS (sélecteurs, boîte, priorité) | x | ☐ | ☐ | ☐ |
| Grille Bootstrap | x | ☐ | ☐ | ☐ |
| Tests responsive | x | ☐ | ☐ | ☐ |

---

## 2. Journal des étapes

Une ligne par étape, remplie pendant le travail.

| Heure | Partie | Actions réalisées | Difficulté rencontrée | Solution trouvée |
|---|---|---|---|---|
| 0.3 | 1 | mise en place du repo et page liste.html| | |
| 0.3 | 2 | mise en place formulaire de prêt | | |
| 1 | 3 | habiller avec Bootstrap | | |
| 0.2 | 4 | tests et captures | | |
| 0.5 | 5 | page détail | | |
| 2 | 6 | défis A B C D |  apprentissage tailwind  | lire la doc de tailwind |

### Questions posées par le TP

**Partie 1 : à quoi sert `meta viewport` ? Pourquoi séparer `thead` et `tbody` ?**

> Réponse : je ne sais pas, peut-etre que meta viewport sert à indique au navigateur comment dimensionner et afficher la zone d’affichage de la page html sur différents appareils
On separe thead et tbody peut-etre pour avoir une structure plus clair du tableau.

**Partie 2 : quelle différence entre `id` et `name` ? Laquelle servira à PHP ?**

> Réponse : Peut-etre que l'on peut utiliser name dans les formulaires pour faire passer les valeurs en et les ravoirs apres sur php avec $_GET[''] ou $_POST[''] et que id n'est qu'un selecteur.

**Partie 4 : à quelle largeur la navigation se replie-t-elle ? Quelle classe commande ce seuil ?**

> Réponse : Si c'est dans bootstrap normalement on a peut-etre .navbar-expand-toto (dont toto etant sm, xxl, md,... ) et le replie depend de ces valeurs sm<576px, md<768px, lg<992px, xl<1200px, xxl<1400px  Voir le doc dans Bootstrap!

---

## 3. Journal IA

Aucun usage

### Échange n° 1

- **Partie / niveau** :
- **Essai seul avant le prompt** (durée, résultat) :
- **Prompt envoyé** :
- **Réponse retenue** (résumé) :
- **Réponse rejetée ou modifiée**, avec la raison :
- **Vérification effectuée** (documentation, test dans le navigateur, validateur) :
- **Apprentissage** (une phrase, avec vos mots) :

### Échange n° 2

- **Partie / niveau** :
- **Essai seul avant le prompt** :
- **Prompt envoyé** :
- **Réponse retenue** :
- **Réponse rejetée ou modifiée** :
- **Vérification effectuée** :
- **Apprentissage** :

*(Dupliquez le bloc autant de fois que nécessaire.)*

---

## 4. Erreurs et corrections

| Symptôme ou message | Cause trouvée | Correction | Comment l'éviter |
|---|---|---|---|
| | | | |

---

## 5. Défi de niveau 3 (si réalisé)

- **Défi choisi** (A, B, C ou D) : A,B,C,D
- **Démarche suivie** : A: rajout bouton et javascript | B: inspecter les boutons, voir les variables sur doc bootstrap et modifier ce qui est modifiable rajouter .classe dans le fichier css pour les variables non modifiables | C: voir doc Tailwind, modifier un a un les classes petit a petit et comparer la page à chaque fois avec le code bootstrap pour avoir le rendu final | D: heberger la page car il faut etre dans http/https pour pouvoir tester et puis  verifier dans l'outil de chrome ,rajout meta description et h1 pour le formulaire pour le pb de SEO
- **Résultat** (captures dans `journal/seance-01/captures/`) :
- **Limites constatées** : A: il faut tout refaire les codes a chaque fois pour chaque page , pb de redondence de code surtout pour le header, footeur, pour tout ceux qui ne changent pas pour tout le site |B: pour du scss c'est un peu plus facile mais dans notre cas, il ne suffit pas de mettre --bs-primary: #222E76, il aussi faut redefinir dans le css la couleur de certain classe comportant le terme primary ex .btn-outline-primary s| C: certain composants sur bootstrap n'on pas l'equivalence sur tailwind ex: pas ne toggle pour le navbar mode mobile, il faut creer un script pour le faire fonctionner , remarque: ca prend du temps pour voir a chaque fois quelle classe teilwind est l'equivalent de la classe bootstrap |D: on ne peut pas enlever les codes css et javascript que l'on n'utilise pas dans bootstrap  

Pour le défi C (Tailwind), complétez la comparaison :

| Critère | Bootstrap | Tailwind |
|---|---|---|
| Nombre de classes sur la page liste | 33 | 71 alors que pas fini totalement |
| Lisibilité du HTML | plus light | moins lisible que bootstrap |
| Rapidité pour obtenir un premier résultat | rapide | lent |
| Liberté de personnalisation |  | plus personalisable |

---

## 6. Auto-évaluation finale (sans IA, de mémoire)

**1. Quatre balises sémantiques de structure et leur rôle**

> <header> : header <nav>: navbar <footer>: pied de page <main> : contenu

**2. Pourquoi associer `label` et champ avec `for` et `id` ?**

> pour faire savoir au navigateur quel texte appartient à quel champ.

**3. Effet de `col-md-6` à 500 px, puis à 900 px**

> 500 px no effect puis  900 px-> taille en 1/2

**4. Différence entre `container` et `container-fluid`**

>  container-fluid s'étend toujours sur 100% de la largeur de la fenêtre quelle que soit sa taille.

**5. Priorité entre `style.css` et Bootstrap pour une même propriété**

> style.css va redefinir ce qui est dans Bootstrap

**6. Intérêt et coût d'un framework CSS**

> rapidite de developpement, code plus leger diminue la redondance, standardisation du code 

---

## 7. Bilan

- **Une notion maintenant claire** : structure general HTML, Bootstrap et initiation Tailwind
- **Une notion encore floue** : Tailwind plus pousse 
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) : 
- **Part du travail assistée par l'IA** (estimation en %) : 0 
- **Question à poser en début de séance 2** :

### Niveau perçu après la séance

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Structure d'une page HTML | ☐ | ☐ | ☐ | x |
| Formulaire HTML | ☐ | ☐ | ☐ | x |
| CSS (sélecteurs, boîte, priorité) | ☐ | ☐ | ☐ | x |
| Grille Bootstrap | ☐ | ☐ | ☐ | x |
| Tests responsive | ☐ | ☐ | ☐ | X |

---

## 8. Liste de contrôle avant rendu

- [ ] Pages validées sans erreur
- [ ] Numéro ETU renseigné en tête de journal
- [ ] Journal placé dans `journal/seance-01/` du dépôt public
- [ ] Captures à 360, 768 et 1280 px dans `journal/seance-01/captures/`
- [ ] Sources placées dans `seance-01/`, commits poussés
- [ ] Tag `seance-01` créé et poussé
