<?php
/**
 * Elgg Multilingual Content
 * @package multilingual
 *
 * All hooks are here
 */

// /**
//  * Extend the public pages range
//  *
//  */
// function expages_extended_public($hook, $handler, $return, $params){
// 	$pages = expages_extended_pages();
// 	return array_merge($pages, $return);
// }

/**
 * Adds menu items to the expages edit form
 *
 * @param \Elgg\Hook $hook 'register', 'menu:expages'
 *
 * @return array
 */
// function expages_extended_menu_register_hook($hook, $type, $return, $params) {
function expages_extended_menu_register_hook(\Elgg\Hook $hook) {    
	// $type = elgg_extract('type', $params);
    $type = $hook->getParam('type');
	$return = $hook->getValue();
		
	$pages = expages_extended_pages();
	foreach ($pages as $page) {
		$return[] = ElggMenuItem::factory([
			'name' => $page,
			'text' => elgg_echo("expages:$page"),
			'href' => "admin/configure_utilities/expages?type=$page",
			'selected' => $page === $type,
		]);
	}
	return $return;
}