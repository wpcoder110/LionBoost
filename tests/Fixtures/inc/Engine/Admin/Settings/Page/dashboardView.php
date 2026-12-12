<?php

return [
	'testShouldRenderWelcomeBannerOnFreshInstallWithoutCdnSubscription' => [
		'config'   => [
			'dismissed' => false,
		],
		'expected' => [
			'contains'     => [ 'Congratulations!', 'LionBoost is now activated and already working for you.' ],
			'not_contains' => [ 'NEW!', 'enable LionBoostCDN for free' ],
		],
	],
	'testShouldNotRenderBannerWhenDismissed' => [
		'config'   => [
			'dismissed' => true,
		],
		'expected' => [
			'contains'     => [ 'Dashboard' ],
			'not_contains' => [ 'Congratulations!', 'lb-Dashboard-main-notice' ],
		],
	],
];
