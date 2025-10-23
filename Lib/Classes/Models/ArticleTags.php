<?php
// @author: C.A.D. BONDJE DOUE
// @file: ArticleTags.php
// @date: 20251023 20:53:43
namespace com\igkdev\projects\BalafonWikiAI\Models;


use com\igkdev\projects\BalafonWikiAI\Models\ModelBase;

/**
* 
* @package com\igkdev\projects\BalafonWikiAI\Models
* @author C.A.D. BONDJE DOUE
* @property int $id
* @property int|\com\igkdev\projects\BalafonWikiAI\Models\Articles $article_id
* @property int|\com\igkdev\projects\BalafonWikiAI\Models\Tags $tag_id
* @method static string FD_ID() - `id` full column name 
* @method static string FD_ARTICLE_ID() - `article_id` full column name 
* @method static string FD_TAG_ID() - `tag_id` full column name 
* @method static ?array joinOnWatId($call=null, ?string $type=null, string $op=\IGK\System\Database\JoinTableOp::EQUAL) - macros function 
* @method static ?string targetOnWatId() - macros function
* @method static ?self Add(int|\com\igkdev\projects\BalafonWikiAI\Models\Articles $article_id, int|\com\igkdev\projects\BalafonWikiAI\Models\Tags $tag_id) add entry helper
* @method static ?self AddIfNotExists(int|\com\igkdev\projects\BalafonWikiAI\Models\Articles $article_id, int|\com\igkdev\projects\BalafonWikiAI\Models\Tags $tag_id) add entry if not exists. check for unique column.
* */
class ArticleTags extends ModelBase{
	const FD_ID="wat_id";
	const FD_ARTICLE_ID="wat_article_id";
	const FD_TAG_ID="wat_tag_id";
	/**
	* table's name
	*/
	protected $table = "%prefix%article_tags";
	/**
	* override primary key 
	*/
	protected $primaryKey = "wat_id";
	/**
	* override refid key 
	*/
	protected $refId = "wat_id";
	protected $unique_columns = array (
	  1 => 
	  array (
	    0 => 'wat_article_id',
	    1 => 'wat_tag_id',
	  ),
	);
}