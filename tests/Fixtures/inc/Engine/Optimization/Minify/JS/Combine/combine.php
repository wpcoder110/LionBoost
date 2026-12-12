<?php

return [
	'vfs_dir' => 'wp-content/',

	'test_data' => [

		'testShouldCombineJsFiles' => [
			'original' => <<<ORIGINAL_HTML
<html>
	<head>
		<title>Sample Page</title>
		<script type="text/javascript" src="http://example.org/wp-content/themes/twentytwenty/assets/script.js"></script>
		<script type="text/javascript" src="http://example.org/wp-content/plugins/hello-dolly/script.js"></script>
		<script type="text/javascript" src="http://example.org/wp-includes/js/jquery/jquery.js"></script>
		<script>
		document.getElementById("demo").innerHTML = "Hello JavaScript!";
		</script>
		<script>
		nonce = "nonce";
		</script>
	</head>
	<body>
	</body>
</html>
ORIGINAL_HTML
			,

			'expected' => [
				'html' => <<<EXPECTED_HTML
<html>
	<head>
		<title>Sample Page</title>
		<script>
		nonce = "nonce";
		</script>
	</head>
	<body>
		<script src="http://example.org/wp-content/cache/min/1/50337cea5bfdf9f9665ac14aa1523c67.js" data-minify="1"></script>
	</body>
</html>
EXPECTED_HTML
				,

				'files' => [
					'wp-content/cache/min/1/50337cea5bfdf9f9665ac14aa1523c67.js',
					'wp-content/cache/min/1/50337cea5bfdf9f9665ac14aa1523c67.js.gz',
				],
			],

			'config'   => [
				'cdn_host'          => [],
				'cdn_url'           => 'http://example.org',
				'site_url'          => 'http://example.org',
				'defer_all_js'      => false,
				'exclude_defer_js'  => [],
				'exclude_js_templates' => ['data-minify='],
			],
		],

		'testShouldCombineJsFilesWithoutjQueryWhenDeferSafeMode' => [
			'original' => <<<ORIGINAL_HTML
<html>
	<head>
		<title>Sample Page</title>
		<script type="text/javascript" src="http://example.org/wp-content/themes/twentytwenty/assets/script.js"></script>
		<script type="text/javascript" src="http://example.org/wp-content/plugins/hello-dolly/script.js"></script>
		<script type="text/javascript" src="http://example.org/wp-includes/js/jquery/jquery.js"></script>
		<script>
		document.getElementById("demo").innerHTML = "Hello JavaScript!";
		</script>
		<script>
		nonce = "nonce";
		</script>
	</head>
	<body>
	</body>
</html>
ORIGINAL_HTML
			,

			'expected' => [
				'html' => <<<EXPECTED_HTML
<html>
	<head>
		<title>Sample Page</title>
		<script type="text/javascript" src="http://example.org/wp-includes/js/jquery/jquery.js"></script>
		<script>
		nonce = "nonce";
		</script>
	</head>
	<body>
		<script src="http://example.org/wp-content/cache/min/1/16b2c70c18bb6ac9d8ed437038291f90.js" data-minify="1"></script>
	</body>
</html>
EXPECTED_HTML
				,

				'files' => [
					'wp-content/cache/min/1/16b2c70c18bb6ac9d8ed437038291f90.js',
					'wp-content/cache/min/1/16b2c70c18bb6ac9d8ed437038291f90.js.gz',
				],
			],

			'config'   => [
				'cdn_host'          => [],
				'cdn_url'           => 'http://example.org',
				'site_url'          => 'http://example.org',
				'defer_all_js'      => true,
				'exclude_defer_js'  => [
					'/wp-includes/js/jquery/jquery.js',
				],
				'exclude_js_templates' => ['data-minify=', 'data-no-minify'],
			],
		],

		'testShouldCombineJsFilesExceptExcluded' => [
			'original' => <<<ORIGINAL_HTML
<html>
	<head>
		<title>Sample Page</title>
		<script type="text/javascript" src="http://example.org/wp-content/themes/twentytwenty/assets/script.js"></script>
		<script type="text/javascript" src="http://example.org/wp-content/plugins/hello-dolly/script.js"></script>
		<script type="text/javascript" src="http://example.org/wp-includes/js/jquery/jquery.js"></script>
		<script>
		document.getElementById("demo").innerHTML = "Hello JavaScript!";
		</script>
		<script>
		nonce = "nonce";
		</script>
	</head>
	<body>
	</body>
</html>
ORIGINAL_HTML
			,

			'expected' => [
				'html' => <<<EXPECTED_HTML
<html>
	<head>
		<title>Sample Page</title>
		<script>
		nonce = "nonce";
		</script>
	</head>
	<body>
		<script src="http://example.org/wp-content/cache/min/1/50337cea5bfdf9f9665ac14aa1523c67.js" data-minify="1"></script>
	</body>
</html>
EXPECTED_HTML
				,

				'files' => [
					'wp-content/cache/min/1/50337cea5bfdf9f9665ac14aa1523c67.js',
					'wp-content/cache/min/1/50337cea5bfdf9f9665ac14aa1523c67.js.gz',
				],
			],

			'config'   => [
				'cdn_host'          => [],
				'cdn_url'           => 'http://example.org',
				'site_url'          => 'http://example.org',
				'defer_all_js'      => false,
				'exclude_defer_js'  => [],
				'exclude_js_templates' => ['data-minify=', 'data-no-minify'],
			],
		],

		'testShouldCombineJsFilesExceptDelayed' => [
			'original' => <<<ORIGINAL_HTML
<html>
	<head>
		<title>Sample Page</title>
		<script type="text/javascript" data-lionboostlazyloadscript="http://example.org/wp-content/themes/twentytwenty/assets/script.js"></script>
		<script type="text/javascript" src="http://example.org/wp-content/plugins/hello-dolly/script.js"></script>
		<script>
		document.getElementById("demo").innerHTML = "Hello JavaScript!";
		</script>
		<script data-lionboostlazyloadscript="data:text/javascript;base64,YWxlcnQoIkJlIGFsZXJ0ISBXZSBuZWVkIG1vcmUgbGVydHMhIik7"></script>
		<script>
		nonce = "nonce";
		</script>
	</head>
	<body>
	</body>
</html>
ORIGINAL_HTML
			,

			'expected' => [
				'html' => <<<EXPECTED_HTML
<html>
	<head>
		<title>Sample Page</title>
		<script type="text/javascript" data-lionboostlazyloadscript="http://example.org/wp-content/themes/twentytwenty/assets/script.js"></script>
		<script data-lionboostlazyloadscript="data:text/javascript;base64,YWxlcnQoIkJlIGFsZXJ0ISBXZSBuZWVkIG1vcmUgbGVydHMhIik7"></script>
		<script>
		nonce = "nonce";
		</script>
	</head>
	<body>
<script src="http://example.org/wp-content/cache/min/1/5755b17653344390364a511de5d1a403.js" data-minify="1">
</script>
	</body>
</html>
EXPECTED_HTML
				,

				'files' => [
					'wp-content/cache/min/1/5755b17653344390364a511de5d1a403.js',
					'wp-content/cache/min/1/5755b17653344390364a511de5d1a403.js.gz',
				],
			],

			'config'   => [
				'cdn_host'          => [],
				'cdn_url'           => 'http://example.org',
				'site_url'          => 'http://example.org',
				'defer_all_js'      => false,
				'exclude_defer_js'  => [],
				'exclude_js_templates' => ['data-minify=', 'data-no-minify'],
			],
		],

		'testShouldCombineJsFilesAndUseCdnUrl' => [
			'original' => <<<ORIGINAL_HTML
<html>
	<head>
		<title>Sample Page</title>
		<script type="text/javascript" src="http://example.org/wp-content/themes/twentytwenty/assets/script.js"></script>
		<script type="text/javascript" src="http://example.org/wp-content/plugins/hello-dolly/script.js"></script>
		<script type="text/javascript" src="http://example.org/wp-includes/js/jquery/jquery.js"></script>
		<script>
		document.getElementById("demo").innerHTML = "Hello JavaScript!";
		</script>
		<script>
		nonce = "nonce";
		</script>
	</head>
	<body>
	</body>
</html>
ORIGINAL_HTML
			,

			'expected' => [
				'html' => <<<EXPECTED_HTML
<html>
	<head>
		<title>Sample Page</title>
		<script>
		nonce = "nonce";
		</script>
	</head>
	<body>
		<script src="https://123456.lionboostcdn.me/wp-content/cache/min/1/50337cea5bfdf9f9665ac14aa1523c67.js" data-minify="1"></script>
	</body>
</html>
EXPECTED_HTML
				,

				'files' => [
					'wp-content/cache/min/1/50337cea5bfdf9f9665ac14aa1523c67.js',
					'wp-content/cache/min/1/50337cea5bfdf9f9665ac14aa1523c67.js.gz',
				],
			],

			'config'   => [
				'cdn_host' => [ '123456.lionboostcdn.me' ],
				'cdn_url'  => 'https://123456.lionboostcdn.me',
				'site_url' => 'http://example.org',
				'defer_all_js'      => false,
				'exclude_defer_js'  => [],
				'exclude_js_templates' => ['data-minify=', 'data-no-minify'],
			],
		],

		'testShouldCombineJsFilesWhenCdnUrl' => [
			'original' => <<<ORIGINAL_HTML
<html>
	<head>
		<title>Sample Page</title>
		<script type="text/javascript" src="https://123456.lionboostcdn.me/wp-content/themes/twentytwenty/assets/script.js"></script>
		<script type="text/javascript" src="https://123456.lionboostcdn.me/wp-content/plugins/hello-dolly/script.js"></script>
		<script type="text/javascript" src="https://123456.lionboostcdn.me/wp-includes/js/jquery/jquery.js"></script>
		<script>
		document.getElementById("demo").innerHTML = "Hello JavaScript!";
		</script>
		<script>
		nonce = "nonce";
		</script>
	</head>
	<body>
	</body>
</html>
ORIGINAL_HTML
			,

			'expected' => [
				'html'  => <<<EXPECTED_HTML
<html>
	<head>
		<title>Sample Page</title>
		<script>
		nonce = "nonce";
		</script>
	</head>
	<body>
		<script src="https://123456.lionboostcdn.me/wp-content/cache/min/1/50337cea5bfdf9f9665ac14aa1523c67.js" data-minify="1"></script>
	</body>
</html>
EXPECTED_HTML
				,
				'files' => [
					'wp-content/cache/min/1/50337cea5bfdf9f9665ac14aa1523c67.js',
					'wp-content/cache/min/1/50337cea5bfdf9f9665ac14aa1523c67.js.gz',
				],
			],

			'config'   => [
				'cdn_host' => [ '123456.lionboostcdn.me' ],
				'cdn_url'  => 'https://123456.lionboostcdn.me',
				'site_url' => 'http://example.org',
				'defer_all_js'      => false,
				'exclude_defer_js'  => [],
				'exclude_js_templates' => ['data-minify=', 'data-no-minify'],
			],
		],

		'testShouldCombineCssFilesWhenCdnUrlWithSubdir' => [
			'original' => <<<ORIGINAL_HTML
<html>
	<head>
		<title>Sample Page</title>
		<script type="text/javascript" src="https://123456.lionboostcdn.me/cdnpath/wp-content/themes/twentytwenty/assets/script.js"></script>
		<script type="text/javascript" src="https://123456.lionboostcdn.me/cdnpath/wp-content/plugins/hello-dolly/script.js"></script>
		<script type="text/javascript" src="https://123456.lionboostcdn.me/cdnpath/wp-includes/js/jquery/jquery.js"></script>
		<script>
		document.getElementById("demo").innerHTML = "Hello JavaScript!";
		</script>
		<script>
		nonce = "nonce";
		</script>
	</head>
	<body>
	</body>
</html>
ORIGINAL_HTML
			,

			'expected' => [
				'html'  => <<<EXPECTED_HTML
<html>
	<head>
		<title>Sample Page</title>
		<script>
		nonce = "nonce";
		</script>
	</head>
	<body>
		<script src="https://123456.lionboostcdn.me/cdnpath/wp-content/cache/min/1/50337cea5bfdf9f9665ac14aa1523c67.js" data-minify="1"></script>
	</body>
</html>
EXPECTED_HTML
				,
				'files' => [
					'wp-content/cache/min/1/50337cea5bfdf9f9665ac14aa1523c67.js',
					'wp-content/cache/min/1/50337cea5bfdf9f9665ac14aa1523c67.js.gz',
				],
			],

			'config'   => [
				'cdn_host' => [ '123456.lionboostcdn.me/cdnpath' ],
				'cdn_url'  => 'https://123456.lionboostcdn.me/cdnpath',
				'site_url' => 'http://example.org',
				'defer_all_js'      => false,
				'exclude_defer_js'  => [],
				'exclude_js_templates' => ['data-minify=', 'data-no-minify'],
			],
		],
	],
];
