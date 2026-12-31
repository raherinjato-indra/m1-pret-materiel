# Journal de la séance 6 : Docker

| | |
|---|---|
| **Numéro ETU** | ETU000075 |
| **Nom et prénom** | RAHERINJATO Indra |
| **Date** | 30/12/2026  |
| **Durée réelle** | |
| **Dépôt public** | https://github.com/raherinjato-indra/m1-pret-materiel.git |
| **Chemin de ce journal** | `journal/seance-06/journal-seance-06.md` |
| **Dernier commit** | |
| **Système et version de Docker** | Windows, Docker version 29.10.2 |

---

## 1. Avant de commencer (3 min)

Auto-évaluation de départ : cochez le niveau perçu, de 1 (jamais fait) à 4 (je pourrais l'enseigner).

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Lancer et arrêter un conteneur | X | ☐ | ☐ | ☐ |
| Lire un `Dockerfile` | X | ☐ | ☐ | ☐ |
| Écrire un fichier Docker Compose | X | ☐ | ☐ | ☐ |
| Utiliser un volume pour conserver des données | X | ☐ | ☐ | ☐ |
| Configurer une application par variables d'environnement | X | ☐ | ☐ | ☐ |

Notez le résultat de `docker --version` et de `docker run hello-world`, ou le message d'erreur exact en cas d'échec.

>docker --version
Docker version 29.10.2, build 57d3ebd

---
>docker run hello-world
run hello-world
Unable to find image 'hello-world:latest' locally
latest: Pulling from library/hello-world
4f55086f7dd0: Pull complete
d5e71e642bf5: Download complete
Digest: sha256:8c1bdbe92e92a6c632bd8ece95b3547a40c7607df1e44fd91f649a030a4abdd1
Status: Downloaded newer image for hello-world:latest

Hello from Docker!
This message shows that your installation appears to be working correctly.

To generate this message, Docker took the following steps:
 1. The Docker client contacted the Docker daemon.
 2. The Docker daemon pulled the "hello-world" image from the Docker Hub.
    (amd64)
 3. The Docker daemon created a new container from that image which runs the
    executable that produces the output you are currently reading.
 4. The Docker daemon streamed that output to the Docker client, which sent it
    to your terminal.

To try something more ambitious, you can run an Ubuntu container with:
 $ docker run -it ubuntu bash

Share images, automate workflows, and more with a free Docker ID:
 https://hub.docker.com/

For more examples and ideas, visit:
 https://docs.docker.com/get-started/


This message shows that your installation appears to be working correctly.
-->telecharge hello-world et affiche son contenu sauf que le conteneur ne sera pas supprimé à l'arrêt.

---
>docker run --rm php:8.3-cli php -v
Unable to find image 'php:8.3-cli' locally
8.3-cli: Pulling from library/php
7f268cb208f4: Pull complete
b07f20d7dfa7: Pull complete
95e67d9a68c4: Pull complete
03387bf029d0: Pull complete
729e5e614fa5: Pull complete
57f08b5e6e72: Pull complete
2353db6fb655: Pull complete
0c512769c254: Pull complete
fd426132cc46: Pull complete
f6cd98373707: Pull complete
f02713bdb8d8: Download complete
90fafbd714e7: Download complete
Digest: sha256:19b402dd653a148ab6f93d2d7e001d17dab084563d6236c357539e105947e6be
Status: Downloaded newer image for php:8.3-cli
PHP 8.3.38 (cli) (built: Dec 19 2026 02:27:54) (NTS)
Copyright (c) The PHP Group
Zend Engine v4.3.38, Copyright (c) Zend Technologies
    with Zend OPcache v8.3.38, Copyright (c), by Zend Technologies
	
-->download php 8.3 et print sa version	supprime le conteneur à la fin.

---
>docker run --rm php:8.3-cli php -m
[PHP Modules]
Core
ctype
curl
date
dom
fileinfo
filter
hash
iconv
json
libxml
mbstring
mysqlnd
openssl
pcre
PDO
pdo_sqlite
Phar
posix
random
readline
Reflection
session
SimpleXML
sodium
SPL
sqlite3
standard
tokenizer
xml
xmlreader
xmlwriter
Zend OPcache
zlib


[Zend Modules]
Zend OPcache

-->run php et print all modules 

---

>docker images
                                                                                                    i Info →   U  In Use
IMAGE                ID             DISK USAGE   CONTENT SIZE   EXTRA
hello-world:latest   8c1bdbe92e92       25.9kB         9.49kB    U
php:8.3-cli          19b402dd653a        750MB          188MB	
--> affiche les images stockées et leurs détails

---
>docker ps -a
CONTAINER ID   IMAGE         COMMAND    CREATED          STATUS                      PORTS     NAMES
10c2020ae6cb   hello-world   "/hello"   10 minutes ago   Exited (0) 10 minutes ago             nifty_kalam
d1ee666b0219   hello-world   "/hello"   22 minutes ago   Exited (0) 22 minutes ago             adoring_haibt
313cf15aa985   hello-world   "/hello"   28 minutes ago   Exited (0) 28 minutes ago             hopeful_ellis
88863d92a3db   hello-world   "/hello"   28 minutes ago   Exited (0) 28 minutes ago             priceless_clarke

--> liste tous les conteneurs sur la machine.
---

## 2. Journal des étapes

| Heure | Partie | Actions réalisées | Difficulté rencontrée | Solution trouvée |
|---|---|---|---|---|
| 0.5 | 1 | tests hello-world , prise en main | | |
| 3 | 2 | mise en place de Docker et lancement du conteneur | | |
| 1.5 | 3 | Docker compose et configuration | | |
| 0.5 | 4 |  Tests du volume | | |
| 0.5 | 5 | Tests et mesure de cache | | |
| 1 | 6 | Défi A: multi-stage build pour que l'image finale ne contienne ni Composer ni Git , B: Ajouter un healthcheck au service qui teste l'adresse | | https://forums.docker.com/t/how-can-i-use-two-images-in-a-single-dockerfile/118530 https://dockerbuild.com/reference/healthcheck#example-healthz |

### Questions posées par le TP

**Partie 1 : que signifie l'option `--rm` ? Que fait l'option `-v` ? Pourquoi la version de PHP du conteneur peut-elle différer de celle de votre machine sans que cela pose problème ?**

> Réponse : l'option --rm permet de supprimer automatiquement le conteneur dès son arrêt. -v affiche la version. Le conteneur embarque son propre environnement d'exécution.

**Partie 2: explication de chaque ligne**
>docker/apache.conf : est la configuration d'apache dans l'image.
>docker/entrypoint.sh: script pour crée la base. si data/pret.sqlite n'existe pas. 
>Dockerfile: décrit la création de l'image.

-utilise l'image officielle de PHP 8.3 incluant Apache.
FROM php:8.3-apache 


-APACHE_DOCUMENT_ROOT sert à personnaliser le répertoire racine servi par Apache dans l’image
ENV APACHE_DOCUMENT_ROOT=/var/www/html/___   

-modifie les fichiers de virtual hosts Apache pour remplacer /var/www/html par la valeur de APACHE_DOCUMENT_ROOT. 
RUN sed -ri -e 's!/var/www/html!${APACHE_DOCUMENT_ROOT}!g' /etc/apache2/sites-available/*.conf
COPY docker/apache.conf /etc/apache2/conf-available/application.conf

-active application.conf dans Apache
RUN a2enconf application

-lancer  la mise à jour des packets debian et installer git et unzip
RUN apt-get update && apt-get install -y --no-install-recommends git unzip && rm -rf /var/lib/apt/lists/*

-copy le binaire composer depuis l'image composer:2 et le place dans /usr/bin/composer de l'image finale.
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer                                                                           

-définit /var/www/html comme dossier courant pour les instructions suivantes
WORKDIR /var/www/html

-copie uniquement les fichiers de déclaration et de verrouillage des dépendances dans /var/www/html
COPY composer.json composer.lock ./

-installe les dépendances
RUN composer install --no-dev --no-scripts --no-autoloader --prefer-dist

-copie tout le projet (hors éléments exclus par .dockerignore) dans /var/www/html.
COPY . .

-génère l'autoloader et crée le dossier data s'il n'existe pas et attribue ce dossier à www-data (l'utilisateur sous lequel tourne Apache).
RUN composer dump-autoload --optimize \
    && mkdir -p data \
    && chown -R www-data:www-data data

-copie le script entrypoint.sh dans /usr/local/bin/.
COPY docker/entrypoint.sh /usr/local/bin/entrypoint.sh

-rend le script entrypoint.sh exécutable.
RUN chmod +x /usr/local/bin/entrypoint.sh

-indique que le conteneur écoute sur le port 80
EXPOSE 80

-définit entrypoint.sh comme point d'entrée exécuté au démarrage du conteneur.
ENTRYPOINT ["/usr/local/bin/entrypoint.sh"]

-pour démarrer Apache au premier plan et garder le conteneur actif.
CMD ["apache2-foreground"]


**Partie 2 : pourquoi copier `composer.json` et `composer.lock` avant le reste du code ? Que se passe-t-il à la deuxième construction sans modification ? Pourquoi Apache sert-il `public/` et pas la racine du projet ?**

> Réponse : car tant que ces 2 fichiers ne changent pas, Docker réutilise le cache. A là deuxième construction sans modification, le cache est utilisé. public/ pour un seule point d'entrée.

**Partie 3 : pourquoi la configuration vient-elle de l'environnement plutôt que du code ? Quelle différence entre `docker compose down` et `docker compose down -v` ?**

> Réponse : Car la même image fonctionne dans des environemments différentes sans modification du code. 'Docker compose down' arrete et supprime les conteneurs, docker compose down -v arrête et supprime les conteneurs et aussi les volumes c'est à dire tout.

**Partie 4 : où Docker stocke-t-il le volume sur votre machine (`docker volume inspect`) ? Quelles données de votre application méritent-elles un volume ?**

> Réponse :Pour savoir où est le volume > docker volume ls. Les donnés pret.sqlite et acces.log méritent un volume.

**Partie 5 : que se passerait-il à chaque modification de code si `COPY composer...` et `RUN composer install` venaient après `COPY . .` ?**

> Réponse : Si `COPY composer...` et `RUN composer install` venaient après `COPY . .`  Si on modifie le code, composer risquerait de réinstaller toutes les dépendances à chaque fois.

---

## 3. Vérifications de l'application conteneurisée

| Test | Résultat observé | Conforme à l'attendu ? |
|---|---|---|
| `docker compose up --build` : application accessible sur `http://localhost:8080` | page accessible | |
| Logs du premier démarrage : création de la base | log affiché dans le console Base créée : 4 équipements | |
| Logs d'un second démarrage : pas de recréation | pas de log de création | |
| Prêt créé, puis `docker compose down` et `docker compose up` : prêt présent ? | oui | |
| `docker compose down -v` puis `docker compose up` : état de la base | Base réinitialisé | |
| Application lancée sans Docker (`php -S localhost:8000 -t public`) |  ca marche | |
| `php tests/modeles.php` sur la machine hôte | Échecs : 0 | |

---

## 4. Expériences A et B (parties 4 et 5)

- **Expérience A : résultat avec volume, avec `down -v`, sans volume** : avec -v la base est réinitialisée et les prêts faits avant disparaissent.
Apres mis en commentaire des lignes volumes: les prêts faits avant disparaissent.
- **Expérience B : durée de la 2e construction sans modification** : 
1er build 3.5sec , 2em build 1.2sec
- **Expérience B : couches recalculées après modification d'une vue, puis de `composer.json`** : 
4.3 sec
- **Expérience B : taille de l'image et couche la plus lourde** :
taille de l'image: 196MB
la couche la plus lourde : RUN /bin/sh -c set -eux;  apt-get update;  a…   365MB 

---

## 5. Journal IA

Un bloc par échange. Si aucune IA n'est utilisée, écrivez « aucun usage » et passez à la section suivante.

### Échange n° 1

- **Partie / niveau** :  2
- **Essai seul avant le prompt (durée, résultat)** :
- **Prompt envoyé** : c'est quoi les docker-compose*.yml.
- **Réponse retenue (résumé)** :
Les fichiers docker-compose*.yml (souvent docker-compose.yml ou compose.yaml) sont des fichiers de configuration au format YAML utilisés par Docker Compose pour définir et lancer une application multi-conteneurs en une seule commande.Au lieu de taper de longues commandes docker run avec plein d'options (ports, volumes, réseaux, variables d'environnement), tu décris toute ton architecture dans un seul fichier.Ce qu'on y trouve généralementservices : les conteneurs à lancer (ex. : web, api, db, redis), leur image ou leur build, leurs ports, volumes et dépendances (depends_on).volumes : le stockage persistant pour ne pas perdre les données (ex. : les données d'une base PostgreSQL).networks : les réseaux virtuels pour que les conteneurs communiquent entre eux.Exemple minimalservices:
  db:
    image: postgres:16
    environment:
      POSTGRES_DB: app
      POSTGRES_PASSWORD: secret
    volumes:
      - pgdata:/var/lib/postgresql/data

  web:
    build: .
    ports:
      - "8000:8000"
    depends_on:
      - db

volumes:
  pgdata:
Pourquoi l'astérisque (*) dans docker-compose*.yml ?Dans un projet, on a souvent plusieurs variantes pour adapter la configuration selon l'environnement ou l'usage :docker-compose.yml : configuration de base / commune.docker-compose.override.yml : surcharge locale automatique en développement (ports exposés, hot-reload).docker-compose.prod.yml / docker-compose.dev.yml : réglages spécifiques à la production ou au dev.Commandes de baseBashdocker compose up -d              # Créer et démarrer les services
docker compose ps                 # Voir l'état des conteneurs
docker compose logs -f            # Suivre les logs
docker compose down               # Arrêter et supprimer les conteneurs/réseaux
Pour combiner plusieurs fichiers :Bashdocker compose -f docker-compose.yml -f docker-compose.prod.yml up -d
Note : Docker Compose reconnaît aussi compose.yaml / compose.yml (convention moderne). Si tu as un docker-compose*.yml lié à seance_06, docker compose down --rmi local (ou docker compose down puis docker rmi) permet souvent de nettoyer proprement l'image sans forcer.

- **Réponse rejetée ou modifiée, avec la raison** :
- **Vérification effectuée (documentation, test, relecture du code)** :
- **Apprentissage (une phrase, avec vos mots)** :

### Échange n° 2

- **Partie / niveau** : Partie 2
- **Essai seul avant le prompt (durée, résultat)** :
- **Prompt envoyé** : peux tu m'expliquer en gros le fonctionnement de docker?
- **Réponse retenue (résumé)** :
Docker fonctionne selon une architecture client–serveur qui isole des applications dans des conteneurs légers, en s'appuyant sur le noyau Linux de la machine hôte plutôt que sur une machine virtuelle complète.

- **Réponse rejetée ou modifiée, avec la raison** :
- **Vérification effectuée (documentation, test, relecture du code)** :
- **Apprentissage (une phrase, avec vos mots)** :

---

- **Partie / niveau** : Partie 2
- **Essai seul avant le prompt (durée, résultat)** :
- **Prompt envoyé** : c'est quoi les docker-compose*.yml?
- **Réponse retenue (résumé)** :
Les fichiers docker-compose*.yml (souvent docker-compose.yml ou compose.yaml) sont des fichiers de configuration au format YAML utilisés par Docker Compose pour définir et lancer une application multi-conteneurs en une seule commande.

Au lieu de taper de longues commandes docker run avec plein d'options (ports, volumes, réseaux, variables d'environnement), tu décris toute ton architecture dans un seul fichier.
docker-compose.yml : configuration de base / commune.

docker-compose.override.yml : surcharge locale automatique en développement (ports exposés, hot-reload).

docker-compose.prod.yml / docker-compose.dev.yml : réglages spécifiques à la production ou au dev.

- **Réponse rejetée ou modifiée, avec la raison** :
- **Vérification effectuée (documentation, test, relecture du code)** :
- **Apprentissage (une phrase, avec vos mots)** :

---

- **Partie / niveau** : Partie 2
- **Essai seul avant le prompt (durée, résultat)** :
- **Prompt envoyé** : comprendre le Dockfile

- **Réponse retenue (résumé)** :
Un Dockerfile est un fichier texte nommé Dockerfile (sans extension). Docker lit ses instructions, de haut en bas, pour construire une image.

Les instructions de base :

FROM choisit l’image de départ.
WORKDIR définit le dossier de travail dans l’image.
COPY copie des fichiers du projet dans l’image.
RUN exécute une commande pendant la construction, par exemple pour installer des dépendances.
EXPOSE indique le port utilisé par l’application, mais ne le publie pas à lui seul.
CMD définit la commande par défaut au démarrage d’un conteneur créé depuis l’image.
À retenir : RUN agit lors de la construction de l’image ; CMD s’exécute quand le conteneur démarre.

Sources :

https://docs.docker.com/learn/content/write-your-first-dockerfile/
https://docs.docker.com/build/concepts/dockerfile/
- **Réponse rejetée ou modifiée, avec la raison** :
- **Vérification effectuée (documentation, test, relecture du code)** :
- **Apprentissage (une phrase, avec vos mots)** :

---

- **Partie / niveau** : Partie 2
- **Essai seul avant le prompt (durée, résultat)** :
- **Prompt envoyé** : docker run
- **Réponse retenue (résumé)** :
docker run crée et démarre un nouveau conteneur à partir d’une image. Si l’image n’est pas déjà présente localement, Docker la récupère d’abord.

Forme générale : docker run [OPTIONS] IMAGE [COMMAND] [ARG...]

Par exemple, docker run hello-world lance un conteneur à partir de l’image hello-world.

Sources :

https://docs.docker.com/reference/cli/docker/run/
https://docs.docker.com/engine/containers/run/

- **Réponse rejetée ou modifiée, avec la raison** :
- **Vérification effectuée (documentation, test, relecture du code)** :
- **Apprentissage (une phrase, avec vos mots)** :

*(Dupliquez le bloc autant de fois que nécessaire.)*

---

## 6. Erreurs et corrections

Message d'erreur copié exactement, avec le fichier et la ligne indiqués.

| Message d'erreur exact | Cause trouvée | Correction | Comment l'éviter |
|---|---|---|---|
| docker run --rm -v "${PWD}":/app -w /app composer:2 install docker: invalid reference format Run 'docker run --help' for more information What's next: Debug this container error with Gordon → docker ai "help me fix this container error" | erreur guillemets du TP-seance-06-docket.md! | docker run --rm -v "${PWD}:/app" -w /app composer:2 install | la doc de docker |
|||||
---

## 7. Défi de niveau 3 (si réalisé)

- **Défi choisi** (A, B, C ou D) : A B 
- **Démarche suivie** : Séparation de  code dans Dockerfle pour que l'image final ne contient plus composer ni git, mise en place de healthckeck
- **Résultat** (captures dans `journal/seance-06/captures/`) : Defi A.png Defi A 1.png Defi A 2.png Defi B.png
- **Limites constatées** :

---

## 8. Auto-évaluation finale (sans IA, de mémoire)

**1. Différence entre une image et un conteneur**

> Pour tout comprendre. 
Par exemple un pc, 
Dockerfile est le script d'installation, 
L'Image est l'image disque d'un système déjà configuré,
Le conteneur est la machine configuré prêt à l'emploi
Volume est un USB

**2. Rôle d'un volume et exemple de donnée à y placer**

> le Volume est comme un disque qui garde les données. On y place par exemple la base de donnée.

**3. Pourquoi l'ordre des instructions d'un `Dockerfile` influence-t-il la durée de construction ?**

> Car l'ordre est mise en cache empilé en couches ordonnées. Si une couche change les suivants ne seront plus valides et changent

**4. Pourquoi lire la configuration dans les variables d'environnement ?**

> Pour avoir la même image Docker.

**5. À quoi sert un fichier `.dockerignore` ?**

> C'est du .gitignore mais pour docker. Elle sert à ignorer des fichiers ou dossiers 

**6. Un avantage et une limite de Docker pour un projet d'étudiant**

> Avantage: pour un travail en groupe on a uniformisation de l'environnement.
Inconvenient: Ca prend beaucoup d'espaces rien qu'en installant docker, j'ai perdu plus de 50go d'espaces.

---

## 9. Bilan

- **Une notion maintenant claire** : Dockerfile est le script d'installation, l'Image est l'image disque d'un système déjà configuré, le conteneur est la machine configuré prêt à l'emploi, volume est USB
- **Une notion encore floue** :docker-compose.prod.yml, docker-compose.override.yml
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) :
- **Part du travail assistée par l'IA** (estimation en %) : 15%
- **Trois différences imaginées entre SQLite et un serveur de base de données (pour la séance 7)** :
  1. SQLite ne gère pas d'utilisateurs, de mots de passe ou de droits d'accès granulaires
  2. SQLite  verrouille la base lors des écritures ce qui peut provoquer des erreurs de verrouillage sous forte charge d'écriture concurrente
  3. Un serveur de base de données tourne comme un service distinct et reçoit les requêtes via un protocole réseau (TCP/IP ou socket).
- **Question à poser en début de séance 7** :

### Niveau perçu après la séance

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Lancer et arrêter un conteneur | ☐ | ☐ | X | ☐ |
| Lire un `Dockerfile` | ☐ | ☐ | X | ☐ |
| Écrire un fichier Docker Compose | ☐ | ☐ | X | ☐ |
| Utiliser un volume pour conserver des données | ☐ | ☐ | X | ☐ |
| Configurer une application par variables d'environnement | ☐ | ☐ | X | ☐ |

---

## 10. Liste de contrôle avant rendu

- [ ] `docker compose up --build` démarre l'application sur `http://localhost:8080`
- [ ] Données conservées après `docker compose down`, supprimées par `docker compose down -v`
- [ ] Numéro ETU renseigné en tête de journal
- [ ] Journal placé dans `journal/seance-06/` du dépôt public
- [ ] Captures dans `journal/seance-06/captures/`
- [ ] Sources placées dans `seance-06/`, commits poussés
- [ ] Tag `seance-06` créé et poussé
