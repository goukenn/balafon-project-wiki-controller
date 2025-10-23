# Guide d'Installation - BalafonWiki

## Prérequis

- **Balafon Framework** installé et fonctionnel
- **PHP** 7.4 ou supérieur
- **MySQL/MariaDB** 5.7 ou supérieur
- **Apache/Nginx** avec mod_rewrite activé

## Installation

### 1. Copier le projet

Copiez le dossier `BalafonWiki` dans votre répertoire de projets Balafon :

```bash
cp -r BalafonWiki /chemin/vers/balafon/Projects/
```

### 2. Configuration de la base de données

1. Créez une base de données pour le wiki :

```sql
CREATE DATABASE balafon_wiki CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

2. Configurez la connexion dans Balafon (via l'interface d'administration ou le fichier de config)

### 3. Exécuter les migrations

Depuis l'interface d'administration Balafon :

1. Allez dans **Database Management**
2. Sélectionnez le projet **BalafonWiki**
3. Cliquez sur **Update Database Schema**

Ou via CLI :

```bash
php igk/bin/balafon --controller=BalafonWiki --action=update-db
```

### 4. Initialiser les données

Les données par défaut (catégories et articles) seront créées automatiquement au premier accès.

Vous pouvez aussi forcer l'initialisation via CLI :

```bash
php igk/bin/balafon --controller=BalafonWiki --action=init-data
```

### 5. Configuration du serveur web

#### Apache

Le fichier `.htaccess` est déjà configuré. Assurez-vous que `mod_rewrite` est activé :

```bash
sudo a2enmod rewrite
sudo systemctl restart apache2
```

#### Nginx

Ajoutez cette configuration à votre bloc server :

```nginx
location /wiki {
    try_files $uri $uri/ /index.php?$query_string;
}
```

### 6. Accès au Wiki

Accédez au wiki via :

```
http://votre-domaine.com/wiki
```

## Configuration avancée

### Personnalisation du préfixe de table

Modifiez le fichier `Data/config.xml` :

```xml
<clDataTablePrefix>mon_prefix_</clDataTablePrefix>
```

### Personnalisation du pattern URI

Modifiez le fichier `Data/config.xml` :

```xml
<clBasicUriPattern>^/documentation</clBasicUriPattern>
```

Le wiki sera alors accessible via `/documentation` au lieu de `/wiki`.

### Activation du mode développement

Pour activer les logs détaillés, ajoutez dans `Data/configs.dev.php` :

```php
<?php
return [
    'debug' => true,
    'log_queries' => true
];
```

## Structure des répertoires

```
BalafonWiki/
├── Articles/               # Articles multilingues (vide par défaut)
├── Configs/               # Configurations
│   ├── routes.php        # Définition des routes
│   ├── views.php         # Configuration des vues
│   ├── profiles.php      # Profils d'autorisation
│   └── Lang/             # Fichiers de langue (fr, en)
├── Data/                  # Données
│   ├── config.xml        # Configuration principale
│   ├── data.schema.xml   # Schéma de base de données
│   └── assets/           # Assets publics
├── Lib/                   # Code source
│   └── Classes/
│       ├── Actions/      # Contrôleurs d'actions
│       │   └── WikiAction.php
│       ├── Models/       # Modèles de données
│       │   ├── ModelBase.php
│       │   ├── WikiArticles.php
│       │   ├── WikiCategories.php
│       │   └── WikiTags.php
│       └── Database/     # Services base de données
│           └── InitData.php
├── Scripts/               # Scripts JavaScript
│   └── default.js
├── Styles/                # Feuilles de style
│   └── default.pcss
├── Views/                 # Vues
│   ├── default.phtml     # Vue principale
│   ├── .header.pinc      # Header
│   └── .footer.pinc      # Footer
├── .global.php            # Fonctions globales
├── BalafonWikiController.php  # Contrôleur principal
├── balafon.config.json    # Configuration du projet
└── README.md              # Documentation

```

## Dépannage

### Le wiki n'est pas accessible

1. Vérifiez que le projet est bien dans le dossier `Projects` de Balafon
2. Vérifiez que `mod_rewrite` est activé (Apache)
3. Consultez les logs du serveur web

### Erreur de base de données

1. Vérifiez la connexion à la base de données dans l'administration Balafon
2. Assurez-vous que les tables ont été créées (Update Database Schema)
3. Vérifiez les droits de l'utilisateur MySQL

### Les styles CSS ne se chargent pas

1. Vérifiez que le dossier `Styles` est accessible (permissions)
2. Videz le cache de Balafon
3. Vérifiez les logs d'erreur du navigateur (F12)

### Les articles ne s'affichent pas

1. Exécutez l'initialisation des données : `init-data`
2. Vérifiez que le statut des articles est bien "published"
3. Consultez les logs de requêtes SQL (mode debug)

## Support

Pour toute question ou problème :

1. Consultez la documentation Balafon : https://balafon.igkdev.com
2. Ouvrez une issue sur GitHub
3. Contactez le support : support@igkdev.com

## Prochaines étapes

- [ ] Ajouter vos propres catégories
- [ ] Créer vos premiers articles
- [ ] Personnaliser le thème
- [ ] Configurer les autorisations
- [ ] Activer la recherche avancée

Bon développement ! 🚀
