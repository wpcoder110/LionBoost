<?php
return [
    'addExclusion' => [
        'config' => [
              'js_files' => [],
			  'enabled' => true,
        ],
        'expected' => [
			'#lionboost_lazyload_css-js-after',
        ]
    ],
	'disabledShouldReturnSame' => [
		'config' => [
			'js_files' => [],
			'enabled' => false,
		],
		'expected' => []
	]

];
