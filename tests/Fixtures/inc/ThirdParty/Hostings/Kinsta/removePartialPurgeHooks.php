<?php
return [
	'shouldRemoveEvents' => [
		'expected' => [
			'actions' => [
				[
					'action' => 'wp_trash_post',
					'callback' => 'lionboost_clean_post',
				],
				[
					'action' => 'delete_post',
					'callback' => 'lionboost_clean_post',
				],
				[
					'action' => 'clean_post_cache',
					'callback' => 'lionboost_clean_post',
				],
				[
					'action' => 'wp_update_comment_count',
					'callback' => 'lionboost_clean_post',
				],
			],
			'filters' => [
				[
					'filter' => 'lionboost_clean_files',
					'callback' => 'lionboost_clean_files_users',
				]
			],
		]
	]
];
