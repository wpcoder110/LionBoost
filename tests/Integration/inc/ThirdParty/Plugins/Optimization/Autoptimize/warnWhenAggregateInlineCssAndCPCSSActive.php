<?php

declare( strict_types=1 );

namespace LionBoost\Tests\Integration\inc\ThirdParty\Plugins\Optimization\Autoptimize;

use Brain\Monkey\Functions;
use LionBoost\ThirdParty\Plugins\Optimization\Autoptimize;
use LionBoost\Tests\Integration\CapTrait;
use LionBoost\Tests\Integration\TestCase;

/**
 * Test class covering LionBoost\ThirdParty\Plugins\Optimization\Autoptimize::warn_when_aggregate_inline_css_and_cpcss_active
 *
 * @group  Autoptimize
 * @group  AdminOnly
 * @group  ThirdParty
 */
class Test_WarnWhenAggregateInlineCssAndCPCSSActive extends TestCase {
	use CapTrait;

	public static function set_up_before_class() {
		parent::set_up_before_class();

		self::setAdminCap();
	}

	public function set_up() {
		parent::set_up();

		// Autoptimize is gated behind PluginCompatibilityInterface and its target
		// constant is undefined here, so construct and hook it manually instead.
		$this->unregisterAllCallbacks( 'admin_notices' );

		$container = apply_filters( 'lionboost_container', null );
		add_action( 'admin_notices', [ new Autoptimize( $container->get( 'options' ) ), 'warn_when_aggregate_inline_css_and_cpcss_active' ] );

		Functions\expect( 'wp_create_nonce' )
			->with( 'warn_when_aggregate_inline_css_and_cpcss_active' )
			->andReturn( '123456' );

		// Don't trigger modules that depend on the current_screen hook.
		$this->unregisterAllCallbacks( 'current_screen' );
	}

	public function tear_down() {
		$this->restoreWpHook( 'admin_notices' );
		$this->restoreWpHook( 'current_screen' );
		parent::tear_down();
	}

	/**
	 * @dataProvider configTestData
	 */
	public function testShouldAddExpectedNotice( $config, $expected ) {
		$this->constants['AUTOPTIMIZE_PLUGIN_VERSION'] = '1.2.3';
		$this->stubLionBoostGetConstant();

		$current_user = static::factory()->user->create( [ 'role' => 'administrator' ] );
		wp_set_current_user( $current_user );

		update_option( 'autoptimize_css', $config['autoptimizeAggregateInlineCSSActive'] );
		update_option( 'autoptimize_css_aggregate', $config['autoptimizeAggregateInlineCSSActive'] );
		update_option( 'autoptimize_css_include_inline', $config['autoptimizeAggregateInlineCSSActive'] );
		add_filter( 'pre_get_lionboost_option_async_css', function () use ( $config ) {
			return $config['cpcssActive'];
		} );

		if ( isset( $config['notWPRDashboard'] ) && $config['notWPRDashboard'] ) {
			set_current_screen( 'post' );
		} else {
			set_current_screen( 'settings_page_lionboost' );
		}

		if ( $config['dismissed'] ) {
			update_user_meta(
				$current_user,
				'lionboost_boxes',
				[ 'warn_when_aggregate_inline_css_and_cpcss_active' ]
			);
		}

		ob_start();
		do_action( 'admin_notices' );
		$notices = ob_get_clean();
		$notices = empty( $notices ) ? $notices : $this->format_the_html( $notices );

		$this->assertSame( $this->format_the_html( $expected ), $notices );

		$boxes = get_user_meta( $current_user, 'lionboost_boxes', true );

		if ( $config['dismissed']
		     &&
		     $config['cpcssActive']
		     &&
		     'on' === $config['autoptimizeAggregateInlineCSSActive']
		) {
			$this->assertContains( 'warn_when_aggregate_inline_css_and_cpcss_active', $boxes );
		}

		if (
			( $config['dismissed']  )
			&&
			( ! $config['cpcssActive'] || 'off' === $config['autoptimizeAggregateInlineCSSActive'] )
		) {
			$this->assertNotContains( 'warn_when_aggregate_inline_css_and_cpcss_active', $boxes );
		}
	}
}
