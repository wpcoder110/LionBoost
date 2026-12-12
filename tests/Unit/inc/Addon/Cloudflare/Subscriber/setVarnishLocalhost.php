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
 * Test class covering LionBoost\Addon\Cloudflare\Subscriber::set_varnish_localhost
 *
 * @group Cloudflare
 */
class TestSetVarnishLocalhost extends TestCase {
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
	public function testShouldReturnExpected( $config, $expected ) {
		$this->options->shouldReceive( 'get' )
			->with( 'varnish_auto_purge', 0 )
			->atMost()
			->once()
			->andReturn( $config['option'] );

		Filters\expectApplied( 'do_lionboost_varnish_http_purge' )
			->atMost()
			->once()
			->andReturn( $config['filter'] );

		$this->assertSame(
			$expected,
			$this->subscriber->set_varnish_localhost( $config['value'] )
		);
	}
}
