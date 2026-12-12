<?php

return [
	'shouldReturnOriginalHtmlWhenLionBoostcdnIsPaused'             => [
		'config'   => [
			'cdn_type'       => true,
			'cdn_enabled'    => 0,
						'html'           => '<img srcset="https://example.org/wp-content/uploads/image.jpg 1x">',
		],
		'expected' => [
			'html'           => '<img srcset="https://example.org/wp-content/uploads/image.jpg 1x">',
			'rewrite_called' => false,
		],
	],
	'shouldRewriteSrcsetWhenDriverReturnsTrue'                   => [
		'config'   => [
			'cdn_type'       => true,
			'cdn_enabled'    => 1,
						'html'           => '<img srcset="https://example.org/wp-content/uploads/image.jpg 1x">',
			'rewritten_html' => '<img srcset="https://cdn.example.org/wp-content/uploads/image.jpg 1x">',
		],
		'expected' => [
			'html'           => '<img srcset="https://cdn.example.org/wp-content/uploads/image.jpg 1x">',
			'rewrite_called' => true,
		],
	],
	'shouldRewriteSrcsetWhenByocdnEvenIfCdnOptionIsDisabled'     => [
		'config'   => [
			'cdn_type'       => false,
			'cdn_enabled'    => 1,
						'html'           => '<img srcset="https://example.org/wp-content/uploads/image.jpg 1x">',
			'rewritten_html' => '<img srcset="https://cdn.example.org/wp-content/uploads/image.jpg 1x">',
		],
		'expected' => [
			'html'           => '<img srcset="https://cdn.example.org/wp-content/uploads/image.jpg 1x">',
			'rewrite_called' => true,
		],
	],
];
