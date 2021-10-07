<?php
/**
 * Site Pages Extended
 * @package externalpages_extended 
 */

use ExternalPagesExtended\Elgg\Bootstrap;

require_once(dirname(__FILE__) . '/lib/hooks.php');
require_once(dirname(__FILE__) . '/lib/functions.php'); 

return [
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
