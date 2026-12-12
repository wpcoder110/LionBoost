<?php

return [
	'shouldReturnFalseWhenRocketLazyLoadNotPresent' => [
		'config'   => [ 'lionboost_ll_version' => null ],
		'expected' => false,
	],
	'shouldReturnTrueWhenRocketLazyLoadPresent'     => [
		'config'   => [ 'lionboost_ll_version' => '2.0' ],
		'expected' => true,
	],
];
