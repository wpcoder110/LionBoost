<?php

return [
	'testShouldAddItemWithPerformanceHintTitle' => [
		'config'   => [
			'lionboost_valid_key' 	=> true,
			'environment'       => 'production',
			'is_admin'          => true,
			'atf_context'       => true,
			'lrc_context'       => true,
			'current_user_can'  => true,
		],
		'expected' => [
			'id'    => 'clear-performance-hints',
			'title' => 'Clear Priority Elements',
		],
	],
	'testShouldAddItemWithPerformanceHintTitleWhenOnlyATFIsAllowed' => [
		'config'   => [
			'lionboost_valid_key' 	=> true,
			'environment'       => 'production',
			'is_admin'          => true,
			'atf_context'       => true,
			'lrc_context'       => false,
			'current_user_can'  => true,
		],
		'expected' => [
			'id'    => 'clear-performance-hints',
			'title' => 'Clear Priority Elements',
		],
	],
	'testShouldAddItemWithPerformanceHintTitleWhenOnlyLRCIsAllowed' => [
		'config'   => [
			'lionboost_valid_key' 	=> true,
			'environment'       => 'production',
			'is_admin'          => true,
			'atf_context'       => false,
			'lrc_context'       => true,
			'current_user_can'  => true,
		],
		'expected' => [
			'id'    => 'clear-performance-hints',
			'title' => 'Clear Priority Elements',
		],
	],
	'testShouldReturnNullWhenNotAdmin' => [
		'config'   => [
			'lionboost_valid_key' 	=> true,
			'environment'       => 'production',
			'is_admin'          => false,
			'atf_context'       => false,
			'lrc_context'       => false,
			'current_user_can'  => true,
		],
		'expected' => null,
	],
];
