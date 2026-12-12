<?php

return [
	'vfs_dir' => 'wp-content/',

	'structure' => [
		'wp-content' => [
			'plugins' => [
				'lionboost' => [
					'views' => [
						'cache' => [],
					],
				],
			],
		],
	],

	'test_data' => [

		'shouldBailOutWhenShortCircuitFilterSet' => [
			'set_filter' => true,
			'expected'   => [ 'vfs://public/wp-content/cache/lionboost/index.html' ],
		],

		'shouldWriteAdvancedCacheWhenNotPrevented' => [
			'set_filter' => false,
			'expected'   => [
				'vfs://public/wp-content/cache/lionboost/index.html',
				'vfs://public/wp-content/advanced-cache.php',
			]
		]
	]
];
