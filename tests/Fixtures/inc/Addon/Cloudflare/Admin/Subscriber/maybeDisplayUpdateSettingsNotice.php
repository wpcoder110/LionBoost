<?php

return [
	'testShouldReturnNullWhenNotSettingsPage' => [
		'config' => [
			'current_screen' => (object) [
				'id' => 'dashboard',
			],
			'cap' => true,
			'transient' => [
				'pre' => '',
				'result' => '',
				'message' => '',
			],
		],
		'expected' => '',
	],
	'testShouldReturnNullWhenNoCap' => [
		'config' => [
			'current_screen' => (object) [
				'id' => 'settings_page_lionboost',
			],
			'cap' => false,
			'transient' => [
				'pre' => '',
				[
					'result' => '',
					'message' => '',
				],
			],
		],
		'expected' => '',
	],
	'testShouldReturnNullWhenNoTransient' => [
		'config' => [
			'current_screen' => (object) [
				'id' => 'settings_page_lionboost',
			],
			'cap' => true,
			'transient' => false,
		],
		'expected' => '',
	],
	'testShouldReturnNoticeWhenTransient' => [
		'config' => [
			'current_screen' => (object) [
				'id' => 'settings_page_lionboost',
			],
			'cap' => true,
			'transient' => [
				'pre' => '<strong>LionBoost:</strong> Optimal settings activated for Cloudflare:',
				[
					'result' => 'success',
					'message' => 'test',
				],
			],
		],
		'expected' => '<strong>LionBoost:</strong> Optimal settings activated for Cloudflare:',
	],
];
