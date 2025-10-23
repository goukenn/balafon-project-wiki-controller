<?php
// @author: C.A.D. BONDJE DOUE
// @file: sample_data.php
// @desc: Données d'exemple pour tester le Wiki
// @date: 20251023

/**
 * Ce fichier peut être exécuté pour remplir le Wiki avec des données d'exemple
 * Usage: php sample_data.php
 */

require_once(__DIR__ . '/../../igk/Lib/igk_init.php');

use com\igkdev\projects\BalafonWiki\Models\WikiCategories;
use com\igkdev\projects\BalafonWiki\Models\WikiArticles;
use com\igkdev\projects\BalafonWiki\Models\WikiTags;

echo "🚀 Insertion des données d'exemple...\n\n";

// Catégories supplémentaires
$categories = [
    [
        'name' => 'Tutoriels',
        'slug' => 'tutoriels',
        'description' => 'Tutoriels pas à pas',
        'order_index' => 10
    ],
    [
        'name' => 'Exemples',
        'slug' => 'exemples',
        'description' => 'Exemples de code',
        'order_index' => 11
    ],
    [
        'name' => 'FAQ',
        'slug' => 'faq',
        'description' => 'Questions fréquentes',
        'order_index' => 12
    ],
];

echo "📁 Création des catégories...\n";
foreach ($categories as $cat) {
    $existing = WikiCategories::select_row([
        WikiCategories::FD_SLUG => $cat['slug']
    ]);
    
    if (!$existing) {
        WikiCategories::Add(
            0,
            $cat['name'],
            $cat['slug'],
            $cat['description'],
            null,
            $cat['order_index'],
            date('Y-m-d H:i:s'),
            date('Y-m-d H:i:s')
        );
        echo "  ✅ Catégorie '{$cat['name']}' créée\n";
    } else {
        echo "  ⏭️  Catégorie '{$cat['name']}' existe déjà\n";
    }
}

// Articles d'exemple
$articles = [
    [
        'title' => 'Premier pas avec Balafon',
        'slug' => 'premier-pas',
        'category' => 'introduction',
        'excerpt' => 'Découvrez comment démarrer avec le framework Balafon',
        'content' => <<<'CONTENT'
# Premier pas avec Balafon

Balafon est un framework PHP moderne qui facilite le développement web.

## Installation rapide

```bash
git clone https://github.com/balafon/framework.git
cd framework
composer install
```

## Votre première application

```php
<?php
use IGK\Controllers\ApplicationController;

class MonAppController extends ApplicationController {
    // Votre code ici
}
```

C'est aussi simple que ça ! 🎉
CONTENT
    ],
    [
        'title' => 'Créer un formulaire',
        'slug' => 'creer-formulaire',
        'category' => 'tutoriels',
        'excerpt' => 'Apprenez à créer des formulaires avec validation',
        'content' => <<<'CONTENT'
# Créer un formulaire dans Balafon

## Étape 1 : Créer le modèle de formulaire

```php
class ContactFormData extends InspectorFormFieldValidationBase {
    /**
     * @FormField(string, required=true)
     */
    var $name;
    
    /**
     * @FormField(email, required=true)
     */
    var $email;
    
    var $message;
}
```

## Étape 2 : Générer le formulaire

```php
$form = ContactFormData::CreateForm();
echo $form->render();
```

Balafon gère automatiquement la validation ! ✨
CONTENT
    ],
    [
        'title' => 'Qu\'est-ce que Balafon ?',
        'slug' => 'quest-ce-que-balafon',
        'category' => 'faq',
        'excerpt' => 'Découvrez l\'essence de Balafon',
        'content' => <<<'CONTENT'
# Qu'est-ce que Balafon ?

Balafon est un **framework PHP** open-source conçu pour le développement rapide d'applications web.

## Caractéristiques principales

- 🚀 **Performant** : Architecture optimisée
- 🎨 **Flexible** : Adaptable à vos besoins
- 🔒 **Sécurisé** : Bonnes pratiques intégrées
- 📱 **Responsive** : Support mobile natif

## Pourquoi choisir Balafon ?

Balafon offre une approche unique du développement web en combinant :

1. Une API fluente et intuitive
2. Un moteur de templating puissant
3. Une gestion avancée de la base de données
4. Un système de composants réutilisables

Rejoignez la communauté Balafon ! 🌍
CONTENT
    ],
];

echo "\n📝 Création des articles...\n";
foreach ($articles as $article) {
    // Trouver la catégorie
    $category = WikiCategories::select_row([
        WikiCategories::FD_SLUG => $article['category']
    ]);
    
    if (!$category) {
        echo "  ⚠️  Catégorie '{$article['category']}' introuvable pour l'article '{$article['title']}'\n";
        continue;
    }
    
    $existing = WikiArticles::selectFirstRow([
        WikiArticles::FD_SLUG => $article['slug']
    ]);
    
    if (!$existing) {
        WikiArticles::Add(
            0,
            igk_create_guid(),
            $article['title'],
            $article['slug'],
            $article['content'],
            $article['excerpt'],
            $category->id,
            null, // author_id
            'published',
            0, // views
            0, // order_index
            date('Y-m-d H:i:s'),
            date('Y-m-d H:i:s')
        );
        echo "  ✅ Article '{$article['title']}' créé\n";
    } else {
        echo "  ⏭️  Article '{$article['title']}' existe déjà\n";
    }
}

// Tags d'exemple
$tags = ['PHP', 'Framework', 'Tutorial', 'Beginner', 'Advanced', 'Database', 'API', 'Forms'];

echo "\n🏷️  Création des tags...\n";
foreach ($tags as $tag) {
    $slug = strtolower($tag);
    $existing = WikiTags::selectFirstRow([
        WikiTags::FD_SLUG => $slug
    ]);
    
    if (!$existing) {
        WikiTags::Add(
            0,
            $tag,
            $slug,
            date('Y-m-d H:i:s'),
            date('Y-m-d H:i:s')
        );
        echo "  ✅ Tag '$tag' créé\n";
    } else {
        echo "  ⏭️  Tag '$tag' existe déjà\n";
    }
}

echo "\n✨ Terminé ! Votre Wiki est prêt avec des données d'exemple.\n";
echo "🌐 Accédez au Wiki : http://votre-domaine.com/wiki\n\n";
