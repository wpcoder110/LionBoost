<?php
return [
	'testBeforeLionBoostCleanFileShouldDoNothingWhenVarnishDisabled' => [
		'config' => [
			'filter' => false,
			'option' => 0,
			'hook' => 'before_lionboost_clean_file',
			'arg' => 'http://example.org/about/',
		],
		'expected' => false,
	],
	'testBeforeLionBoostCleanFileShouldPurgeOnceWhenFilterEnabled' => [
		'config' => [
			'filter' => true,
			'option' => 0,
			'hook' => 'before_lionboost_clean_file',
			'arg' => 'http://example.org/about/',
		],
		'expected' => true,
	],
	'testBeforeLionBoostCleanFileShouldPurgeOnceWhenVarnishEnabled' => [
		'config' => [
			'filter' => false,
			'option' => 1,
			'hook' => 'before_lionboost_clean_file',
			'arg' => 'http://example.org/about/',
		],
		'expected' => true,
	],
	'testLionBoostRucssAfterClearingUsedcssShouldDoNothingWhenVarnishDisabled' => [
		'config' => [
			'filter' => false,
			'option' => 0,
			'hook' => 'lionboost_rucss_after_clearing_usedcss',
			'arg' => 'http://example.org/about/',
		],
		'expected' => false,
	],
	'testLionBoostRucssAfterClearingUsedcssShouldPurgeOnceWhenFilterEnabled' => [
		'config' => [
			'filter' => true,
			'option' => 0,
			'hook' => 'lionboost_rucss_after_clearing_usedcss',
			'arg' => 'http://example.org/about/',
		],
		'expected' => true,
	],
	'testLionBoostRucssAfterClearingUsedcssShouldPurgeOnceWhenVarnishEnabled' => [
		'config' => [
			'filter' => false,
			'option' => 1,
			'hook' => 'lionboost_rucss_after_clearing_usedcss',
			'arg' => 'http://example.org/about/',
		],
		'expected' => true,
	],
	'testLionBoostPerformanceHintDataShouldPurgeOnceWhenVarnishEnabled' => [
		'config' => [
			'filter' => false,
			'hook' => 'lionboost_performance_hints_data_after_clearing',
			'arg' => 'http://example.org/about/',
			'option' => 1,
		],
		'expected' => true,
	],
	'testLionBoostPerformanceHintDataShouldPurgeOnceWhenFilterEnabled' => [
		'config' => [
			'filter' => true,
			'hook' => 'lionboost_performance_hints_data_after_clearing',
			'arg' => 'http://example.org/about/',
			'option' => 0,
		],
		'expected' => true,
	]
];
