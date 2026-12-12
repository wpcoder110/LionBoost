<?php
$default_list = [];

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
		'expected' => $default_list,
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
		'expected' => $default_list,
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
		'expected' => $default_list,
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
		'expected' => $default_list,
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
		'expected' => array_merge( [ '/jquery-?[0-9.]*(.min|.slim|.slim.min)?.js', ], $default_list ),
	],
];
