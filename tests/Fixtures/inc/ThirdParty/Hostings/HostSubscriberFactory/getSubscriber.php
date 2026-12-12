<?php

return [
	'test_data' => [
		'testShouldReturnEmptyWhenNotCompatibleHost' => [
			'host'     => 'ovh',
			'expected' => 'LionBoost\ThirdParty\NullSubscriber',
		],

		'testShouldReturnCloudways' => [
			'host'     => 'cloudways',
			'expected' => 'LionBoost\ThirdParty\Hostings\Cloudways',
		],

		'testShouldReturnPressable' => [
			'host'     => 'pressable',
			'expected' => 'LionBoost\ThirdParty\Hostings\Pressable',
		],

		'testShouldReturnSpinUpWP' => [
			'host'     => 'spinupwp',
			'expected' => 'LionBoost\ThirdParty\Hostings\SpinUpWP',
		],

		'testShouldReturnSavvii' => [
			'host'     => 'savvii',
			'expected' => 'LionBoost\ThirdParty\Hostings\Savvii',
		],

		'testShouldReturnSiteground' => [
			'host'     => 'siteground',
			'expected' => 'LionBoost\ThirdParty\Hostings\SiteGround',
		],
	],
];
