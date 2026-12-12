<?php
return [
    'activatedShouldAdd' => [
        'config' => [
              'exclude_defer_js' => [],
			  'enabled' => true,
        ],
        'expected' => [
			'#lionboost_lazyload_css-js-after',
        ]
    ],
	'disactivatedShouldReturnSame' => [
		'config' => [
			'exclude_defer_js' => [],
			'enabled' => false,
		],
		'expected' => [
		]
	],
];
