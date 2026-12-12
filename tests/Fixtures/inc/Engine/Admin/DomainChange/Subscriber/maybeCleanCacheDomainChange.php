<?php
return [
    'NoChangeShouldNotFireAction' => [
        'config' => [
			'lionboost_configurations_changed' => false,
			'options' => [
				'test' => true
			]
        ],
		'expected' => false
    ],
	'NoOptionsShouldNotFireAction' => [
		'config' => [
			'lionboost_configurations_changed' => true,
			'options' => false
		],
		'expected' => false
	],
	'OptionsAndChangeShouldFireAction' => [
		'config' => [
			'lionboost_configurations_changed' => true,
			'options' => [
				'test' => true
			]
		],
		'expected' => true
	],

];
