<?php

namespace LionBoost\Tests\Unit\inc\Engine\Media\Lazyload\Subscriber;

use Mockery;
use Brain\Monkey\{Filters, Functions};
use LionBoost\Dependencies\LionBoostLazyload\Assets;
use LionBoost\Dependencies\LionBoostLazyload\Image;
use LionBoost\Dependencies\LionBoostLazyload\Iframe;
use LionBoost\Admin\Options_Data;
use LionBoost\Engine\Media\Lazyload\Subscriber;
use LionBoost\Tests\Unit\TestCase;

/**
 * Test class covering \LionBoost\Engine\Media\Lazyload\Subscriber::maybe_disable_core_lazyload
 *
 * @group Media
 * @group Lazyload
 */
class Test_MaybeDisableCoreLazyload extends TestCase {
	private $options;
	private $subscriber;

	public function setUp(): void {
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
		Functions\when( 'lionboost_bypass' )->justReturn( false );

		$this->options->shouldReceive( 'get' )
			->atMost()
			->once()
			->with( 'lazyload', 0 )
			->andReturn( $config['lazyload'] );

		$this->options->shouldReceive( 'get' )
			->atMost()
			->once()
			->with( 'lazyload_iframes', 0 )
			->andReturn( $config['lazyload_iframes'] );

		Filters\expectApplied( 'do_lionboost_lazyload' )
			->atMost()
			->once()
			->andReturn( $config['lazyload_filter'] );

		Filters\expectApplied( 'do_lionboost_lazyload_iframes' )
			->atMost()
			->once()
			->andReturn( $config['lazyload_iframes_filter'] );

		$this->assertSame(
			$expected,
			$this->subscriber->maybe_disable_core_lazyload( $config['value'], $config['tag_name'] )
		);
	}
}
