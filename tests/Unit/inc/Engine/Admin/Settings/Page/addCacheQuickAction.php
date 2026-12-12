<?php
declare(strict_types=1);

namespace LionBoost\Tests\Unit\inc\Engine\Admin\Settings\Page;

use Brain\Monkey\Functions;
use Mockery;
use LionBoost\Admin\Options_Data;
use LionBoost\Engine\Admin\Beacon\Beacon;
use LionBoost\Engine\Admin\Database\Optimization;
use LionBoost\Engine\Admin\Settings\{Page, Render, Settings};
use LionBoost\Engine\Optimization\DelayJS\Admin\SiteList;
use LionBoost\Tests\Unit\TestCase;

/**
 * @covers \LionBoost\Engine\Admin\Settings\Page::add_cache_quick_action
 *
 * @group SettingsPage
 */
class Test_AddCacheQuickAction extends TestCase {
	/**
	 * @dataProvider configTestData
	 */
	public function testShouldReturnExpected( $config, $expected ) {
		$options = Mockery::mock( Options_Data::class );
		$options->shouldReceive( 'get' )->with( 'manual_preload', 0 )->andReturn( $config['preload'] );

		$page = new Page(
			[
				'slug'       => 'lionboost',
				'title'      => 'LionBoost',
				'capability' => 'lionboost_manage_options',
			],
			Mockery::mock( Settings::class ),
			Mockery::mock( Render::class ),
			Mockery::mock( Beacon::class ),
			Mockery::mock( Optimization::class ),
			Mockery::mock( SiteList::class ),
			'vfs://public/wp-content/plugins/lionboost/views',
			$options
		);

		$this->stubTranslationFunctions();
		Functions\expect( 'current_user_can' )->with( 'lionboost_purge_cache' )->andReturn( $config['can'] );
		Functions\when( 'admin_url' )->alias(
			function ( $path ) {
				return "http://example.org/wp-admin/{$path}";
			}
		);
		Functions\when( 'wp_nonce_url' )->alias(
			function ( $url, $action ) {
				return "{$url}|{$action}";
			}
		);

		$this->assertSame( $expected, $page->add_cache_quick_action( $config['actions'] ) );
	}
}
