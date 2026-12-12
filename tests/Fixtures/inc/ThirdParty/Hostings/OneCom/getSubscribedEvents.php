<?php

return [
	'test_data' => [
		'shouldEnableCdnOption'    => [
			'config'   => [ 'hook' => 'pre_get_lionboost_option_cdn' ],
			'expected' => 'maybe_enable_cdn',
		],
		'shouldUpdateCdnCname'     => [
			'config'   => [ 'hook' => 'pre_get_lionboost_option_cdn_cnames' ],
			'expected' => 'maybe_update_cdn_cname',
		],
	],
];
