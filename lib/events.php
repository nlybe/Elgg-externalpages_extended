<?php
/**
 * Site Pages Extended
 * @package externalpages_extended 
 *
 * All hooks are here
 */

/**
 * Adds menu items to the expages edit form
 *
 * @param \Elgg\Event $event 'register', 'menu:expages'
 *
 * @return array
 */
function expages_extended_menu_register_hook(\Elgg\Event $event) {    
	$type = $event->getParam('type');
	$return = $event->getValue();
		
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