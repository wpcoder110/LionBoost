<?php
return [
    'noQueryShouldTrue' => [
        'config' => [
              'bool' => false,
              'opts' => [],
              'current_url' => 'http://example.org',
			  'query' => '',
        ],
        'expected' => true
    ],
	'QueryShouldReturnFalse' => [
		'config' => [
			'bool' => false,
			'opts' => [],
			'current_url' => 'http://example.org?nolionboost',
			'query' => 'nolionboost',
		],
		'expected' => false
	],
];
