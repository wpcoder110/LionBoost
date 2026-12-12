<?php

namespace LionBoost\Tests\Unit\inc\Addon\Cloudflare\Subscriber;

use Brain\Monkey\Filters;
use Mockery;
use LionBoost\Addon\Cloudflare\Subscriber;
use LionBoost\Addon\Cloudflare\Cloudflare;
use LionBoost\Admin\{Options, Options_Data};
use LionBoost\Tests\Unit\TestCase;
use LionBoost\Addon\Cloudflare\Auth\AuthFactoryInterface;

/**
 * Test class covering LionBoost\Addon\Cloudflare\Subscriber::protocol_rewrite_srcset
 *
 * @group Cloudflare
 */
class TestProtocolRewriteSrcset extends TestCase {
	private $options_api;
	private $options;
	private $cloudflare;

	private $factory;

	private $subscriber;

	protected function setUp(): void {
		parent::setUp();

		$this->options_api = Mockery::mock( Options::class );
		$this->options     = Mockery::mock( Options_Data::class );
		$this->cloudflare  = Mockery::mock( Cloudflare::class );
		$this->factory = Mockery::mock( AuthFactoryInterface::class );
		$this->subscriber  = new Subscriber( $this->cloudflare, $this->options, $this->options_api, $this->factory );
	}

	/**
	 * @dataProvider configTestData
	 */
	public function testShouldReturnExpected( $config, $value, $expected ) {
		$this->options->expects()
			->get( 'do_cloudflare', 0 )
			->once()
			->andReturn( $config['cloudflare'] );

		$this->options->shouldReceive( 'get' )
			->with( 'cloudflare_protocol_rewrite', 0 )
			->atMost()
			->once()
			->andReturn( $config['rewrite'] );

		Filters\expectApplied( 'do_lionboost_protocol_rewrite' )
			->andReturn( $config['filter'] );

		$this->assertSame(
			$expected,
			$this->subscriber->protocol_rewrite_srcset( $value )
		);
	}
}
