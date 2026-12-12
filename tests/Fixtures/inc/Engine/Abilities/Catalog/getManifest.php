<?php

return [
	'testShouldReturnEmptyArrayWhenNoAbilitiesRegistered' => [
		'config'   => [
			'abilities' => [],
		],
		'expected' => [],
	],
	'testShouldFilterOutAbilitiesFromOtherVendors'        => [
		'config'   => [
			'abilities' => [
				[
					'name'          => 'lionboost/get-options',
					'label'         => 'Get LionBoost options',
					'description'   => 'Retrieves current LionBoost settings.',
					'category'      => 'lionboost-options',
					'input_schema'  => [],
					'output_schema' => [ 'type' => 'object' ],
					'meta'          => [ 'show_in_rest' => true ],
				],
				[
					'name'          => 'other-plugin/do-something',
					'label'         => 'Do something',
					'description'   => 'Belongs to another plugin.',
					'category'      => 'other-plugin',
					'input_schema'  => [],
					'output_schema' => [],
					'meta'          => [],
				],
			],
		],
		'expected' => [
			[
				'name'          => 'lionboost/get-options',
				'label'         => 'Get LionBoost options',
				'description'   => 'Retrieves current LionBoost settings.',
				'category'      => 'lionboost-options',
				'input_schema'  => [],
				'output_schema' => [ 'type' => 'object' ],
				'meta'          => [ 'show_in_rest' => true ],
			],
		],
	],
	'testShouldReturnMultipleLionBoostAbilities'           => [
		'config'   => [
			'abilities' => [
				[
					'name'          => 'lionboost/get-options',
					'label'         => 'Get LionBoost options',
					'description'   => 'Retrieves current LionBoost settings.',
					'category'      => 'lionboost-options',
					'input_schema'  => [],
					'output_schema' => [ 'type' => 'object' ],
					'meta'          => [ 'show_in_rest' => true ],
				],
				[
					'name'          => 'lionboost/set-option',
					'label'         => 'Set a LionBoost option',
					'description'   => 'Updates a single LionBoost setting.',
					'category'      => 'lionboost-options',
					'input_schema'  => [ 'type' => 'object' ],
					'output_schema' => [ 'type' => 'object' ],
					'meta'          => [ 'show_in_rest' => true ],
				],
			],
		],
		'expected' => [
			[
				'name'          => 'lionboost/get-options',
				'label'         => 'Get LionBoost options',
				'description'   => 'Retrieves current LionBoost settings.',
				'category'      => 'lionboost-options',
				'input_schema'  => [],
				'output_schema' => [ 'type' => 'object' ],
				'meta'          => [ 'show_in_rest' => true ],
			],
			[
				'name'          => 'lionboost/set-option',
				'label'         => 'Set a LionBoost option',
				'description'   => 'Updates a single LionBoost setting.',
				'category'      => 'lionboost-options',
				'input_schema'  => [ 'type' => 'object' ],
				'output_schema' => [ 'type' => 'object' ],
				'meta'          => [ 'show_in_rest' => true ],
			],
		],
	],
];
