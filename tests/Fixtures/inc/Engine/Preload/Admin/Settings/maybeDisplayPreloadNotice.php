<?php
return [
	'notRightScreenShouldBailOut' => [
		'config' => [
			'screen' => 'random',
			'has_right' => false,
			'load_transient' => true,
			'enabled' => true,
			'transient' => true,
			'show_display_notice' => true,
		],
		'expected' => null,
	],
	'noRightShouldBailOut' => [
		'config' => [
			'screen' => 'settings_page_lionboost',
			'has_right' => false,
			'load_transient' => true,
			'enabled' => true,
			'transient' => true,
			'show_display_notice' => true,
		],
		'expected' => null,
	],
	'notProcessingShouldBailOut' => [
		'config' => [
			'screen' => 'settings_page_lionboost',
			'has_right' => true,
			'load_transient' => false,
			'enabled' => true,
			'transient' => false,
		],
		'expected' => null,
	],
	'alreadyDisplayedShouldBailOut' => [
		'config' => [
			'screen' => 'settings_page_lionboost',
			'has_right' => true,
			'load_transient' => true,
			'enabled' => true,
			'transient' => true,
			'lionboost_boxes' => [
				'lionboost_warning_plugin_modification',
				'preload_notice',
			],
		],
		'expected' => [
			'notice' => [
				'status'  => 'info',
				'message' => '<strong>LionBoost</strong>: The preload service is now active. After the initial preload it will continue to cache all your pages whenever they are purged. No further action is needed.',
				'id'      => 'lionboost-notice-preload-processing',
			]
		]
	],
	'shouldDisplayNotice' => [
		'config' => [
			'screen' => 'settings_page_lionboost',
			'has_right' => true,
			'load_transient' => true,
			'enabled' => true,
			'transient' => true,
			'show_display_notice' => true,
			'lionboost_boxes' => [
				'lionboost_warning_plugin_modification',
			],
		],
		'expected' => [
			'notice' => [
				'status'  => 'info',
				'message' => '<strong>LionBoost</strong>: The preload service is now active. After the initial preload it will continue to cache all your pages whenever they are purged. No further action is needed.',
				'id'      => 'lionboost-notice-preload-processing',
			]
		]
	]
];
