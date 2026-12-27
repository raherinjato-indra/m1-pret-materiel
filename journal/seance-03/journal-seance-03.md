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
| 3 | 2 | mise en place routes.php, router.php, action.php et assemblage dans index.php | comprendre la logique du code | tester petit a petit les parties du codes pour savoir quelle fonction utiliser après faire du puzzle |
| 8 | 3 | migrer l'application | problème de coherence entre vue et les fonctionnalites php, modification de certains algorithme notamment celui du recherche  qui contient le defi dans la sceance 2 | debuger pas à pas pour que plus d'erreus ne s'affichent |
| 1 | 4 |  Tests URLS | | |
| 1 | 5 | Experience data/pret.sqlite dans public/ | Alert critique niveau maximal la base devient téléchargeable | retour en arrière |
| 4 | 6 |  Defi A: modification des valeurs dans routes.php B: Message de confirmation à afficher qu'une seule fois et utilisation de la session php C: creation de data/acces.log et renseignements des Urls appelées D: création de rédirection pour les urls liste.php et detail.php  | pb de comprension du sujet. j'ai mis du temps à comprendre que c'était l'url dans routes.php qu'il fallait changer D: les parametres sont differements gérés selon les 2 pages | vaut mieux toujours faire un cahier des charges un peu plus précis D: il faut une fonction pour la redirection et tester les attributs, pour liste.php on reprend juste les attributs en url et on les remets dans /equipements |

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

 

### Échange n° 1

- **Partie / niveau** : Partie 3 / niveau 2
- **Essai seul avant le prompt (durée, résultat)** : 30min et durée traitement IA 2 sec
- **Prompt envoyé** :  dans php à quoi servent ob_start();  et ob_get_clean(); et donnes moi une exemple 
- **Réponse retenue (résumé)** :
<?php

ob_start();

echo "Bonjour, ";
echo "ce texte est capturé.";

$contenu = ob_get_clean();

// Ici, rien n'a encore été envoyé au navigateur
echo strtoupper($contenu);


- **Réponse rejetée ou modifiée, avec la raison** : 
<?php

function renderTemplate(string $path, array $data = []): string
{
    extract($data, EXTR_SKIP);

    ob_start();
    require $path;
    return ob_get_clean();
}
$html = renderTemplate(__DIR__ . '/carte.php', ['titre' => 'PHP Output Buffering']);

modifié car notre besoin est un peu different meme si c'est intéréssant
- **Vérification effectuée (documentation, test, relecture du code)** : 
function vue($gabarit, $donnees, $titre) : void
{
	extract($donnees, EXTR_SKIP);
    ob_start();
    require RACINE . '/templates/' . $gabarit . '.php';
    $contenu = ob_get_clean();

    $page = chemin_courant();
	
	// il faut qu'il ne s'affiche qu'une fois et le message sera appelable depuis le .php par $message_succes
    $message_succes = $_SESSION['confirmationMessage'] ?? null;
    unset($_SESSION['confirmationMessage']);
	// il faut qu'il ne s'affiche qu'une fois
	
    require RACINE . '/templates/layout.php';
}
- **Apprentissage (une phrase, avec vos mots)** :
Réponse et explication très rapide.

### Échange n° 2

- **Partie / niveau** : 9
- **Essai seul avant le prompt (durée, résultat)** :
- **Prompt envoyé** : peux-tu vérfier mon code?
- **Réponse retenue (résumé)** : 
J’ai testé votre code. Les routes, le prêt, le retour et le message unique fonctionnent, mais il y a trois problèmes à corriger.

1. Le journal note toujours 200. log_url() est appelée au début, avant que le code de réponse soit connu. Dans mon test, une page en 404 a été écrite avec 200. Dans public/index.php, remplacez log_url(); par :

php
register_shutdown_function('log_url');

Votre fonction log_url() ne change pas.

2. Les anciennes adresses répondent 404. public/liste.php et public/detail.php ne sont pas dans l’archive. Créez les deux avec ce contenu :

php
<?php
require __DIR__ . '/index.php';

3. ESCAPE '!' a disparu dans action_liste() :

php
$conditions_sql[] = "designation LIKE ? ESCAPE '!'";

Petites retouches

/equipements?q[]=a provoque une erreur fatale. Utilisez votre fonction champ() :
php
$q = champ($_GET, 'q');
Dans action_retour(), .'?isok=retour' ne sert plus, puisque le message passe par la session. Retirez-le.
Dans rediriger_anciennes_adresses(), $equipement est lu mais jamais utilisé. Si vous voulez accepter detail.php?equipement=1, comme le dit votre commentaire :
php
$id = $_GET['id'] ?? $_GET['equipement'] ?? '';

Sinon, supprimez la ligne.

rediriger() se termine par exit : son type de retour est plus juste avec : never qu’avec : void.

Après les corrections, testez curl -i http://localhost:8000/equipements/999, puis vérifiez que data/acces.log indique bien 404.

- **Réponse rejetée ou modifiée, avec la raison** :   
- **Vérification effectuée (documentation, test, relecture du code)** :
- **Apprentissage (une phrase, avec vos mots)** :
je ne sais pas quoi dire. Le truc il est tellement puissant que ca fait peur de ne pas savoir bien le métriser. C'est comme un robot armé de fusil de chasse, tu ne sais pas quand est-ce qu'il va te tirer dessus. 
Pourrais-je vraiment confier mes dev à gemini au détriment de la sécurité?

*(Dupliquez le bloc autant de fois que nécessaire.)*

### Échange n° 3

