<?php

return [
	'test_data' => [
		'shouldReferenceWebpEnvWhenWebpCacheEnabled' => [
			'config'   => [
				'cache_webp'       => 1,
				'webp_rewritecond' => null,
			],
			'expected' => [
				'contains'     => [
					'RewriteRule .* - [E=LB_WEBP:-webp]',
					'/index%{ENV:LB_SSL}%{ENV:LB_WEBP}.html',
				],
				'not_contains' => [],
			],
		],
		'shouldNotReferenceWebpEnvWhenWebpCacheDisabled' => [
			'config'   => [
				'cache_webp'       => 0,
				'webp_rewritecond' => null,
			],
			'expected' => [
				'contains'     => [
					'/index%{ENV:LB_SSL}.html',
				],
				'not_contains' => [
					'LB_WEBP',
				],
			],
		],
		'shouldNotReferenceWebpEnvWhenWebpRulesFilteredOut' => [
			'config'   => [
				'cache_webp'       => 1,
				'webp_rewritecond' => '',
			],
			'expected' => [
				'contains'     => [
					'/index%{ENV:LB_SSL}.html',
				],
				'not_contains' => [
					'LB_WEBP',
				],
			],
		],
	],
];
