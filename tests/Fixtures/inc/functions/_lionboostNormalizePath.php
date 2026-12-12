<?php

return [
	// Use in tests when the test data starts in this directory.
	'vfs_dir' => 'wp-content/cache/lionboost/',

	'structure' => [
		'wp-content' => [
			'cache' => [
				'lionboost' => [],
			],
		],
	],

	// Test data.
	'test_data' => [
		[
			'config'   => [
				'path' => 'public/wp-content/cache/lionboost/example.org',
			],
			'expected' => 'public/wp-content/cache/lionboost/example.org',
		],
		[
			'config'   => [
				'path'   => 'vfs://public/wp-content/cache/lionboost/',
				'escape' => true,
			],
			'expected' => 'vfs:\/\/public\/wp-content\/cache\/lionboost\/',
		],
		[
			'config'   => [
				'path'       => 'C:\public\wp-content\cache/lionboost/example.org',
				'is_windows' => true,
			],
			'expected' => 'C:\public\wp-content\cache\lionboost\example.org',
		],
		[
			'config'   => [
				'path'       => 'C:\public\wp-content\cache/lionboost/example.org/',
				'is_windows' => true,
				'escape'     => true,
			],
			'expected' => 'C:\\\\public\\\\wp-content\\\\cache\\\\lionboost\\\\example.org\\\\',
		],
	],
];
