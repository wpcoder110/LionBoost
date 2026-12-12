<?php
return [
    'lionboost_cache_dynamic_cookiesFilterShouldAddGeoTCookies' => [
        'config' => [
			  'hook' => 'lionboost_cache_dynamic_cookies',
              'cookies' => [
				  'cookie1',
				  'cookie2',
				  'geot_lionboost_cookie3',
			  ],
			  'enabled_cookies' => [
				  'cookie3',
				  'cookie4',
			  ]
        ],
        'expected' => [
			'cookie1',
			'cookie2',
			'geot_lionboost_cookie3',
			'geot_lionboost_cookie4',
		]
    ],
	'lionboost_cache_mandatory_cookiesFilterShouldAddGeoTCookies' => [
		'config' => [
			'hook' => 'lionboost_cache_mandatory_cookies',
			'cookies' => [
				'cookie1',
				'cookie2',
				'geot_lionboost_cookie3',
			],
			'enabled_cookies' => [
				'cookie3',
				'cookie4',
			]
		],
		'expected' => [
			'cookie1',
			'cookie2',
			'geot_lionboost_cookie3',
			'geot_lionboost_cookie4',
		]
	],

];
