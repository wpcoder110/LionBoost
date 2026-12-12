<?php

$lionboost_clean_domain = [
	'vfs://public/wp-content/cache/lionboost/example.org/'                => null,
	'vfs://public/wp-content/cache/lionboost/example.org-wpmedia-123456/' => null,
	'vfs://public/wp-content/cache/lionboost/example.org-tester-987654/'  => null,
];
$lionboost_clean_minify = [
	'vfs://public/wp-content/cache/min/1/5c795b0e3a1884eec34a989485f863ff.js'    => null,
	'vfs://public/wp-content/cache/min/1/5c795b0e3a1884eec34a989485f863ff.js.gz' => null,
	'vfs://public/wp-content/cache/min/1/wp-content/plugins/imagify/assets/js/'  => null,
	'vfs://public/wp-content/cache/min/1/wp-includes/js/'                        => [],

	'vfs://public/wp-content/cache/min/3rd-party/bt937b0e3a1884eec34a989485f863ff.js'    => null,
	'vfs://public/wp-content/cache/min/3rd-party/bt937b0e3a1884eec34a989485f863ff.js.gz' => null,
];

$advanced_cache = require LIONBOOST_TESTS_FIXTURES_DIR . '/content/advancedCacheContent.php';
$htaccess       = require LIONBOOST_TESTS_FIXTURES_DIR . '/content/htaccessContent.php';

