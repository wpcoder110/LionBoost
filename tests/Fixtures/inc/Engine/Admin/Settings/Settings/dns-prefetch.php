<?php
return [
	// Empty LionBoost options array.
	[
		[
		],
		[
			'dns_prefetch' => [],
		],
	],
	// Empty textarea for DNS prefetch.
	[
		[
			'dns_prefetch' => '',
		],
		[
			'dns_prefetch' => [],
		],
	],
	// Textarea with various values as a string and duplicates.
	[
		[
			'dns_prefetch' => "http://google.com\nhttps://fonts.gstatic.com/\n//123456.lionboostcdn.me\n \nhttp://google.com\nhttp://facebook.com/sdk\n//123456.lionboostcdn.me\n \n//google.com\nhttps://123456.lionboostcdn.me\nhttp:///lionboost.me",
		],
		[
			'dns_prefetch' => [
				'//google.com',
				'//fonts.gstatic.com',
				'//123456.lionboostcdn.me',
				'//facebook.com',
				'//lionboost.me',
			],
		],
	],
	// Input as an array with duplicates.
	[
		[
			'dns_prefetch' => [
				'http://google.com',
				'https://fonts.gstatic.com/',
				'//123456.lionboostcdn.me',
				' ',
				'http://google.com',
				'http://facebook.com/sdk',
				'https://123456.lionboostcdn.me',
				'https://fonts.gstatic.com/',
				'http:///lionboost.me',
			],
		],
		[
			'dns_prefetch' => [
				'//google.com',
				'//fonts.gstatic.com',
				'//123456.lionboostcdn.me',
				'//facebook.com',
				'//lionboost.me',
			],
		],
	],
];
