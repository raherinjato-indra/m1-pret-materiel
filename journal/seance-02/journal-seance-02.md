# Journal de la séance 2 : PHP à l'ancienne et SQLite

| | |
|---|---|
| **Numéro ETU** | ETU000075 |
| **Nom et prénom** | Raherinjato Indra |
| **Date** | 23/12/2026 |
| **Durée réelle** | 1j |
| **Dépôt public** | https://github.com/raherinjato-indra/m1-pret-materiel.git |
| **Chemin de ce journal** | `journal/seance-02/journal-seance-02.md` |
| **Dernier commit** | |
| **Système et version de PHP** | PHP 8.6.0 |

---

## 1. Avant de commencer (3 min)

Auto-évaluation de départ : cochez le niveau perçu, de 1 (jamais fait) à 4 (je pourrais l'enseigner).

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Écrire du SQL (CREATE, INSERT, SELECT) | ☐ | X| ☐ | ☐ |
| Connexion et requêtes avec PDO | ☐ | X | ☐ | ☐ |
| Requêtes préparées | ☐ | X | ☐ | ☐ |
| Traitement d'un formulaire POST | ☐ | X | ☐ | ☐ |
| Échappement et failles XSS | ☐ | X | ☐ | ☐ |

---

## 2. Journal des étapes

| Heure | Partie | Actions réalisées | Difficulté rencontrée | Solution trouvée |
|---|---|---|---|---|
| 0.8 | 1 | la base de données | | https://www.w3schools.com/sqlite/sqlite_unique.asp https://www.sqlite.org/foreignkeys.html https://www.php.net/manual/en/pdo.setattribute.php https://www.php.net/manual/fr/book.pdo.php |
| 0.5 | 2 |la page liste  | | |
| 2.5 | 3 | transaction vers la base et validation dans formulaire.php | | |
| 1 | 4 | connection db et modification affichage detail.php | | |
| 0.5 | 5 | factorisation avec include, creation header.php et footer.php et enlever les reduplication | | Obliger de creer des variables php dans header.php pour que les autres pages puissent modifier le contenu |
| 0.5 | 6 | deux failles à reproduire | ' OR '1'='1 avec SELECT * FROM equipements WHERE designation LIKE '%" . $q . "%' ORDER BY reference , tout s'affiche!-> injection sql .   | 1:passer par  prepared statement   |
| 2 | 7 | Defi A B D | |  coupage sql , mise en place petit à petit point par point pour chaque defi|

### Questions posées par le TP

**Partie 1 : quelle différence de comportement entre `php init.php` lancé une première fois et une seconde fois ? Quel rôle joue `PDO::ERRMODE_EXCEPTION` ? Pourquoi le fichier `.sqlite` n'est-il pas versionné ?**

> Réponse : PDO::ERRMODE_EXCEPTION premet de recuperer l'erreur dans la base .sqlite n'est-il pas versionné a cause du regle dans .gitignore

**Partie 2 : quelle différence entre `<?= ... ?>` et `<?php echo ... ?>` ? Pourquoi `(int)` devant `$eq['id']` ?**

> Réponse :<?= ... ?> fait du print .  On caste en entier la valeur de $eq['id'] car on veut passer un entier dans la requete id du lien php mais on n'a pas forecement besoin car la valeur est deja un entier AUTOINCREMENT

**Partie 3 : que se passe-t-il à l'actualisation (F5) après un enregistrement ? Le résultat serait-il le même sans redirection ?**

> Réponse : si on actualise la liste.php l'equipement devient indisponible  mais si on actualise le formulaire, le message d'erreur Equipemment indisponible s'affiche et l'equipement n'est plus dans la liste déroulante. Le resultat côté base de donnée sera le meme sans ou avec redirection. 

**Partie 5 : combien de lignes étaient identiques entre vos pages avant la factorisation ? Quelle différence entre `include` et `require` ? Qu'y a-t-il de fragile dans le partage de variables entre fichiers ?**

> Réponse : 48 lignes. Include envoie des warning et require un fatal error quand les fichiers ne sont pas disponibles. On attend des variables dans le fichier exemple le header qui attend $pagetitle $page et $page_meta_title dans mon cas et si jamais les noms changent ou que l'on ajout un autre variable, il faudrait modifier sur les autres pages qui l'inlus dans le code.

**Partie 6 : une requête préparée suffit-elle à elle seule à protéger l'application ? L'échappement HTML et la requête préparée sont-ils interchangeables ?**

> Réponse : Non, il faut au moins l'échappement HTML pour l'affichage des variables pour eviter le XSS apres avoir recuperer les résultats de la requête préparée. Non, L'échappement HTML et la requête préparée ne sont pas interchangeables, si on echappe les valeurs avant execution de la requette, ca risque de fausser des données.

---

## 3. Tests du formulaire (partie 3)

| Test | Résultat observé | Conforme au cahier des charges ? |
|---|---|---|
| Formulaire vide | formulaire vide affiché, | oui |
| E-mail invalide | message email invalide affiché | oui |
| Retour antérieur à la sortie | page affiché | oui |
| Prêt valide : prêt enregistré, état de l'équipement modifié |  état modifié dans la base | oui |
| Actualisation (F5) après enregistrement | équipement plus disponible erreur lors de l'insertion | oui |
| Équipement déjà prêté, valeur du champ modifiée dans les outils de développement | le serveur refuse l'insertion forcé d'un prêt dont l'équipement est indisponible | Oui |

---

## 4. Expériences de sécurité (partie 6)

### Expérience A : injection SQL

- **Requête avec concaténation** (copiez la ligne de code) : $sql = "SELECT * FROM equipements WHERE designation LIKE '%" . $q . "%' ORDER BY reference";
- **Recherche normale** (valeur saisie et résultat) : ca marche bien sauf que l'on peut être injecter sqlement
- **Recherche `' OR '1'='1`** : requête obtenue, résultat affiché, explication : tout s'affiche car la requette devient SELECT * FROM equipements WHERE designation LIKE '%' OR '1'='1%' ORDER BY reference
- **Correction appliquée** (copiez la ligne de code) :$stmt = $pdo->prepare('SELECT * FROM equipements WHERE designation LIKE ? ORDER BY reference'); $stmt->execute(['%' . $q . '%']); $equipements = $stmt->fetchAll();
- **Résultat après correction** : tout est bon saut que % affiche tout

### Expérience B : faille XSS

- **Ligne de code sans échappement** : <span><?= $pret['emprunteur'] ?></span>
- **Valeur enregistrée** : <script>alert('XSS')</script>
- **Comportement observé dans la page** : un alert avec XSS apparait
- **Explication** : car on a dans la page sans echappement <span><script>alert('XSS')</script></span>
- **Correction appliquée et résultat** :<span><?= e($pret['emprunteur']) ?></span>

---

## 5. Journal IA

Un bloc par échange. Si aucune IA n'est utilisée, écrivez « aucun usage » et passez à la section suivante.

### Échange n° 1

- **Partie / niveau** : 
- **Essai seul avant le prompt** (durée, résultat) :
- **Prompt envoyé** :
- **Réponse retenue** (résumé) :
- **Réponse rejetée ou modifiée**, avec la raison :
- **Vérification effectuée** (documentation PHP, test dans le navigateur, relecture du code) :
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

## 6. Erreurs et corrections

Message d'erreur PHP ou SQL copié exactement, avec le fichier et la ligne indiqués.

| Message d'erreur exact | Cause trouvée | Correction | Comment l'éviter |
|---|---|---|---|
| | | | |

---

## 7. Défi de niveau 3 (si réalisé)

- **Défi choisi** (A, B, C ou D) : A, B, D
- **Démarche suivie** : ajout du fichier retour.php qui traite les retours la methode est POST, et on passera la date du retour effective et l'id du prêt, on retournera un isok=retour dans le cas success | B: construire un sql enveloppant qui contient toutes les parametres et puis couper petit à petit
- **Résultat** (captures dans `journal/seance-02/captures/`) : 
- **Limites constatées** : Aucune authentification. csf tocken absent, pas de captcha, Validation des dates partielle, retard de rendu non signalé. | B: oblige à couper le sql et tout reconstruire dynamiquement

---

## 8. Auto-évaluation finale (sans IA, de mémoire)

**1. Différence entre GET et POST, avec un usage de chacun dans l'application**

> GET envoie visible dans l'url utilise pour Lire, rechercher, ex /formulaire.php?equipement=3 pour modifier l'affichage de la deroulante. | POST envoi invisible a partir de formulaire pour de Create Update Delete validation. Exemple: formulaire.php

**2. Pourquoi une requête préparée plutôt qu'une concaténation ?**

> Pour eviter l'injection sql

**3. Rôle de `htmlspecialchars`, et faille évitée**

> pour echapper les caracteres speciales evite la faille XSS

**4. Pourquoi rediriger après un POST réussi ?**

> Pour que l'utilisateur ne puisse faire F5 et que le resultat soit bien visible.

**5. Différence entre `include` et `require`**

> si fichier introuveable:  include > warning   require > fatal error

**6. Deux défauts de l'organisation actuelle du code (une page, un fichier)**

> rendondance de code, probleme de lisibilité du code, probleme de maintenance dans le cas d'evolution.

---

## 9. Bilan

- **Une notion maintenant claire** : prepared statement suivi de echappement html
- **Une notion encore floue** :
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) : 
- **Part du travail assistée par l'IA** (estimation en %) : 0
- **Trois répétitions ou défauts repérés dans mon code actuel** (pour la séance 3) :
  1. a chaque appel dans une page on creer la connection vers la base 
  2. je rajoute le fait que si on rajoute un CRUD pour un nouvel entite, on est re-obliger de creer les fichiers 
  3. Fonctionnalité limité, pas d'insertion ou suppression d'équipement.
- **Question à poser en début de séance 3** :

### Niveau perçu après la séance

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Écrire du SQL (CREATE, INSERT, SELECT) | ☐ | ☐ | X | ☐|
| Connexion et requêtes avec PDO | ☐ | ☐ | X | ☐ |
| Requêtes préparées | ☐ | ☐ | X | ☐ |
| Traitement d'un formulaire POST | ☐ | ☐ | X | ☐ |
| Échappement et failles XSS | ☐ | ☐ | X | ☐ |

---

## 10. Liste de contrôle avant rendu

- [ ] `php init.php` recrée la base sans erreur
- [ ] Numéro ETU renseigné en tête de journal
- [ ] Journal placé dans `journal/seance-02/` du dépôt public
- [ ] Captures dans `journal/seance-02/captures/`
- [ ] Sources placées dans `seance-02/`, fichier `.sqlite` non versionné, commits poussés
- [ ] Tag `seance-02` créé et poussé
