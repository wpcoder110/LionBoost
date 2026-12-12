<?php
return [
    'ActivatedShouldAdd' => [
        'config' => [
              'js_files' => [],
			  'enabled' => true,
        ],
        'expected' => [
			'#lionboost_lazyload_css-js-after',
        ]
    ],
	'DisabledShouldKeepSame' => [
		'config' => [
			'js_files' => [],
			'enabled' => false,
		],
		'expected' => [
		]
	],

];
