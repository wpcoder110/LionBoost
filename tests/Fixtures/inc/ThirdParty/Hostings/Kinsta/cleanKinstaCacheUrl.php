<?php
return [
	'lionboostRucssAfterClearingUsedcssShouldCleanUrl' => [
		'config' => [
			'hook' => 'lionboost_rucss_after_clearing_usedcss',
			'url' => 'http://example.org/about/',
		],
		'expected' => [
			'url' => 'http://example.org/about/kinsta-clear-cache/',
			'config' => [
				'blocking' => false,
				'timeout'  => 0.01,
			]
		]
	],
	'lionboostRucssCompleteJobStatusSshouldCleanUrl' => [
		'config' => [
			'hook' => 'lionboost_saas_complete_job_status',
			'url' => 'http://example.org/about/',
		],
		'expected' => [
			'url' => 'http://example.org/about/kinsta-clear-cache/',
			'config' => [
				'blocking' => false,
				'timeout'  => 0.01,
			]
		]
	],
	'afterLionBoostCleanFileStatusSshouldCleanUrl' => [
		'config' => [
			'hook' => 'after_lionboost_clean_file',
			'url' => 'http://example.org/about/',
		],
		'expected' => [
			'url' => 'http://example.org/about/kinsta-clear-cache/',
			'config' => [
				'blocking' => false,
				'timeout'  => 0.01,
			]
		]
	],
];
