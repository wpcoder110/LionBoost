<?php

namespace LionBoost\Tests\Unit\inc\ThirdParty\Themes\Divi;

use Brain\Monkey\Functions;
use Mockery;
use LionBoost\Admin\Options;
use LionBoost\Admin\Options_Data;
use LionBoost\Tests\Unit\TestCase;
use LionBoost\ThirdParty\Themes\Divi;
use WP_Theme;

/**
 * Test class covering \LionBoost\ThirdParty\Themes\Divi::disable_image_dimensions_height_percentage
 *
 * @group ThirdParty
 */
class Test_DisableImageDimensionsHeightPercentage extends TestCase {
	/**
	 * @dataProvider providerTestData
	 */
	public function testAddDiviToDescription( $config, $expected ) {
		$options_api  = Mockery::mock( Options::class );
		$options      = Mockery::mock( Options_Data::class );
		$delayjs_html = Mockery::mock( 'LionBoost\Engine\Optimization\DelayJS\HTML' );
		$theme        = new WP_Theme( $config['theme-name'], 'wp-content/themes/' );

		// @phpstan-ignore-next-line
		$theme->set_name( $config['theme-name'] );

		if ( $config['theme-template'] ) {
			// @phpstan-ignore-next-line
			$theme->set_template( $config['theme-template'] );
		}

		Functions\when( 'wp_get_theme' )->justReturn( $theme );

		$divi = new Divi( $options_api, $options, $delayjs_html );

		$this->assertSame( $expected, array_values( $divi->disable_image_dimensions_height_percentage( $config['images'] ) ) );
	}

	public function providerTestData() {
		return $this->getTestData( __DIR__, 'disableImageDimensionsHeightPercentage' )['test_data'];
	}
}
