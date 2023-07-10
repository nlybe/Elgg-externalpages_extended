<?php
/**
 * Site Pages Extended
 * @package externalpages_extended 
 */

use ExternalPagesExtended\Elgg\Bootstrap;

require_once(dirname(__FILE__) . '/lib/events.php');
require_once(dirname(__FILE__) . '/lib/functions.php'); 

$return = [
    'plugin' => [
        'name' => 'Site Pages Extended',
		'version' => '5.4',
		'dependencies' => [
			'externalpages' => [
				'position' => 'after',
				'must_be_active' => true,
			]
		],
	],
    'bootstrap' => Bootstrap::class,
	'actions' => [
		'expages/edit' => [],
	],
	'routes' => [],
	'widgets' => [],
    'views' => [
        'default' => [],
    ],
	'upgrades' => [],
];

$external_pages = expages_extended_pages();
foreach($external_pages as $page) {
	$return['entities'][] = [
		'type' => 'object',
		'subtype' => $page,
		'capabilities' => [
			'commentable' => false,
		],
	];
}

return $return;