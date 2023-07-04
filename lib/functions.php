<?php
/**
 * Site Pages Extended
 * @package externalpages_extended 
 */

/**
 * Setup the links to site pages
 *
 * @return void
 */
function expages_extended_setup_footer_menu() {
	$pages = expages_extended_pages();
	foreach ($pages as $page) {
		elgg_register_menu_item('walled_garden', [
			'name' => $page,
			'text' => elgg_echo("expages:$page"),
			'href' => $page,
		]);

		elgg_register_menu_item('footer', [
			'name' => $page,
			'text' => elgg_echo("expages:$page"),
			'href' => $page,
			'section' => 'meta',
		]);
	}
}

/**
 * Get the list of external pages 
 *
 * @return array
 */
function expages_extended_pages(){
	$pagelist = elgg_get_plugin_setting('pages', 'externalpages_extended');
	if($pagelist){
		$pages = explode(",", $pagelist);
		foreach($pages as $page){
			$title = elgg_get_friendly_title($page);
			$external_pages[] = $title; 
		}
	} else {
		$external_pages = array('about', 'terms', 'privacy');
	}
	return $external_pages;
}
