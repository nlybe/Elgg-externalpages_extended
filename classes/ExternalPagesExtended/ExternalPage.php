<?php

namespace ExternalPagesExtended;

/**
 * Custom class for the additional external pages
 */
class ExternalPage extends \ElggObject {
	
	/**
	 * {@inheritdoc}
	 */
	protected function initializeAttributes() {
		parent::initializeAttributes();
		
		$this->attributes['access_id'] = ACCESS_PUBLIC;
	}
}
