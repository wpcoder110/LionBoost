<?php

namespace LionBoost\Tests\Unit\inc\Addon\Cloudflare\Subscriber;

use Brain\Monkey\Functions;
use Mockery;
use LionBoost\Addon\Cloudflare\Subscriber;
use LionBoost\Addon\Cloudflare\Cloudflare;
use LionBoost\Admin\{Options, Options_Data};
use LionBoost\Tests\Unit\TestCase;
use LionBoost\Addon\Cloudflare\Auth\AuthFactoryInterface;

/**
 * Test class covering LionBoost\Addon\Cloudflare\Subscriber::purge_cache_no_die
 *
 * @group Cloudflare
 */
class TestPurgeCacheNoDie extends TestCase {
	private $options_api;
	private $options;
	private $cloudflare;
	private $factory;

	private $subscriber;

	protected function setUp(): void {
		parent::setUp();

		$this->stubTranslationFunctions();

		$this->options_api = Mockery::mock( Options::class );
		$this->options     = Mockery::mock( Options_Data::class );
		$this->cloudflare  = Mockery::mock( Cloudflare::class );
		$this->factory = Mockery::mock( AuthFactoryInterface::class );
		$this->subscriber  = new Subscriber( $this->cloudflare, $this->options, $this->options_api, $this->factory );
	}

	/**
	 * @dataProvider configTestData
	 */
	public function testShouldDoExpected( $config, $expected ) {
		Functions\when( 'current_user_can' )
			->justReturn( $config['cap'] );

		Functions\expect( 'is_wp_error' )
			->atMost()
			->once()
			->andReturn( $config['connection'] )
			->andAlsoExpectIt()
			->atMost()
			->once()
			->andReturn( $config['error'] );

		$this->cloudflare->shouldReceive( 'check_connection' )
			->andReturn( true );

		$this->cloudflare->shouldReceive( 'purge_cloudflare' )
			->atMost()
			->once()
			->andReturn( $config['result'] );

		Functions\when( 'get_current_user_id' )
			->justReturn( 1 );

		if ( null === $expected ) {
			Functions\expect( 'set_transient' )
				->never();
		} else {
			Functions\expect( 'set_transient' )
				->once();
		}

		$this->subscriber->purge_cache_no_die();
	}
}
