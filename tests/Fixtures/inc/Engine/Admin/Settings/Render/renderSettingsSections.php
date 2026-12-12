<?php

$contains = [ 'lb-infoAction--help', 'Need Help?', 'href="https://docs.example.org/help"', 'target="_blank"', 'rel="noopener noreferrer"' ];
$removed  = [ 'data-wap-prompt', 'data-lb_track' ];
$driver   = '<span class="lionboostcdn-driver-js">LionBoostCDN</span>';

return [
	'fields_container_keeps_need_help' => [
		'config'   => [ 'type' => 'fields_container' ],
		'expected' => [ 'contains' => $contains, 'not_contains' => $removed ],
	],
	'fields_container_on_cdn_page_keeps_need_help' => [
		'config'   => [ 'type' => 'fields_container', 'page' => 'page_cdn' ],
		'expected' => [ 'contains' => $contains, 'not_contains' => $removed ],
	],
	'addons_container_has_no_help_link_without_url' => [
		'config'   => [ 'type' => 'addons_container' ],
		'expected' => [ 'contains' => [], 'not_contains' => array_merge( $removed, [ 'Need Help?', '<button' ] ) ],
	],
	'nocontainer_with_title_keeps_need_help' => [
		'config'   => [ 'type' => 'nocontainer_with_title' ],
		'expected' => [ 'contains' => $contains, 'not_contains' => $removed ],
	],
	'nocontainer_with_title_keeps_title_markup' => [
		'config'   => [ 'type' => 'nocontainer_with_title', 'page' => 'page_cdn', 'title' => "Manage {$driver} Exclusions" ],
		'expected' => [
			'contains'     => [ "<h3 class=\"lb-title2\">Manage {$driver} Exclusions</h3>" ],
			'not_contains' => $removed,
		],
	],
];
