# 📚 BalafonWiki - Index de Documentation

Bienvenue dans la documentation du projet **BalafonWiki** ! Ce fichier vous guide vers les bonnes ressources selon vos besoins.

---

## 🎯 Je Veux...

### 🚀 Commencer Rapidement
→ **[QUICKSTART.md](QUICKSTART.md)** (5 minutes)
- Installation rapide
- Configuration de base
- Premier accès

### 📖 Comprendre le Projet
→ **[README.md](README.md)** (10 minutes)
- Vue d'ensemble complète
- Fonctionnalités
- Technologies utilisées

### 🔧 Installer en Détail
→ **[INSTALL.md](INSTALL.md)** (20 minutes)
- Guide complet d'installation
- Configuration avancée
- Dépannage

### 🤝 Contribuer au Projet
→ **[CONTRIBUTING.md](CONTRIBUTING.md)** (15 minutes)
- Comment contribuer
- Standards de code
- Workflow Git

### 📊 Voir les Statistiques
→ **[PROJECT_STATS.md](PROJECT_STATS.md)** (5 minutes)
- Métriques du projet
- Complexité du code
- Roadmap

### 📋 Vue d'Ensemble Complète
→ **[PROJECT_SUMMARY.md](PROJECT_SUMMARY.md)** (10 minutes)
- Récapitulatif complet
- Commandes utiles
- Points forts

---

## 📂 Structure des Fichiers

```
📁 BalafonWiki/
│
├── 📄 Documentation Principale
│   ├── INDEX.md ...................... ← Vous êtes ici
│   ├── README.md ..................... Vue d'ensemble
│   ├── QUICKSTART.md ................. Démarrage rapide
│   ├── INSTALL.md .................... Installation détaillée
│   ├── CONTRIBUTING.md ............... Guide de contribution
│   ├── PROJECT_SUMMARY.md ............ Récapitulatif complet
│   └── PROJECT_STATS.md .............. Statistiques
│
├── 📄 Fichiers de Configuration
│   ├── balafon.config.json ........... Config Balafon
│   ├── BalafonWikiController.php ..... Contrôleur principal
│   └── .global.php ................... Fonctions globales
│
├── 📁 Configs/
│   ├── routes.php .................... Routes de l'app
│   ├── .htaccess ..................... Sécurité
│   └── Lang/
│       ├── lang.fr.presx ............. Traductions FR
│       └── lang.en.presx ............. Traductions EN
│
├── 📁 Data/
│   ├── config.xml .................... Configuration app
│   ├── data.schema.xml ............... Schéma BDD
│   ├── sample_data.php ............... Données d'exemple
│   └── assets/ ....................... Fichiers publics
│
├── 📁 Lib/Classes/
│   ├── Actions/
│   │   └── WikiAction.php ............ Actions principales
│   ├── Models/
│   │   ├── ModelBase.php ............. Modèle de base
│   │   ├── WikiArticles.php .......... Articles
│   │   ├── WikiCategories.php ........ Catégories
│   │   └── WikiTags.php .............. Tags
│   └── Database/
│       └── InitData.php .............. Init données
│
├── 📁 Scripts/
│   └── default.js .................... JavaScript
│
├── 📁 Styles/
│   └── default.pcss .................. CSS
│
├── 📁 Views/
│   ├── default.phtml ................. Vue principale
│   ├── .header.pinc .................. Header
│   └── .footer.pinc .................. Footer
│
└── 📄 Utilitaires
    └── check_project.sh .............. Vérification du projet
```

---

## 🎓 Parcours d'Apprentissage

### 👶 Débutant avec Balafon

1. Lisez le [QUICKSTART.md](QUICKSTART.md)
2. Installez le projet
3. Explorez le code dans `Lib/Classes/Models/`
4. Créez votre premier article

### 🧑‍💻 Développeur Intermédiaire

1. Consultez le [README.md](README.md)
2. Étudiez le [INSTALL.md](INSTALL.md)
3. Lisez les modèles dans `Lib/Classes/Models/`
4. Examinez les actions dans `Lib/Classes/Actions/`
5. Personnalisez les vues dans `Views/`

### 👨‍🏫 Développeur Avancé

1. Parcourez le [PROJECT_SUMMARY.md](PROJECT_SUMMARY.md)
2. Analysez les [PROJECT_STATS.md](PROJECT_STATS.md)
3. Lisez le [CONTRIBUTING.md](CONTRIBUTING.md)
4. Contribuez au projet
5. Proposez de nouvelles fonctionnalités

