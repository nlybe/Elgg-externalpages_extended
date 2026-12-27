<?php
/**
 * Site Pages Extended
 * @package externalpages_extended 
 */

 
echo elgg_view_field([
    '#type' => 'text',
	'name' => 'params[pages]',
	'value' => $vars['entity']->pages ?: 'about,terms,privacy',
	'#label' => elgg_echo('expages:extendedpages'),
]);

$text = elgg_echo('expages:extendedpages:languagenotification');
echo "<div class='mts'>
		<blockquote>
			<p class='pam'>
				$text
			</p>
		</blockquote>
	  </div>";