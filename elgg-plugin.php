<?php
/**
 * Site Pages Extended
 * @package externalpages_extended 
 */

require_once(dirname(__FILE__) . '/lib/functions.php'); 

return [
	'plugin' => [
		'name' => 'Site Pages Extended',
		'version' => '7.6',
		'dependencies' => [
			'externalpages' => [
				'position' => 'after',
				'must_be_active' => true,
			],
		],
	],
	'events' => [
		// externalpages provides the routes, menus and edit form for all these pages
		'names' => [
			'externalpages' => [
				\ExternalPagesExtended\PageNames::class => [],
			],
		],
	],
	'upgrades' => [
		\ExternalPagesExtended\Upgrades\MigrateEntities::class,
	],
];
