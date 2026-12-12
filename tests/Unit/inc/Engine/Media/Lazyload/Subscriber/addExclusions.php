<?php

namespace LionBoost\Tests\Unit\inc\Engine\Media\Lazyload\Subscriber;

use Mockery;
use Brain\Monkey\Functions;
use LionBoost\Dependencies\LionBoostLazyload\Assets;
use LionBoost\Dependencies\LionBoostLazyload\Image;
use LionBoost\Dependencies\LionBoostLazyload\Iframe;
use LionBoost\Admin\Options_Data;
use LionBoost\Engine\Media\Lazyload\Subscriber;
use LionBoost\Tests\Unit\TestCase;

/**
 * Test class covering \LionBoost\Engine\Media\Lazyload\Subscriber::add_exclusions
 *
 * @group Media
 * @group Lazyload
 */
class Test_AddExclusions extends TestCase {
	private $options;
	private $subscriber;

	public function setUp() : void {
		parent::setUp();

		$this->options = Mockery::mock( Options_Data::class );

		$this->subscriber = new Subscriber(
			$this->options,
			Mockery::mock( Assets::class ),
			Mockery::mock( Image::class ),
			Mockery::mock( Iframe::class )
		);
	}

	/**
	 * @dataProvider configTestData
	 */
	public function testShouldReturnExpected( $config, $expected ) {
		$this->options->shouldReceive( 'get' )
			->once()
			->with( 'exclude_lazyload', [] )
			->andReturn( $config['option'] );

		$this->assertSame(
			array_values( $expected ),
			array_values( $this->subscriber->add_exclusions( $config['exclusions'] ) )
		);
	}
}
