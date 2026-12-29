# Journal de la séance 5 : Flight PHP

| | |
|---|---|
| **Numéro ETU** | ETU000075 |
| **Nom et prénom** | RAHERINJATO Indra  |
| **Date** | 29/12/2026  |
| **Durée réelle** | |
| **Dépôt public** | https://github.com/raherinjato-indra/m1-pret-materiel.git |
| **Chemin de ce journal** | `journal/seance-05/journal-seance-05.md` |
| **Dernier commit** | |
| **Système et version de Composer et PHP** | Windows, Composer  2.11.4  PHP 8.6.0   |

---

## 1. Avant de commencer (3 min)

Auto-évaluation de départ : cochez le niveau perçu, de 1 (jamais fait) à 4 (je pourrais l'enseigner).

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Utiliser Composer (`require`, `install`, `dump-autoload`) | X | ☐ | ☐ | ☐ |
| Déclarer des routes avec contraintes | ☐ | X | ☐ | ☐ |
| Lire et produire une requête et une réponse HTTP avec un framework | ☐ | X | ☐ | ☐ |
| Lire le code source d'une bibliothèque | ☐ | X | ☐ | ☐ |
| Comparer code maison et framework | ☐ | X | ☐ | ☐ |

Rappelez les trois éléments de code écrits à la main que vous aviez notés à la fin de la séance 4.
  1. La Validation
  2. autoload.php ?
  3. Routeur.php ?
  
---

## 2. Journal des étapes

| Heure | Partie | Actions réalisées | Difficulté rencontrée | Solution trouvée |
|---|---|---|---|---|
| 0.5 | 1 | installer composer, mise en place de composer.json | | |
| 2 | 2 | installation flight | Erreurs 500, recherche de la doc | https://github.com/flightphp/core https://docs.flightphp.com/en/v3/install/ |
| | 3 | | | |
| | 4 | | | |
| | 5 | | | |
| | 6 | | | |

### Questions posées par le TP

**Partie 1 : que contient `composer.lock` et pourquoi le versionne-t-on ? Quelle différence entre `composer install` et `composer update` ?**

> Réponse : composer.lock La liste des paquets réellement installés, avec leurs versions exactes, les dépendances, l'endroit d'où viennent les deports. On le versionne pour que ceux qui utilise l'application puisse avoir la meme version des dependances. Et une empreinte (content-hash) pour détecter que composer.json a changé ou pas.
La differnece entre composer install et update: composer install installe les versions dans composer.lock et composer update (mise à jour) installe la version la plus récente permise par composer.json

**Partie 2 : qui crée l'objet contrôleur : votre code ou Flight ? Que se passe-t-il si une méthode de contrôleur déclare un paramètre `int $id` ? Notez le message d'erreur exact et son explication.**

> Réponse : Flight crée l'objet contrôleur. Si on déclare un paramètre 'int $id' on une belle erreur 500 voir dans liste des erreus en dessous. Notez le message d'erreur -> voir dans la liste des erreus, Flight met un string et refuse la conversion au lieu de mettre un entier.

**Partie 4 : quelle conclusion tirez-vous du tableau de comparaison : fonctions prises en charge par le micro-framework, et éléments restant à votre charge ?**

> Réponse :

**Partie 5 : quelle différence de comportement avec votre routeur de la séance 4 ? Qu'apporte la lecture du code source par rapport à la documentation ?**

> Réponse :

---

## 3. Vérifications des routes avec Flight

| Test | Résultat observé | Conforme à l'attendu ? |
|---|---|---|
| `GET /` | | |
| `GET /equipements/2` | | |
| `GET /equipements/abc` | | |
| `GET /equipements/999` | | |
| `POST /prets/nouveau` avec des données invalides | | |
| `POST /prets/nouveau` avec des données valides (code de redirection) | | |
| `GET /prets/3/retour` (route déclarée en POST seulement) | | |
| `php tests/modeles.php` | | |

---

## 4. Expérience de la partie 5 : lire le code de Flight

- **Fichier et ligne où `@id:[0-9]+` devient une expression régulière** :
- **Code obtenu pour `GET /prets/3/retour` et endroit du code source qui le décide** :
- **Code de redirection par défaut de Flight, comparé à celui de la séance 4** :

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
| 404 Not Found | Partie 2.1  apres avoir changer public/index.php | | |
| 500 Internal Server Error | Partie 2.2  apres avoir changer config/routes.php | | |
| 500 Internal Server Error | Partie 2.3 apres avoir changer EquipementController::liste() | Flight::set('flight.debug', true); | |
| App\Core\Controller::__construct(): Argument #1 ($requete) must be of type App\Core\Request, flight\Engine given, called in C:\rojo\m1-pret-materiel\seance-05\vendor\flightphp\core\flight\core\Dispatcher.php on line 341 (0)| Probleme de Controller | supprimer l'heritage de la classe AccueilController et definir la fonction vue | mettre vue() dans une endroit global à tous les App\Controllers|
| 500 Internal Server Error App\Controllers\EquipementController::detail(): Argument #1 ($id) must be of type int, string given, called in C:\rojo\m1-pret-materiel\seance-05\vendor\flightphp\core\flight\core\Dispatcher.php on line 344 (0) #0 C:\rojo\m1-pret-materiel\seance-05\vendor\flightphp\core\flight\core\Dispatcher.php(344): App\Controllers\EquipementController->detail('2') #1 C:\rojo\m1-pret-materiel\seance-05\vendor\flightphp\core\flight\Engine.php(659): flight\core\Dispatcher->execute(Array, Array) #2 C:\rojo\m1-pret-materiel\seance-05\vendor\flightphp\core\flight\core\FilteredCallable.php(52): flight\Engine->_start() #3 C:\rojo\m1-pret-materiel\seance-05\vendor\flightphp\core\flight\core\Dispatcher.php(105): flight\core\FilteredCallable->__invoke() #4 C:\rojo\m1-pret-materiel\seance-05\vendor\flightphp\core\flight\Engine.php(149): flight\core\Dispatcher->run('start', Array) #5 C:\rojo\m1-pret-materiel\seance-05\vendor\flightphp\core\flight\Flight.php(122): flight\Engine->__call('start', Array) #6 C:\rojo\m1-pret-materiel\seance-05\public\index.php(12): Flight::__callStatic('start', Array) #7 {main} | Partie 2.3 detail(int $id) | detail(string $id) et caste en int ||
| 500 Internal Server Error Undefined property: App\Controllers\PretController::$requete (2) #0 C:\rojo\m1-pret-materiel\seance-05\app\Controllers\PretController.php(52): flight\Engine->handleError(2, 'Undefined prope...', 'C:\\rojo\\m1-pret...', 52) #1 C:\rojo\m1-pret-materiel\seance-05\app\Controllers\PretController.php(11): App\Controllers\PretController->valeurs() #2 C:\rojo\m1-pret-materiel\seance-05\vendor\flightphp\core\flight\core\Dispatcher.php(344): App\Controllers\PretController->formulaire() #3 C:\rojo\m1-pret-materiel\seance-05\vendor\flightphp\core\flight\Engine.php(659): flight\core\Dispatcher->execute(Array, Array) #4 C:\rojo\m1-pret-materiel\seance-05\vendor\flightphp\core\flight\core\FilteredCallable.php(52): flight\Engine->_start() #5 C:\rojo\m1-pret-materiel\seance-05\vendor\flightphp\core\flight\core\Dispatcher.php(105): flight\core\FilteredCallable->__invoke() #6 C:\rojo\m1-pret-materiel\seance-05\vendor\flightphp\core\flight\Engine.php(149): flight\core\Dispatcher->run('start', Array) #7 C:\rojo\m1-pret-materiel\seance-05\vendor\flightphp\core\flight\Flight.php(122): flight\Engine->__call('start', Array) #8 C:\rojo\m1-pret-materiel\seance-05\public\index.php(12): Flight::__callStatic('start', Array) #9 {main} | partie 3 lors mise en place Flight dans PretController | changer tous les $this->requete->post par une fonction champ_post() || 
| 500 Internal Server Error Call to undefined function App\Controllers\confirmer() (0) #0 C:\rojo\m1-pret-materiel\seance-05\vendor\flightphp\core\flight\core\Dispatcher.php(344): App\Controllers\PretController->enregistrer() #1 C:\rojo\m1-pret-materiel\seance-05\vendor\flightphp\core\flight\Engine.php(659): flight\core\Dispatcher->execute(Array, Array) #2 C:\rojo\m1-pret-materiel\seance-05\vendor\flightphp\core\flight\core\FilteredCallable.php(52): flight\Engine->_start() #3 C:\rojo\m1-pret-materiel\seance-05\vendor\flightphp\core\flight\core\Dispatcher.php(105): flight\core\FilteredCallable->__invoke() #4 C:\rojo\m1-pret-materiel\seance-05\vendor\flightphp\core\flight\Engine.php(149): flight\core\Dispatcher->run('start', Array) #5 C:\rojo\m1-pret-materiel\seance-05\vendor\flightphp\core\flight\Flight.php(122): flight\Engine->__call('start', Array) #6 C:\rojo\m1-pret-materiel\seance-05\public\index.php(12): Flight::__callStatic('start', Array) #7 {main}| confirmer() introuveable | faire pareil que vue() | faire de meme pour rediriger() et etteur()|
| Message de confirmation ne s'affiche plus | plus de session | session_start() dans index.php ||
---

## 7. Défi de niveau 3 (si réalisé)

- **Défi choisi** (A, B, C ou D) :
- **Démarche suivie** :
- **Résultat** (captures dans `journal/seance-05/captures/`) :
- **Limites constatées** :

---

## 8. Auto-évaluation finale (sans IA, de mémoire)

**1. Apport de Composer à un projet PHP**

> 

**2. Pourquoi versionner `composer.lock` mais pas `vendor/` ?**

> 

**3. Comment Flight associe-t-il une route à une méthode de contrôleur ?**

> 

**4. Un comportement de Flight qui a différé de votre routeur de la séance 4**

> 

**5. Deux éléments que Flight ne fournit pas et que l'application doit toujours écrire**

> 

**6. Une raison d'utiliser un micro-framework et une raison de s'en passer**

> 

---

## 9. Bilan

- **Une notion maintenant claire** :
- **Une notion encore floue** :
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) :
- **Part du travail assistée par l'IA** (estimation en %) :
- **Résultat de l'installation de Docker (pour la séance 6)** :
  1.
  2.
  3.
- **Question à poser en début de séance 6** :

### Niveau perçu après la séance

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Utiliser Composer (`require`, `install`, `dump-autoload`) | ☐ | ☐ | ☐ | ☐ |
| Déclarer des routes avec contraintes | ☐ | ☐ | ☐ | ☐ |
| Lire et produire une requête et une réponse HTTP avec un framework | ☐ | ☐ | ☐ | ☐ |
| Lire le code source d'une bibliothèque | ☐ | ☐ | ☐ | ☐ |
| Comparer code maison et framework | ☐ | ☐ | ☐ | ☐ |

---

## 10. Liste de contrôle avant rendu

- [ ] `composer install`, `php init.php`, `php tests/modeles.php` et `php -S localhost:8000 -t public` fonctionnent
- [ ] `composer.json` et `composer.lock` versionnés, `vendor/` ignoré
- [ ] Numéro ETU renseigné en tête de journal
- [ ] Journal placé dans `journal/seance-05/` du dépôt public
- [ ] Captures dans `journal/seance-05/captures/`
- [ ] Sources placées dans `seance-05/`, commits poussés
- [ ] Tag `seance-05` créé et poussé
