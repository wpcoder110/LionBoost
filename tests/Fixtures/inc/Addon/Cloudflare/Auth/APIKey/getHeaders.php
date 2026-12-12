<?php

return [
	'testShouldReturnCredentialsArray' => [
		'config' => [
			'email'   => 'roger@lionboost.me',
			'api_key' => '12345',
		],
		'expected' => [
			'X-Auth-Email' => 'roger@lionboost.me',
			'X-Auth-Key'   => '12345',
		],
	],
];
