<?php
// @author: C.A.D. BONDJE DOUE
// @file: WikiArticles.php
// @date: 20251023
namespace com\igkdev\projects\BalafonWiki\Models;

use com\igkdev\projects\BalafonWiki\Models\ModelBase;

///<summary>Articles Wiki</summary>
/**
* Articles de documentation
* @package com\igkdev\projects\BalafonWiki\Models
* @author C.A.D. BONDJE DOUE
* @property int $id
* @property string $guid
* @property string $title
* @property string $slug
* @property string $content
* @property string $excerpt
* @property int|?\com\igkdev\projects\BalafonWiki\Models\WikiCategories $category_id
* @property string|\IGK\Models\Users $author_id
* @property string $status
* @property int $views
* @property int $order_index
* @property string|datetime $Create_At
* @property string|datetime $Update_At
* */
class WikiArticles extends ModelBase{
	const FD_ID="wa_id";
	const FD_GUID="wa_guid";
	const FD_TITLE="wa_title";
	const FD_SLUG="wa_slug";
	const FD_CONTENT="wa_content";
	const FD_EXCERPT="wa_excerpt";
	const FD_CATEGORY_ID="wa_category_id";
	const FD_AUTHOR_ID="wa_author_id";
	const FD_STATUS="wa_status";
	const FD_VIEWS="wa_views";
	const FD_ORDER_INDEX="wa_order_index";
	const FD_CREATE_AT="wa_Create_At";
	const FD_UPDATE_AT="wa_Update_At";
	
	protected $table = "%prefix%articles";
	protected $primaryKey = "wa_id";
	protected $refId = "wa_id";
	protected $display = "wa_title";
	
	/**
	 * Récupérer les articles publiés
	 */
	public static function getPublished(){
		return self::select_all([
			self::FD_STATUS => 'published'
		], [
			'OrderBy' => self::FD_ORDER_INDEX
		]);
	}
	
	/**
	 * Rechercher dans les articles
	 */
	public static function search($keyword){
		$like = '%' . $keyword . '%';
		return self::select_all([
			'OR' => [
				'@@' . self::FD_TITLE => $like,
				'@@' . self::FD_CONTENT => $like,
				'@@' . self::FD_EXCERPT => $like
			]
		]);
	}
	
	/**
	 * Incrémenter les vues
	 */
	public function incrementViews(){
		$this->views = ($this->views ?? 0) + 1;
		return $this->save();
	}
	
	/**
	 * Récupérer les articles d'une catégorie
	 */
	public static function getByCategory($categoryId){
		return self::select_all([
			self::FD_CATEGORY_ID => $categoryId,
			self::FD_STATUS => 'published'
		], [
			'OrderBy' => self::FD_ORDER_INDEX
		]);
	}
}
