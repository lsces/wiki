<?php
use Bitweaver\Wiki\BitPage;

/**
 * Lists recently changed wiki pages, newest first. Needs the wiki view permission.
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
global $gQueryUserId, $moduleParams;

/**
 * required setup
 */

if( $gBitUser->hasPermission( 'p_wiki_view' ) ) {
	$wp = new BitPage();

	$listHash = [
		'sort_mode' => 'last_modified_desc',
		'user_id'   => $gQueryUserId,
	];
	if( is_array( $moduleParams ) && !empty( $moduleParams['module_rows'] ) ) {
		$listHash['max_records'] = $moduleParams['module_rows'];
	}
	$modLastModif = $wp->getList( $listHash );

	$gBitSmarty->assign( 'modLastModif', $modLastModif );
	if( is_array( $moduleParams ) && !empty( $moduleParams['module_params']["maxlen"] ) ) {
		$gBitSmarty->assign( 'maxlen', isset( $moduleParams['module_params']["maxlen"] ) );
	}
}
