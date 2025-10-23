<?php
// @author: C.A.D. BONDJE DOUE
// @file: Tags.php
// @date: 20251023 20:53:43
namespace com\igkdev\projects\BalafonWikiAI\Models;


use com\igkdev\projects\BalafonWikiAI\Models\ModelBase;

/**
* 
* @package com\igkdev\projects\BalafonWikiAI\Models
* @author C.A.D. BONDJE DOUE
* @property int $id
* @property string $name
* @property string $slug
* @property string|datetime $Create_At ="Now()"
* @property string|datetime $Update_At ="Now()"
* @method static string FD_ID() - `id` full column name 
* @method static string FD_NAME() - `name` full column name 
* @method static string FD_SLUG() - `slug` full column name 
* @method static string FD_CREATE_AT() - `Create_At` full column name 
* @method static string FD_UPDATE_AT() - `Update_At` full column name 
* @method static ?array joinOnWtId($call=null, ?string $type=null, string $op=\IGK\System\Database\JoinTableOp::EQUAL) - macros function 
* @method static ?string targetOnWtId() - macros function
* @method static ?self Add(string $name, string $slug, string|datetime $Create_At ="Now()", string|datetime $Update_At ="Now()") add entry helper
* @method static ?self AddIfNotExists(string $name, string $slug, string|datetime $Create_At ="Now()", string|datetime $Update_At ="Now()") add entry if not exists. check for unique column.
* */
class Tags extends ModelBase{
	const FD_ID="wt_id";
	const FD_NAME="wt_name";
	const FD_SLUG="wt_slug";
	const FD_CREATE_AT="wt_Create_At";
	const FD_UPDATE_AT="wt_Update_At";
	/**
	* table's name
	*/
	protected $table = "%prefix%tags";
	/**
	* override primary key 
	*/
	protected $primaryKey = "wt_id";
	/**
	* override refid key 
	*/
	protected $refId = "wt_id";
	/**
	*override display key
	*/
	protected $display = "wt_name";
}