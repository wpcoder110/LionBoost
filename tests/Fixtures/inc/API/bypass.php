<?php

return [
	'test_data' => [
		'testShouldReturnFalseWhenNoQueryString' => [
			'query_vars' => [],
			'expected' => false,
		],
		'testShouldReturnFalseWhenQueryStringNotNolionboost' => [
			'query_vars' => [
				'key' => 'value',
			],
			'expected' => false,
		],
		'testShouldReturnTrueWhenQueryStringNolionboost' => [
			'query_vars' => [
				'nolionboost' => '1',
			],
			'expected' => true,
		],
		'testShouldReturnTrueWhenQueryStringNolionboostAndAnother' => [
			'query_vars' => [
				'nolionboost' => '1',
				'key'        => 'value',
			],
			'expected' => true,
		],
	],
];
