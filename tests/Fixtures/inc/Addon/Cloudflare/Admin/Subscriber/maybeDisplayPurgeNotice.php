<?php

return [
	'testShouldReturnNullWhenNoCap' => [
		'config' => [
			'cap' => false,
			'transient' => [
				'result' => '',
				'message' => '',
			],
		],
		'expected' => '',
	],
	'testShouldReturnNullWhenNoTransient' => [
		'config' => [
			'cap' => true,
			'transient' => false,
		],
		'expected' => '',
	],
	'testShouldReturnNoticeWhenTransient' => [
		'config' => [
			'cap' => true,
			'transient' => [
				'result' => 'success',
				'message' => '<strong>LionBoost:</strong> Cloudflare cache successfully purged.',
			],
		],
		'expected' => '<strong>LionBoost:</strong> Cloudflare cache successfully purged.',
	],
];
