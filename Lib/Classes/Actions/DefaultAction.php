<?php
// @author: C.A.D. BONDJE DOUE
// @file: WikiAction.php
// @date: 20251023
namespace com\igkdev\projects\BalafonWiki\Actions;

use com\igkdev\projects\BalafonWiki\Models\Articles as WikiArticles;
use com\igkdev\projects\BalafonWiki\Models\Categories as WikiCategories;
use IGK\Actions\ActionBase;
use IGK\System\Http\Request;
use IGK\System\Http\JsonResponse;

///<summary>Action principale Wiki</summary>
/**
* Gestion des actions Wiki
* @package com\igkdev\projects\BalafonWiki\Actions
* @author C.A.D. BONDJE DOUE
*/
class DefaultAction extends ActionBase
{ 
    /**
     * Page d'accueil
     */
    public function index_get(Request $request)
    {  
        $categories = WikiCategories::getRootCategories();
        $articles = WikiArticles::getPublished();
        
        return [
            'categories' => $categories,
            'articles' => $articles
        ]; 
    }
    
    /**
     * Afficher un article
     */
    public function article_get(?string $slug, Request $request)
    {
        if (!$slug) {
            return $this->getController()->redirect('index');
        }
        
        $article = WikiArticles::select_row([
            WikiArticles::FD_SLUG => $slug,
            WikiArticles::FD_STATUS => 'published'
        ]);
        
        if (!$article) {
            return $this->getController()->showError(404, 'Article non trouvé');
        }
        
        // Incrémenter les vues
        $article->incrementViews();
        
        return [
            'article' => $article
        ];
    }
    
    /**
     * Afficher une catégorie
     */
    public function category_get(?string $slug, Request $request)
    {
        if (!$slug) {
            return $this->getController()->redirect('index');
        }
        
        $category = WikiCategories::select_row([
            WikiCategories::FD_SLUG => $slug
        ]);
        
        if (!$category) {
            return $this->getController()->showError(404, 'Catégorie non trouvée');
        }
        
        $articles = WikiArticles::getByCategory($category->id);
        
        return [
            'category' => $category,
            'articles' => $articles
        ];
    }
    
    /**
     * Recherche
     */
    public function search_get(Request $request)
    {
        $query = $request->get('q');
        $results = [];
        
        if ($query) {
            $results = WikiArticles::search($query);
        }
        
        return [
            'query' => $query,
            'results' => $results
        ];
    }
    
    /**
     * API JSON pour récupérer les articles
     */
    public function api_articles_get(Request $request)
    {
        $articles = WikiArticles::getPublished();
        return new JsonResponse($articles);
    }
}
