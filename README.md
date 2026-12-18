# SAÉ 2.01 - Développement d’une application

Projet réalisé dans le cadre des études en BUT informatique pour la fin de première année.

## Membre du binome : 

- HAZRD-FUSELIER Lenny | zenorese
- BARDY Ethan | ethan-bardy

## Prérequis

- PHP 8.3
- Composer
- Accès au serveur MySQL du département (intranet ou VPN)

## Installation

### 1. Cloner le dépôt

```bash
git clone https://github.com/ethan-bardy/php-movie-catalog.git
cd  php-movie-catalog
```

### 2. Installer les dépendances

```bash
composer install
```

### 3. Créer la base de données

Depuis phpMyAdmin (accessible en intranet ou via le VPN du département) :

1. Copier la base `cutron01_movie` vers votre propre base.
2. Noter le nom de votre base, votre identifiant et votre mot de passe.

### 4. Configurer la connexion à la base

Créer un fichier `.mypdo.ini` à la racine du projet. Modèle :

```ini
[mypdo]
dsn = "mysql:host=[HÔTE];dbname=[NOM_DE_VOTRE_BASE];charset=utf8"
username = "[VOTRE_LOGIN]"
password = "[VOTRE_MOT_DE_PASSE]"
```

## Lancer l'application

Sur Windows :

```bash
composer start:windows
```

Sur Linux :

```bash
composer start:linux
```

Le serveur démarre alors et l'application est accessible dans un navigateur
(par défaut à l'adresse indiquée dans la console, généralement
`http://localhost:8000`).

## Fonctionnalités

L'application propose les fonctionnalités suivantes :

- **Page d'accueil** (`index.php`) : liste de tous les films sous forme de
  grille d'affiches cliquables, avec un filtre par genre et un bouton gestion des films.
- **Détails d'un film** (`movie.php?id=...`) : affiche, titre, titre original,
  slogan, résumé, date, durée, et la liste des acteurs (chacun cliquable).
- **Détails d'un acteur** (`actor.php?id=...`) : photo, nom, lieu et dates de
  naissance/décès, biographie, et la liste de ses films (chacun cliquable).
- **Gestion des films** :
    - création d'un film (`edit.php`),
    - édition d'un film (`edit.php?id=...`), qui préserve l'affiche existante,
    - suppression d'un film (`delete.php?id=...`) avec confirmation.
- **Images** (`poster.php?id=...&type=movie|actor`) : sert les affiches et
  photos depuis la base. Une image par défaut est affichée via une redirection
  HTTP lorsqu'aucune image n'est disponible.

## Structure du projet

```
php-movie-catalog/
├── bin/              Scripts de lancement (Windows et Linux)
├── public/           Racine web (pages PHP, CSS, images)
│   ├── css/          Feuilles de style
│   └── img/          Images par défaut
├── src/              Code source (classes)
│   ├── Database/     MyPdo
│   ├── Entity/       Entités (Movie, People, Cast, Genre, Image)
│   │   ├── Collection/   Collections d'entités
│   │   └── Exception/    Exceptions métier
│   ├── Exception/    ParameterException
│   └── Html/         WebPage
├── composer.json
└── README.md
```

## Jeux de données

L'application utilise la base `cutron01_movie` (films, acteurs, genres,
affiches et photos). Les identifiants des films et des acteurs visibles dans
les URL correspondent à ceux de cette base.

## Remarques

- Le code respecte la recommandation PSR-12 (vérifiable avec `composer test:cs`
  et corrigeable avec `composer fix:cs`).
- Les mises en forme CSS utilisent flexbox, sont pensées « mobile first » et
  utilisent des media queries pour s'adapter à toutes les largeurs d'écran.
