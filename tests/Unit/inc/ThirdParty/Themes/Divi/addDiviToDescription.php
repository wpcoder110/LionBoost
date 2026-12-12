<?php
namespace LionBoost\Tests\Unit\inc\ThirdParty\Themes\Divi;

use Mockery;
use LionBoost\Admin\{Options, Options_Data};
use LionBoost\Engine\Optimization\DelayJS\HTML;
use LionBoost\Tests\Unit\TestCase;
use LionBoost\ThirdParty\Themes\Divi;

/**
 * Test class covering \LionBoost\ThirdParty\Themes\Divi::add_divi_to_description
 *
 * @group  ThirdParty
 */
class Test_AddDiviToDescription extends TestCase {
	/**
	 * @dataProvider configTestData
	 */
	public function testAddDiviToDescription( $config, $expected ) {
		$options_api  = Mockery::mock( Options::class );
		$options      = Mockery::mock( Options_Data::class );
		$delayjs_html = Mockery::mock( HTML::class );

		$divi = new Divi( $options_api, $options, $delayjs_html );

		$this->assertSame(
			$expected,
			$divi->add_divi_to_description( $config['disabled-items'] )
		);
	}
}
