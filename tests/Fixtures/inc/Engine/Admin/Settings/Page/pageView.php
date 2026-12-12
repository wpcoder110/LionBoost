<?php

return [
	'testShouldRenderSidebarWithValidKey'       => [
		'config'   => [
			'valid_key' => true,
		],
		'expected' => [
			'contains'     => [ '<aside class="lb-Sidebar">', 'id="sidebar-hook"' ],
			'not_contains' => [ 'lb-Content--noSidebar' ],
		],
	],
	'testShouldNotRenderSidebarWithInvalidKey' => [
		'config'   => [
			'valid_key' => false,
		],
		'expected' => [
			'contains'     => [ 'lb-Content--noSidebar' ],
			'not_contains' => [ 'lb-Sidebar', 'id="sidebar-hook"' ],
		],
	],
];
