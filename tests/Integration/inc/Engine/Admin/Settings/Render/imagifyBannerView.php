<?php

namespace LionBoost\Tests\Integration\inc\Engine\Admin\Settings\Render;

use LionBoost\Tests\Integration\TestCase;

/**
 * Test class covering views/settings/partials/imagify-banner.php and imagify-banner-enabled.php
 *
 * @uses \LionBoost\Abstract_Render::generate
 *
 * @group AdminOnly
 * @group SettingsPage
 */
class Test_ImagifyBannerView extends TestCase {
	/**
	 * @dataProvider configTestData
	 */
	public function testShouldRenderMixpanelDataAttributes( $config, $expected ) {
		$container = apply_filters( 'lionboost_container', null );
		$render    = $container->get( 'settings_render' );

		$html = $render->generate( $config['template'], [ 'title' => 'Image & Media' ] );

		foreach ( $expected['contains'] as $needle ) {
			$this->assertStringContainsString( $needle, $html );
		}

		foreach ( $expected['not_contains'] as $needle ) {
			$this->assertStringNotContainsString( $needle, $html );
		}
	}
}
