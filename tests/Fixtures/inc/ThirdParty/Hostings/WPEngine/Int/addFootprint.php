<?php

return [
	'testWPEngineAddFootprint' => [
		'white_label_footprint' => false,
		'html'                  => '<html><head><title>Sample Page</title>' .
						                '</head><body></body></html>',
		'expected'              => '<html><head><title>Sample Page</title>' .
										'</head><body>' .
										"</body></html>\n" . '<!-- Performance optimized by LionBoost' . ' -->',
	],
	'testWPEngineAddFootprintWithWhitelabel' => [
		'white_label_footprint' => true,
		'html'                  => '<html><head><title>Sample Page</title>' .
										'</head><body></body></html>',
		'expected'              => '<html><head><title>Sample Page</title>' .
										'</head><body>' .
										"</body></html>\n" . '<!-- Optimized for great performance' . ' -->',
	],
	'testWPEngineAddFootprintNoHtmlShouldBailOut' => [
		'white_label_footprint' => false,
		'html'                  => '<html><head><title>Sample Page</title>' .
										'</head><body></body>',
		'expected'              => '<html><head><title>Sample Page</title>' .
										'</head><body></body>',
	],
];