return [
	'vfs_dir' => 'wp-content/',

	'settings'  => [
		'cache_mobile'        => true,
		'purge_cron_interval' => true,
		'purge_cron_unit'     => true,
		'minify_css'          => false,
		'exclude_css'         => '',
		'minify_js'           => false,
		'exclude_js'          => '',
		'analytics_enabled'   => '',
		'cdn'                 => false,
		'cdn_cnames'          => false,
		'version'             => '3.15',
	],

	// Test data.
	'test_data' => [

		'testShouldBailOutWhenSettingsNotAndArray' => [
			'settings' => 'not an array',
			'expected' => [],
		],

		'testShouldTriggerCleaningsWhenOptionsChange' => [
			'settings' => [
				'cache_mobile'        => true,
				'purge_cron_interval' => true,
				'purge_cron_unit'     => false,
				'minify_css'          => false,
				'exclude_css'         => '',
				'minify_js'           => false,
				'exclude_js'          => '',
				'foobar'              => 'barbaz', // This one will trigger cleaning and preload.
			],
			'expected' => [
				'lionboost_clean_domain'         => $lionboost_clean_domain,
				'flush_lionboost_htaccess'       => [
					$htaccess['start'],
					$htaccess['FileETag'],
					$htaccess['mod_alias'],
					$htaccess['wp_rules_start'],
					$htaccess['end'],
				],
				'lionboost_generate_config_file' => '<?php $var = "Some contents.";',
			],
		],

		'testShouldNotCleanMinifyCSSWhenMinifyOptionChanges' => [
			'settings' => [
				'cache_mobile'        => true,
				'purge_cron_interval' => true,
				'purge_cron_unit'     => true,
				'minify_css'          => true,
				'exclude_css'         => '',
				'minify_js'           => false,
				'exclude_js'          => '',
			],
			'expected' => [
				'lionboost_clean_domain'         => $lionboost_clean_domain,
				'flush_lionboost_htaccess'       => [
					$htaccess['start'],
					$htaccess['FileETag'],
					$htaccess['mod_alias'],
					$htaccess['wp_rules_start'],
					$htaccess['end'],
				],
				'lionboost_generate_config_file' => '<?php $var = "Some contents.";',
			],
		],

		'testShouldNotCleanMinifyCSSWhenExcludeOptionChanges' => [
			'settings' => [
				'cache_mobile'        => true,
				'purge_cron_interval' => true,
				'purge_cron_unit'     => true,
				'minify_css'          => false,
				'exclude_css'         => 'foobar',
				'minify_js'           => false,
				'exclude_js'          => '',
			],
			'expected' => [
				'lionboost_clean_domain'         => $lionboost_clean_domain,
				'flush_lionboost_htaccess'       => [
					$htaccess['start'],
					$htaccess['FileETag'],
					$htaccess['mod_alias'],
					$htaccess['wp_rules_start'],
					$htaccess['end'],
				],
				'lionboost_generate_config_file' => '<?php $var = "Some contents.";',
			],
		],

		'testShouldCleanMinifyJSWhenMinifyOptionChanges' => [
			'settings' => [
				'cache_mobile'        => true,
				'purge_cron_interval' => true,
				'purge_cron_unit'     => true,
				'minify_css'          => false,
				'exclude_css'         => '',
				'minify_js'           => true,
				'exclude_js'          => '',
			],
			'expected' => [
				'lionboost_clean_domain'         => $lionboost_clean_domain,
				'lionboost_clean_minify'         => $lionboost_clean_minify,
				'flush_lionboost_htaccess'       => [
					$htaccess['start'],
					$htaccess['FileETag'],
					$htaccess['mod_alias'],
					$htaccess['wp_rules_start'],
					$htaccess['end'],
				],
				'lionboost_generate_config_file' => '<?php $var = "Some contents.";',
			],
		],

		'testShouldCleanMinifyJSWhenExcludeOptionChanges' => [
			'settings' => [
				'cache_mobile'        => true,
				'purge_cron_interval' => true,
				'purge_cron_unit'     => true,
				'minify_css'          => false,
				'exclude_css'         => '',
				'minify_js'           => false,
				'exclude_js'          => 'foobar',
			],
			'expected' => [
				'lionboost_clean_domain'         => $lionboost_clean_domain,
				'lionboost_clean_minify'         => $lionboost_clean_minify,
				'flush_lionboost_htaccess'       => [
					$htaccess['start'],
					$htaccess['FileETag'],
					$htaccess['mod_alias'],
					$htaccess['wp_rules_start'],
					$htaccess['end'],
				],
				'lionboost_generate_config_file' => '<?php $var = "Some contents.";',
			],
		],

		'testShouldCleanMinifyJSWhenCdnOptionIsEnabled' => [
			'settings' => [
				'cache_mobile'        => true,
				'purge_cron_interval' => true,
				'purge_cron_unit'     => true,
				'minify_css'          => false,
				'exclude_css'         => '',
				'minify_js'           => false,
				'exclude_js'          => '',
				'cdn'                 => true,
			],
			'expected' => [
				'lionboost_clean_domain'         => $lionboost_clean_domain,
				'lionboost_clean_minify'         => $lionboost_clean_minify,
				'flush_lionboost_htaccess'       => [
					$htaccess['start'],
					$htaccess['FileETag'],
					$htaccess['CORS'],
					$htaccess['mod_alias'],
					$htaccess['wp_rules_start'],
					$htaccess['end'],
				],
				'lionboost_generate_config_file' => '<?php $var = "Some contents.";',
			],
			'config' => [
				'force_pre_get_cdn' => true,
			],
		],

		'testShouldGenerateAdvancedCacheFileWhenOptionIsEnabled' => [
			'settings' => [
				'cache_mobile'            => true,
				'purge_cron_interval'     => true,
				'purge_cron_unit'         => true,
				'minify_css'              => false,
				'exclude_css'             => '',
				'minify_js'               => false,
				'exclude_js'              => '',
				'do_caching_mobile_files' => true,
			],
			'expected' => [
				'lionboost_clean_domain'                 => $lionboost_clean_domain,
				'flush_lionboost_htaccess'               => [
					$htaccess['start'],
					$htaccess['FileETag'],
					$htaccess['mod_alias'],
					$htaccess['end'],
				],
				'lionboost_generate_config_file'         => '<?php $var = "Some contents.";',
				'lionboost_generate_advanced_cache_file' => $advanced_cache['mobile'],
			],
		],

		'testShouldEnableAnalyticsWhenOptionIsEnabled' => [
			'settings' => [
				'cache_mobile'        => true,
				'purge_cron_interval' => true,
				'purge_cron_unit'     => true,
				'minify_css'          => false,
				'exclude_css'         => '',
				'minify_js'           => false,
				'exclude_js'          => '',
				'analytics_enabled'   => true,
			],
			'expected' => [
				'lionboost_clean_domain'         => $lionboost_clean_domain,
				'flush_lionboost_htaccess'       => [
					$htaccess['start'],
					$htaccess['FileETag'],
					$htaccess['mod_alias'],
					$htaccess['wp_rules_start'],
					$htaccess['end'],
				],
				'lionboost_generate_config_file' => '<?php $var = "Some contents.";',
				'set_transient'               => '1',
			],
		],

		'versionShouldNotTriggerClearing' => [
			'settings' => [
				'cache_mobile'        => true,
				'purge_cron_interval' => true,
				'purge_cron_unit'     => true,
				'minify_css'          => false,
				'exclude_css'         => '',
				'minify_js'           => false,
				'exclude_js'          => '',
				'analytics_enabled'   => '',
				'cdn'                 => false,
				'cdn_cnames'          => false,
				'version'             => '3.16',
			],
			'expected' => [
				'flush_lionboost_htaccess'       => [
					$htaccess['start'],
					$htaccess['FileETag'],
					$htaccess['mod_alias'],
					$htaccess['wp_rules_start'],
					$htaccess['end'],
				],
				'lionboost_generate_config_file' => '<?php $var = "Some contents.";',
			],
		],

		// cdn is the only field that differs from the base 'settings' (Subscriber::maybe_clear_cache()
		// already owns deciding the correct clearing scope for a cdn/cdn_state transition on this same
		// update_option_lionboost_settings hook - lionboost_after_save_options() must not redundantly force
		// a full clear on top of that via its own hash, or the free-pages-only scoped clear is pointless).
		'cdnShouldTriggerFullClearing' => [
			'settings' => [
				'cache_mobile'        => true,
				'purge_cron_interval' => true,
				'purge_cron_unit'     => true,
				'minify_css'          => false,
				'exclude_css'         => '',
				'minify_js'           => false,
				'exclude_js'          => '',
				'analytics_enabled'   => '',
				'cdn'                 => true,
				'cdn_cnames'          => false,
				'version'             => '3.15',
			],
			'expected' => [
				'lionboost_clean_domain'         => true,
				'lionboost_clean_minify'         => $lionboost_clean_minify,
				'flush_lionboost_htaccess'       => [
					$htaccess['start'],
					$htaccess['FileETag'],
					$htaccess['CORS'],
					$htaccess['mod_alias'],
					$htaccess['wp_rules_start'],
					$htaccess['end'],
				],
				'lionboost_generate_config_file' => '<?php $var = "Some contents.";',
			],
			'config' => [
				'force_pre_get_cdn' => true,
			],
		],
	],
];
