<?php
/**
 * Lists the most recent comments on wiki pages. Needs the wiki view permission.
 *
 * Copyright (c) 2004 bitweaver.org
 * Copyright (c) 2003 tikwiki.org
 * Copyright (c) 2002-2003, Luis Argerich, Garland Foster, Eduardo Polidor, et. al.
 * All Rights Reserved. See below for details and a complete list of authors.
 * Licensed under the GNU LESSER GENERAL PUBLIC LICENSE. See http://www.gnu.org/copyleft/lesser.html for details
 *
 * @package wiki
 * @subpackage modules
 */

/**
 * Show last comments on wiki pages
 */
use Bitweaver\Liberty\LibertyComment;

global $gQueryUserId, $moduleParams;
/**
 * required setup
 */
if( $gBitUser->hasPermission( 'p_wiki_view' ) ) {
	$cmt = new LibertyComment();
	$listHash = [ 'max_records' => $moduleParams['module_rows'], 'user_id' => $gQueryUserId, 'content_type_guid' => BITPAGE_CONTENT_TYPE_GUID ];
	$lastComments = $cmt->getList( $listHash );
	$gBitSmarty->assign( 'lastComments', $lastComments);
	$gBitSmarty->assign( 'moretooltips', $module_params["moretooltips"] ?? 'n');
}