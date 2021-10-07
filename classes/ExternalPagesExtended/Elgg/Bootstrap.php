<?php
/**
 * Elgg Externalpages Extended
 * @package externalpages_extended
 */

namespace ExternalPagesExtended\Elgg;

use Elgg\DefaultPluginBootstrap;

class Bootstrap extends DefaultPluginBootstrap {
	
	const HANDLERS = [];
	
	/**
	 * {@inheritdoc}
	 */
	public function init() {
		$this->initViews();
	}

	/**
	 * Init views
	 *
	 * @return void
	 */
	protected function initViews() {
		
		$external_pages = expages_extended_pages();
		foreach($external_pages as $page) {
			elgg_register_route('expages_extended:section', [
				'path' => "/{$page}",
				'resource' => "expages",
				'defaults' => [
					'expage' =>  $page,
				],
				'walled' => false,
			]);
	
			if (!is_registered_entity_type('object', $page)) {
				elgg_register_entity_type('object', $page);
			}
		}
		
		elgg_unregister_plugin_hook_handler('register', 'menu:expages', 'expages_menu_register_hook');
		elgg_register_plugin_hook_handler('register', 'menu:expages', 'expages_extended_menu_register_hook');
	
		expages_extended_setup_footer_menu();		
		
	}
}
