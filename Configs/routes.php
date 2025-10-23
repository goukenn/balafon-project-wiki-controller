<?php
// @author: C.A.D. BONDJE DOUE
// @file: routes.php
// @date: 20251023

use com\igkdev\projects\BalafonWiki\Actions\DefaultAction;
use IGK\System\Http\Route;

// Routes principales
Route::get(DefaultAction::class, '/', 'index');
Route::get(DefaultAction::class, '/article/{slug}', 'article');
Route::get(DefaultAction::class, '/category/{slug}', 'category');
Route::get(DefaultAction::class, '/search', 'search');

// API
Route::get(DefaultAction::class, '/api/articles', 'api_articles');
