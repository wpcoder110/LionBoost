<?php

$content = require LIONBOOST_TESTS_FIXTURES_DIR . '/content/advancedCacheContent.php';

return [
	'vfs_dir' => 'wp-content/plugins/lionboost/views/cache/',

	'structure' => [
		'wp-content' => [
			'plugins'            => [
				'lionboost' => [
					'views' => [
						'cache' => [
							'advanced-cache.php' => file_get_contents( LIONBOOST_PLUGIN_ROOT . 'views/cache/advanced-cache.php' ),
						],
					],
				],
			],
			'advanced-cache.php' => '',
		],
	],

	'settings' => [
		'cache_mobile'            => 0,
		'do_caching_mobile_files' => 0,
	],

	'test_data' => [
		[
			'settings'                                => [],
			'expected'                                => $content['non_mobile'],
			'is_lionboost_generate_caching_mobile_files' => false,
		],

		[
			'settings'                                => [
				'cache_mobile' => 1,
			],
			'expected'                                => $content['non_mobile'],
			'is_lionboost_generate_caching_mobile_files' => false,
		],

		[
			'settings'                                => [
				'do_caching_mobile_files' => 1,
			],
			'expected'                                => $content['non_mobile'],
			'is_lionboost_generate_caching_mobile_files' => false,
		],

		[
			'settings'                                => [
				'cache_mobile'            => 1,
				'do_caching_mobile_files' => 1,
			],
			'expected'                                => $content['mobile'],
			'is_lionboost_generate_caching_mobile_files' => true,
		],
	],
];
