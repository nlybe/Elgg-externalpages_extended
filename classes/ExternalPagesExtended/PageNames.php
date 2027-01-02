<?php

namespace ExternalPagesExtended;

/**
 * Add the additional pages to the site pages
 */
class PageNames {

	/**
	 * Add the configured pages to the ones of the externalpages plugin
	 *
	 * @param \Elgg\Event $event 'names', 'externalpages'
	 *
	 * @return array
	 */
	public function __invoke(\Elgg\Event $event): array {
		$pages = array_merge((array) $event->getValue(), expages_extended_custom_pages());

		return array_values(array_unique($pages));
	}
}
