<?php

namespace LionBoost\Tests\Integration\inc\Engine\Admin\Settings\Page;

use LionBoost\Tests\Integration\IsolateHookTrait;
use LionBoost\Tests\Integration\TestCase;

/**
 * Test class covering views/settings/page-sections/dashboard.php
 *
 * @uses \LionBoost\Abstract_Render::generate
 * @uses ::lionboost_dismiss_box
 *
 * @group AdminOnly
 * @group SettingsPage
 */
class Test_DashboardView extends TestCase {
	use IsolateHookTrait;

	public function set_up() {
		parent::set_up();

		// Real subscribers render on these hooks; keep only the test callbacks.
		add_action( 'lionboost_before_dashboard_content', [ $this, 'beforeDashboardContent' ] );
		add_action( 'lionboost_dashboard_content', [ $this, 'dashboardContent' ] );
		$this->unregisterAllCallbacksExcept( 'lionboost_before_dashboard_content', 'beforeDashboardContent' );
		$this->unregisterAllCallbacksExcept( 'lionboost_dashboard_content', 'dashboardContent' );
	}

	public function tear_down() {
		$this->restoreWpHook( 'lionboost_before_dashboard_content' );
		$this->restoreWpHook( 'lionboost_dashboard_content' );

		parent::tear_down();
	}

	public function beforeDashboardContent() {
		echo '';
	}

	public function dashboardContent() {
		echo '';
	}

	/**
	 * @dataProvider configTestData
	 */
	public function testShouldRenderExpectedStates( $config, $expected ) {
		$user_id = self::factory()->user->create( [ 'role' => 'administrator' ] );
		wp_set_current_user( $user_id );

		if ( $config['dismissed'] ) {
			update_user_meta( $user_id, 'lionboost_boxes', [ 'lionboost_activation_notice' ] );
		}

		$container = apply_filters( 'lionboost_container', null );
		$render    = $container->get( 'settings_render' );

		$html = $render->generate(
			'page-sections/dashboard',
			[
				'id'                      => 'dashboard',
				'title'                   => 'Dashboard',
				'lionboost_insights_enabled' => false,
			]
		);

		foreach ( $expected['contains'] as $needle ) {
			$this->assertStringContainsString( $needle, $html );
		}

		foreach ( $expected['not_contains'] as $needle ) {
			$this->assertStringNotContainsString( $needle, $html );
		}
	}
}
