# Journal de la séance 4 : MVC fait maison

| | |
|---|---|
| **Numéro ETU** | ETU000075 |
| **Nom et prénom** | RAHERINJATO Indra |
| **Date** | 23/12/2026 |
| **Durée réelle** | |
| **Dépôt public** | https://github.com/raherinjato-indra/m1-pret-materiel.git |
| **Chemin de ce journal** | `journal/seance-04/journal-seance-04.md` |
| **Dernier commit** | |
| **Système et version de PHP** | 8.6.0 |

---

## 1. Avant de commencer (3 min)

Auto-évaluation de départ : cochez le niveau perçu, de 1 (jamais fait) à 4 (je pourrais l'enseigner).

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Écrire une classe PHP (méthodes, propriétés, `static`) | ☐ | x | ☐ | ☐ |
| Utiliser les espaces de noms et le chargement automatique | ☐ | x | ☐ | ☐ |
| Séparer modèle, vue et contrôleur | ☐ | x | ☐ | ☐ |
| Écrire un test automatisé simple | ☐ | x | ☐ | ☐ |
| Expliquer une règle de dépendance entre couches | ☐ | x | ☐ | ☐ |

Notez aussi lesquelles des trois limites de la séance 3 la séance 4 doit traiter.
SQL direct avec les actions
---

## 2. Journal des étapes

| Heure | Partie | Actions réalisées | Difficulté rencontrée | Solution trouvée |
|---|---|---|---|---|
| | 1 | | | |
| | 2 | | | |
| | 3 | | | |
| | 4 | | | |
| | 5 | | | |
| | 6 | | | |

### Questions posées par le TP

**Partie 1 : que signifie `static` devant une méthode ? Pourquoi la connexion est-elle conservée dans une propriété statique ? Quelle différence entre `self::` et `$this->` ?**

> Réponse : `static` devant une méthode signifie aue la méthode appartient à la classe et non à un objet. 

Pourquoi la connexion est-elle conservée dans une propriété statique ? > Pour qu'elle soit partagée par tous les appels pendant la requête. La connexion est créée une seule fois, au premier besoin, puis réutilisée.

Quelle différence entre `self::` et `$this->` ? > Il n'y a pas de $this dans une méthode static

**Partie 2 : quand PHP appelle-t-il la fonction du chargeur ? Que se passe-t-il si le nom du fichier ne correspond pas au nom de la classe ?**

> Réponse : PHP appelle la fonction du chargeur au moment où le code a besoin d’une classe qui n’est pas encore chargée. Si le nom du fichier ne correspond pas au nom de la classe il y a erreur Class "..." not found 


**Partie 3 : pourquoi la méthode `erreur()` du contrôleur de base est-elle publique ? Que gagne-t-on à regrouper la validation dans le modèle ?**

> Réponse : Parce que le routeur l’appelle de l’extérieur, pour les erreurs 404 et 405

**Partie 4 : quelles parties de l'application restent impossibles à tester ainsi, et pourquoi ?**

> Réponse : On appelle juste les classes modeles et on fait les tests directement dessus sans passer par les URLs le reste du squelette (Router, Contrôlers, Vues, Request) n'est pas inclu dans le test.

**Partie 5 : combien de fichiers la règle des 14 jours a-t-elle demandé de modifier, et lesquels ? Comment se compare l'effort avec celui de la séance 2 ?**

> Réponse : Seule app\Models\Pret.php est modifié. Dans la séance 2 c'est seulement un fichier aussi qui est formulaire.php mais dans Pret.php le test est dans une fonction ne dependant de rien et utilisable à volonter.

---

## 3. Résultats de `php tests/modeles.php` et audit des dépendances (partie 5)

| Test | Résultat observé | Conforme à l'attendu ? |
|---|---|---|
| Nombre de vérifications écrites et nombre réussies | la commande n'affiche rien sous Git Bash | oui |
| `grep -rn "Database" app/Controllers app/Views` | la commande n'affiche rien sous Git Bash | oui |
| `grep -rnE "echo|<html|<div" app/Models` | la commande n'affiche rien sous Git Bash | oui |
| `grep -rnE "\$_GET|\$_POST" app/Models app/Views` | la commande n'affiche rien sous Git Bash | oui |
| Routes de la séance 3 conservées (codes 200, 404, 405, 302) | oui | |

---

## 4. Expérience A de la partie 5 : modifier une règle de gestion

- **Règle ajoutée (durée maximale de 14 jours) et fichiers modifiés** : elseif (self::dateValide($valeurs['date_sortie']) && (new DateTime($valeurs['date_sortie']))->diff(new DateTime($valeurs['date_retour']))->days > 14) {$erreurs[] = 'Un prêt ne peut pas dépasser 14 jours.';} dans app\Models\Pret.php
- **Même modification dans la séance 2 : fichiers concernés** :  formulaire.php
- **Conclusion sur la séparation des responsabilités** : Lisibilité du code ++ et tests unitaire par module faisable

---

## 5. Journal IA

Un bloc par échange. Si aucune IA n'est utilisée, écrivez « aucun usage » et passez à la section suivante.

### Échange n° 1

- **Partie / niveau** :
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
| Fatal error: Uncaught Error: Call to undefined function App\Core\construire_motif() in C:\rojo\m1-pret-materiel\seance-04\app\Core\Router.php:20 Stack trace: #0 C:\rojo\m1-pret-materiel\seance-04\public\index.php(10): App\Core\Router->repartir(Object(App\Core\Request)) #1 {main} thrown in C:\rojo\m1-pret-materiel\seance-04\app\Core\Router.php on line 20 | oublie de faire un $this-> | preg_match($this->construire_motif($route), $requete->chemin(), $trouve) !== 1 | |
| Warning: Undefined variable $methode in C:\rojo\m1-pret-materiel\seance-04\app\Core\Router.php on line 27 Fatal error: Cannot redeclare class App\Core\Router (previously declared in C:\rojo\m1-pret-materiel\seance-04\app\Core\Router.php:4) in C:\rojo\m1-pret-materiel\seance-04\app\Core\Controller.php on line 4 Stack trace: #0 C:\rojo\m1-pret-materiel\seance-04\app\autoload.php(11): require() #1 C:\rojo\m1-pret-materiel\seance-04\app\Core\Router.php(39): {closure:C:\rojo\m1-pret-materiel\seance-04\app\autoload.php:2}('App\\Core\\Contro...') #2 C:\rojo\m1-pret-materiel\seance-04\public\index.php(10): App\Core\Router->repartir(Object(App\Core\Request)) #3 {main} | $methode est maintenant dans $requete | $requete->methode() | |
|Fatal error: Uncaught Error: Undefined constant App\Models\Equipement::ETATS in C:\rojo\m1-pret-materiel\seance-04\app\Controllers\AccueilController.php:12 Stack trace: #0 C:\rojo\m1-pret-materiel\seance-04\app\Core\Router.php(36): App\Controllers\AccueilController->index() #1 C:\rojo\m1-pret-materiel\seance-04\public\index.php(10): App\Core\Router->repartir(Object(App\Core\Request)) #2 {main} thrown in C:\rojo\m1-pret-materiel\seance-04\app\Controllers\AccueilController.php on line 12| la constante qui gère les Etats a été oublié | App\Models\Equipement rajout de  public const ETATS = ['Disponible', 'Prêté', 'En panne']; ||
|Fatal error: Uncaught Error: Class "App\Models\PDO" not found in C:\rojo\m1-pret-materiel\seance-04\app\Models\Equipement.php:46 Stack trace: #0 C:\rojo\m1-pret-materiel\seance-04\app\Controllers\AccueilController.php(16): App\Models\Equipement::decompte() #1 C:\rojo\m1-pret-materiel\seance-04\app\Core\Router.php(36): App\Controllers\AccueilController->index() #2 C:\rojo\m1-pret-materiel\seance-04\public\index.php(10): App\Core\Router->repartir(Object(App\Core\Request)) #3 {main} thrown in C:\rojo\m1-pret-materiel\seance-04\app\Models\Equipement.php on line 46 | classe PDO non trouvé | use PDO  dans class Equipement.php | |
| Les messages de confirmation ne s’affichent plus. | code de session oublié | session_start(); dans index.php avant initialisation $routeur ||

---

## 7. Défi de niveau 3 (si réalisé)

- **Défi choisi** (A, B, C ou D) :
- **Démarche suivie** :
- **Résultat** (captures dans `journal/seance-04/captures/`) :
- **Limites constatées** :

---

## 8. Auto-évaluation finale (sans IA, de mémoire)

**1. Rôle du modèle, de la vue et du contrôleur, en une phrase chacun**

> 

**2. Deux règles de dépendance entre modèle, vue et contrôleur**

> 

**3. Rôle du chargeur automatique et association d'une classe à un fichier**

> 

**4. Pourquoi tester un modèle sans passer par le navigateur ?**

> 

**5. Différence entre une méthode `static` et une méthode d'instance, avec un exemple de chaque dans l'application**

> 

**6. Deux limites de ce MVC fait maison**

> 

---

## 9. Bilan

- **Une notion maintenant claire** :
- **Une notion encore floue** :
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) :
- **Part du travail assistée par l'IA** (estimation en %) :
- **Trois éléments de code écrits à la main qu'une bibliothèque pourrait fournir (pour la séance 5)** :
  1.
  2.
  3.
- **Question à poser en début de séance 5** :

### Niveau perçu après la séance

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Écrire une classe PHP (méthodes, propriétés, `static`) | ☐ | ☐ | ☐ | ☐ |
| Utiliser les espaces de noms et le chargement automatique | ☐ | ☐ | ☐ | ☐ |
| Séparer modèle, vue et contrôleur | ☐ | ☐ | ☐ | ☐ |
| Écrire un test automatisé simple | ☐ | ☐ | ☐ | ☐ |
| Expliquer une règle de dépendance entre couches | ☐ | ☐ | ☐ | ☐ |

---

## 10. Liste de contrôle avant rendu

- [ ] `php init.php`, `php tests/modeles.php` et `php -S localhost:8000 -t public` fonctionnent
- [ ] Aucune requête SQL dans les contrôleurs et les vues, aucun HTML dans les modèles
- [ ] Numéro ETU renseigné en tête de journal
- [ ] Journal placé dans `journal/seance-04/` du dépôt public
- [ ] Captures dans `journal/seance-04/captures/`
- [ ] Sources placées dans `seance-04/`, commits poussés
- [ ] Tag `seance-04` créé et poussé
