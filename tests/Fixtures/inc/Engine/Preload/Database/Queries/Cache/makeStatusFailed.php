<?php

use LionBoost\Engine\Preload\Database\Rows\CacheRow;

$lionboost_cache_row = new CacheRow((object) [
	'id' => 10,
]);

return [
	'failSaveShouldReturnFalse' => [
		'config' => [
			'current_time' => 123415,
			'task_id' => 10,
			'results' => [
				$lionboost_cache_row
			],
			'update_status' => false,
		],
		'expected' => false
	],
	'saveShouldReturnTrue' => [
		'config' => [
			'current_time' => 123415,
			'task_id' => 10,
			'results' => [
				$lionboost_cache_row
			],
			'update_status' => true,
		],
		'expected' => true
	]
];
