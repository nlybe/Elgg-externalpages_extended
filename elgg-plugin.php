<?php
/**
 * Site Pages Extended
 * @package externalpages_extended 
 */

use ExternalPagesExtended\ExternalPage;

require_once(dirname(__FILE__) . '/lib/events.php');
require_once(dirname(__FILE__) . '/lib/functions.php'); 

$return = [
	'plugin' => [
		'name' => 'Site Pages Extended',
		'version' => '6.5',
		'dependencies' => [
			'externalpages' => [
				'position' => 'after',
				'must_be_active' => true,
			],
		],
	],
	'entities' => [],
	'actions' => [
		// replaces the action of externalpages, so keep it limited to admins
		'expages/edit' => [
			'access' => 'admin',
		],
	],
	'routes' => [],
	'events' => [
		'register' => [
			'menu:expages' => [
				'expages_extended_register_expages_menu' => [],
			],
			'menu:footer' => [
				'expages_extended_register_footer_menu' => [],
			],
			'menu:walled_garden' => [
				'expages_extended_register_walled_garden_menu' => [],
			],
		],
	],
];

// externalpages already provides its own pages, so only add the extra ones
foreach (expages_extended_custom_pages() as $page) {
	$return['entities'][] = [
		'type' => 'object',
		'subtype' => $page,
		'class' => ExternalPage::class,
		'capabilities' => [
			'commentable' => false,
		],
	];

	$return['routes']["view:object:{$page}"] = [
		'path' => "/{$page}",
		'resource' => 'expages',
		'defaults' => [
			'expage' => $page,
		],
		'walled' => false,
	];
}

return $return;
