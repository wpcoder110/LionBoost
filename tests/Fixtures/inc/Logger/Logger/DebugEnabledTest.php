<?php

return [
	'test_data' => [
		'shouldReturnTrueWhenDebugIsTrue' => [
			'config'   => [
				'LIONBOOST_DEBUG' => true,
				'REQUEST_URI'     => '/page/',
			],
			'expected' => true,
		],
		'shouldReturnFalseWhenDebugIsFalse' => [
			'config'   => [
				'LIONBOOST_DEBUG' => false,
				'REQUEST_URI'     => '/page/',
			],
			'expected' => false,
		],
		'shouldReturnFalseWhenDebugNotDefined' => [
			'config'   => [
				'REQUEST_URI' => '/page/',
			],
			'expected' => false,
		],
		'shouldReturnTrueWhenCurrentUrlMatchesDebugString' => [
			'config'   => [
				'LIONBOOST_DEBUG' => 'http://example.org/page',
				'REQUEST_URI'     => '/page',
			],
			'expected' => true,
		],
		'shouldReturnFalseWhenCurrentUrlDoesNotMatchDebugString' => [
			'config'   => [
				'LIONBOOST_DEBUG' => 'http://example.org/other-page',
				'REQUEST_URI'     => '/page',
			],
			'expected' => false,
		],
		'shouldMatchRelativePathInDebugString' => [
			'config'   => [
				'LIONBOOST_DEBUG' => '/page',
				'REQUEST_URI'     => '/page',
			],
			'expected' => true,
		],
		'shouldReturnTrueWhenCurrentUrlMatchesOneInArray' => [
			'config'   => [
				'LIONBOOST_DEBUG' => [ '/page-1/', '/page-2/', '/page-3/' ],
				'REQUEST_URI'     => '/page-2',
			],
			'expected' => true,
		],
		'shouldReturnFalseWhenCurrentUrlMatchesNoneInArray' => [
			'config'   => [
				'LIONBOOST_DEBUG' => [ '/page-1/', '/page-2/', '/page-3/' ],
				'REQUEST_URI'     => '/page-4',
			],
			'expected' => false,
		],
		'shouldIgnoreTrailingSlashInDebugUrl' => [
			'config'   => [
				'LIONBOOST_DEBUG' => 'http://example.org/page/',
				'REQUEST_URI'     => '/page',
			],
			'expected' => true,
		],
		'shouldIgnoreTrailingSlashInCurrentUrl' => [
			'config'   => [
				'LIONBOOST_DEBUG' => 'http://example.org/page',
				'REQUEST_URI'     => '/page/',
			],
			'expected' => true,
		],
		'shouldIgnoreQueryStringInCurrentUrl' => [
			'config'   => [
				'LIONBOOST_DEBUG' => 'http://example.org/page',
				'REQUEST_URI'     => '/page?param=value',
			],
			'expected' => true,
		],
		'shouldIgnoreQueryStringInDebugUrl' => [
			'config'   => [
				'LIONBOOST_DEBUG' => 'http://example.org/page?param=value',
				'REQUEST_URI'     => '/page',
			],
			'expected' => true,
		],
		'shouldMatchCaseInsensitively' => [
			'config'   => [
				'LIONBOOST_DEBUG' => 'http://example.org/PAGE',
				'REQUEST_URI'     => '/page',
			],
			'expected' => true,
		],
		'shouldMatchCaseInsensitivelyInPath' => [
			'config'   => [
				'LIONBOOST_DEBUG' => '/Page-Name',
				'REQUEST_URI'     => '/page-name',
			],
			'expected' => true,
		],
		'shouldMatchHomepageWithSlash' => [
			'config'   => [
				'LIONBOOST_DEBUG' => '/',
				'REQUEST_URI'     => '/',
			],
			'expected' => true,
		],
		'shouldMatchHomepageWithFullUrl' => [
			'config'   => [
				'LIONBOOST_DEBUG' => 'http://example.org/',
				'REQUEST_URI'     => '/',
			],
			'expected' => true,
		],
		'shouldMatchHomepageWithoutTrailingSlash' => [
			'config'   => [
				'LIONBOOST_DEBUG' => 'http://example.org',
				'REQUEST_URI'     => '/',
			],
			'expected' => true,
		],

		// Absolute vs relative URL tests
		'shouldMatchAbsoluteUrlWithRelativePath' => [
			'config'   => [
				'LIONBOOST_DEBUG' => 'http://example.org/my-page',
				'REQUEST_URI'     => '/my-page',
			],
			'expected' => true,
		],
		'shouldNotMatchDifferentDomain' => [
			'config'   => [
				'LIONBOOST_DEBUG' => 'http://other-domain.com/page',
				'REQUEST_URI'     => '/page',
			],
			'expected' => false,
		],
		'shouldCacheResultAcrossMultipleCalls' => [
			'config'   => [
				'LIONBOOST_DEBUG' => '/page',
				'REQUEST_URI'     => '/page',
				'test_cache'      => true,
			],
			'expected' => true,
		],
		'shouldMatchMixedArrayContent' => [
			'config'   => [
				'LIONBOOST_DEBUG' => [ 'http://example.org/page-1', '/page-2/', 'http://example.org/page-3' ],
				'REQUEST_URI'     => '/page-2',
			],
			'expected' => true,
		],
		'shouldHandleEmptyStringDebugValue' => [
			'config'   => [
				'LIONBOOST_DEBUG' => '',
				'REQUEST_URI'     => '/page',
			],
			'expected' => false,
		],
		'shouldHandleEmptyArrayDebugValue' => [
			'config'   => [
				'LIONBOOST_DEBUG' => [],
				'REQUEST_URI'     => '/page',
			],
			'expected' => false,
		],
	],
];
