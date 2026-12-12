<?php
/**
 * Fixtures for Render::render_navigation().
 */

// Builds a navigation item the way Render::render_navigation() normalizes it.
$lionboost_item = function ( string $id, string $group = '' ): array {
	return [
		'id'               => $id,
		'title'            => $id,
		'menu_description' => '',
		'class'            => '',
		'group'            => $group,
		'url'              => '',
		'target'           => '',
	];
};

// Builds a navigation item as registered, without the defaults.
$lionboost_raw = function ( string $id, string $group = '' ) use ( $lionboost_item ): array {
	$data = $lionboost_item( $id, $group );

	return array_filter( $data, 'strlen' );
};

return [
	'shouldNestGroupedItemsInDisplayOrder'               => [
		'config'   => [
			'navigation' => [
				'advanced_cache' => $lionboost_raw( 'advanced_cache', 'cache' ),
				'dashboard'      => $lionboost_raw( 'dashboard' ),
				'preload'        => $lionboost_raw( 'preload', 'cache' ),
			],
		],
		'expected' => [
			[ 'type' => 'item' ] + $lionboost_item( 'dashboard' ),
			[
				'type'             => 'group',
				'id'               => 'cache',
				'title'            => 'Cache',
				'menu_description' => 'Content caching',
				'children'         => [
					$lionboost_item( 'preload', 'cache' ),
					$lionboost_item( 'advanced_cache', 'cache' ),
				],
			],
		],
	],
	'shouldKeepKnownEntriesInMenuOrder'                  => [
		'config'   => [
			'navigation' => [
				'account'   => $lionboost_raw( 'account' ),
				'media'     => $lionboost_raw( 'media', 'page_optimization' ),
				'page_cdn'  => $lionboost_raw( 'page_cdn' ),
				'dashboard' => $lionboost_raw( 'dashboard' ),
			],
		],
		'expected' => [
			[ 'type' => 'item' ] + $lionboost_item( 'dashboard' ),
			[ 'type' => 'item' ] + $lionboost_item( 'page_cdn' ),
			[
				'type'             => 'group',
				'id'               => 'page_optimization',
				'title'            => 'Page Optimization',
				'menu_description' => 'Image, JavaScript & CSS',
				'children'         => [
					$lionboost_item( 'media', 'page_optimization' ),
				],
			],
			[ 'type' => 'item' ] + $lionboost_item( 'account' ),
		],
	],
	'shouldAppendThirdPartyItemWithoutGroupAsStandalone' => [
		'config'   => [
			'navigation' => [
				'my_addon'  => $lionboost_raw( 'my_addon' ),
				'dashboard' => $lionboost_raw( 'dashboard' ),
			],
		],
		'expected' => [
			[ 'type' => 'item' ] + $lionboost_item( 'dashboard' ),
			[ 'type' => 'item' ] + $lionboost_item( 'my_addon' ),
		],
	],
	'shouldKeepItemWithUnknownGroupAsStandalone'         => [
		'config'   => [
			'navigation' => [
				'my_addon' => $lionboost_raw( 'my_addon', 'unknown_group' ),
			],
		],
		'expected' => [
			[ 'type' => 'item' ] + $lionboost_item( 'my_addon', 'unknown_group' ),
		],
	],
	'shouldAppendThirdPartyItemAfterKnownGroupItems'     => [
		'config'   => [
			'navigation' => [
				'my_addon' => $lionboost_raw( 'my_addon', 'cache' ),
				'preload'  => $lionboost_raw( 'preload', 'cache' ),
			],
		],
		'expected' => [
			[
				'type'             => 'group',
				'id'               => 'cache',
				'title'            => 'Cache',
				'menu_description' => 'Content caching',
				'children'         => [
					$lionboost_item( 'preload', 'cache' ),
					$lionboost_item( 'my_addon', 'cache' ),
				],
			],
		],
	],
	'shouldNotRenderGroupWithoutItems'                   => [
		'config'   => [
			'navigation' => [
				'dashboard' => $lionboost_raw( 'dashboard' ),
			],
		],
		'expected' => [
			[ 'type' => 'item' ] + $lionboost_item( 'dashboard' ),
		],
	],
	'shouldKeepTheOpenChatFlagOfAnItem'                  => [
		'config'   => [
			'navigation' => [
				'support' => [
					'id'        => 'support',
					'title'     => 'support',
					'url'       => 'https://lionboost.me/contact/',
					'open_chat' => true,
				],
			],
		],
		'expected' => [
			[ 'type' => 'item' ] + [ 'url' => 'https://lionboost.me/contact/', 'open_chat' => true ] + $lionboost_item( 'support' ),
		],
	],
];
