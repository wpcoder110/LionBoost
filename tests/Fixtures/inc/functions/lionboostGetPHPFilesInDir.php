<?php
return [
	'vfs_dir' => 'wp-content/',

	'structure' => [
		'wp-content' => [
			'lionboost-config' => [
				'.'               => '',
				'..'              => '',
				'example.org.php' => '',
			],
			'empty'            => [
				'.'  => '',
				'..' => ''
			],
			'assorted'         => [
				'.'                              => '',
				'..'                             => '',
				'somefile.php'                   => '',
				'another-file.php'               => '',
				'scriptfile.js'                  => '',
				'xmlfile.xml'                    => '',
				'jsonfile.json'                  => '',
				'count-thisfile-please.php'      => '',
				'donotcountthisfile.phpx'        => '',
				'yet-anothercountable.file.php'  => '',
				'whatkindoffileisthis.php.crazy' => ''
			],
		]
	],

	'test_data' => [
		'shouldHandleLionBoostConfigContents' => [
			'dir'      => 'vfs://public/wp-content/lionboost-config/',
			'expected' => [
				'example.org.php'
			]
		],

		'shouldHandleEmptyDirectory' => [
			'dir'      => 'vfs://public/wp-content/empty',
			'expected' => [],
		],

		'shouldHandleDirWithAssortedFiletypes' => [
			'dir'      => 'vfs://public/wp-content/assorted',
			'expected' => [
				'somefile.php',
				'another-file.php',
				'count-thisfile-please.php',
				'yet-anothercountable.file.php'
			]
		],

		'shouldHandleBadDir' => [
			'dir'      => 'vfs://public/wp-content/road/to/nowhere/',
			'expected' => []
		]
	]
];
