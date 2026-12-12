<?php

return [
	'testShouldReturnOriginalWhenConstantSet' => [
		'config' => [
			'donotlionboostoptimize' => true,
			'post_meta'           => false,
			'options'             => [
				'defer_all_js'          => 1,
				'minify_concatenate_js' => 1,
			],
		],
		'excluded' => [],
		'expected' => [],
	],
	'testShouldReturnOriginalWhenDisabledByPostMeta' => [
		'config' => [
			'donotlionboostoptimize' => false,
			'post_meta'           => true,
			'options'             => [
				'defer_all_js'          => 1,
				'minify_concatenate_js' => 1,
			],
		],
		'excluded' => [],
		'expected' => [],
	],
	'testShouldReturnOriginalWhenDeferJSDisabled' => [
		'config' => [
			'donotlionboostoptimize' => false,
			'post_meta'           => false,
			'options'             => [
				'defer_all_js'          => 0,
				'minify_concatenate_js' => 1,
			],
		],
		'excluded' => [],
		'expected' => [],
	],
	'testShouldReturnOriginalWhenCombineJSDisabled' => [
		'config' => [
			'donotlionboostoptimize' => false,
			'post_meta'           => false,
			'options'             => [
				'defer_all_js'          => 1,
				'minify_concatenate_js' => 0,
			],
		],
		'excluded' => [],
		'expected' => [],
	],
	'testShouldReturnUpdatedExcludedArray' => [
		'config' => [
			'donotlionboostoptimize' => false,
			'post_meta'           => false,
			'options'             => [
				'defer_all_js'          => 1,
				'minify_concatenate_js' => 1,
			],
		],
		'excluded' => [],
		'expected' => [
			'/jquery-?[0-9.]*(.min|.slim|.slim.min)?.js',
		],
	],
];
