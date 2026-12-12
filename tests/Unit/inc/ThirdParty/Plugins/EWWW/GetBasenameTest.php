<?php

namespace LionBoost\Tests\Unit\inc\ThirdParty\Plugins\EWWW;

use Brain\Monkey\Functions;
use Mockery;
use LionBoost\Admin\Options_Data;
use LionBoost\ThirdParty\Plugins\EWWW;
use LionBoost\Tests\Unit\TestCase;

/**
 * Test class covering \LionBoost\ThirdParty\Plugins\EWWW::get_basename
 * @group  ThirdParty
 * @group  Webp
 */
class GetBasenameTest extends TestCase {
	protected $mock_lionboost_get_constant = false;

	private function getSubscriber() {
		$optionsData = Mockery::mock( Options_Data::class );

		return new EWWW( $optionsData );
	}

	public function testShouldReturnBasenameWhenEwwwNotEnabled() {
		$subscriber = $this->getSubscriber();

		Functions\expect( 'lionboost_has_constant' )
			->once()
			->with( 'EWWW_IMAGE_OPTIMIZER_PLUGIN_FILE' )
			->andReturn( false );
		Functions\expect( 'lionboost_get_constant' )
			->with( 'EWWW_IMAGE_OPTIMIZER_PLUGIN_FILE' )
			->never();

		$this->assertSame( 'ewww-image-optimizer/ewww-image-optimizer.php', $subscriber->get_basename() );
	}

	/**
	 * Test EWWW->get_basename() should return a plugin basename when EWWW is enabled.
	 */
	public function testShouldReturnBasenameWhenEwwwIsEnabled() {
		$subscriber = $this->getSubscriber();
		$expected   = 'some-basename.php';

		Functions\expect( 'lionboost_has_constant' )
			->once()
			->with( 'EWWW_IMAGE_OPTIMIZER_PLUGIN_FILE' )
			->andReturn( true );
		Functions\expect( 'lionboost_get_constant' )
			->once()
			->with( 'EWWW_IMAGE_OPTIMIZER_PLUGIN_FILE' )
			->andReturn( "/path/to/{$expected}" );

		Functions\expect( 'plugin_basename' )
			->once()
			->andReturn( $expected );

		$this->assertSame( $expected, $subscriber->get_basename() );
	}
}
