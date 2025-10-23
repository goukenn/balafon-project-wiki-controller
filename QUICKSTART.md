# ⚡ Démarrage Rapide - BalafonWiki

Un guide en 5 minutes pour mettre en place votre Wiki Balafon.

## 🎯 Objectif

À la fin de ce guide, vous aurez un Wiki Balafon fonctionnel avec :
- ✅ Base de données configurée
- ✅ Catégories créées
- ✅ Articles d'exemple
- ✅ Interface accessible

---

## 📋 Prérequis (2 min)

Assurez-vous d'avoir :

- [x] Balafon Framework installé
- [x] PHP 7.4+ avec extensions PDO, mbstring, json
- [x] MySQL/MariaDB avec une base de données créée
- [x] Serveur web (Apache/Nginx) configuré

---

## 🚀 Installation (3 min)

### Étape 1 : Copier le Projet

```bash
# Depuis le répertoire racine de Balafon
cp -r /chemin/vers/BalafonWiki ./Projects/

# OU créer un lien symbolique
ln -s /chemin/vers/BalafonWiki ./Projects/BalafonWiki
```

### Étape 2 : Base de Données

```bash
# Se connecter à MySQL
mysql -u root -p

# Créer la base de données
CREATE DATABASE balafon_wiki CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
GRANT ALL PRIVILEGES ON balafon_wiki.* TO 'votre_user'@'localhost';
exit;
```

### Étape 3 : Configuration Balafon

1. Ouvrir l'interface d'administration Balafon : `http://votre-domaine.com/admin`
2. Aller dans **Database Management**
3. Configurer la connexion à `balafon_wiki`

### Étape 4 : Migrer le Schéma

**Via l'interface :**
1. Dans **Database Management**
2. Sélectionner **BalafonWiki**
3. Cliquer sur **Update Database Schema**

**Ou via CLI :**
```bash
cd /chemin/vers/balafon
php igk/bin/balafon --controller=BalafonWiki --action=update-db
```

### Étape 5 : Données Initiales

```bash
# Initialiser les catégories et premier article
php igk/bin/balafon --controller=BalafonWiki --action=init-data

# OU ajouter des données d'exemple complètes
cd Projects/BalafonWiki
php Data/sample_data.php
```

---

## ✨ Premier Accès

Ouvrez votre navigateur et accédez à :

```
http://votre-domaine.com/wiki
```

Vous devriez voir :
- 🎨 Une interface moderne
- 📁 Des catégories dans la sidebar
- 📝 Des articles d'exemple

---

## 🎨 Personnalisation (Optionnel)

### Changer le Titre

Éditez `Data/config.xml` :

```xml
<clTitle>Mon Wiki Personnalisé</clTitle>
```

### Changer les Couleurs

Éditez `Styles/default.pcss` :

```php
// Couleur principale
$def[$css_m.' .wiki-header'] = "background: #votre-couleur;";
```

### Ajouter un Logo

Placez votre logo dans `Data/assets/logo.png` et modifiez le header.

---

## 📝 Créer Votre Premier Article

### Via Code (Recommandé pour débuter)

```php
<?php
use com\igkdev\projects\BalafonWiki\Models\WikiArticles;
use com\igkdev\projects\BalafonWiki\Models\WikiCategories;

// Récupérer une catégorie
$category = WikiCategories::select_row([
    WikiCategories::FD_SLUG => 'introduction'
]);

// Créer l'article
WikiArticles::Add(
    0,                                  // ID auto
    igk_create_guid(),                  // GUID unique
    'Mon Premier Article',              // Titre
    'mon-premier-article',              // Slug
    <<<'CONTENT'
# Mon Premier Article

Ceci est mon premier article dans le Wiki !

## Section 1

Du contenu intéressant...

```php
echo "Hello Wiki!";
```

## Section 2

Plus de contenu...
CONTENT,
    'Résumé de mon article',            // Excerpt
    $category->id,                      // ID catégorie
    null,                               // Author ID (optionnel)
    'published',                        // Status
    0,                                  // Views
    10,                                 // Order index
    date('Y-m-d H:i:s'),               // Created
    date('Y-m-d H:i:s')                // Updated
);
```

### Via Interface (À venir)

Une interface d'administration sera ajoutée dans la version 1.1.

---

## 🔍 Tester les Fonctionnalités

### 1. Navigation

- Cliquez sur une catégorie dans la sidebar
- Naviguez vers un article
- Utilisez les breadcrumbs

### 2. Recherche

- Tapez un mot-clé dans la barre de recherche
- Appuyez sur Entrée
- Voir les résultats

### 3. API

```bash
# Récupérer tous les articles en JSON
curl http://votre-domaine.com/wiki/api/articles
```

---

## 🐛 Problèmes Courants

### Le Wiki ne s'affiche pas

**Solution :**
```bash
# Vérifier que le projet est dans Projects/
ls -la Projects/BalafonWiki

# Vérifier le .htaccess
cat Projects/BalafonWiki/.htaccess
```

### Erreur 404

**Solution :**
```bash
# Vérifier mod_rewrite (Apache)
sudo a2enmod rewrite
sudo systemctl restart apache2

# Vérifier la configuration Nginx
# Ajouter try_files dans le bloc server
```

### Aucun article ne s'affiche

**Solution :**
```bash
# Réexécuter l'initialisation
php igk/bin/balafon --controller=BalafonWiki --action=init-data

# Vérifier la base de données
mysql -u user -p balafon_wiki -e "SELECT * FROM wiki_articles;"
```

### Les styles CSS ne se chargent pas

**Solution :**
```bash
# Vider le cache Balafon
php igk/bin/balafon --action=clear-cache

# Vérifier les permissions
chmod -R 755 Projects/BalafonWiki/Styles
```

---

## 📚 Prochaines Étapes

Maintenant que votre Wiki est opérationnel :

1. 📖 Lisez le [README.md](README.md) pour comprendre toutes les fonctionnalités
2. 📝 Créez vos propres catégories et articles
3. 🎨 Personnalisez le design selon vos besoins
4. 🚀 Déployez en production

### Ressources Utiles

- [Installation Complète](INSTALL.md)
- [Guide de Contribution](CONTRIBUTING.md)
- [Statistiques du Projet](PROJECT_STATS.md)
- [Documentation Balafon](https://balafon.igkdev.com)

---

## 💡 Astuces

### Activer le Mode Debug

Dans `Data/configs.dev.php` :
```php
<?php
return [
    'debug' => true,
    'log_queries' => true
];
```

### Sauvegarder Régulièrement

```bash
# Backup de la base de données
mysqldump -u user -p balafon_wiki > backup_$(date +%Y%m%d).sql

# Backup des fichiers
tar -czf balafon_wiki_backup_$(date +%Y%m%d).tar.gz Projects/BalafonWiki/
```

### Surveiller les Logs

```bash
# Logs Apache
tail -f /var/log/apache2/error.log

# Logs Balafon
tail -f Data/logs/balafon.log
```

---

## 🎉 Félicitations !

Votre Wiki Balafon est maintenant opérationnel ! 🚀

**Besoin d'aide ?**
- 📧 Email : support@igkdev.com
- 💬 Forum : https://forum.balafon.igkdev.com
- 🐛 Issues : https://github.com/balafon/wiki/issues

**Bon développement ! 🌟**

---

*Temps total : ~5 minutes*
*Difficulté : ⭐⭐ (Facile)*
*Version : 1.0*
