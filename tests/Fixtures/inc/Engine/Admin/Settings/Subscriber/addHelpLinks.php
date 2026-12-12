<?php

$documentation = [
	'id'               => 'documentation',
	'title'            => 'Documentation',
	'menu_description' => 'Read the documentation',
	'group'            => 'help',
	'url'              => 'https://example.org/docs/',
	'target'           => '_blank',
];

return [
	'shouldAddDocumentationToTheHelpGroup' => [
		'config'   => [
			'navigation' => [],
		],
		'expected' => [ 'documentation' => $documentation ],
	],
	'shouldKeepExistingItems'              => [
		'config'   => [
			'navigation' => [
				[
					'id'    => 'dashboard',
					'title' => 'Dashboard',
				],
			],
		],
		'expected' => [
			[
				'id'    => 'dashboard',
				'title' => 'Dashboard',
			],
			'documentation' => $documentation,
		],
	],
];
