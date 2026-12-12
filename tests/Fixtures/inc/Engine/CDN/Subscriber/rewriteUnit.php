<?php

return [
	'shouldReturnOriginalHtmlWhenLionBoostcdnIsPaused'             => [
		'config'   => [
			'cdn_type'       => true,
			'cdn_enabled'    => 0,
						'html'           => '<img src="https://example.org/wp-content/uploads/image.jpg">',
		],
		'expected' => [
			'html'           => '<img src="https://example.org/wp-content/uploads/image.jpg">',
			'rewrite_called' => false,
		],
	],
	'shouldRewriteHtmlWhenDriverReturnsTrue'                     => [
		'config'   => [
			'cdn_type'       => true,
			'cdn_enabled'    => 1,
						'html'           => '<img src="https://example.org/wp-content/uploads/image.jpg">',
			'rewritten_html' => '<img src="https://cdn.example.org/wp-content/uploads/image.jpg">',
		],
		'expected' => [
			'html'           => '<img src="https://cdn.example.org/wp-content/uploads/image.jpg">',
			'rewrite_called' => true,
		],
	],
	'shouldRewriteHtmlWhenByocdnEvenIfCdnOptionIsDisabled'       => [
		'config'   => [
			'cdn_type'       => false,
			'cdn_enabled'    => 1,
						'html'           => '<img src="https://example.org/wp-content/uploads/image.jpg">',
			'rewritten_html' => '<img src="https://cdn.example.org/wp-content/uploads/image.jpg">',
		],
		'expected' => [
			'html'           => '<img src="https://cdn.example.org/wp-content/uploads/image.jpg">',
			'rewrite_called' => true,
		],
	],
];
