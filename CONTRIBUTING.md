# Guide de Contribution - BalafonWiki

Merci de votre intérêt pour contribuer à BalafonWiki ! 🎉

## Comment contribuer

### 1. Signaler un bug 🐛

Si vous trouvez un bug :

1. Vérifiez qu'il n'a pas déjà été signalé
2. Créez une issue avec :
   - Description claire du problème
   - Étapes pour reproduire
   - Version de Balafon utilisée
   - Message d'erreur (si applicable)

### 2. Proposer une fonctionnalité ✨

Pour proposer une nouvelle fonctionnalité :

1. Créez une issue avec le tag `enhancement`
2. Décrivez clairement la fonctionnalité
3. Expliquez le cas d'usage
4. Proposez une implémentation si possible

### 3. Contribuer au code 💻

#### Prérequis

- Git
- PHP 7.4+
- Connaissance de Balafon

#### Workflow

1. **Fork** le projet
2. **Clone** votre fork :
   ```bash
   git clone https://github.com/votre-username/BalafonWiki.git
   ```

3. **Créez une branche** :
   ```bash
   git checkout -b feature/ma-fonctionnalite
   ```

4. **Faites vos modifications**
   - Suivez les conventions de code
   - Ajoutez des tests si applicable
   - Documentez vos changements

5. **Commit** avec un message clair :
   ```bash
   git commit -m "feat: ajout de la fonctionnalité X"
   ```

6. **Push** vers votre fork :
   ```bash
   git push origin feature/ma-fonctionnalite
   ```

7. **Créez une Pull Request**

#### Conventions de commit

Nous utilisons les [Conventional Commits](https://www.conventionalcommits.org/) :

- `feat:` Nouvelle fonctionnalité
- `fix:` Correction de bug
- `docs:` Documentation
- `style:` Formatage (pas de changement de code)
- `refactor:` Refactoring
- `test:` Ajout de tests
- `chore:` Maintenance

Exemples :
```
feat: ajout du système de commentaires
fix: correction de l'affichage des catégories
docs: mise à jour du README
```

### 4. Contribuer à la documentation 📚

La documentation est aussi importante que le code !

#### Ajouter un article

1. Créez un nouvel article dans la base de données ou via l'interface
2. Utilisez le format Markdown
3. Ajoutez des exemples de code
4. Testez le rendu

#### Améliorer un article existant

1. Identifiez l'article à améliorer
2. Proposez vos modifications
3. Vérifiez la cohérence avec le reste de la doc

### 5. Standards de code 📋

#### PHP

```php
<?php
// Toujours utiliser les namespaces
namespace com\igkdev\projects\BalafonWiki\...;

// Documentation des classes
/**
 * Description de la classe
 * @package namespace
 * @author Votre Nom
 */
class MaClasse {
    // Constantes en MAJUSCULES
    const MA_CONSTANTE = 'valeur';
    
    // Propriétés en camelCase avec visibilité
    protected $maPropriete;
    
    // Méthodes documentées
    /**
     * Description de la méthode
     * @param string $param Description
     * @return mixed Description
     */
    public function maMethode($param) {
        // Code propre et commenté
    }
}
```

#### CSS/PCSS

```css
/* Commentaires clairs */
.ma-classe {
    /* Propriétés groupées logiquement */
    display: flex;
    flex-direction: column;
    
    /* Espacement cohérent */
    padding: 1rem;
    margin: 0.5rem;
    
    /* Transitions pour l'UX */
    transition: all 0.3s;
}
```

#### JavaScript

```javascript
// Mode strict
"use strict";

// Commentaires explicites
// Fonction pour gérer X
function maFonction() {
    // Variables const par défaut
    const element = document.querySelector('.selector');
    
    // Code modulaire et réutilisable
    if (element) {
        element.addEventListener('click', handleClick);
    }
}
```

### 6. Tests 🧪

#### Tests unitaires

```php
public function test_article_creation() {
    $article = WikiArticles::Add(...);
    $this->assertNotNull($article);
    $this->assertEquals('published', $article->status);
}
```

#### Tests d'intégration

Testez les flux complets :
- Création d'article → Affichage → Modification → Suppression

### 7. Revue de code 👀

Toutes les Pull Requests sont revues avant fusion.

**Critères de validation :**
- ✅ Code fonctionnel
- ✅ Tests passants
- ✅ Documentation à jour
- ✅ Pas de régression
- ✅ Conventions respectées

### 8. Communication 💬

- **Issues GitHub** : Pour les bugs et fonctionnalités
- **Discussions** : Pour les questions générales
- **Email** : Pour les sujets sensibles

### 9. Code de conduite 🤝

Nous attendons de tous les contributeurs :

- Respect mutuel
- Communication constructive
- Ouverture aux critiques
- Collaboration bienveillante

### 10. Reconnaissance 🏆

Tous les contributeurs sont mentionnés dans :
- Le fichier `CONTRIBUTORS.md`
- Les notes de version
- La documentation

## Ressources

- [Documentation Balafon](https://balafon.igkdev.com)
- [API Reference](https://api.balafon.igkdev.com)
- [Forum communautaire](https://forum.balafon.igkdev.com)

## Questions ?

N'hésitez pas à :
- Ouvrir une issue
- Contacter les mainteneurs
- Rejoindre notre Discord

**Merci de contribuer à BalafonWiki ! 🙏**

---

*Ce guide est en constante évolution. N'hésitez pas à proposer des améliorations !*
