<?php
/**
 * Site Pages Extended
 * @package externalpages_extended 
 *
 * Elgg external pages: create or update
 */

use ExternalPagesExtended\ExternalPage;

// Get input data and don't filter the content
$contents = get_input('expagescontent', '', false);
$subtype = get_input('content_type');
$guid = (int) get_input('guid');

if (empty($contents) || empty($subtype)) {
	return elgg_error_response(elgg_echo('error:missing_data'));
}

if (!in_array($subtype, array_merge(['about', 'terms', 'privacy'], expages_extended_pages()), true)) {
	return elgg_error_response(elgg_echo('expages:error'));
}

if ($guid) {
	// update
	$expages = get_entity($guid);
	if (!$expages instanceof \ElggObject || $expages->getSubtype() !== $subtype) {
		return elgg_error_response(elgg_echo('expages:error'));
	}
} else {
	// create
	$class = elgg_get_entity_class('object', $subtype) ?: ExternalPage::class;
	$expages = new $class();
	$expages->setSubtype($subtype);
}

$expages->owner_guid = elgg_get_logged_in_user_guid();
$expages->access_id = ACCESS_PUBLIC;
$expages->title = $subtype;
$expages->description = $contents;
// Flag this content as an external page
$expages->external_page = true;
if (!$expages->save()) {
	return elgg_error_response(elgg_echo('expages:error'));
}

if (get_input('header_remove')) {
	$expages->deleteIcon('header');
} else {
	$expages->saveIconFromUploadedFile('header', 'header');
}

return elgg_ok_response('', elgg_echo('expages:posted'));
