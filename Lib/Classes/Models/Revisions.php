<?php
// @author: C.A.D. BONDJE DOUE
// @file: Revisions.php
// @date: 20251023 20:53:43
namespace com\igkdev\projects\BalafonWikiAI\Models;


use com\igkdev\projects\BalafonWikiAI\Models\ModelBase;

/**
* 
* @package com\igkdev\projects\BalafonWikiAI\Models
* @author C.A.D. BONDJE DOUE
* @property int $id
* @property int|\com\igkdev\projects\BalafonWikiAI\Models\Articles $article_id
* @property string $content
* @property string|\IGK\Models\Users $author_id
* @property string $comment
* @property string|datetime $Create_At ="Now()"
* @property string|datetime $Update_At ="Now()"
* @method static string FD_ID() - `id` full column name 
* @method static string FD_ARTICLE_ID() - `article_id` full column name 
* @method static string FD_CONTENT() - `content` full column name 
* @method static string FD_AUTHOR_ID() - `author_id` full column name 
* @method static string FD_COMMENT() - `comment` full column name 
* @method static string FD_CREATE_AT() - `Create_At` full column name 
* @method static string FD_UPDATE_AT() - `Update_At` full column name 
* @method static ?array joinOnWrId($call=null, ?string $type=null, string $op=\IGK\System\Database\JoinTableOp::EQUAL) - macros function 
* @method static ?string targetOnWrId() - macros function
* @method static ?self Add(int|\com\igkdev\projects\BalafonWikiAI\Models\Articles $article_id, string $content, string|\IGK\Models\Users $author_id, string $comment, string|datetime $Create_At ="Now()", string|datetime $Update_At ="Now()") add entry helper
* @method static ?self AddIfNotExists(int|\com\igkdev\projects\BalafonWikiAI\Models\Articles $article_id, string $content, string|\IGK\Models\Users $author_id, string $comment, string|datetime $Create_At ="Now()", string|datetime $Update_At ="Now()") add entry if not exists. check for unique column.
* */
class Revisions extends ModelBase{
	const FD_ID="wr_id";
	const FD_ARTICLE_ID="wr_article_id";
	const FD_CONTENT="wr_content";
	const FD_AUTHOR_ID="wr_author_id";
	const FD_COMMENT="wr_comment";
	const FD_CREATE_AT="wr_Create_At";
	const FD_UPDATE_AT="wr_Update_At";
	/**
	* table's name
	*/
	protected $table = "%prefix%revisions";
	/**
	* override primary key 
	*/
	protected $primaryKey = "wr_id";
	/**
	* override refid key 
	*/
	protected $refId = "wr_id";
	/**
	*override display key
	*/
	protected $display = "wr_author_id";
}