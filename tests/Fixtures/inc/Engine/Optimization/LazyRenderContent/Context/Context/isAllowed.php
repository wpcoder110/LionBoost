<?php

return [
	'testShouldReturnFalseWhenFilterFalse' => [
		'config'   => [
			'filter' => false,
		],
		'expected' => false,
	],
	'testShouldReturnTrueWhenFilterTrue' => [
		'config'   => [
			'filter' => true,
		],
		'expected' => true,
	],
];
