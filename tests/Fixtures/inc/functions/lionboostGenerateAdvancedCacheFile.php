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
		'testShouldDoNothingWhenFilterDisableWriting' => [
			'settings' => [
				'filter' => false,
			],
			'content'  => '',
		],
		'testShouldWriteDefaultAdvancedCacheContent' => [
			'settings' => [],
			'content'  => $content['non_mobile'],
		],
		'testShouldWriteDefaultAdvancedCacheContentWhenCacheMobile' => [
			'settings' => [
				'cache_mobile' => 1,
			],
			'content'  => $content['non_mobile'],
		],
		'testShouldWriteAdvancedCacheContentWhenNoCacheMobile' => [
			'settings' => [
				'do_caching_mobile_files' => 1,
			],
			'content'  => $content['non_mobile'],
		],
		'testShouldWriteAdvancedCacheContentWithMobile' => [
			'settings' => [
				'cache_mobile'            => 1,
				'do_caching_mobile_files' => 1,
			],
			'content'  => $content['mobile'],
		],

		// When the file doesn't exist.
		'testShouldCreateAdvancedCacheContentWhenFileDoesntExist' => [
			'settings' => [
				'cache_mobile'            => 1,
				'do_caching_mobile_files' => 1,
			],
			'content'  => $content['mobile'],
			true,
		],
	],
];
