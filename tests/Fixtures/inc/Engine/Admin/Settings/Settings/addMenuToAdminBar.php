<?php

return [
	'shouldAddMenuToAdminBar' => [
		'config'   => [
			'lionboost_valid_key' => true,
			'environment'      => 'production',
			'admin'            => true,
			'menu_id'          => 'random-menu-id',
			'action'           => 'menu-action',
			'title'            => 'Menu title'
		],
		'expected' => [
			'id'    => 'random-menu-id',
			'title' => 'Menu title',
		],
	],
	'testShouldReturnNullWhenAdminIsFalse' => [
		'config'   => [
			'lionboost_valid_key' => true,
			'environment'      => 'production',
			'admin'            => false,
			'menu_id'          => 'random-menu-id',
			'action'           => 'menu-action',
			'title'            => 'Menu title'
		],
		'expected' => null,
	],
];
