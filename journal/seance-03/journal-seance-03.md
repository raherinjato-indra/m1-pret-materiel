# Journal de la séance 3 : point d'entrée unique et routage

| | |
|---|---|
| **Numéro ETU** | ETU000075 |
| **Nom et prénom** |  RAHERINJATO indra |
| **Date** | 25/12/2026 |
| **Durée réelle** | |
| **Dépôt public** | https://github.com/raherinjato-indra/m1-pret-materiel.git  |
| **Chemin de ce journal** | `journal/seance-03/journal-seance-03.md` |
| **Dernier commit** | |
| **Système et version de PHP** | windows PHP 8.6.0 |

---

## 1. Avant de commencer (3 min)

Auto-évaluation de départ : cochez le niveau perçu, de 1 (jamais fait) à 4 (je pourrais l'enseigner).

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Lire une requête HTTP (méthode, chemin) | X | ☐ | ☐ | ☐ |
| Écrire une expression régulière simple | X | ☐ | ☐ | ☐ |
| Organiser du code en plusieurs fichiers | X | ☐ | ☐ | ☐ |
| Utiliser les fonctions de mise en tampon (`ob_start`) | X | ☐ | ☐ | ☐ |
| Notions de sécurité d'un serveur web | X | ☐ | ☐ | ☐ |

Notez aussi, en trois lignes, les trois défauts de la séance 2 que vous avez repérés à la fin du TP précédent.
  1. a chaque appel dans une page on creer la connection vers la base 
  2. je rajoute le fait que si on rajoute un CRUD pour un nouvel entite, on est re-obliger de creer les fichiers 
  3. Fonctionnalité limité, pas d'insertion ou suppression d'équipement.
---

## 2. Journal des étapes

| Heure | Partie | Actions réalisées | Difficulté rencontrée | Solution trouvée |
|---|---|---|---|---|
| 1 | 1 | mise en place de l'environnement:  index.php, helpers.php, config.php | savoir quel code passe | |
| 2 | 2 | mise en place routes.php, router.php, action.php et assemblage dans index.php | comprendre la logique du code | tester petit a petit les parties du codes pour savoir quelle fonction utiliser après faire du puzzle |
| | 3 | | | |
| | 4 | | | |
| | 5 | | | |
| | 6 | | | |

### Questions posées par le TP

**Partie 1 : quelle différence de comportement entre `/equipements` et `/equipements/` avant et après `rtrim` ? Pourquoi `public/` est-il passé en racine du serveur plutôt que `seance-03/` ?**

> Réponse : 1.1 Observer la requête : seule $_SERVER['REQUEST_METHOD'] reste identique |  /equipements` et `/equipements/  ne sont pas le meme URI  et chemin avant rtrim. Aprés rtrim les 2 pointeront sur /equipements. Dans public/ il y a juste index.php du coup seul point d'entrer.

**Partie 2 : que signifie l'opérateur `...` dans `$action(...)` ? Pourquoi distinguer 404 et 405 ? Quel est l'intérêt de convertir les paramètres en entiers à cet endroit ?**

> Réponse : ...  transforme les éléments du tableau en arguments séparés. Car ce sont 2 choses differentes et pour faciliter le debuggage. Les chiffres plus d'un charactère seront traduits en string du coup l'intérêt de convertir en entier.

**Partie 3 : combien de fichiers PHP sont accessibles directement depuis le navigateur ? Que contenait chaque ancienne page que vous avez désormais écrit une seule fois ?**

> Réponse : public/index.php  

**Partie 5 : quelle règle d'architecture déduisez-vous pour les fichiers de configuration, les mots de passe et les bases de données ?**

> Réponse : Les fichiers sensibles ne doivent pas se trouver dans le dossier public car ils seront téléchargeable depuis le navigateur.

---

## 3. Tests du routeur (partie 4)

| Test | Résultat observé | Conforme à l'attendu ? |
|---|---|---|
| `GET /` | 200 | |
| `GET /equipements/` | 200 | |
| `GET /equipements/3?q=x` | 200 | |
| `GET /equipements/999` | 404 | |
| `GET /equipements/abc` | 404 | |
| `POST /equipements` | 405 | |
| `GET /prets/3/retour` | 405 | |
| `POST /prets/3/retour` (prêt déjà rendu) | Premier retour du prêt 303 car non encore rendu, dans le 2em test du meme url: 409 | |
| `GET /index.php` | 404 | |

---

## 4. Expérience de la partie 5 : exposer la base

- **Adresse testée et code obtenu pour `/pret.sqlite` avec la base dans `public/`** : http://localhost:8000/pret.sqlite >  on peut telecharger la base
- **Codes obtenus pour `/src/db.php`, `/templates/layout.php`, `/data/pret.sqlite` avec la base remise dans `data/`** : 404
- **Explication du risque** : php -S localhost:8000 -t public on pointe le repertoire public comme cible et dedans il n'y a que index.html. Dans le on met d'autres fichiers que index.html, on peut alors avec directement acces a ce ficher pas url car par defaut le serveur va chercher ce fichier en premier et s'il le trouve pas il va chercher à executer index.html et puis index.php
- **Règle d'architecture retenue** :
Seul le dossier public/ est accessible depuis le web et doit juste contenir des fichiers non sensibles comme des images, css, javascript.

---

## 5. Journal IA

Un bloc par échange. Si aucune IA n'est utilisée, écrivez « aucun usage » et passez à la section suivante.

### Échange n° 1

- **Partie / niveau** : partie 
- **Essai seul avant le prompt (durée, résultat)** : 
- **Prompt envoyé** : 
- **Réponse retenue (résumé)** :
- **Réponse rejetée ou modifiée, avec la raison** :
- **Vérification effectuée (documentation, test, relecture du code)** :
- **Apprentissage (une phrase, avec vos mots)** :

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

| success message ne s'affiche que sur un url | pb bloc utilié seulement sur detail.php | migration vers layout.html | |
| ficher .log ne se cree pas dans certans cas | a ete creer dans helpers et utilise sur un action  | utiliser sur index.php directement pour ne pas confondre un truc global et un truc fait distinctement | |
| .....| tsy azoko fa naninona ty no partie 6? en plus efa vita le code tsy tadidy daholo ny erreurs azo tao de tsy afaka journalisena daholo!!!!! | tena tokony asina soratra ao amle TP-seance-03-point-entree-unique hoe ataovy ato ny erreuranareo | afindra any am fichier hafa angamba hoe inona daholo ny erreurs azo tao |
---

## 7. Défi de niveau 3 (si réalisé)

- **Défi choisi** (A, B, C ou D) : A B C D
- **Démarche suivie** :
- **Résultat** (captures dans `journal/seance-03/captures/`) :
- **Limites constatées** :

---

## 8. Auto-évaluation finale (sans IA, de mémoire)

**1. Définissez le point d'entrée unique et indiquez le problème de la séance 2 qu'il résout**

> 

**2. Pourquoi `public/` est-il le seul dossier exposé par le serveur ?**

> 

**3. Que contient `$_SERVER['REQUEST_URI']` et comment isole-t-on le chemin ?**

> 

**4. Quelle différence entre une erreur 404 et une erreur 405 ?**

> 

**5. Quel est le rôle de `ob_start()` et `ob_get_clean()` dans la fonction `vue()` ?**

> 

**6. Deux défauts de l'organisation actuelle (fonctions globales, SQL dans les actions...)**

> 

---

## 9. Bilan

- **Une notion maintenant claire** :
- **Une notion encore floue** :
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) :
- **Part du travail assistée par l'IA** (estimation en %) :
- **Trois limites de mon code actuel (pour la séance 4)** :
  1.
  2.
  3.
- **Question à poser en début de séance 4** :

### Niveau perçu après la séance

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Lire une requête HTTP (méthode, chemin) | ☐ | ☐ | ☐ | ☐ |
| Écrire une expression régulière simple | ☐ | ☐ | ☐ | ☐ |
| Organiser du code en plusieurs fichiers | ☐ | ☐ | ☐ | ☐ |
| Utiliser les fonctions de mise en tampon (`ob_start`) | ☐ | ☐ | ☐ | ☐ |
| Notions de sécurité d'un serveur web | ☐ | ☐ | ☐ | ☐ |

---

## 10. Liste de contrôle avant rendu

- [ ] `php init.php` recrée la base et `php -S localhost:8000 -t public` démarre l'application
- [ ] Aucun fichier PHP hors de `public/index.php` n'est accessible directement
- [ ] Numéro ETU renseigné en tête de journal
- [ ] Journal placé dans `journal/seance-03/` du dépôt public
- [ ] Captures dans `journal/seance-03/captures/`
- [ ] Sources placées dans `seance-03/`, commits poussés
- [ ] Tag `seance-03` créé et poussé
