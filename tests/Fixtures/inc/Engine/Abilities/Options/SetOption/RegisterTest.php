<?php

return [

	'testShouldReturnListEnumWhenAllowlistHasNonSequentialKeys' => [
		'config'   => [
			'allowed_keys' => [
				3 => 'cache_webp',
				7 => 'minify_css',
			],
		],
		'expected' => [
			'enum'      => [ 'cache_webp', 'minify_css' ],
			'enum_json' => '["cache_webp","minify_css"]',
		],
	],

];
