<?php
// @author: C.A.D. BONDJE DOUE
// @file: Categories.php
// @date: 20251023 20:53:43
namespace com\igkdev\projects\BalafonWiki\Models;

use com\igkdev\projects\BalafonWiki\Models\ModelBase; 
 
/**
* 
* @package com\igkdev\projects\BalafonWikiAI\Models
* @author C.A.D. BONDJE DOUE
* @property int $id
* @property string $name
* @property string $slug
* @property string $description
* @property int|?\com\igkdev\projects\BalafonWikiAI\Models\Categories $parent_id
* @property int $order_index
* @property string|datetime $Create_At ="Now()"
* @property string|datetime $Update_At ="Now()"
* @method static string FD_ID() - `id` full column name 
* @method static string FD_NAME() - `name` full column name 
* @method static string FD_SLUG() - `slug` full column name 
* @method static string FD_DESCRIPTION() - `description` full column name 
* @method static string FD_PARENT_ID() - `parent_id` full column name 
* @method static string FD_ORDER_INDEX() - `order_index` full column name 
* @method static string FD_CREATE_AT() - `Create_At` full column name 
* @method static string FD_UPDATE_AT() - `Update_At` full column name 
* @method static ?array joinOnWcId($call=null, ?string $type=null, string $op=\IGK\System\Database\JoinTableOp::EQUAL) - macros function 
* @method static ?string targetOnWcId() - macros function
* @method static ?self Add(string $name, string $slug, string $description, int|?\com\igkdev\projects\BalafonWikiAI\Models\Categories $parent_id, int $order_index, string|datetime $Create_At ="Now()", string|datetime $Update_At ="Now()") add entry helper
* @method static ?self AddIfNotExists(string $name, string $slug, string $description, int|?\com\igkdev\projects\BalafonWikiAI\Models\Categories $parent_id, int $order_index, string|datetime $Create_At ="Now()", string|datetime $Update_At ="Now()") add entry if not exists. check for unique column.
* */
class Categories extends ModelBase{
	const FD_ID="wc_id";
	const FD_NAME="wc_name";
	const FD_SLUG="wc_slug";
	const FD_DESCRIPTION="wc_description";
	const FD_PARENT_ID="wc_parent_id";
	const FD_ORDER_INDEX="wc_order_index";
	const FD_CREATE_AT="wc_Create_At";
	const FD_UPDATE_AT="wc_Update_At";
	/**
	* table's name
	*/
	protected $table = "%prefix%categories";
	/**
	* override primary key 
	*/
	protected $primaryKey = "wc_id";
	/**
	* override refid key 
	*/
	protected $refId = "wc_id";
	/**
	*override display key
	*/
	protected $display = "wc_name";

	/**
	 * Récupérer les catégories racines (sans parent)
	 */
	public static function getRootCategories(){
		return self::select_all([
			self::FD_PARENT_ID => null
		], [
			'OrderBy' => [self::FD_ORDER_INDEX]
		]);
	}
	
	/**
	 * Récupérer les sous-catégories
	 */
	public function getChildren(){
		return self::select_all([
			self::FD_PARENT_ID => $this->id
		], [
			'OrderBy' => [self::FD_ORDER_INDEX]
		]);
	}
}