---

## 🔍 Recherche par Sujet

### Base de Données
- Schéma : `Data/data.schema.xml`
- Modèles : `Lib/Classes/Models/`
- Init : `Lib/Classes/Database/InitData.php`
- Guide : [INSTALL.md](INSTALL.md#base-de-données)

### Routes & Actions
- Routes : `Configs/routes.php`
- Actions : `Lib/Classes/Actions/WikiAction.php`
- Guide : [README.md](README.md#routes)

### Interface Utilisateur
- Vues : `Views/default.phtml`
- Styles : `Styles/default.pcss`
- Scripts : `Scripts/default.js`
- Guide : [README.md](README.md#interface)

### Configuration
- Config Balafon : `balafon.config.json`
- Config App : `Data/config.xml`
- Routes : `Configs/routes.php`
- Guide : [INSTALL.md](INSTALL.md#configuration)

### API
- Endpoints : `Lib/Classes/Actions/WikiAction.php`
- Documentation : [README.md](README.md#api)

### Traductions
- Français : `Configs/Lang/lang.fr.presx`
- Anglais : `Configs/Lang/lang.en.presx`
- Guide : [CONTRIBUTING.md](CONTRIBUTING.md#internationalisation)

---

## 🆘 Support & Aide

### Documentation Balafon
- 🌐 Site : https://balafon.igkdev.com
- 📚 Docs : https://docs.balafon.igkdev.com
- 💬 Forum : https://forum.balafon.igkdev.com

### Projet BalafonWiki
- 📧 Email : support@igkdev.com
- 🐛 Issues : GitHub Issues
- 💡 Discussions : GitHub Discussions

### Communauté
- 💬 Discord : (à venir)
- 🐦 Twitter : @igkdev
- 💼 LinkedIn : C.A.D. BONDJE DOUE

---

## ✅ Checklist de Démarrage

Utilisez cette checklist pour vous assurer que tout est en ordre :

- [ ] Projet copié dans `Projects/BalafonWiki`
- [ ] Base de données créée
- [ ] Schéma migré (`update-db`)
- [ ] Données initialisées (`init-data`)
- [ ] Wiki accessible sur `/wiki`
- [ ] Catégories visibles dans la sidebar
- [ ] Articles affichés correctement
- [ ] Recherche fonctionnelle
- [ ] API accessible (`/wiki/api/articles`)

### Vérification Automatique

```bash
# Exécuter le script de vérification
bash check_project.sh
```

---

## 🎯 Cas d'Usage

### Je Veux Créer une Documentation Interne
→ Suivez le [QUICKSTART.md](QUICKSTART.md) puis personnalisez les catégories

### Je Veux une Base de Connaissances Publique
→ Installez avec [INSTALL.md](INSTALL.md) et configurez les permissions

### Je Veux Contribuer au Code
→ Lisez [CONTRIBUTING.md](CONTRIBUTING.md) et proposez une PR

### Je Veux Comprendre l'Architecture
→ Consultez [PROJECT_STATS.md](PROJECT_STATS.md) et le code source

---

## 📌 Notes Importantes

### ⚠️ Sécurité
- Les dossiers `Configs/` et `Lib/` sont protégés par `.htaccess`
- N'exposez jamais les fichiers de configuration
- Utilisez HTTPS en production

### 🔄 Mises à Jour
- Sauvegardez avant toute mise à jour
- Testez en environnement de dev d'abord
- Consultez le CHANGELOG

### 🚀 Performance
- Activez le cache en production
- Utilisez un CDN pour les assets
- Optimisez les requêtes SQL

---

## 🎉 Pour Commencer

**Nouveau sur le projet ?**

1. Lisez cette page en entier (5 min)
2. Suivez le [QUICKSTART.md](QUICKSTART.md) (5 min)
3. Explorez le code source (20 min)
4. Créez votre premier article ! 🚀

**Bon développement avec BalafonWiki ! 🌟**

---

## 📝 Historique des Versions

- **v1.0.0** (23 oct 2025) - Version initiale
  - Système complet de Wiki
  - Catégories hiérarchiques
  - Recherche full-text
  - API REST
  - Documentation complète

---

*Dernière mise à jour : 23 octobre 2025*
*Auteur : C.A.D. BONDJE DOUE*
*License : MIT*
