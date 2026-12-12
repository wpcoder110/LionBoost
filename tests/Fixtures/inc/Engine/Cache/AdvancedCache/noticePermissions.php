<?php

return [
	'vfs_dir' => 'public/',

	'structure' => [
		'wp-content' => [
			'advanced-cache.php' => '<?php $var = "Some contents.";',
		],
	],

	'test_data' => [

		'testShouldReturnNullWhenNoCap' => [
			'config'   => [
				'cap'       => false,
				'valid_key' => true,
				'writable'  => true,
				'constant'  => true,
				'boxes'     => [],
				'message'   => '',
			],
			'expected' => null,
		],


		'testShouldReturnNullWhenWritable' => [
			'config'   => [
				'cap'       => true,
				'valid_key' => true,
				'writable'  => true,
				'constant'  => false,
				'boxes'     => [],
				'message'   => '',
			],
			'expected' => null,
		],

		'testShouldReturnNullWhenConstantSet' => [
			'config'   => [
				'cap'       => true,
				'valid_key' => true,
				'writable'  => false,
				'constant'  => true,
				'boxes'     => [],
				'message'   => '',
			],
			'expected' => null,
		],

		'testShouldReturnNullWhenDismissed' => [
			'config'   => [
				'cap'       => true,
				'valid_key' => true,
				'writable'  => false,
				'constant'  => false,
				'boxes'     => [
					'lionboost_warning_advanced_cache_permissions',
				],
				'message'   => '',
			],
			'expected' => null,
		],

		'testShouldDisplayNotice' => [
			'config' => [
				'cap'       => true,
				'valid_key' => true,
				'writable'  => false,
				'constant'  => false,
				'boxes'     => [],
				'message'   => <<<HTML
<strong>LionBoost</strong> cannot configure itself due to missing writing permissions.
<br>Affected file/folder: <code>wp-content/advanced-cache.php</code>
<br>Troubleshoot: <a href="https://docs.lionboost.me/article/626-how-to-make-system-files-htaccess-wp-config-writeable/?utm_source=wp_plugin&utm_medium=lionboost" target="_blank">How to make system files writeable</a>
HTML
				,
			],

			'expected' => <<<HTML
<div class="notice notice-error ">
    <p>
		<strong>LionBoost</strong> cannot configure itself due to missing writing permissions.<br>Affected file/folder:<code> wp-content/advanced-cache.php</code>
		<br>Troubleshoot:<a href="https://docs.lionboost.me/article/626-how-to-make-system-files-htaccess-wp-config-writeable/?utm_source=wp_plugin&utm_medium=lionboost" target="_blank">How to make system files writeable</a>
	</p>
	<p>
		<a class="lionboost-dismiss " href="http://example.org/wp-admin/admin-post.php?action=lionboost_ignore&amp;box=lionboost_warning_advanced_cache_permissions&amp;_wpnonce=123456">Dismiss this notice</a>
	</p>
</div>
HTML
			,
		],
	],
];
