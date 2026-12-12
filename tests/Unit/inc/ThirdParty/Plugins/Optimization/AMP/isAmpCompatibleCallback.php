<?php

namespace LionBoost\Tests\Unit\inc\ThirdParty\Plugins\Optimization\AMP;

use Mockery;
use Brain\Monkey\Functions;
use LionBoost\Admin\Options_Data;
use LionBoost\Engine\CDN\Subscriber;
use LionBoost\Tests\Unit\TestCase;
use LionBoost\ThirdParty\Plugins\Optimization\AMP;

/**
 * Test class covering \LionBoost\ThirdParty\Plugins\Optimization\AMP::is_amp_compatible_callback
 * @group  ThirdParty
 * @group  WithAmp
 */
class Test_IsAmpCompatibleCallback extends TestCase {
	private $amp;
	private $cdn_subscriber;

	public function setUp() : void {
		parent::setUp();

		$this->cdn_subscriber = Mockery::mock( Subscriber::class );
		$this->amp            = new AMP( $this->cdn_subscriber );
	}

	/**
	 * @dataProvider configTestData
	 */
	public function testShouldReturnExpected( $theme_support, $expected ) {
		Functions\expect( 'get_option' )
			->once()
			->with( 'amp-options', [] )
			->andReturn( $theme_support );

		$this->assertSame( $expected, $this->amp->is_amp_compatible_callback( [] ) );
	}
}
