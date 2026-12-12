<?php
namespace LionBoost\Tests\Unit\inc\ThirdParty\Themes\Divi;

use Mockery;
use LionBoost\Tests\Unit\TestCase;
use LionBoost\ThirdParty\Themes\Divi;
use Brain\Monkey\Functions;

/**
 * Test class covering \LionBoost\ThirdParty\Themes\Divi::exclude_js
 * @uses   ::lionboost_get_constant()
 *
 * @group  ThirdParty
 */
class Test_ExcludeJS extends TestCase {

	/**
	 * @dataProvider providerTestData
	 */
	public function testExcludeJS( $config, $expected ) {
		$options_api = Mockery::mock( 'LionBoost\Admin\Options' );
		$options     = Mockery::mock( 'LionBoost\Admin\Options_Data' );
		$delayjs_html     = Mockery::mock( 'LionBoost\Engine\Optimization\DelayJS\HTML' );

		Functions\when( 'lionboost_get_constant' )->justReturn( $config['builder-constant'] );
		Functions\when( 'home_url' )->justReturn('https://example.com' );

		$divi = new Divi( $options_api, $options, $delayjs_html );

		$this->assertSame( $expected, $divi->exclude_js( $config['excluded-paths'] ) );
	}

	public function providerTestData() {
		return $this->getTestData( __DIR__, 'excludeJS' );
	}
}
