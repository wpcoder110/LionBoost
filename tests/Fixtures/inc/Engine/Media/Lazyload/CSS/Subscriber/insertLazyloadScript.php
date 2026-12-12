<?php
return [
    'shouldDoAsExpected' => [
        'config' => [
			'is_allowed' => true,
			'LIONBOOST_VERSION' => '1.0.0',
			'LIONBOOST_ASSETS_JS_URL' => 'https://example.org/test/',
			'LIONBOOST_ASSETS_JS_PATH' => '/path/test/',
			'path' => '/path/test/lazyload-css.min.js',
			'threshold' => 400,
			'script_data' => 'script_data',
			'exists' => true,
        ],
		'expected' => [
			'url' => 'https://example.org/test/lazyload-css.min.js',
			'path' => '/path/test/lazyload-css.min.js',
			'version' => '1.0.0',
			'script_data' => 'script_data',
			'data' => [
				'threshold' => 400
			]
		]
	],
	'noAllowedShouldBailOut' => [
		'config' => [
			'is_allowed' => false,
			'LIONBOOST_VERSION' => '1.0.0',
			'LIONBOOST_ASSETS_JS_URL' => 'https://example.org/test/',
			'path' => '/path/test/lazyload-css.min.js',
			'LIONBOOST_ASSETS_JS_PATH' => '/path/test/',
			'threshold' => 400,
			'script_data' => 'script_data',
			'exists' => true,
		],
		'expected' => [
			'url' => 'https://example.org/test/lazyload-css.min.js',
			'path' => '/path/test/lazyload-css.min.js',
			'version' => '1.0.0',
			'script_data' => 'script_data',
			'data' => [
				'threshold' => 400
			]
		]
	]
];
