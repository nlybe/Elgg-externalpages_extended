<?php
/**
 * Site Pages Extended
 * @package externalpages_extended 
 *
 * All event handlers are here
 */

/**
 * Adds menu items to the expages edit form
 *
 * @param \Elgg\Event $event 'register', 'menu:expages'
 *
 * @return \Elgg\Menu\MenuItems
 */
function expages_extended_register_expages_menu(\Elgg\Event $event) {
	$type = $event->getParam('type');
	$return = $event->getValue();
	
	foreach (expages_extended_custom_pages() as $page) {
		$return[] = \ElggMenuItem::factory([
			'name' => $page,
			'text' => elgg_echo("expages:{$page}"),
			'href' => elgg_http_add_url_query_elements('admin/configure_utilities/expages', [
				'type' => $page,
			]),
			'selected' => $page === $type,
		]);
	}
	
	return $return;
}

/**
 * Adds menu items to the footer menu
 *
 * @param \Elgg\Event $event 'register', 'menu:footer'
 *
 * @return \Elgg\Menu\MenuItems
 */
function expages_extended_register_footer_menu(\Elgg\Event $event) {
	$return = $event->getValue();
	
	foreach (expages_extended_custom_pages() as $page) {
		$return[] = \ElggMenuItem::factory([
			'name' => $page,
			'text' => elgg_echo("expages:{$page}"),
			'href' => $page,
			'section' => 'meta',
		]);
	}
	
	return $return;
}

/**
 * Adds menu items to the walled garden menu
 *
 * @param \Elgg\Event $event 'register', 'menu:walled_garden'
 *
 * @return \Elgg\Menu\MenuItems
 */
function expages_extended_register_walled_garden_menu(\Elgg\Event $event) {
	$return = $event->getValue();
	
	foreach (expages_extended_custom_pages() as $page) {
		$return[] = \ElggMenuItem::factory([
			'name' => $page,
			'text' => elgg_echo("expages:{$page}"),
			'href' => $page,
		]);
	}
	
	return $return;
}