- **Partie / niveau** : 9
- **Essai seul avant le prompt (durée, résultat)** :
- **Prompt envoyé** : peux-tu re-vérfier mon code?
- **Réponse retenue (résumé)** :
Votre code passe tous les tests que j’ai lancés : pages, erreurs 404, 405 et 409, redirections 301, prêt, retour, messages de confirmation et journal. Aucune erreur PHP n’est apparue.

Vos deux retouches sont bonnes : : never sur rediriger() et la suppression de $equipement.

Il reste seulement du facultatif : le fuseau horaire dans config.php et les lignes de débogage en commentaire.

Avant de rendre :

Lancez php init.php pour repartir des données initiales.
Supprimez data/acces.log.
Relisez vue(), repartir() et action_enregistrer() pour pouvoir les expliquer.
- **Réponse rejetée ou modifiée, avec la raison** : Il reste seulement du facultatif : le fuseau horaire dans config.php et les lignes de débogage en commentaire. >Pourquoi devrais-je mettre mon fuseau alors que le fichier n'est pas encore hébergé?
- **Réponse rejetée ou modifiée, avec la raison** :   
- **Vérification effectuée (documentation, test, relecture du code)** :
- **Apprentissage (une phrase, avec vos mots)** :
C'est mauvais de demander l'IA sans connaitre son code 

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
- **Démarche suivie** : Bien analyser le sujet et les donnes puis developper les modules 1 à 1 
- **Résultat** (captures dans `journal/seance-03/captures/`) : Defi A 1.png, Defi A 2.png, Defi B.png, Defi B actualisation page.png, Defi C 1.png, Defi C 2.png, defi d 1.png, defi d 2.png, defi d3.png, Defi d 4.png
- **Limites constatées** : A. Le nom entre accolades src/routes.php doit être identique à celui du paramètre de l’action, sinon erreur. | B: Les messages dépendent du cookie de session : si les cookies sont bloqués, alors pas d'affichage. |  C:  Le fichier log grossit sans limite au fil du temps | D: limité urls liste.php et detail.php seulement, il faudrait rendre aussi paramétrable
 
---

## 8. Auto-évaluation finale (sans IA, de mémoire)

**1. Définissez le point d'entrée unique et indiquez le problème de la séance 2 qu'il résout**

> Un poind d'entrée unique c'est le fait de n'avoir qu'un seule fichier accessible publiquement pour toutes les pages du site. Il résout: un problème de sécurité amélioré car on ne dit plus que c'est du php en enlevant les .php à la fin de l'url, et il facilite le traitement en commun des pages

**2. Pourquoi `public/` est-il le seul dossier exposé par le serveur ?**

> car on fait  php -S localhost:8000 -t public

**3. Que contient `$_SERVER['REQUEST_URI']` et comment isole-t-on le chemin ?**

> $_SERVER['REQUEST_URI'] content l'URI et les parametres exemple : /equipements?q=cam&etat=Disponible. On isole le chemin avec parse_url($uri, PHP_URL_PATH)

**4. Quelle différence entre une erreur 404 et une erreur 405 ?**

>  404: page not found ,  405: la methode est non alloué pour l'url

**5. Quel est le rôle de `ob_start()` et `ob_get_clean()` dans la fonction `vue()` ?**

> Ils permettent de récupérer le HTML du gabarit dans une variable au lieu de l’envoyer tout de suite au navigateur.

**6. Deux défauts de l'organisation actuelle (fonctions globales, SQL dans les actions...)**

> Toutes les fonctions commencent à avoir des dependances cachées. Dans le fichier actions.php, il y a melange entre requetes et procedures.

---

## 9. Bilan

- **Une notion maintenant claire** : Le point d’entrée unique. Toutes les requêtes passent par public/index.php, et index.php charge le nécessaire une seule fois. Puis le routeur choisit l’action (la fonction dans action.php) selon la méthode et le chemin demandé depuis la requete url. ob_start(); commencer une mise en tampon et ob_get_clean(); retourne tout en objet
- **Une notion encore floue** : 
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) :register_shutdown_function('log_url'); que l'IA m'a recommandé.
- **Part du travail assistée par l'IA** (estimation en %) : 10
- **Trois limites de mon code actuel (pour la séance 4)** :
  1.  Aucune authentification.
  2. SQL et traitements mélangés dans avec le métier
  3. Il faudrait que les validateurs de formulaire soient mieux gérer. Fichier action.php deviendra deplus en plus long à cette axe et deviendra petit à petit illisible.
- **Question à poser en début de séance 4** :

### Niveau perçu après la séance

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Lire une requête HTTP (méthode, chemin) | ☐ | ☐ | x | ☐ |
| Écrire une expression régulière simple | ☐ | x | ☐ | ☐ |
| Organiser du code en plusieurs fichiers | ☐ | ☐ | x | ☐ |
| Utiliser les fonctions de mise en tampon (`ob_start`) | ☐ | x | ☐ | ☐ |
| Notions de sécurité d'un serveur web | ☐ | x | ☐ | ☐ |

---

## 10. Liste de contrôle avant rendu

- [ ] `php init.php` recrée la base et `php -S localhost:8000 -t public` démarre l'application
- [ ] Aucun fichier PHP hors de `public/index.php` n'est accessible directement
- [ ] Numéro ETU renseigné en tête de journal
- [ ] Journal placé dans `journal/seance-03/` du dépôt public
- [ ] Captures dans `journal/seance-03/captures/`
- [ ] Sources placées dans `seance-03/`, commits poussés
- [ ] Tag `seance-03` créé et poussé
