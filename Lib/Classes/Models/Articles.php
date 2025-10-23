<?php
// @author: C.A.D. BONDJE DOUE
// @file: Articles.php
// @date: 20251023 20:53:43
namespace com\igkdev\projects\BalafonWiki\Models;

use com\igkdev\projects\BalafonWiki\Models\ModelBase; 

/**
* 
* @package com\igkdev\projects\BalafonWikiAI\Models
* @author C.A.D. BONDJE DOUE
* @property int $id
* @property string $guid
* @property string $title
* @property string $slug
* @property string $content
* @property string $excerpt
* @property int|?\com\igkdev\projects\BalafonWikiAI\Models\Categories $category_id
* @property string|\IGK\Models\Users $author_id
* @property string $status ="draft"
* @property int $views
* @property int $order_index
* @property string|datetime $Create_At ="Now()"
* @property string|datetime $Update_At ="Now()"
* @method static string FD_ID() - `id` full column name 
* @method static string FD_GUID() - `guid` full column name 
* @method static string FD_TITLE() - `title` full column name 
* @method static string FD_SLUG() - `slug` full column name 
* @method static string FD_CONTENT() - `content` full column name 
* @method static string FD_EXCERPT() - `excerpt` full column name 
* @method static string FD_CATEGORY_ID() - `category_id` full column name 
* @method static string FD_AUTHOR_ID() - `author_id` full column name 
* @method static string FD_STATUS() - `status` full column name 
* @method static string FD_VIEWS() - `views` full column name 
* @method static string FD_ORDER_INDEX() - `order_index` full column name 
* @method static string FD_CREATE_AT() - `Create_At` full column name 
* @method static string FD_UPDATE_AT() - `Update_At` full column name 
* @method static ?array joinOnWaId($call=null, ?string $type=null, string $op=\IGK\System\Database\JoinTableOp::EQUAL) - macros function 
* @method static ?string targetOnWaId() - macros function
* @method static ?self Add(string $guid, string $title, string $slug, string $content, string $excerpt, int|?\com\igkdev\projects\BalafonWikiAI\Models\Categories $category_id, string|\IGK\Models\Users $author_id, int $views, int $order_index, string $status ="draft", string|datetime $Create_At ="Now()", string|datetime $Update_At ="Now()") add entry helper
* @method static ?self AddIfNotExists(string $guid, string $title, string $slug, string $content, string $excerpt, int|?\com\igkdev\projects\BalafonWikiAI\Models\Categories $category_id, string|\IGK\Models\Users $author_id, int $views, int $order_index, string $status ="draft", string|datetime $Create_At ="Now()", string|datetime $Update_At ="Now()") add entry if not exists. check for unique column.
* */
class Articles extends ModelBase{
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
	/**
	* table's name
	*/
	protected $table = "%prefix%articles";
	/**
	* override primary key 
	*/
	protected $primaryKey = "wa_id";
	/**
	* override refid key 
	*/
	protected $refId = "wa_id";
	/**
	*override display key
	*/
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