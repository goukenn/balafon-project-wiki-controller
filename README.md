# BalafonWiki - Documentation Framework

## Description

BalafonWiki est un système de documentation Wiki complet construit avec le framework Balafon. Il permet de créer, gérer et consulter une documentation structurée avec catégories, tags, et système de révisions.

## Fonctionnalités

- ✅ **Gestion d'articles** : Création, édition, suppression d'articles Wiki
- ✅ **Catégorisation hiérarchique** : Organisation par catégories et sous-catégories
- ✅ **Système de tags** : Étiquetage flexible des articles
- ✅ **Historique des révisions** : Suivi des modifications
- ✅ **Recherche** : Recherche full-text dans les articles
- ✅ **Markdown** : Support du formatage Markdown
- ✅ **Syntaxe highlighting** : Coloration syntaxique pour le code
- ✅ **Navigation intuitive** : Menu latéral et breadcrumbs
- ✅ **Responsive** : Interface adaptée mobile/desktop

## Structure du projet

```
BalafonWiki/
├── Articles/               # Articles multilingues
├── Configs/               # Configurations
│   ├── routes.php        # Routes de l'application
│   ├── views.php         # Configuration des vues
│   └── Lang/             # Fichiers de langue
├── Data/                  # Données et schémas
│   ├── config.xml        # Configuration principale
│   └── data.schema.xml   # Schéma de base de données
├── Lib/                   # Bibliothèques
│   └── Classes/
│       ├── Models/       # Modèles de données
│       ├── Actions/      # Contrôleurs d'actions
│       └── Services/     # Services métier
├── Scripts/               # Scripts JavaScript
├── Styles/                # Feuilles de style
└── Views/                 # Vues de l'application
```

## Installation

1. Cloner le projet dans votre installation Balafon
2. Configurer la base de données
3. Exécuter les migrations
4. Accéder à `/wiki`

## Configuration

### Base de données

Le projet utilise le préfixe `wiki_` pour toutes les tables.

### Routes

Les routes principales sont définies dans `Configs/routes.php`.

## Utilisation

### Créer un article

```php
$article = WikiArticles::Add(
    'guid-unique',
    'Mon Article',
    'mon-article',
    'Contenu en Markdown',
    'Résumé court',
    $categoryId,
    $authorGuid,
    'published'
);
```

### Rechercher des articles

```php
$articles = WikiArticles::search('mot-clé');
```

## Technologies

- **Framework** : Balafon
- **Base de données** : MySQL/MariaDB
- **Frontend** : HTML5, CSS3, JavaScript
- **Markdown** : Support natif

## Auteur

C.A.D. BONDJE DOUE

## Licence

MIT
