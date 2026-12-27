<?php
/**
 * Site Pages Extended
 * @package externalpages_extended 
 */

/**
 * Get the list of external pages 
 *
 * @return array
 */
function expages_extended_pages(): array {
	$pagelist = (string) elgg_get_plugin_setting('pages', 'externalpages_extended');
	if ($pagelist === '') {
		return ['about', 'terms', 'privacy'];
	}
	
	$pages = [];
	foreach (explode(',', $pagelist) as $page) {
		$pages[] = elgg_get_friendly_title(trim($page));
	}
	
	return array_values(array_unique(array_filter($pages)));
}

/**
 * Get the pages which are not provided by the externalpages plugin
 *
 * @return array
 */
function expages_extended_custom_pages(): array {
	return array_values(array_diff(expages_extended_pages(), ['about', 'terms', 'privacy']));
}
