<?php
// @author: C.A.D. BONDJE DOUE
// @file: InitData.php
// @date: 20251023
namespace com\igkdev\projects\BalafonWiki\Database;

use com\igkdev\projects\BalafonWiki\Models\WikiCategories;
use com\igkdev\projects\BalafonWiki\Models\WikiArticles;
use IGK\System\Database\InitBase;
use BalafonWikiController;

///<summary>Initialisation des données</summary>
/**
* Initialise les données de base du Wiki
* @package com\igkdev\projects\BalafonWiki\Database
* @author C.A.D. BONDJE DOUE
*/
class InitData extends InitBase{
	public static function Init(BalafonWikiController $controller){
		// Créer les catégories par défaut
		self::createDefaultCategories();
		
		// Créer les articles par défaut
		self::createDefaultArticles();
	}
	
	private static function createDefaultCategories() {
		$categories = [
			[
				'name' => 'Introduction',
				'slug' => 'introduction',
				'description' => 'Guide de démarrage et concepts de base',
				'order_index' => 1
			],
			[
				'name' => 'Installation',
				'slug' => 'installation',
				'description' => 'Installation et configuration',
				'order_index' => 2
			],
			[
				'name' => 'Composants',
				'slug' => 'composants',
				'description' => 'Composants et structure',
				'order_index' => 3
			],
			[
				'name' => 'Nœuds et Boucles',
				'slug' => 'noeuds-boucles',
				'description' => 'Gestion des nœuds HTML et des boucles',
				'order_index' => 4
			],
			[
				'name' => 'Base de données',
				'slug' => 'database',
				'description' => 'Modèles et gestion de la base de données',
				'order_index' => 5
			],
			[
				'name' => 'API',
				'slug' => 'api',
				'description' => 'API et web services',
				'order_index' => 6
			],
		];
		
		foreach ($categories as $cat) {
			WikiCategories::insertIfNotExists([
				WikiCategories::FD_SLUG => $cat['slug']
			], $cat);
		}
	}
	
	private static function createDefaultArticles() {
		// Récupérer la catégorie Introduction
		$introCategory = WikiCategories::select_row([
			WikiCategories::FD_SLUG => 'noeuds-boucles'
		]);
		
		if ($introCategory) {
			// Article d'accueil
			WikiArticles::insertIfNotExists([
				WikiArticles::FD_SLUG => 'noeuds-et-boucles'
			], [
				WikiArticles::FD_GUID => igk_create_guid(),
				WikiArticles::FD_TITLE => 'Nœuds et Boucles dans Balafon',
				WikiArticles::FD_SLUG => 'noeuds-et-boucles',
				WikiArticles::FD_EXCERPT => 'Guide complet sur la gestion des nœuds HTML et des boucles dans Balafon',
				WikiArticles::FD_CONTENT => self::getNodesLoopsContent(),
				WikiArticles::FD_CATEGORY_ID => $introCategory->id,
				WikiArticles::FD_STATUS => 'published',
				WikiArticles::FD_ORDER_INDEX => 1
			]);
		}
	}
	
	private static function getNodesLoopsContent() {
		return <<<'MARKDOWN'
# Balafon - Gestion des Nœuds et Boucles

## Introduction

Balafon est un framework PHP qui fournit une **API fluente et élégante** pour construire des structures DOM programmatiquement.

### Caractéristiques principales

- **Chaînage de méthodes** (Method Chaining) : permettant une syntaxe élégante
- **Construction progressive** : ajout d'éléments de manière déclarative
- **Moteur de templating intégré** : pour les cas simples et courants
- **Callbacks flexibles** : pour un contrôle avancé

---

## Création de nœuds

### 1. `igk_create_node(tagname)`

Crée un nœud avec une balise englobante.

```php
$n = igk_create_node('div');
$n->p()->Content = 'Contenu du paragraphe';

echo $n->renderAJX();
```

**Résultat :**
```html
<div><p>Contenu du paragraphe</p></div>
```

### 2. `igk_create_notagnode()`

Crée un **fragment sans balise englobante**.

```php
$n = igk_create_notagnode();
$n->ul()->li()->Content = 'Élément 1';

echo $n->renderAJX();
```

**Résultat :**
```html
<ul><li>Élément 1</li></ul>
```

---

## Boucles avec callbacks

### Approche programmatique avec `.host()`

La méthode `.host()` accepte une **fonction callback** pour un contrôle granulaire.

### Syntaxe

```php
$node->loop(iterable)->host(function($parent, $value, $index) {
    // $parent : le nœud parent de la boucle
    // $value  : la valeur courante
    // $index  : l'index (optionnel)
});
```

### Exemple : Boucle simple

```php
$n = igk_create_node('div');
$n->ul()->loop(range(1, 3))->host(function($a, $i) {
    $a->li()->Content = $i;
});

echo $n->renderAJX();
```

**Résultat :**
```html
<div>
  <ul>
    <li>1</li>
    <li>2</li>
    <li>3</li>
  </ul>
</div>
```

---

## Boucles avec templating

### Approche déclarative avec templates intégrés

Le framework fournit un **moteur de templating intégré** utilisant la syntaxe `{{ }}`.

### Syntaxe

```php
$node->loop(iterable)->Content = '{{ $raw | filtre }}';
```

### Exemple : Liste simple avec filtre

```php
$n = igk_create_notagnode();
$n->ul()->li()->loop(['orange', 'tomatoes', 'mangoes'])
  ->Content = '{{ $raw | uppercase }}';

echo $n->renderAJX();
```

**Résultat :**
```html
<ul>
  <li>ORANGE</li>
  <li>TOMATOES</li>
  <li>MANGOES</li>
</ul>
```

---

## Bonnes pratiques

### 1. Choisir la bonne approche

- Utilisez `.host()` pour la logique complexe
- Utilisez le templating pour les cas simples

### 2. Garder le code maintenable

Extrayez les fonctions complexes en méthodes séparées.

### 3. Optimiser les performances

Minimisez les appels inutiles dans les boucles.

---

**Conseil d'or** : Choisissez l'approche qui convient le mieux à votre cas d'usage ! 🎯
MARKDOWN;
	}
}
