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
 * Test class covering \LionBoost\Engine\Admin\Settings\Page::advanced_cache_section
 * and \LionBoost\Engine\Admin\Settings\Page::addons_section
 *
 * @group Admin
 * @group SettingsPage
 */
class Test_CacheRulesSection extends TestCase {
	/**
	 * @dataProvider configTestData
	 */
	public function testShouldRegisterSectionAsExpected( $config, $expected ) {
		Functions\stubTranslationFunctions();
		Functions\stubEscapeFunctions();

		$options = Mockery::mock( Options_Data::class );
		$options->shouldReceive( 'get' )->andReturnUsing(
			function ( $key, $default = null ) {
				return $default;
			}
		);

		$beacon = Mockery::mock( Beacon::class );
		$beacon->shouldReceive( 'get_suggest' )->andReturn(
			[
				'url' => 'https://example.org/article',
				'id'  => 'beacon-id',
			]
		);

		Functions\when( 'wp_parse_args' )->alias(
			function ( $args, $defaults = [] ) {
				return array_merge( $defaults, $args );
			}
		);
		Functions\when( 'lionboost_valid_key' )->justReturn( false );
		Functions\when( 'lionboost_get_constant' )->justReturn( 'https://example.org/img/' );

		if ( ! defined( 'LIONBOOST_ASSETS_IMG_URL' ) ) {
			define( 'LIONBOOST_ASSETS_IMG_URL', 'https://example.org/img/' );
		}

		$settings = new Settings( $options );

		$page = new Page(
			[],
			$settings,
			Mockery::mock( Render::class ),
			$beacon,
			Mockery::mock( Optimization::class ),
			Mockery::mock( SiteList::class ),
			'vfs://public/wp-content/plugins/lionboost/views',
			$options
		);

		foreach ( [ 'advanced_cache_section', 'addons_section' ] as $method ) {
			$this->get_reflective_method( $method, Page::class )->invoke( $page );
		}

		$registered = $settings->get_settings()[ $config['page'] ];
		$sections   = array_keys( $registered['sections'] );

		$this->assertSame( $expected['title'], $registered['title'] );
		$this->assertSame( $expected['last_section'], end( $sections ) );

		$user_cache_section = null;

		foreach ( $registered['sections'] as $id => $section ) {
			if ( isset( $section['fields']['cache_logged_user'] ) ) {
				$user_cache_section = $id;
			}
		}

		$this->assertSame( $expected['user_cache_section'], $user_cache_section );
	}
}
