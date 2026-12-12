<?php

$missing_table = [
	'wp_actionscheduler_actions',
	'wp_actionscheduler_claims',
	'wp_actionscheduler_groups',
];

$all_tables = array_merge( $missing_table, [ 'wp_actionscheduler_logs' ] );

return [
	'testShouldReturnFalseWhenValuesNotSet' => [
		'config' => [
			'old_value'       => [],
			'value'           => [],
			'found_as_tables' => $missing_table,
		],
		'expected' => false,
	],
	'testShouldReturnFalseWhenPreloadNotChanged' => [
		'config' => [
			'old_value'       => [ 'manual_preload' => 1 ],
			'value'           => [ 'manual_preload' => 1 ],
			'found_as_tables' => $missing_table,
		],
		'expected' => false,
	],
	'testShouldReturnFalseWhenDisablingPreload' => [
		'config' => [
			'old_value'       => [ 'manual_preload' => 1 ],
			'value'           => [ 'manual_preload' => 0 ],
			'found_as_tables' => $missing_table,
		],
		'expected' => false,
	],
	'testShouldReturnFalseWhenEnablingPreloadAndTablesExist' => [
		'config' => [
			'old_value'       => [ 'manual_preload' => 0 ],
			'value'           => [ 'manual_preload' => 1 ],
			'found_as_tables' => $all_tables,
		],
		'expected' => false,
	],
	'testShouldReturnTrueWhenEnablingPreloadAndTableMissing' => [
		'config' => [
			'old_value'       => [ 'manual_preload' => 0 ],
			'value'           => [ 'manual_preload' => 1 ],
			'found_as_tables' => $missing_table,
		],
		'expected' => true,
	],
];
