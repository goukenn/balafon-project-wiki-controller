<?php 
// @author: C.A.D. BONDJE DOUE
// @date: 20251023
namespace com\igkdev\projects\BalafonWiki\Models; 
use IGK\Models\ModelBase as Model;
use BalafonWikiController;

/** 
 * Modèle de base pour BalafonWiki
 */
abstract class ModelBase extends Model {
	/**
	 * Contrôleur source 
	 */
	protected $controller = \BalafonWikiController::class; 
}
